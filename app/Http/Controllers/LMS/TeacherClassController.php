<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherClassController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    /**
     * Daftar kelas milik dosen.
     */
    public function index()
    {
        
        $view = 'dosen-kelas-saya';
        $teacher = $this->teacher();

        $kelas = DcClass::where('teacher_id', $teacher->id)
            ->withCount([
                'activeStudents as students_count'
            ])
            ->withCount('assignments')
            ->withCount('exams')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('lms.dosen.kelas.index', compact(
            'kelas','view'
        ));
    }

    /**
     * Detail kelas dan daftar mahasiswa.
     */
    public function show(Request $request, DcClass $kelas)
    {
        $teacher = $this->teacher();

        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id,
            403,
            'Anda tidak memiliki akses ke kelas ini.'
        );

        $search = trim($request->search ?? '');

        $studentsQuery = $kelas->activeStudents()
            ->with('customer');

        if ($search !== '') {
            $studentsQuery->whereHas('customer', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        $students = $studentsQuery
            ->orderBy('enrolled_at')
            ->paginate(15)
            ->withQueryString();

        $totalStudents = $kelas->activeStudents()->count();

        $view = 'dosen-kelas-saya-detail';
        return view('lms.dosen.kelas.show', compact(
            'kelas',
            'students',
            'totalStudents',
            'search',
            'view'
        ));
    }
}
