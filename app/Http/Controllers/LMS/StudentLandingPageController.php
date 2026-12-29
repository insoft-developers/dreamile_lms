<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DcStudentPublicProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\DcStudentProfileEducation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentLandingPageController extends Controller
{
    public function index()
    {
        $student = auth()->guard('student')->user();

        $profile = $student->publicProfile;

        return view(
            'lms.frontend.mahasiswa.landing-page.index',
            compact('profile')
        );
    }

    public function publicProfile($slug)
    {
        // Cari profil berdasarkan slug dan pastikan sudah dipublikasikan
        $publicProfile = \App\Models\DcStudentPublicProfile::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Ambil data akun mahasiswa
        $student = \App\Models\StudentAccount::findOrFail(
            $publicProfile->student_account_id
        );

        // Ambil data riwayat yang ditampilkan secara publik
        $educations = $student->profileEducations()
            ->where('is_visible', true)
            ->get();

        $experiences = $student->profileExperiences()
            ->where('is_visible', true)
            ->get();

        $skills = $student->profileSkills()
            ->where('is_visible', true)
            ->get();

        $certificates = $student->profileCertificates()
            ->where('is_visible', true)
            ->get();

        $achievements = $student->profileAchievements()
            ->where('is_visible', true)
            ->get();

        // Siapkan data untuk halaman publik
        $profile = [
            'slug' => $publicProfile->slug,
            'name' => $publicProfile->full_name,
            'title' => $publicProfile->headline,
            'location' => $publicProfile->city,
            'email' => $publicProfile->email,
            'phone' => $publicProfile->phone,
            'website' => $publicProfile->website,
            'bio' => $publicProfile->bio,



            'photo' => $student->customer?->photo
                ? asset('storage/' . $student->customer->photo)
                : null,

            'banner' => $publicProfile->banner_path
                ? asset('storage/' . $publicProfile->banner_path)
                : null,

            'educations' => $educations,
            'experiences' => $experiences,
            'skills' => $skills,
            'certificates' => $certificates,
            'achievements' => $achievements,
        ];

        return view(
            'lms.frontend.mahasiswa.landing-page.public',
            compact('profile')
        );
    }




    public function biodata()
    {
        $student = auth()->guard('student')->user();

        $profile = $student->publicProfile;

        $customer = DB::table('customers')
            ->where('id', $student->customer_id)
            ->first();

        return view(
            'lms.frontend.mahasiswa.landing-page.biodata',
            compact('profile', 'customer')
        );
    }

    public function updateBiodata(Request $request)
    {
        $student = auth()->guard('student')->user();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'headline' => 'nullable|string|max:255',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'bio' => 'nullable|string',
            'website' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
        ]);

        $profile = $student->publicProfile;

        if (!$profile) {
            $slug = Str::slug($validated['full_name'])
                . '-' . $student->id;
        } else {
            $slug = $profile->slug;
        }

        $student->publicProfile()->updateOrCreate(
            ['student_account_id' => $student->id],
            array_merge($validated, [
                'slug' => $slug,
            ])
        );

        return redirect()
            ->route('lms.mahasiswa.landing-page.biodata')
            ->with('success', 'Biodata berhasil disimpan.');
    }


    public function education()
    {
        $student = Auth::guard('student')->user();

        $educations = $student->profileEducations;

        return view(
            'lms.frontend.mahasiswa.landing-page.education',
            compact('educations')
        );
    }

    public function storeEducation(Request $request)
    {
        $student = Auth::guard('student')->user();

        $validated = $request->validate([
            'education_level' => 'required|string|max:100',
            'institution'     => 'required|string|max:255',
            'major'           => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:100',
            'start_year'      => 'required|integer|min:1950|max:2100',
            'end_year'        => 'nullable|integer|min:1950|max:2100',
            'description'     => 'nullable|string',
            'is_visible'      => 'nullable|boolean',
        ]);

        if (
            !empty($validated['end_year']) &&
            $validated['end_year'] < $validated['start_year']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_year' => 'Tahun selesai tidak boleh lebih kecil dari tahun mulai.'
                ]);
        }

        $validated['is_visible'] = $request->boolean('is_visible');

        $validated['sort_order'] = (
            $student->profileEducations()->max('sort_order') ?? 0
        ) + 1;

        $student->profileEducations()->create($validated);

        return redirect()
            ->route('lms.mahasiswa.landing-page.education')
            ->with('success', 'Riwayat pendidikan berhasil ditambahkan.');
    }


    public function updateEducation(Request $request, $id)
    {
        $student = Auth::guard('student')->user();

        $education = $student->profileEducations()
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'education_level' => 'required|string|max:100',
            'institution'     => 'required|string|max:255',
            'major'           => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:100',
            'start_year'      => 'required|integer|min:1950|max:2100',
            'end_year'        => 'nullable|integer|min:1950|max:2100',
            'description'     => 'nullable|string',
            'is_visible'      => 'nullable|boolean',
        ]);

        if (
            !empty($validated['end_year']) &&
            $validated['end_year'] < $validated['start_year']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_year' => 'Tahun selesai tidak boleh lebih kecil dari tahun mulai.'
                ]);
        }

        $validated['is_visible'] = $request->boolean('is_visible');

        $education->update($validated);

        return redirect()
            ->route('lms.mahasiswa.landing-page.education')
            ->with('success', 'Riwayat pendidikan berhasil diperbarui.');
    }


    public function deleteEducation($id)
    {
        $student = Auth::guard('student')->user();

        $education = $student->profileEducations()
            ->where('id', $id)
            ->firstOrFail();

        $education->delete();

        return redirect()
            ->route('lms.mahasiswa.landing-page.education')
            ->with('success', 'Riwayat pendidikan berhasil dihapus.');
    }


    public function experience()
    {
        $student = Auth::guard('student')->user();

        $experiences = $student->profileExperiences;

        return view(
            'lms.frontend.mahasiswa.landing-page.experience',
            compact('experiences')
        );
    }

    public function storeExperience(Request $request)
    {
        $student = Auth::guard('student')->user();

        $validated = $request->validate([
            'position'       => 'required|string|max:255',
            'company'        => 'required|string|max:255',
            'employment_type' => 'nullable|string|max:100',
            'location'       => 'nullable|string|max:255',
            'start_date'     => 'required|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'is_current'     => 'nullable|boolean',
            'description'    => 'nullable|string',
            'is_visible'     => 'nullable|boolean',
        ]);

        $validated['is_current'] = $request->boolean('is_current');
        $validated['is_visible'] = $request->boolean('is_visible');

        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        $validated['sort_order'] =
            ($student->profileExperiences()->max('sort_order') ?? 0) + 1;

        $student->profileExperiences()->create($validated);

        return redirect()
            ->route('lms.mahasiswa.landing-page.experience')
            ->with('success', 'Pengalaman kerja berhasil ditambahkan.');
    }

    public function updateExperience(Request $request, $id)
    {
        $student = Auth::guard('student')->user();

        $experience = $student->profileExperiences()
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'position'        => 'required|string|max:255',
            'company'         => 'required|string|max:255',
            'employment_type' => 'nullable|string|max:100',
            'location'        => 'nullable|string|max:255',
            'start_date'      => 'required|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'is_current'      => 'nullable|boolean',
            'description'     => 'nullable|string',
            'is_visible'      => 'nullable|boolean',
        ]);

        $validated['is_current'] = $request->boolean('is_current');
        $validated['is_visible'] = $request->boolean('is_visible');

        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        $experience->update($validated);

        return redirect()
            ->route('lms.mahasiswa.landing-page.experience')
            ->with('success', 'Pengalaman kerja berhasil diperbarui.');
    }


    public function deleteExperience($id)
    {
        $student = Auth::guard('student')->user();

        $experience = $student->profileExperiences()
            ->where('id', $id)
            ->firstOrFail();

        $experience->delete();

        return redirect()
            ->route('lms.mahasiswa.landing-page.experience')
            ->with('success', 'Pengalaman kerja berhasil dihapus.');
    }


    public function skill()
    {
        $student = Auth::guard('student')->user();

        $skills = $student->profileSkills;

        return view(
            'lms.frontend.mahasiswa.landing-page.skill',
            compact('skills')
        );
    }


    public function storeSkill(Request $request)
    {
        $student = Auth::guard('student')->user();

        $validated = $request->validate([
            'skill_name' => 'required|string|max:255',
            'proficiency' => 'nullable|string|max:100',
            'is_visible' => 'nullable|boolean',
        ]);

        $validated['is_visible'] = $request->boolean('is_visible');

        $validated['sort_order'] =
            ($student->profileSkills()->max('sort_order') ?? 0) + 1;

        $student->profileSkills()->create($validated);

        return redirect()
            ->route('lms.mahasiswa.landing-page.skill')
            ->with('success', 'Keahlian berhasil ditambahkan.');
    }


    public function updateSkill(Request $request, $id)
    {
        $student = Auth::guard('student')->user();

        $skill = $student->profileSkills()
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'skill_name' => 'required|string|max:255',
            'proficiency' => 'nullable|string|max:100',
            'is_visible' => 'nullable|boolean',
        ]);

        $validated['is_visible'] = $request->boolean('is_visible');

        $skill->update($validated);

        return redirect()
            ->route('lms.mahasiswa.landing-page.skill')
            ->with('success', 'Keahlian berhasil diperbarui.');
    }


    public function deleteSkill($id)
    {
        $student = Auth::guard('student')->user();

        $skill = $student->profileSkills()
            ->where('id', $id)
            ->firstOrFail();

        $skill->delete();

        return redirect()
            ->route('lms.mahasiswa.landing-page.skill')
            ->with('success', 'Keahlian berhasil dihapus.');
    }


    public function certificate()
    {
        $student = auth()->guard('student')->user();

        $certificates = $student->profileCertificates;

        return view(
            'lms.frontend.mahasiswa.landing-page.certificate',
            compact('certificates')
        );
    }


    public function storeCertificate(Request $request)
    {
        $student = auth()->guard('student')->user();

        $validated = $request->validate([
            'certificate_name' => 'required|string|max:255',
            'issuer' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
            'credential_number' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')
                ->store('certificates', 'public');
        }

        unset($validated['file']);

        $validated['sort_order'] = $student->profileCertificates()->count();
        $validated['is_visible'] = $request->boolean('is_visible');

        $student->profileCertificates()->create($validated);

        return back()->with('success', 'Sertifikat berhasil ditambahkan.');
    }


    public function updateCertificate(Request $request, $id)
    {
        $student = auth()->guard('student')->user();

        $certificate = $student->profileCertificates()->findOrFail($id);

        $validated = $request->validate([
            'certificate_name' => 'required|string|max:255',
            'issuer' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
            'credential_number' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            if ($certificate->file_path) {
                Storage::disk('public')->delete($certificate->file_path);
            }

            $validated['file_path'] = $request->file('file')
                ->store('certificates', 'public');
        }

        unset($validated['file']);

        $validated['is_visible'] = $request->boolean('is_visible');

        $certificate->update($validated);

        return back()->with('success', 'Sertifikat berhasil diperbarui.');
    }


    public function deleteCertificate($id)
    {
        $student = auth()->guard('student')->user();

        $certificate = $student->profileCertificates()->findOrFail($id);

        if ($certificate->file_path) {
            Storage::disk('public')->delete($certificate->file_path);
        }

        $certificate->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus.');
    }


    public function achievement()
    {
        $student = auth()->guard('student')->user();

        $achievements = $student->profileAchievements;

        return view(
            'lms.frontend.mahasiswa.landing-page.achievement',
            compact('achievements')
        );
    }


    public function storeAchievement(Request $request)
    {
        $student = auth()->guard('student')->user();

        $validated = $request->validate([
            'achievement_name' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'achievement_date' => 'nullable|date',
            'level' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')
                ->store('achievements', 'public');
        }

        unset($validated['file']);

        $validated['sort_order'] = $student->profileAchievements()->count();
        $validated['is_visible'] = $request->boolean('is_visible');

        $student->profileAchievements()->create($validated);

        return back()->with('success', 'Prestasi berhasil ditambahkan.');
    }


    public function updateAchievement(Request $request, $id)
    {
        $student = auth()->guard('student')->user();

        $achievement = $student->profileAchievements()->findOrFail($id);

        $validated = $request->validate([
            'achievement_name' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'achievement_date' => 'nullable|date',
            'level' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            if ($achievement->file_path) {
                Storage::disk('public')->delete($achievement->file_path);
            }

            $validated['file_path'] = $request->file('file')
                ->store('achievements', 'public');
        }

        unset($validated['file']);

        $validated['is_visible'] = $request->boolean('is_visible');

        $achievement->update($validated);

        return back()->with('success', 'Prestasi berhasil diperbarui.');
    }


    public function deleteAchievement($id)
    {
        $student = auth()->guard('student')->user();

        $achievement = $student->profileAchievements()->findOrFail($id);

        if ($achievement->file_path) {
            Storage::disk('public')->delete($achievement->file_path);
        }

        $achievement->delete();

        return back()->with('success', 'Prestasi berhasil dihapus.');
    }


    public function banner()
    {
        $student = auth()->guard('student')->user();

        $profile = $student->publicProfile;

        return view(
            'lms.frontend.mahasiswa.landing-page.banner',
            compact('profile')
        );
    }



    public function updateBanner(Request $request)
    {
        $request->validate([
            'banner' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ], [
            'banner.required' => 'Silakan pilih gambar banner.',
            'banner.image' => 'File harus berupa gambar.',
            'banner.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'banner.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $student = auth()->guard('student')->user();

        // Ambil profil yang sudah ada
        $profile = $student->publicProfile;

        if (!$profile) {
            return back()->withErrors([
                'banner' => 'Profil Landing Page belum tersedia. Silakan lengkapi biodata terlebih dahulu.'
            ]);
        }

        // Simpan banner baru
        $oldBanner = $profile->banner_path;

        $path = $request->file('banner')
            ->store('profile-banners', 'public');

        // Update profil
        $profile->update([
            'banner_path' => $path,
        ]);

        // Hapus banner lama setelah banner baru berhasil disimpan
        if ($oldBanner) {
            Storage::disk('public')->delete($oldBanner);
        }

        return back()->with('success', 'Banner profil berhasil diperbarui.');
    }



    public function deleteBanner()
    {
        $student = auth()->guard('student')->user();

        $profile = $student->publicProfile;

        if ($profile && $profile->banner_path) {
            Storage::disk('public')->delete($profile->banner_path);

            $profile->update([
                'banner_path' => null,
            ]);
        }

        return back()->with('success', 'Banner profil berhasil dihapus.');
    }


    public function publishProfile()
    {
        $student = auth()->guard('student')->user();

        $profile = $student->publicProfile;

        if (!$profile) {
            return back()->withErrors([
                'profile' => 'Silakan lengkapi biodata terlebih dahulu.'
            ]);
        }

        $profile->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        return back()->with(
            'success',
            'Profil profesional berhasil dipublikasikan.'
        );
    }
}
