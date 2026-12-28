<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DcStudentPublicProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\DcStudentProfileEducation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentLandingPageController extends Controller
{
    public function index()
    {
        return view('lms.frontend.mahasiswa.landing-page.index');
    }

    public function publicProfile($slug)
    {
        // DATA DUMMY
        $profile = [
            'slug' => 'budi-santoso',
            'name' => 'Budi Santoso',
            'title' => 'Digital Marketing Specialist',
            'location' => 'Medan, Sumatera Utara',
            'email' => 'budi.santoso@email.com',
            'phone' => '+62 812 3456 7890',
            'website' => 'www.budisantoso.com',
            'bio' => 'Saya adalah seorang profesional di bidang digital marketing dengan pengalaman lebih dari 5 tahun.',
            'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=500',
            'banner' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1600',
        ];

        // Untuk demo, hanya slug ini yang tersedia
        if ($slug !== $profile['slug']) {
            abort(404);
        }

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
}
