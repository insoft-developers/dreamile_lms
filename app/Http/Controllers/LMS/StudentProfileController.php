<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentProfileController extends Controller
{
    public function index()
    {
        $student = auth('student')->user();

        $student->load('customer');

        abort_if(!$student->customer, 404, 'Data mahasiswa tidak ditemukan.');

        return view('lms.frontend.profile', compact('student'));
    }

    public function update(Request $request)
    {
        $student = auth('student')->user();

        $student->load('customer');

        abort_if(!$student->customer, 404, 'Data mahasiswa tidak ditemukan.');

        $validated = $request->validate([
            'phone_number' => ['nullable', 'string', 'max:30'],
            'full_address' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $customer = $student->customer;

        if ($request->hasFile('photo')) {
            $oldPhoto = $customer->photo;

            $validated['photo'] = $request->file('photo')
                ->store('students/profiles', 'public');

            // Hapus foto lama hanya jika berasal dari folder profil mahasiswa.
            if (
                $oldPhoto &&
                str_starts_with($oldPhoto, 'students/profiles/') &&
                Storage::disk('public')->exists($oldPhoto)
            ) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $customer->update([
            'phone_number' => $validated['phone_number'] ?? null,
            'full_address' => $validated['full_address'] ?? null,
            ...(
                isset($validated['photo'])
                    ? ['photo' => $validated['photo']]
                    : []
            ),
        ]);

        return redirect()
            ->route('lms.mahasiswa.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
