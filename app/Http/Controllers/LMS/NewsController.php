<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsController extends Controller
{
    private function authorizeLmsAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->check() &&
                (int) Auth::guard('web')->user()->is_lms_admin === 1,
            403,
            'Anda tidak memiliki akses Admin LMS.'
        );
    }

    public function index(Request $request)
    {
        $this->authorizeLmsAdmin();

        $query = News::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $news = $query
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('lms.news.index', [
            'view' => 'lms-admin-news',
            'news' => $news,
            'categories' => News::select('category')
                ->whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
            'totalNews' => News::count(),
            'draftNews' => News::where('status', 'draft')->count(),
            'publishedNews' => News::where('status', 'published')->count(),
        ]);
    }

    public function create()
    {
        $this->authorizeLmsAdmin();

        return redirect()->route('lms.admin.news.index');
    }

    /**
     * Simpan berita baru.
     */
    public function store(Request $request)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],

            'thumbnail_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'list_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'detail_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'author_name' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $uploaded = [];

        try {
            $uploaded['thumbnail_image'] = $this->processImage(
                $request->file('thumbnail_image'),
                270,
                418,
                'thumbnail'
            );

            $uploaded['list_image'] = $this->processImage(
                $request->file('list_image'),
                300,
                300,
                'list'
            );

            $uploaded['detail_image'] = $this->processImage(
                $request->file('detail_image'),
                1170,
                600,
                'detail'
            );

            News::create([
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug($validated['title']),
                'category' => $validated['category'],
                'excerpt' => $validated['excerpt'] ?? null,
                'content' => $validated['content'],

                // Kolom lama dipertahankan untuk kompatibilitas.
                'image' => $uploaded['list_image'],
                'thumbnail_image' => $uploaded['thumbnail_image'],
                'list_image' => $uploaded['list_image'],
                'detail_image' => $uploaded['detail_image'],

                'author_name' => $validated['author_name'] ?? null,
                'status' => $validated['status'],
                'published_at' => $validated['status'] === 'published'
                    ? ($validated['published_at'] ?? now())
                    : ($validated['published_at'] ?? null),
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);
        } catch (\Throwable $e) {
            foreach ($uploaded as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('lms.admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Perbarui berita.
     */
    public function update(Request $request, News $news)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],

            'thumbnail_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'list_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'detail_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'author_name' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $oldPaths = [
            'thumbnail_image' => $news->thumbnail_image,
            'list_image' => $news->list_image,
            'detail_image' => $news->detail_image,
        ];

        // Untuk berita lama yang belum memiliki gambar terpisah.
        if (!$oldPaths['thumbnail_image']) {
            $oldPaths['thumbnail_image'] = $news->image;
        }

        if (!$oldPaths['list_image']) {
            $oldPaths['list_image'] = $news->image;
        }

        if (!$oldPaths['detail_image']) {
            $oldPaths['detail_image'] = $news->image;
        }

        $newPaths = [];

        try {
            $imageTypes = [
                'thumbnail_image' => [270, 418, 'thumbnail'],
                'list_image' => [300, 300, 'list'],
                'detail_image' => [1170, 600, 'detail'],
            ];

            foreach ($imageTypes as $field => [$width, $height, $type]) {
                if ($request->hasFile($field)) {
                    $newPaths[$field] = $this->processImage(
                        $request->file($field),
                        $width,
                        $height,
                        $type
                    );
                }
            }

            $thumbnail = $newPaths['thumbnail_image']
                ?? $news->thumbnail_image;

            $list = $newPaths['list_image']
                ?? $news->list_image
                ?? $news->image;

            $detail = $newPaths['detail_image']
                ?? $news->detail_image;

            $news->update([
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug(
                    $validated['title'],
                    $news->id
                ),
                'category' => $validated['category'],
                'excerpt' => $validated['excerpt'] ?? null,
                'content' => $validated['content'],

                'image' => $list,
                'thumbnail_image' => $thumbnail,
                'list_image' => $list,
                'detail_image' => $detail,

                'author_name' => $validated['author_name'] ?? null,
                'status' => $validated['status'],
                'published_at' => $validated['status'] === 'published'
                    ? ($validated['published_at'] ?? $news->published_at ?? now())
                    : ($validated['published_at'] ?? null),
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);
        } catch (\Throwable $e) {
            foreach ($newPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        // Hapus file lama hanya jika file baru berhasil disimpan.
        // Kumpulkan semua gambar yang masih digunakan berita.
        $oldLegacyImage = $news->image;
        $currentPaths = array_unique(array_filter([
            $news->image,
            $news->thumbnail_image,
            $news->list_image,
            $news->detail_image,
        ]));

        // Hapus gambar lama hanya jika sudah tidak dipakai.
        $oldPathsToCheck = array_unique(array_filter(array_merge(
            array_values($oldPaths),
            [$oldLegacyImage ?? null]
        )));

        foreach ($oldPathsToCheck as $oldPath) {
            if (!in_array($oldPath, $currentPaths, true)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        return redirect()
            ->route('lms.admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Hapus berita dan seluruh gambar terkait.
     */
    public function destroy(News $news)
    {
        $this->authorizeLmsAdmin();

        $paths = array_unique(array_filter([
            $news->image,
            $news->thumbnail_image,
            $news->list_image,
            $news->detail_image,
        ]));

        foreach ($paths as $path) {
            Storage::disk('public')->delete($path);
        }

        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Crop, resize, dan konversi gambar ke WebP.
     */
    private function processImage(
        $source,
        int $targetWidth,
        int $targetHeight,
        string $type
    ): string {
        $imageData = file_get_contents($source->getRealPath());
        $original = imagecreatefromstring($imageData);

        if (!$original) {
            throw new \RuntimeException('Gagal membaca gambar.');
        }

        $sourceWidth = imagesx($original);
        $sourceHeight = imagesy($original);

        $targetRatio = $targetWidth / $targetHeight;
        $sourceRatio = $sourceWidth / $sourceHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) round($sourceHeight * $targetRatio);
            $cropX = (int) (($sourceWidth - $cropWidth) / 2);
            $cropY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($sourceWidth / $targetRatio);
            $cropX = 0;
            $cropY = (int) (($sourceHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);

        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);

        imagecopyresampled(
            $canvas,
            $original,
            0,
            0,
            $cropX,
            $cropY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight
        );

        ob_start();
        $success = imagewebp($canvas, null, 85);
        $webpData = ob_get_clean();

        imagedestroy($original);
        imagedestroy($canvas);

        if (!$success || !$webpData) {
            throw new \RuntimeException(
                'Gagal mengkonversi gambar ke WebP.'
            );
        }

        $filename = 'lms/news/' . $type . '/' . Str::uuid() . '.webp';

        Storage::disk('public')->put($filename, $webpData);

        return $filename;
    }

    private function generateUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            News::where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * Upload gambar dari TinyMCE.
     */
    public function uploadImage(Request $request)
    {
        $this->authorizeLmsAdmin();

        $request->validate([
            'file' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $path = $request->file('file')->store(
            'lms/news/content',
            'public'
        );

        return response()->json([
            'location' => asset('storage/' . $path),
        ]);
    }
}
