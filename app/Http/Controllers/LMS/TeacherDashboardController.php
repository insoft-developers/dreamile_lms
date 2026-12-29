<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();

        // Statistik sementara
        $totalKelas = 0;
        $totalMahasiswa = 0;
        $totalTugas = 0;
        $totalUjian = 0;

        // Data dashboard sementara
        $jadwalMengajar = collect();
        $aktivitasTerbaru = collect();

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
