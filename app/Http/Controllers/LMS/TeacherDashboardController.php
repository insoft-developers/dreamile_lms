<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClassSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();
        $teacherId = $teacher->id;

        // Ambil ID seluruh kelas yang diajar dosen
        $classIds = DB::table('dc_classes')
            ->where('teacher_id', $teacherId)
            ->pluck('id');

        // Total kelas yang diampu
        $totalKelas = $classIds->count();

        // Total mahasiswa aktif (unik, tidak menghitung ganda)
        $totalMahasiswa = DB::table('dc_class_students')
            ->whereIn('class_id', $classIds)
            ->where('status', 'active')
            ->distinct('customer_id')
            ->count('customer_id');

        // Total tugas aktif
        $totalTugas = DB::table('dc_assignments')
            ->where('teacher_id', $teacherId)
            ->whereIn('class_id', $classIds)
            ->where('is_published', 1)
            ->where(function ($query) {
                $query->whereNull('deadline_at')
                    ->orWhere('deadline_at', '>=', now());
            })
            ->count();

        // Total ujian aktif
        $totalUjian = DB::table('dc_exams')
            ->where('teacher_id', $teacherId)
            ->whereIn('class_id', $classIds)
            ->where('is_published', 1)
            ->where(function ($query) {
                $query->whereNull('end_at')
                    ->orWhere('end_at', '>=', now());
            })
            ->count();

        // Jadwal mengajar sementara
        $jadwalMengajar = DcClassSchedule::with('kelas')
            ->where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->limit(10)
            ->get();

        // Aktivitas terbaru sementara
        // Aktivitas pengumpulan tugas
        $aktivitasTugas = DB::table('dc_assignment_attempts as a')
            ->join('dc_assignments as t', 't.id', '=', 'a.assignment_id')
            ->join('customers as c', 'c.id', '=', 'a.customer_id')
            ->join('dc_classes as k', 'k.id', '=', 't.class_id')
            ->where('t.teacher_id', $teacher->id)
            ->whereNotNull('a.submitted_at')
            ->select(
                'a.id',
                'a.submitted_at as waktu',
                't.title as judul_tugas',
                'c.fullname as nama_mahasiswa',
                'k.name as nama_kelas'
            )
            ->get()
            ->map(function ($item) {
                return (object) [
                    'judul' => 'Tugas dikumpulkan',
                    'deskripsi' => $item->nama_mahasiswa
                        . ' mengumpulkan "' . $item->judul_tugas
                        . '" - ' . $item->nama_kelas,
                    'waktu' => Carbon::parse($item->waktu),
                ];
            });

        // Aktivitas penyelesaian ujian
        $aktivitasUjian = DB::table('dc_exam_attempts as a')
            ->join('dc_exams as u', 'u.id', '=', 'a.exam_id')
            ->join('customers as c', 'c.id', '=', 'a.customer_id')
            ->join('dc_classes as k', 'k.id', '=', 'u.class_id')
            ->where('u.teacher_id', $teacher->id)
            ->whereNotNull('a.finished_at')
            ->select(
                'a.id',
                'a.finished_at as waktu',
                'u.title as judul_ujian',
                'c.fullname as nama_mahasiswa',
                'k.name as nama_kelas'
            )
            ->get()
            ->map(function ($item) {
                return (object) [
                    'judul' => 'Ujian diselesaikan',
                    'deskripsi' => $item->nama_mahasiswa
                        . ' menyelesaikan ujian "' . $item->judul_ujian
                        . '" - ' . $item->nama_kelas,
                    'waktu' => Carbon::parse($item->waktu),
                ];
            });

        // Gabungkan dan ambil 8 aktivitas terbaru
        $aktivitasTerbaru = $aktivitasTugas
            ->merge($aktivitasUjian)
            ->sortByDesc('waktu')
            ->take(8)
            ->values();

        $view = 'dosen.dashboard';

        return view('lms.dosen.dashboard', compact(
            'view',
            'teacher',
            'totalKelas',
            'totalMahasiswa',
            'totalTugas',
            'totalUjian',
            'jadwalMengajar',
            'aktivitasTerbaru'
        ));
    }
}
