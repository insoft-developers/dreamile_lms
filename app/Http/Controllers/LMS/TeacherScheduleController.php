<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClassSchedule;
use Illuminate\Support\Facades\Auth;

class TeacherScheduleController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    public function index()
    {
        $teacher = $this->teacher();

        $schedules = DcClassSchedule::with('kelas')
            ->where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $weeklySchedules = $schedules->groupBy('day_of_week');
        $view = 'dosen-schedule';
        return view('lms.dosen.jadwal.index', compact(
            'schedules',
            'days',
            'weeklySchedules',
            'view'
        ));
    }
}
