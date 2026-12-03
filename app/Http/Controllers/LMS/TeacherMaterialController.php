<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcLearningMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherMaterialController extends Controller
{
    private function teacher()
    {
        abort_unless(Auth::guard('teacher')->check(), 403);

        $teacher = Auth::guard('teacher')->user();

        abort_unless((bool) $teacher->is_active, 403);

        return $teacher;
    }

    private function authorizeClass(DcClass $kelas, $teacher): void
    {
        abort_unless($kelas->teacher_id == $teacher->id, 403);
    }

    public function classes()
    {
        $teacher = $this->teacher();

        $classes = DcClass::where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->withCount([
                'students' => fn ($query) => $query->where('status', 'active')
            ])
            ->orderBy('name')
            ->get();

        return view('lms.dosen.materi.classes', [
            'view' => 'dosen-materi',
            'classes' => $classes,
        ]);
    }

    public function index(DcClass $kelas)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        $materials = DcLearningMaterial::with('files')
            ->withCount('files')
            ->where('class_id', $kelas->id)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15);

        return view('lms.dosen.materi.index', [
            'view' => 'dosen-materi',
            'kelas' => $kelas,
            'materials' => $materials,
            'totalMaterials' => DcLearningMaterial::where('class_id', $kelas->id)->count(),
            'publishedMaterials' => DcLearningMaterial::where('class_id', $kelas->id)->where('is_published', true)->count(),
            'draftMaterials' => DcLearningMaterial::where('class_id', $kelas->id)->where('is_published', false)->count(),
        ]);
    }

    public function store(Request $request, DcClass $kelas)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        $data = $this->validateMaterial($request);

        DB::transaction(function () use ($data, $kelas) {
            $material = DcLearningMaterial::create([
                'class_id' => $kelas->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'video_url' => $data['video_url'] ?? null,
                'sort_order' => $data['sort_order'] ?? 0,
                'is_published' => $data['is_published'] ?? false,
            ]);

            $this->saveFiles($material, $data['files'] ?? []);
        });

        return back()->with('success', 'Materi berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        DcClass $kelas,
        DcLearningMaterial $materi
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless($materi->class_id == $kelas->id, 404);

        $data = $this->validateMaterial($request);

        DB::transaction(function () use ($data, $materi) {
            $materi->update([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'video_url' => $data['video_url'] ?? null,
                'sort_order' => $data['sort_order'] ?? 0,
                'is_published' => $data['is_published'] ?? false,
            ]);

            $materi->files()->delete();

            $this->saveFiles($materi, $data['files'] ?? []);
        });

        return back()->with('success', 'Materi berhasil diperbarui.');
    }

    public function toggle(DcClass $kelas, DcLearningMaterial $materi)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless($materi->class_id == $kelas->id, 404);

        $materi->update([
            'is_published' => !$materi->is_published,
        ]);

        return back()->with('success', 'Status publikasi berhasil diubah.');
    }

    public function destroy(DcClass $kelas, DcLearningMaterial $materi)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless($materi->class_id == $kelas->id, 404);

        $materi->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    private function validateMaterial(Request $request): array
    {
        $files = collect($request->input('files', []))
            ->filter(fn ($file) =>
                filled($file['title'] ?? null) ||
                filled($file['drive_url'] ?? null)
            )
            ->values()
            ->all();

        $request->merge(['files' => $files]);

        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'files' => ['nullable', 'array'],
            'files.*.title' => ['required', 'string', 'max:200'],
            'files.*.drive_url' => [
                'required',
                'url',
                'max:2048',
                'regex:~^https://drive\.google\.com/~i',
            ],
            'files.*.file_type' => ['nullable', 'string', 'max:30'],
        ]);
    }

    private function saveFiles(DcLearningMaterial $material, array $files): void
    {
        foreach ($files as $index => $file) {
            $material->files()->create([
                'title' => $file['title'],
                'drive_url' => $file['drive_url'],
                'file_type' => $file['file_type'] ?? null,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
