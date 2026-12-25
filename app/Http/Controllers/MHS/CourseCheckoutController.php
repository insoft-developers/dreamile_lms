<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseOrder;
use App\Models\CourseEnrollment;
use App\Models\CourseOrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CourseCheckoutController extends Controller
{
    public function show($slug)
    {
        $account = auth('student')->user();

        $course = Course::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Periksa akses kursus yang masih aktif.
        $enrollment = CourseEnrollment::where('course_id', $course->id)
            ->where(function ($query) use ($account) {
                $query->where('student_account_id', $account->id);

                if ($account->customer_id) {
                    $query->orWhere('customer_id', $account->customer_id);
                }
            })
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        if ($enrollment) {
            return redirect()
                ->route('lms.mahasiswa.courses.show', $course->slug)
                ->with('info', 'Anda sudah memiliki akses ke kursus ini.');
        }

        // Untuk sementara checkout hanya menangani kursus berbayar.
        if ($course->effective_price <= 0) {
            return redirect()
                ->route('lms.mahasiswa.courses.show', $course->slug)
                ->with('info', 'Kursus ini gratis.');
        }

        return view('lms.frontend.checkout', compact(
            'course',
            'account'
        ));
    }

    public function store(Request $request, $slug)
    {
        $account = auth('student')->user();

        $course = Course::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Cegah pembelian jika akses masih aktif.
        $alreadyEnrolled = CourseEnrollment::where('course_id', $course->id)
            ->where(function ($query) use ($account) {
                $query->where('student_account_id', $account->id);

                if ($account->customer_id) {
                    $query->orWhere('customer_id', $account->customer_id);
                }
            })
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->exists();

        if ($alreadyEnrolled) {
            return redirect()
                ->route('lms.mahasiswa.courses.show', $course->slug)
                ->with('info', 'Anda sudah memiliki akses ke kursus ini.');
        }

        if ($course->effective_price <= 0) {
            return back()->with('error', 'Kursus ini tidak memerlukan pembayaran.');
        }

        $order = DB::transaction(function () use ($account, $course) {

            // Cegah invoice pending berulang untuk kursus yang sama.
            $existingOrder = CourseOrder::where(
                'student_account_id',
                $account->id
            )
                ->where('course_id', $course->id)
                ->whereIn('status', [
                    'pending',
                    'waiting_verification',
                    'rejected',
                ])
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->latest()
                ->first();

            if ($existingOrder) {
                return $existingOrder;
            }

            $price = (float) $course->price;
            $finalPrice = (float) $course->effective_price;
            $discount = max(0, $price - $finalPrice);

            return CourseOrder::create([
                'order_number' => 'DC-' . now()->format('Ymd') . '-' .
                    Str::upper(Str::random(8)),
                'student_account_id' => $account->id,
                'course_id' => $course->id,
                'course_price' => $price,
                'discount_amount' => $discount,
                'total_amount' => $finalPrice,
                'status' => 'pending',
                'expires_at' => now()->addHours(24),
            ]);
        });

        return redirect()->route(
            'lms.mahasiswa.checkout.invoice',
            $order->order_number
        );
    }

    public function invoice($orderNumber)
    {
        $account = auth('student')->user();

        $order = CourseOrder::with(['course', 'payments'])
            ->where('order_number', $orderNumber)
            ->where('student_account_id', $account->id)
            ->firstOrFail();

        return view('lms.frontend.invoice', compact('order'));
    }



    public function uploadPayment(Request $request, $orderNumber)
    {
        $request->validate([
            'sender_name' => 'required|string|max:150',
            'bank_name' => 'required|string|max:100',
            'proof_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $account = auth('student')->user();

        $filePath = null;

        try {
            $result = DB::transaction(function () use (
                $orderNumber,
                $account,
                $request,
                &$filePath
            ) {
                // Kunci invoice agar tidak diproses bersamaan
                $order = CourseOrder::where('order_number', $orderNumber)
                    ->where('student_account_id', $account->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa masa berlaku invoice
                if ($order->expires_at && $order->expires_at->isPast()) {
                    $order->update([
                        'status' => 'expired',
                    ]);

                    return 'expired';
                }

                // Hanya invoice pending dan rejected yang boleh upload
                if (!in_array($order->status, ['pending', 'rejected'])) {
                    throw ValidationException::withMessages([
                        'payment' => 'Invoice ini tidak dapat menerima bukti pembayaran baru.',
                    ]);
                }

                // Simpan file setelah invoice dinyatakan valid
                $filePath = $request->file('proof_image')
                    ->store('course-payments', 'public');

                // Buat pembayaran baru tanpa menghapus riwayat sebelumnya
                CourseOrderPayment::create([
                    'course_order_id' => $order->id,
                    'payment_method' => 'bank_transfer',
                    'bank_name' => $request->bank_name,
                    'bank_account_number' => null,
                    'bank_account_name' => null,
                    'sender_name' => $request->sender_name,
                    'amount' => $order->total_amount,
                    'proof_image' => $filePath,
                    'status' => 'waiting_verification',
                ]);

                // Kembalikan status invoice ke proses verifikasi
                $order->update([
                    'status' => 'waiting_verification',
                ]);

                return 'success';
            });

            if ($result === 'expired') {
                return redirect()
                    ->route('lms.mahasiswa.checkout.invoice', $orderNumber)
                    ->with('error', 'Invoice sudah kedaluwarsa. Silakan buat pesanan baru.');
            }
        } catch (\Throwable $e) {

            // Hapus file jika penyimpanan database gagal
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }

            throw $e;
        }

        return redirect()
            ->route('lms.mahasiswa.checkout.invoice', $orderNumber)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.');
    }
}
