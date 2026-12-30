<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcAnnouncement;
use App\Models\DcClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherAnnouncementController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    public function index(Request $request)
    {
        $view = 'pengumuman-dosen';
        $teacher = $this->teacher();

        $announcements = DcAnnouncement::with('classes')
            ->where('teacher_id', $teacher->id)
            ->when($request->status, function ($query, $status) {
                if (in_array($status, ['draft', 'published'])) {
                    $query->where('status', $status);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lms.dosen.pengumuman.index', compact(
            'teacher',
            'announcements',
            'view'
        ));
    }

    public function create()
    {
        $view = 'pengumuman-dosen-create';
        $teacher = $this->teacher();


        $kelas = DcClass::where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('lms.dosen.pengumuman.create', compact('kelas','view'));
    }

    public function store(Request $request)
    {
        $teacher = $this->teacher();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'target_type' => ['required', Rule::in(['all', 'selected'])],
            'class_ids' => ['required_if:target_type,selected', 'array'],
            'class_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('dc_classes', 'id')
                    ->where('teacher_id', $teacher->id)
                    ->where('is_active', true),
            ],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        if (
            $validated['target_type'] === 'selected' &&
            $request->input('selection_mode') === 'single' &&
            count($validated['class_ids'] ?? []) !== 1
        ) {
            return back()
                ->withErrors(['class_ids' => 'Pilih tepat satu kelas.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $teacher) {
            $announcement = DcAnnouncement::create([
                'teacher_id' => $teacher->id,
                'title' => $validated['title'],
                'content' => $validated['content'],
                'target_type' => $validated['target_type'],
                'status' => $validated['status'],
                'published_at' => $validated['status'] === 'published'
                    ? now()
                    : null,
            ]);

            if ($validated['target_type'] === 'selected') {
                $announcement->classes()->sync($validated['class_ids']);
            }
        });

        return redirect()
            ->route('teacher.pengumuman')
            ->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function edit($id)
    {
         $view = 'pengumuman-dosen-edit';
        $teacher = $this->teacher();

        $announcement = DcAnnouncement::with('classes')
            ->where('teacher_id', $teacher->id)
            ->findOrFail($id);

        $kelas = DcClass::where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('lms.dosen.pengumuman.edit', compact(
            'announcement',
            'kelas',
            'view'
        ));
    }

    public function update(Request $request, $id)
    {
        $teacher = $this->teacher();

        $announcement = DcAnnouncement::where('teacher_id', $teacher->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'target_type' => ['required', Rule::in(['all', 'selected'])],
            'class_ids' => ['required_if:target_type,selected', 'array'],
            'class_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('dc_classes', 'id')
                    ->where('teacher_id', $teacher->id)
                    ->where('is_active', true),
            ],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        if (
            $validated['target_type'] === 'selected' &&
            $request->input('selection_mode') === 'single' &&
            count($validated['class_ids'] ?? []) !== 1
        ) {
            return back()
                ->withErrors(['class_ids' => 'Pilih tepat satu kelas.'])
                ->withInput();
        }

        DB::transaction(function () use ($announcement, $validated) {
            $announcement->update([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'target_type' => $validated['target_type'],
                'status' => $validated['status'],
                'published_at' => $validated['status'] === 'published'
                    ? ($announcement->published_at ?? now())
                    : null,
            ]);

            if ($validated['target_type'] === 'selected') {
                $announcement->classes()->sync($validated['class_ids']);
            } else {
                $announcement->classes()->detach();
            }
        });

        return redirect()
            ->route('teacher.pengumuman')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $teacher = $this->teacher();

        $announcement = DcAnnouncement::where('teacher_id', $teacher->id)
            ->findOrFail($id);

        $announcement->delete();

        return redirect()
            ->route('teacher.pengumuman')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
