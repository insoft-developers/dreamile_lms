<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcClassStudent;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ClassStudentController extends Controller
{
    private function authorizeLmsAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->check() &&
                (int) Auth::guard('web')->user()->is_lms_admin === 1,
            403
        );
    }

    public function index(Request $request, DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

        $students = DcClassStudent::with('customer')
            ->where('class_id', $kelas->id)
            ->where('status', 'active')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('customer', function ($customer) use ($search) {
                    $customer->where('fullname', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $activeStudents = DcClassStudent::where('class_id', $kelas->id)
            ->where('status', 'active')
            ->count();

        $availableQuota = max(0, $kelas->quota - $activeStudents);

        $totalEligibleStudents = Customer::where('status', 'deal')->count();

        $enrolledStudents = DcClassStudent::where('class_id', $kelas->id)
            ->where('status', 'active')
            ->pluck('customer_id');

        $availableStudents = Customer::where('status', 'deal')
            ->whereNotIn('id', $enrolledStudents)
            ->orderBy('fullname')
            ->get();

        return view('lms.peserta.index', [
            'view' => 'lms-admin-peserta',
            'kelas' => $kelas,
            'students' => $students,
            'activeStudents' => $activeStudents,
            'availableQuota' => $availableQuota,
            'totalEligibleStudents' => $totalEligibleStudents,
            'availableStudents' => $availableStudents,
        ]);
    }


    public function store(Request $request, DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

        $data = $request->validate([
            'customer_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'customer_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:customers,id',
            ],
        ], [
            'customer_ids.required' => 'Pilih minimal satu mahasiswa.',
            'customer_ids.min' => 'Pilih minimal satu mahasiswa.',
            'customer_ids.*.distinct' => 'Terdapat mahasiswa yang dipilih lebih dari sekali.',
        ]);

        $customerIds = $data['customer_ids'];

        // Pastikan seluruh mahasiswa berstatus deal
        $eligibleStudents = Customer::whereIn('id', $customerIds)
            ->where('status', 'deal')
            ->pluck('id')
            ->toArray();

        if (count($eligibleStudents) !== count($customerIds)) {
            throw ValidationException::withMessages([
                'customer_ids' => 'Ada mahasiswa yang tidak berstatus deal.',
            ]);
        }

        // Hitung kuota kelas saat ini
        $activeStudents = DcClassStudent::where('class_id', $kelas->id)
            ->where('status', 'active')
            ->count();

        $availableQuota = max(0, $kelas->quota - $activeStudents);

        if (count($customerIds) > $availableQuota) {
            throw ValidationException::withMessages([
                'customer_ids' => "Pilihan melebihi sisa kuota kelas. Sisa kuota: {$availableQuota} mahasiswa.",
            ]);
        }

        $successCount = 0;

        foreach ($customerIds as $customerId) {
            $existing = DcClassStudent::where('class_id', $kelas->id)
                ->where('customer_id', $customerId)
                ->first();

            // Lewati jika sudah aktif
            if ($existing && $existing->status === 'active') {
                continue;
            }

            if ($existing) {
                $existing->update([
                    'status' => 'active',
                    'enrolled_at' => now(),
                ]);
            } else {
                DcClassStudent::create([
                    'class_id' => $kelas->id,
                    'customer_id' => $customerId,
                    'status' => 'active',
                    'enrolled_at' => now(),
                ]);
            }

            $successCount++;
        }

        if ($successCount === 0) {
            return back()->withErrors([
                'customer_ids' => 'Semua mahasiswa yang dipilih sudah terdaftar di kelas ini.',
            ]);
        }

        return back()->with(
            'success',
            "{$successCount} mahasiswa berhasil ditambahkan ke kelas."
        );
    }

    public function destroy(DcClass $kelas, DcClassStudent $peserta)
    {
        $this->authorizeLmsAdmin();

        abort_unless($peserta->class_id == $kelas->id, 404);

        $peserta->update([
            'status' => 'dropped',
        ]);

        return back()->with('success', 'Mahasiswa berhasil dikeluarkan dari kelas.');
    }
}
