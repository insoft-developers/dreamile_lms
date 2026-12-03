<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
            'teacher_id' => [
                'nullable',
                'exists:teachers,id',
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'unique:dc_classes,code',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'semester' => [
                'nullable',
                'string',
                'max:30',
            ],
            'academic_year' => [
                'nullable',
                'string',
                'max:20',
            ],
            'quota' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $validated['is_active'] = true;

        DcClass::create($validated);

        return redirect()
            ->route('lms.admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, DcClass $kelas)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'teacher_id' => [
                'nullable',
                'exists:teachers,id',
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('dc_classes', 'code')->ignore($kelas->id),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'semester' => [
                'nullable',
                'string',
                'max:30',
            ],
            'academic_year' => [
                'nullable',
                'string',
                'max:20',
            ],
            'quota' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $kelas->update($validated);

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

        $kelas->delete();

        return redirect()
            ->route('lms.admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
