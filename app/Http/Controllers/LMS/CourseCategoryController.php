<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class CourseCategoryController extends Controller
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

        $query = CourseCategory::withCount('courses');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $categories = $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('lms.course-categories.index', [
            'view' => 'lms-admin-course-categories',
            'categories' => $categories,
            'totalCategories' => CourseCategory::count(),
            'activeCategories' => CourseCategory::where('is_active', true)->count(),
            'inactiveCategories' => CourseCategory::where('is_active', false)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:course_categories,name'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_model' => ['required', 'integer', Rule::in([0, 1])],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $this->processImage(
            $request->file('image'),
            (int) $validated['image_model']
        );

        CourseCategory::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'image' => $imagePath,
            'image_model' => $validated['image_model'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('lms.admin.course-categories.index')
            ->with('success', 'Kategori Course berhasil ditambahkan.');
    }

    public function update(Request $request, CourseCategory $courseCategory)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('course_categories', 'name')->ignore($courseCategory->id),
            ],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_model' => ['required', 'integer', Rule::in([0, 1])],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $courseCategory->image;
        $newImageUploaded = $request->hasFile('image');
        $modelChanged = (int) $courseCategory->image_model !== (int) $validated['image_model'];

        if ($newImageUploaded) {
            $imagePath = $this->processImage(
                $request->file('image'),
                (int) $validated['image_model']
            );
        } elseif ($modelChanged && $courseCategory->image) {
            $imagePath = $this->processImage(
                Storage::disk('public')->get($courseCategory->image),
                (int) $validated['image_model']
            );
        }

        if ($imagePath !== $courseCategory->image && $courseCategory->image) {
            Storage::disk('public')->delete($courseCategory->image);
        }

        $courseCategory->update([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug(
                $validated['name'],
                $courseCategory->id
            ),
            'image' => $imagePath,
            'image_model' => $validated['image_model'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('lms.admin.course-categories.index')
            ->with('success', 'Kategori Course berhasil diperbarui.');
    }

    public function toggle(CourseCategory $courseCategory)
    {
        $this->authorizeLmsAdmin();

        $courseCategory->update([
            'is_active' => !$courseCategory->is_active,
        ]);

        return back()->with('success', 'Status kategori berhasil diperbarui.');
    }

    public function destroy(CourseCategory $courseCategory)
    {
        $this->authorizeLmsAdmin();

        if ($courseCategory->courses()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh Course.'
            );
        }

        if ($courseCategory->image) {
            Storage::disk('public')->delete($courseCategory->image);
        }

        $courseCategory->delete();

        return back()->with('success', 'Kategori Course berhasil dihapus.');
    }

    private function processImage($source, int $imageModel): string
    {
        $width = 270;
        $height = $imageModel === 0 ? 360 : 219;

        $original = imagecreatefromstring(
            file_get_contents($source->getRealPath())
        );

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
        imagewebp($canvas, null, 85);
        $webpData = ob_get_clean();

        imagedestroy($original);
        imagedestroy($canvas);

        if (!$webpData) {
            throw new \RuntimeException('Gagal mengkonversi gambar ke WebP.');
        }

        $filename = 'lms/course-categories/' . \Illuminate\Support\Str::uuid() . '.webp';

        \Illuminate\Support\Facades\Storage::disk('public')->put(
            $filename,
            $webpData
        );

        return $filename;
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            CourseCategory::where('slug', $slug)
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
