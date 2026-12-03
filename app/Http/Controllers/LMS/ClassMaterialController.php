<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcLearningMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassMaterialController extends Controller
{
    private function authorizeLmsAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->check() &&
                (int) Auth::guard('web')->user()->is_lms_admin === 1,
            403
        );
    }

    /**
     * Daftar materi berdasarkan kelas.
     */
    public function index(DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

        $materials = DcLearningMaterial::with('files')
            ->withCount('files')
            ->where('class_id', $kelas->id)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15);

        $totalMaterials = DcLearningMaterial::where(
            'class_id',
            $kelas->id
        )->count();

        $publishedMaterials = DcLearningMaterial::where(
            'class_id',
            $kelas->id
        )->where('is_published', true)->count();

        $draftMaterials = $totalMaterials - $publishedMaterials;

        return view('lms.materi.index', [
            'view' => 'lms-admin-materi',
            'kelas' => $kelas,
            'materials' => $materials,
            'totalMaterials' => $totalMaterials,
            'publishedMaterials' => $publishedMaterials,
            'draftMaterials' => $draftMaterials,
        ]);
    }

    /**
     * Simpan materi baru beserta link Google Drive.
     */
    public function store(Request $request, DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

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

        return redirect()
            ->route('lms.admin.materi.index', $kelas->id)
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    /**
     * Update materi dan daftar link dokumen.
     */
    public function update(
        Request $request,
        DcClass $kelas,
        DcLearningMaterial $materi
    ) {
        $this->authorizeLmsAdmin();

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

            // Ganti daftar file dengan daftar terbaru dari form.
            $materi->files()->delete();

            $this->saveFiles($materi, $data['files'] ?? []);
        });

        return redirect()
            ->route('lms.admin.materi.index', $kelas->id)
            ->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Ubah status publikasi.
     */
    public function toggle(
        DcClass $kelas,
        DcLearningMaterial $materi
    ) {
        $this->authorizeLmsAdmin();

        abort_unless($materi->class_id == $kelas->id, 404);

        $materi->update([
            'is_published' => !$materi->is_published,
        ]);

        return back()->with('success', 'Status materi berhasil diubah.');
    }

    /**
     * Hapus materi dan seluruh link file.
     */
    public function destroy(
        DcClass $kelas,
        DcLearningMaterial $materi
    ) {
        $this->authorizeLmsAdmin();

        abort_unless($materi->class_id == $kelas->id, 404);

        $materi->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    /**
     * Validasi input materi.
     */

    private function validateMaterial(Request $request): array
    {
        $files = collect($request->input('files', []))
            ->filter(function ($file) {
                return filled($file['title'] ?? null)
                    || filled($file['drive_url'] ?? null);
            })
            ->values()
            ->all();

        $request->merge([
            'files' => $files,
        ]);

        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:200',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'video_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_published' => [
                'nullable',
                'boolean',
            ],

            'files' => [
                'nullable',
                'array',
            ],

            'files.*.title' => [
                'required',
                'string',
                'max:200',
            ],

            'files.*.drive_url' => [
                'required',
                'url',
                'max:2048',
                'regex:~^https://drive\.google\.com/~i',
            ],

            'files.*.file_type' => [
                'nullable',
                'string',
                'max:30',
            ],

            'files.*.sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ], [
            'files.*.title.required' =>
            'Nama dokumen wajib diisi.',

            'files.*.drive_url.required' =>
            'Link Google Drive wajib diisi.',

            'files.*.drive_url.url' =>
            'Format link Google Drive tidak valid.',

            'files.*.drive_url.regex' =>
            'Link dokumen harus berasal dari Google Drive.',
        ]);
    }

    /**
     * Simpan setiap link Google Drive sebagai satu baris.
     */
    private function saveFiles(
        DcLearningMaterial $material,
        array $files
    ): void {
        foreach ($files as $index => $file) {
            $material->files()->create([
                'title' => $file['title'],
                'drive_url' => $file['drive_url'],
                'file_type' => $file['file_type'] ?? null,
                'sort_order' => $file['sort_order'] ?? $index,
            ]);
        }
    }
}
