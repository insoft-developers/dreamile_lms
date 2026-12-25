<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\CourseOrder;
use App\Models\CourseOrderPayment;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CourseOrderController extends Controller
{
    private function authorizeLmsAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->check() &&
                (int) Auth::guard('web')->user()->is_lms_admin === 1,
            403,
            'Anda tidak memiliki akses Admin LMS.'
        );
    }

    /**
     * Daftar seluruh pembelian.
     */
    public function index(Request $request)
    {
        $this->authorizeLmsAdmin();

        $query = CourseOrder::with([
            'course',
            'studentAccount',
            'payments',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($course) use ($search) {
                        $course->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('studentAccount', function ($account) use ($search) {
                        $account->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('lms.orders.index', [
            'view' => 'lms-admin-orders',
            'orders' => $orders,
            'totalOrders' => CourseOrder::count(),
            'pendingOrders' => CourseOrder::where('status', 'pending')->count(),
            'waitingOrders' => CourseOrder::where('status', 'waiting_verification')->count(),
            'paidOrders' => CourseOrder::where('status', 'paid')->count(),
        ]);
    }

    /**
     * Detail pembelian.
     */
    public function show(CourseOrder $order)
    {
        $this->authorizeLmsAdmin();

        $order->load([
            'course',
            'studentAccount',
            'payments.verifier',
        ]);

        return view('lms.orders.show', [
            'view' => 'lms-admin-orders',
            'order' => $order,
        ]);
    }

    /**
     * Daftar pembayaran yang menunggu verifikasi.
     */
    public function verification(Request $request)
    {
        $this->authorizeLmsAdmin();

        $query = CourseOrderPayment::with([
            'order.course',
            'order.studentAccount',
        ])->where('status', 'waiting_verification');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('sender_name', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($order) use ($search) {
                        $order->where('order_number', 'like', "%{$search}%")
                            ->orWhereHas('course', function ($course) use ($search) {
                                $course->where('title', 'like', "%{$search}%");
                            })
                            ->orWhereHas('studentAccount', function ($account) use ($search) {
                                $account->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        return view('lms.orders.verification', [
            'view' => 'lms-admin-orders',
            'payments' => $payments,
            'waitingCount' => CourseOrderPayment::where(
                'status',
                'waiting_verification'
            )->count(),
        ]);
    }

    /**
     * Setujui pembayaran dan aktifkan enrollment.
     */

    /**
     * Setujui pembayaran dan aktifkan enrollment.
     */
    public function approve(CourseOrderPayment $payment)
    {
        $this->authorizeLmsAdmin();

        DB::transaction(function () use ($payment) {
            $payment = CourseOrderPayment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = CourseOrder::whereKey($payment->course_order_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $payment->status !== 'waiting_verification' ||
                $order->status !== 'waiting_verification'
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses atau tidak dapat diverifikasi.',
                ]);
            }

            $course = $order->course;

            if (!$course) {
                throw ValidationException::withMessages([
                    'payment' => 'Data kursus tidak ditemukan.',
                ]);
            }

            $account = $order->studentAccount;

            if (!$account) {
                throw ValidationException::withMessages([
                    'payment' => 'Akun pembeli tidak ditemukan.',
                ]);
            }

            // Pastikan nominal transfer sesuai tagihan.
            if ((float) $payment->amount !== (float) $order->total_amount) {
                throw ValidationException::withMessages([
                    'payment' => 'Nominal pembayaran tidak sesuai dengan total tagihan.',
                ]);
            }

            $now = now();

            // Setujui pembayaran.
            $payment->update([
                'status' => 'approved',
                'verified_by' => Auth::guard('web')->id(),
                'verified_at' => $now,
                'rejection_note' => null,
            ]);

            // Tandai order sebagai lunas.
            // expires_at invoice tidak diubah.
            $order->update([
                'status' => 'paid',
                'paid_at' => $now,
            ]);

            // Hitung masa berlaku akses kursus.
            $expiresAt = $course->access_duration_months
                ? $now->copy()->addMonths(
                    (int) $course->access_duration_months
                )
                : null;

            // Aktifkan enrollment berdasarkan akun LMS.
            CourseEnrollment::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'student_account_id' => $account->id,
                ],
                [
                    'customer_id' => $account->customer_id,
                    'amount' => $order->total_amount,
                    'status' => 'active',
                    'paid_at' => $now,
                    'expires_at' => $expiresAt,
                ]
            );
        });

        return redirect()
            ->route('lms.admin.pembayaran.verification')
            ->with(
                'success',
                'Pembayaran berhasil disetujui dan akses kursus telah diaktifkan.'
            );
    }


    /**
     * Tolak pembayaran.
     */
    public function reject(Request $request, CourseOrderPayment $payment)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'rejection_note' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment = CourseOrderPayment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = CourseOrder::whereKey($payment->course_order_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $payment->status !== 'waiting_verification' ||
                $order->status !== 'waiting_verification'
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses atau tidak dapat ditolak.',
                ]);
            }

            $payment->update([
                'status' => 'rejected',
                'verified_by' => Auth::guard('web')->id(),
                'verified_at' => now(),
                'rejection_note' => $validated['rejection_note'],
            ]);

            $order->update([
                'status' => 'rejected',
            ]);
        });

        return redirect()
            ->route('lms.admin.pembayaran.verification')
            ->with('success', 'Pembayaran telah ditolak.');
    }
}
