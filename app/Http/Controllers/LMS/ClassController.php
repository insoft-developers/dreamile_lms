<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClassController extends Controller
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

        $query = DcClass::with('teacher');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $classes = $query->latest()->paginate(15)->withQueryString();

        $totalClasses = DcClass::count();
        $activeClasses = DcClass::where('is_active', true)->count();
        $inactiveClasses = DcClass::where('is_active', false)->count();

        return view('lms.kelas.index', [
            'view' => 'lms-admin-kelas',
            'classes' => $classes,
            'teachers' => Teacher::where('is_active', true)
                ->orderBy('name')
                ->get(),
            'totalClasses' => $totalClasses,
            'activeClasses' => $activeClasses,
            'inactiveClasses' => $inactiveClasses,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'code' => ['required', 'string', 'max:30', 'unique:dc_classes,code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'semester' => ['nullable', 'string', 'max:30'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'quota' => ['required', 'integer', 'min:1'],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $validated['image'] = $this->saveClassImage($request->file('image'));
        $validated['is_active'] = true;

        try {
            DcClass::create($validated);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($validated['image']);
            throw $e;
        }

        return redirect()
            ->route('lms.admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('dc_classes', 'code')->ignore($kelas->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'semester' => ['nullable', 'string', 'max:30'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'quota' => ['required', 'integer', 'min:1'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $oldImage = $kelas->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $this->saveClassImage($request->file('image'));
            $validated['image'] = $newImage;
        }

        try {
            $kelas->update($validated);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        // Hapus gambar lama setelah update database berhasil
        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('lms.admin.kelas.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function toggle(DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

        $kelas->update([
            'is_active' => !$kelas->is_active,
        ]);

        return back()->with('success', 'Status kelas berhasil diperbarui.');
    }

    public function destroy(DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

        $image = $kelas->image;

        $kelas->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('lms.admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

    private function saveClassImage($file): string
    {
        $source = match ($file->getMimeType()) {
            'image/jpeg' => imagecreatefromjpeg($file->getPathname()),
            'image/png' => imagecreatefrompng($file->getPathname()),
            'image/webp' => imagecreatefromwebp($file->getPathname()),
            default => throw new \InvalidArgumentException('Format gambar tidak didukung.'),
        };

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);

        $targetWidth = 370;
        $targetHeight = 240;

        $sourceRatio = $sourceWidth / $sourceHeight;
        $targetRatio = $targetWidth / $targetHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) ($sourceHeight * $targetRatio);
            $sourceX = (int) (($sourceWidth - $cropWidth) / 2);
            $sourceY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) ($sourceWidth / $targetRatio);
            $sourceX = 0;
            $sourceY = (int) (($sourceHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $sourceX,
            $sourceY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight
        );

        ob_start();
        imagewebp($canvas, null, 85);
        $imageData = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        $filename = 'class_' . Str::uuid() . '.webp';
        $path = 'lms/classes/' . $filename;

        Storage::disk('public')->put($path, $imageData);

        return $path;
    }
}
