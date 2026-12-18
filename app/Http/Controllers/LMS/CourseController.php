<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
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

    /**
     * Daftar Course
     */
    public function index(Request $request)
    {
        $this->authorizeLmsAdmin();

        $query = Course::with(['category', 'teacher']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $courses = $query
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();


        return view('lms.courses.index', [
            'view' => 'lms-admin-courses',
            'courses' => $courses,
            'categories' => CourseCategory::where('is_active', true)
                ->orderBy('name')
                ->get(),
            'teachers' => Teacher::where('is_active', true)
                ->orderBy('name')
                ->get(),
            'totalCourses' => Course::count(),
            'draftCourses' => Course::where('status', 'draft')->count(),
            'publishedCourses' => Course::where('status', 'published')->count(),
            'archivedCourses' => Course::where('status', 'archived')->count(),
        ]);
    }


    public function create()
    {
        $this->authorizeLmsAdmin();

        $categories = CourseCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $teachers = Teacher::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('lms.courses.form', [
            'view' => 'lms-admin-courses',
            'categories' => $categories,
            'teachers' => $teachers,
            'course' => null,
        ]);
    }


    /**
     * Simpan Course Baru
     */
    public function store(Request $request)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('course_categories', 'id')
                    ->where('is_active', 1),
            ],

            'teacher_id' => [
                'nullable',
                Rule::exists('teachers', 'id')
                    ->where('is_active', 1),
            ],

            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'what_you_learn' => ['nullable', 'string'],

            'thumbnail' => [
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
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
            ],

            'level' => [
                'required',
                Rule::in(['beginner', 'intermediate', 'advanced']),
            ],

            'language' => ['required', 'string', 'max:50'],

            'access_duration_months' => [
                'required',
                'integer',
                'min:1',
                'max:120',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],

            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $thumbnailPath = $this->processImage(
            $request->file('thumbnail'),
            'thumbnail'
        );

        $listImagePath = null;

        $detailImagePath = null;

        try {
            if ($request->hasFile('detail_image')) {
                $detailImagePath = $this->processImage(
                    $request->file('detail_image'),
                    'detail'
                );
            }

            $listImagePath = $this->processImage(
                $request->file('list_image'),
                'list'
            );

            Course::create([
                'category_id' => $validated['category_id'],
                'teacher_id' => $validated['teacher_id'] ?? null,
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug($validated['title']),
                'description' => $validated['description'] ?? null,
                'what_you_learn' => $validated['what_you_learn'] ?? null,
                'thumbnail' => $thumbnailPath,
                'list_image' => $listImagePath,
                'detail_image' => $detailImagePath,
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'level' => $validated['level'],
                'language' => $validated['language'],
                'access_duration_months' => $validated['access_duration_months'],
                'status' => $validated['status'],
                'sort_order' => $validated['sort_order'] ?? 0,

            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($thumbnailPath);

            if ($detailImagePath) {
                Storage::disk('public')->delete($detailImagePath);
            }

            if ($listImagePath) {
                Storage::disk('public')->delete($listImagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('lms.admin.courses.index')
            ->with('success', 'Course berhasil ditambahkan.');
    }

    /**
     * Perbarui Course
     */

    public function update(Request $request, Course $course)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('course_categories', 'id')->where('is_active', 1),
            ],
            'teacher_id' => [
                'nullable',
                Rule::exists('teachers', 'id')->where('is_active', 1),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'what_you_learn' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'list_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'detail_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'level' => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'language' => ['required', 'string', 'max:50'],
            'access_duration_months' => ['required', 'integer', 'min:1', 'max:120'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $oldThumbnail = $course->thumbnail;
        $oldListImage = $course->list_image;
        $oldDetailImage = $course->detail_image;

        $newThumbnail = null;
        $newDetailImage = null;
        $newListImage = null;

        try {
            if ($request->hasFile('thumbnail')) {
                $newThumbnail = $this->processImage(
                    $request->file('thumbnail'),
                    'thumbnail'
                );
            }

            if ($request->hasFile('list_image')) {
                $newListImage = $this->processImage(
                    $request->file('list_image'),
                    'list'
                );
            }

            if ($request->hasFile('detail_image')) {
                $newDetailImage = $this->processImage(
                    $request->file('detail_image'),
                    'detail'
                );
            }

            $course->update([
                'category_id' => $validated['category_id'],
                'teacher_id' => $validated['teacher_id'] ?? null,
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug($validated['title'], $course->id),
                'description' => $validated['description'] ?? null,
                'what_you_learn' => $validated['what_you_learn'] ?? null,
                'thumbnail' => $newThumbnail ?? $oldThumbnail,
                'list_image' => $newListImage ?? $oldListImage,
                'detail_image' => $newDetailImage ?? $oldDetailImage,
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'level' => $validated['level'],
                'language' => $validated['language'],
                'access_duration_months' => $validated['access_duration_months'],
                'status' => $validated['status'],
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);
        } catch (\Throwable $e) {
            if ($newThumbnail) {
                Storage::disk('public')->delete($newThumbnail);
            }

            if ($newListImage) {
                Storage::disk('public')->delete($newListImage);
            }

            if ($newDetailImage) {
                Storage::disk('public')->delete($newDetailImage);
            }

            throw $e;
        }

        if ($newThumbnail && $oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        if ($newListImage && $oldListImage) {
            Storage::disk('public')->delete($oldListImage);
        }

        if ($newDetailImage && $oldDetailImage) {
            Storage::disk('public')->delete($oldDetailImage);
        }

        return redirect()
            ->route('lms.admin.courses.index')
            ->with('success', 'Course berhasil diperbarui.');
    }

    /**
     * Hapus Course
     */
    public function destroy(Course $course)
    {
        $this->authorizeLmsAdmin();

        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        if ($course->list_image) {
            Storage::disk('public')->delete($course->list_image);
        }

        if ($course->detail_image) {
            Storage::disk('public')->delete($course->detail_image);
        }

        $course->delete();

        return back()->with('success', 'Course berhasil dihapus.');
    }

    /**
     * Konversi dan simpan gambar WebP.
     */
    private function processImage($source, string $type): string
    {


        if ($type === 'thumbnail') {
            $width = 480;
            $height = 320;
        } elseif ($type === 'list') {
            $width = 370;
            $height = 240;
        } else {
            $width = 1200;
            $height = 600;
        }

        $imageData = file_get_contents($source->getRealPath());
        $original = imagecreatefromstring($imageData);

        if (!$original) {
            throw new \RuntimeException('Gagal membaca gambar.');
        }

        $sourceWidth = imagesx($original);
        $sourceHeight = imagesy($original);

        $targetRatio = $width / $height;
        $sourceRatio = $sourceWidth / $sourceHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) ($sourceHeight * $targetRatio);
            $cropX = (int) (($sourceWidth - $cropWidth) / 2);
            $cropY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) ($sourceWidth / $targetRatio);
            $cropX = 0;
            $cropY = (int) (($sourceHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($width, $height);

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
            $width,
            $height,
            $cropWidth,
            $cropHeight
        );

        ob_start();
        $success = imagewebp($canvas, null, 85);
        $webpData = ob_get_clean();

        imagedestroy($original);
        imagedestroy($canvas);

        if (!$success || !$webpData) {
            throw new \RuntimeException('Gagal mengkonversi gambar ke WebP.');
        }

        $filename = 'lms/courses/' . Str::uuid() . '.webp';

        Storage::disk('public')->put($filename, $webpData);

        return $filename;
    }

    /**
     * Generate slug unik.
     */
    private function generateUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Course::where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
