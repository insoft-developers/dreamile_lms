<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherProfileController extends Controller
{
    /**
     * Menampilkan profil dosen.
     */
    public function index()
    {
        $view = 'profil-saya-dosen';
        $teacher = Auth::guard('teacher')->user();

        return view(
            'lms.dosen.profile.profile',
            compact('teacher','view')
        );
    }

    /**
     * Memperbarui profil dosen.
     */
    public function update(Request $request)
    {
        
    
        $teacher = Auth::guard('teacher')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:30',
            'nip' => 'nullable|string|max:100',
            'specialization' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'photo_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        unset($validated['photo_profile']);

        $teacher->fill($validated);

        if ($request->hasFile('photo_profile')) {
            $oldPhoto = $teacher->photo_profile;

            $path = $request->file('photo_profile')
                ->store('teachers/profiles', 'public');

            $teacher->photo_profile = $path;

            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $teacher->save();

        return back()->with(
            'success',
            'Profil dosen berhasil diperbarui.'
        );
    }
}
