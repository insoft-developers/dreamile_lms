<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcLearningMaterial;
use App\Services\BunnyStreamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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
                'students' => fn($query) => $query->where('status', 'active')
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
        $thumbnailPath = isset($data['thumbnail'])
            ? $data['thumbnail']->store('lms/material-thumbnails', 'public')
            : null;

        try {
        DB::transaction(function () use ($data, $kelas, $thumbnailPath) {
            $provider = $data['video_provider'] ?? null;

            $material = DcLearningMaterial::create([
                'class_id' => $kelas->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'thumbnail_path' => $thumbnailPath,

                'video_provider' => $provider,
                'video_url' => $provider === 'youtube'
                    ? ($data['video_url'] ?? null)
                    : null,

                'video_id' => null,
                'video_status' => $provider === 'youtube' ? 'ready' : null,

                'sort_order' => $data['sort_order'] ?? 0,
                'is_published' => $data['is_published'] ?? false,
            ]);

            $this->saveFiles($material, $data['files'] ?? []);
        });
        } catch (\Throwable $e) {
            if ($thumbnailPath) Storage::disk('public')->delete($thumbnailPath);
            throw $e;
        }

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
        $newThumbnailPath = isset($data['thumbnail'])
            ? $data['thumbnail']->store('lms/material-thumbnails', 'public')
            : null;
        $oldThumbnailPath = $materi->thumbnail_path;

        // Jika provider tidak dikirim oleh form lama, pertahankan provider lama.
        $provider = $data['video_provider']
            ?? $materi->video_provider
            ?? (filled($data['video_url'] ?? null) ? 'youtube' : null);

        // Jangan memutus hubungan video Bunny yang sudah terdaftar.
        if (
            $materi->video_provider === 'bunny' &&
            filled($materi->video_id) &&
            $provider === 'youtube'
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'video_provider' => 'Video Bunny sudah terhubung. Penggantian sumber video belum tersedia.',
            ]);
        }

        try {
        DB::transaction(function () use ($data, $materi, $provider, $newThumbnailPath) {
            $videoData = [
                'video_provider' => $provider,
            ];

            if ($provider === 'youtube') {
                $videoData['video_url'] = $data['video_url'] ?? null;
                $videoData['video_id'] = null;
                $videoData['video_status'] = 'ready';
            } elseif ($provider === 'bunny') {
                // Pertahankan ID dan status Bunny yang sudah ada.
                $videoData['video_url'] = null;
            } else {
                $videoData['video_url'] = null;
                $videoData['video_id'] = null;
                $videoData['video_status'] = null;
            }

            $materi->update(array_merge([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'sort_order' => $data['sort_order'] ?? 0,
                'is_published' => $data['is_published'] ?? false,
                ...($newThumbnailPath ? ['thumbnail_path' => $newThumbnailPath] : []),
            ], $videoData));

            // Mekanisme dokumen Google Drive tetap seperti sebelumnya.
            $materi->files()->delete();

            $this->saveFiles($materi, $data['files'] ?? []);
        });
        } catch (\Throwable $e) {
            if ($newThumbnailPath) Storage::disk('public')->delete($newThumbnailPath);
            throw $e;
        }

        if ($newThumbnailPath && $oldThumbnailPath) {
            Storage::disk('public')->delete($oldThumbnailPath);
        }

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

        $thumbnailPath = $materi->thumbnail_path;
        $materi->delete();
        if ($thumbnailPath) Storage::disk('public')->delete($thumbnailPath);

        return back()->with('success', 'Materi berhasil dihapus.');
    }


    private function validateMaterial(Request $request): array
    {
        // Pertahankan mekanisme dokumen Google Drive yang sudah ada.
        $files = collect($request->input('files', []))
            ->filter(
                fn($file) =>
                filled($file['title'] ?? null) ||
                    filled($file['drive_url'] ?? null)
            )
            ->values()
            ->all();

        $request->merge(['files' => $files]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],

            'video_provider' => ['nullable', 'in:youtube,bunny'],
            'video_url' => [
                'nullable',
                'url',
                'max:2048',
                'required_if:video_provider,youtube',
            ],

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

        // Kompatibilitas dengan form lama yang hanya mengirim video_url.
        $provider = $data['video_provider']
            ?? (filled($data['video_url'] ?? null) ? 'youtube' : null);

        // Pastikan URL YouTube benar-benar berasal dari domain YouTube.
        if ($provider === 'youtube' && filled($data['video_url'] ?? null)) {
            $host = strtolower(
                parse_url($data['video_url'], PHP_URL_HOST) ?? ''
            );

            $allowedHosts = [
                'youtube.com',
                'www.youtube.com',
                'm.youtube.com',
                'youtu.be',
                'www.youtube-nocookie.com',
            ];

            if (!in_array($host, $allowedHosts, true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'video_url' => 'Masukkan URL video YouTube yang valid.',
                ]);
            }
        }

        $data['video_provider'] = $provider;

        return $data;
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



    /**
     * Membuat video Bunny dan mengembalikan kredensial TUS.
     */
    public function createBunnyUpload(
        DcClass $kelas,
        DcLearningMaterial $materi,
        BunnyStreamService $bunny
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless($materi->class_id == $kelas->id, 404);

        // Jangan membuat video Bunny baru jika materi sudah memiliki video.
        if ($materi->video_provider === 'bunny' && $materi->video_id) {
            return response()->json([
                'message' => 'Materi sudah memiliki video Bunny. Gunakan proses upload ulang jika diperlukan.',
            ], 422);
        }

        try {
            $upload = $bunny->createUpload($materi->title);

            $materi->update([
                'video_provider' => 'bunny',
                'video_id' => $upload['video_id'],
                'video_url' => null,
                'video_status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'video_id' => $upload['video_id'],
                'library_id' => $upload['library_id'],
                'expiration_time' => $upload['expiration_time'],
                'signature' => $upload['signature'],
                'embed_url' => $upload['embed_url'],
            ]);
        } catch (\Throwable $e) {
            Log::error('Bunny create upload error', [
                'material_id' => $materi->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal menyiapkan upload video Bunny.',
            ], 500);
        }
    }

    /**
     * Dipanggil browser setelah upload TUS berhasil.
     */
    public function completeBunnyUpload(
        DcClass $kelas,
        DcLearningMaterial $materi
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless($materi->class_id == $kelas->id, 404);

        abort_unless(
            $materi->video_provider === 'bunny' && $materi->video_id,
            422
        );

        $materi->update([
            'video_status' => 'processing',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Upload diterima. Video sedang diproses Bunny.',
        ]);
    }

    /**
     * Memeriksa status encoding video.
     */
    public function checkBunnyStatus(
        DcClass $kelas,
        DcLearningMaterial $materi,
        BunnyStreamService $bunny
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless($materi->class_id == $kelas->id, 404);

        abort_unless(
            $materi->video_provider === 'bunny' && $materi->video_id,
            422
        );

        try {
            $video = $bunny->getVideo($materi->video_id);

            $bunnyStatus = (int) ($video['status'] ?? -1);

            // Status 3 = seluruh resolusi selesai.
            // Status 4 = resolusi pertama selesai dan sudah dapat diputar.
            if (in_array($bunnyStatus, [3, 4], true)) {
                $status = 'ready';
            } elseif ($bunnyStatus === 5) {
                $status = 'failed';
            } elseif ($bunnyStatus === 0) {
                $status = 'pending';
            } else {
                $status = 'processing';
            }

            $materi->update([
                'video_status' => $status,
            ]);

            return response()->json([
                'success' => true,
                'status' => $status,
                'bunny_status' => $bunnyStatus,
                'progress' => $video['encodeProgress'] ?? 0,
            ]);
        } catch (\Throwable $e) {
            Log::error('Bunny status check error', [
                'material_id' => $materi->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memeriksa status video Bunny.',
            ], 500);
        }
    }
}
