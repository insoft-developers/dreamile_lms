<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcLearningMaterial;
use App\Models\DcAssignment;
use App\Models\DcExam;
use Illuminate\Http\Request;

class AdminAcademicMonitoringController extends Controller
{
    public function materi(Request $request)
    {
        $view = 'materi-admin';
        $query = DcLearningMaterial::with([
            'kelas.teacher',
            'files',
        ])->withCount('files');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('kelas', function ($kelas) use ($search) {
                        $kelas->where('name', 'like', "%{$search}%")
                            ->orWhereHas('teacher', function ($teacher) use ($search) {
                                $teacher->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->status);
        }

        $materials = $query->latest('id')->paginate(15)->withQueryString();

        $totalMaterials = DcLearningMaterial::count();
        $publishedMaterials = DcLearningMaterial::where('is_published', true)->count();
        $draftMaterials = DcLearningMaterial::where('is_published', false)->count();

        return view('lms.admin.academics.materi', compact(
            'materials',
            'totalMaterials',
            'publishedMaterials',
            'draftMaterials',
            'view'
        ));
    }


    public function detailMateri($materi)
    {

        $view = 'detail-materi-admin';
        $material = DcLearningMaterial::with([
            'kelas.teacher',
            'files'
        ])->findOrFail($materi);

        return view('lms.admin.academics.materi-detail', compact('material', 'view'));
    }


    public function tugas(Request $request)
    {

        $view = 'admin-tugas';
        $query = DcAssignment::with([
            'teacher',
            'kelas'
        ])
            ->withCount('questions')
            ->where('type', 'assignment');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('teacher', function ($teacher) use ($search) {
                        $teacher->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kelas', function ($kelas) use ($search) {
                        $kelas->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->status);
        }

        $assignments = $query->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totalAssignments = DcAssignment::where('type', 'assignment')->count();

        $publishedAssignments = DcAssignment::where('type', 'assignment')
            ->where('is_published', true)
            ->count();

        $draftAssignments = $totalAssignments - $publishedAssignments;

        return view('lms.admin.academics.tugas', compact(
            'assignments',
            'totalAssignments',
            'publishedAssignments',
            'draftAssignments',
            'view'
        ));
    }

    public function detailTugas($tugas)
    {

        $view = 'detail-tugas-admin';
        $assignment = DcAssignment::with([
            'teacher',
            'kelas',
            'questions' => function ($query) {
                $query->orderBy('sort_order')
                    ->orderBy('id');
            }
        ])
            ->where('type', 'assignment')
            ->findOrFail($tugas);

        return view('lms.admin.academics.tugas-detail', compact('assignment', 'view'));
    }



    public function ujian(Request $request)
    {

        $view = 'ujian-admin';
        $query = DcExam::with(['teacher', 'kelas'])
            ->withCount('questions');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('teacher', function ($teacher) use ($search) {
                        $teacher->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kelas', function ($kelas) use ($search) {
                        $kelas->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_published',
                $request->status === 'published' ? 1 : 0
            );
        }

        $exams = $query->latest()->paginate(15)->withQueryString();




        $totalExams = DcExam::count();

        $publishedExams = DcExam::where('is_published', 1)->count();

        $draftExams = DcExam::where('is_published', 0)->count();

        return view('lms.admin.academics.ujian', compact(
            'exams',
            'totalExams',
            'publishedExams',
            'draftExams',
            'view'
        ));
    }

    public function detailUjian($ujian)
    {

        $view = 'ujian-detail-admin';
        $exam = DcExam::with([
            'teacher',
            'kelas',
            'questions' => function ($query) {
                $query->orderBy('sort_order')
                    ->orderBy('id');
            }
        ])->findOrFail($ujian);

        return view('lms.admin.academics.ujian-detail', compact('exam', 'view'));
    }
}
