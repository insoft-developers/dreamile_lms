<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcOnlineMeeting;
use Illuminate\Support\Facades\Auth;

class StudentOnlineMeetingController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();

        abort_unless($student && $student->is_active, 403);

        $customer = $student->customer;

        abort_unless($customer, 403, 'Data mahasiswa tidak ditemukan.');

        // Ambil kelas yang diikuti mahasiswa dengan status aktif
        $classIds = $customer->lmsClasses()
            ->where('status', 'active')
            ->pluck('class_id');

        // Ambil pertemuan dari kelas-kelas mahasiswa
        $meetings = DcOnlineMeeting::with(['kelas', 'teacher'])
            ->whereIn('class_id', $classIds)
            ->orderByRaw("
                CASE
                    WHEN status = 'ongoing' THEN 0
                    WHEN status = 'scheduled' THEN 1
                    WHEN status = 'completed' THEN 2
                    WHEN status = 'cancelled' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('scheduled_at', 'desc')
            ->paginate(10);

        $view = 'mahasiswa-pertemuan-online';

        return view(
            'lms.frontend.pertemuan-online',
            compact('meetings', 'view', 'student')
        );
    }
}