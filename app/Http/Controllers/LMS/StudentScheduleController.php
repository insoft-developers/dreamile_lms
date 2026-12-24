<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClassStudent;
use App\Models\DcClassSchedule;
use Illuminate\Http\Request;

class StudentScheduleController extends Controller
{
    public function index()
    {
        $student = auth('student')->user();
        $student->load('customer');

        // Ambil kelas aktif yang diikuti mahasiswa
        $classIds = DcClassStudent::query()
            ->where('customer_id', $student->customer_id)
            ->where('status', 'active')
            ->whereHas('kelas', function ($query) {
                $query->where('is_active', 1);
            })
            ->pluck('class_id');

        // Ambil seluruh jadwal dari kelas yang diikuti
        $schedules = DcClassSchedule::query()
            ->with([
                'kelas:id,name,code',
                'teacher:id,name',
            ])
            ->whereIn('class_id', $classIds)
            ->where('is_active', 1)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $schedulesByDay = $schedules->groupBy('day_of_week');

        return view('lms.frontend.jadwal', compact(
            'student',
            'schedules',
            'schedulesByDay',
            'dayNames'
        ));
    }
}
