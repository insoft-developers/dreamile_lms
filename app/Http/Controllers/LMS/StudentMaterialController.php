<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcLearningMaterial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentMaterialController extends Controller
{
    private function student()
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);
        abort_unless($student->account_type === 'student', 403);
        abort_unless($student->customer_id, 403);

        return $student;
    }

    private function activeClassIds($student)
    {
        return DB::table('dc_class_students')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_class_students.class_id')
            ->where('dc_class_students.customer_id', $student->customer_id)
            ->where('dc_class_students.status', 'active')
            ->where('dc_classes.is_active', 1)
            ->pluck('dc_class_students.class_id');
    }

    public function index()
    {
        $student = $this->student();
        $classIds = $this->activeClassIds($student);

        $materials = DcLearningMaterial::with([
            'files' => fn($query) => $query->orderBy('sort_order')
        ])
            ->whereIn('class_id', $classIds)
            ->where('is_published', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(12);

        $classNames = DB::table('dc_classes')
            ->whereIn('id', $classIds)
            ->pluck('name', 'id');

        return view('lms.frontend.materi.index', compact(
            'student',
            'materials',
            'classNames'
        ));
    }

    public function show($id)
    {
        $student = $this->student();
        $classIds = $this->activeClassIds($student);

        $materi = DcLearningMaterial::with([
            'files' => fn($query) => $query->orderBy('sort_order')
        ])
            ->whereIn('class_id', $classIds)
            ->where('is_published', 1)
            ->findOrFail($id);

        $this->recordMaterialView($materi, $student);

        // Ambil daftar dokumen yang sudah pernah dibuka mahasiswa
        $openedFileIds = DB::table('dc_learning_material_file_views')
            ->where('customer_id', $student->customer_id)
            ->whereIn('file_id', $materi->files->pluck('id'))
            ->pluck('file_id')
            ->toArray();

        $kelas = DB::table('dc_classes')
            ->where('id', $materi->class_id)
            ->first();

        $youtubeEmbedUrl = null;
        $bunnyEmbedUrl = null;

        if ($materi->video_provider === 'youtube' && $materi->video_url) {
            $youtubeId = $this->extractYoutubeId($materi->video_url);

            if ($youtubeId) {
                $youtubeEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $youtubeId;
            }
        }

        if (
            $materi->video_provider === 'bunny' &&
            $materi->video_id &&
            $materi->video_status === 'ready'
        ) {
            $libraryId = config('services.bunny.stream_library_id');
            $tokenKey = config('services.bunny.stream_token_key');

            abort_unless($libraryId && $tokenKey, 500);

            $expires = time() + 3600;

            $token = hash(
                'sha256',
                $tokenKey . $materi->video_id . $expires
            );

            $bunnyEmbedUrl = "https://player.mediadelivery.net/embed/{$libraryId}/{$materi->video_id}?token={$token}&expires={$expires}";
        }

        return view('lms.frontend.materi.show', compact(
            'student',
            'materi',
            'kelas',
            'youtubeEmbedUrl',
            'bunnyEmbedUrl',
            'openedFileIds',
        ));
    }

    private function extractYoutubeId(string $url): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);
        $path = parse_url($url, PHP_URL_PATH);

        if (!$host) {
            return null;
        }

        $host = strtolower($host);

        if ($host === 'youtu.be') {
            $id = trim($path ?? '', '/');
        } elseif (str_contains($host, 'youtube.com')) {
            parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $query);

            if (!empty($query['v'])) {
                $id = $query['v'];
            } elseif (preg_match('~/(?:embed|shorts)/([^/?]+)~', $path ?? '', $match)) {
                $id = $match[1];
            } else {
                return null;
            }
        } else {
            return null;
        }

        return preg_match('/^[a-zA-Z0-9_-]{11}$/', $id)
            ? $id
            : null;
    }


    private function recordMaterialView($materi, $student): void
    {
        $customerId = $student->customer_id;
        $materialId = $materi->id;

        $sessionKey = "lms_material_viewed_{$customerId}_{$materialId}";

        // Jika materi sudah dibuka dalam sesi login ini,
        // jangan tambahkan jumlah akses lagi.
        if (session()->has($sessionKey)) {
            return;
        }

        DB::transaction(function () use ($customerId, $materialId) {

            $view = DB::table('dc_learning_material_views')
                ->where('material_id', $materialId)
                ->where('customer_id', $customerId)
                ->lockForUpdate()
                ->first();

            $now = now();

            if ($view) {
                DB::table('dc_learning_material_views')
                    ->where('id', $view->id)
                    ->update([
                        'view_count' => DB::raw('view_count + 1'),
                        'last_viewed_at' => $now,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('dc_learning_material_views')->insert([
                    'material_id' => $materialId,
                    'customer_id' => $customerId,
                    'view_count' => 1,
                    'first_viewed_at' => $now,
                    'last_viewed_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        // Tandai sudah dihitung pada sesi ini.
        session()->put($sessionKey, true);
    }

    public function openFile($id, $fileId)
    {
        $student = $this->student();

        $classIds = $this->activeClassIds($student);

        // Pastikan materi termasuk kelas aktif mahasiswa.
        $materi = DcLearningMaterial::whereIn('class_id', $classIds)
            ->where('is_published', 1)
            ->findOrFail($id);

        // Pastikan dokumen benar-benar milik materi tersebut.
        $file = \App\Models\DcLearningMaterialFile::where('material_id', $materi->id)
            ->findOrFail($fileId);

        abort_unless(
            filter_var($file->drive_url, FILTER_VALIDATE_URL) &&
                in_array(parse_url($file->drive_url, PHP_URL_SCHEME), ['http', 'https'], true),
            404
        );

        $customerId = $student->customer_id;

        $sessionKey = "lms_document_viewed_{$customerId}_{$file->id}";

        // Jangan hitung ulang dalam sesi login yang sama.
        if (!session()->has($sessionKey)) {

            DB::transaction(function () use ($customerId, $file) {

                $view = DB::table('dc_learning_material_file_views')
                    ->where('file_id', $file->id)
                    ->where('customer_id', $customerId)
                    ->lockForUpdate()
                    ->first();

                $now = now();

                if ($view) {
                    DB::table('dc_learning_material_file_views')
                        ->where('id', $view->id)
                        ->update([
                            'view_count' => DB::raw('view_count + 1'),
                            'last_viewed_at' => $now,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('dc_learning_material_file_views')->insert([
                        'file_id' => $file->id,
                        'customer_id' => $customerId,
                        'view_count' => 1,
                        'first_viewed_at' => $now,
                        'last_viewed_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            });

            session()->put($sessionKey, true);
        }

        return redirect()->away($file->drive_url);
    }
}
