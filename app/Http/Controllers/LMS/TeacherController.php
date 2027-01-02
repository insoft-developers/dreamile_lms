<?php

namespace App\Http\Controllers\LMS;


use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class TeacherController extends Controller
{
    public function index()
    {
        $view = 'teacher';
        return view('lms.teacher.index', compact('view'));
    }

    public function table(Request $request)
    {
        if ($request->ajax()) {

            $data = Teacher::query();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('photo_profile', function ($row) {
                    if ($row->photo_profile) {
                        return '<img class="user-image" src="' .
                            asset('storage/' . $row->photo_profile) .
                            '" style="width:45px;height:45px;object-fit:cover;border-radius:50%;">';
                    }

                    return '<center>-</center>';
                })

                ->addColumn('jumlah_kelas', function($row){
                    return $row->classes->count() ?? 0;
                })

                ->addColumn('is_active', function ($row) {
                    if ($row->is_active == 1) {
                        return '<span class="badge bg-success rounded-pill">Active</span>';
                    }

                    return '<span class="badge bg-danger rounded-pill">Not Active</span>';
                })

                ->addColumn('updated_at', function ($row) {
                    return $row->updated_at
                        ? date('d-m-Y H:i', strtotime($row->updated_at))
                        : '-';
                })

                ->addColumn('action', function ($row) {

                    $status = $row->is_active == 1 ? 0 : 1;

                    $button = '
                        <button onclick="editData(' . $row->id . ')"
                            class="btn btn-sm btn-warning">
                            <i class="ri-edit-line"></i>
                        </button>

                        <button onclick="activate(' . $row->id . ',' . $status . ')"
                            class="btn btn-sm btn-info">
                            <i class="ri-toggle-line"></i>
                        </button>

                        <button onclick="deleteData(' . $row->id . ')"
                            class="btn btn-sm btn-danger">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    ';

                    return $button;
                })

                ->rawColumns([
                    'photo_profile',
                    'is_active',
                    'action'
                ])
                ->make(true);
        }

        return response()->json([]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:teachers,email',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:50|unique:teachers,nip',
            'specialization' => 'nullable|string|max:150',
            'education' => 'nullable|string|max:150',
            'bio' => 'nullable|string',
            'photo_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('photo_profile')) {
            $validated['photo_profile'] = $request
                ->file('photo_profile')
                ->store('teacher', 'public');
        }

        $validated['is_active'] = 1;

        Teacher::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data teacher berhasil disimpan.'
        ]);
    }

    public function edit(string $id)
    {
        $data = Teacher::findOrFail($id);

        return response()->json($data);
    }

    public function update(Request $request, string $id)
    {
        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => [
                'required',
                'email',
                Rule::unique('teachers', 'email')->ignore($teacher->id),
            ],
            'password' => 'nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'nip' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('teachers', 'nip')->ignore($teacher->id),
            ],
            'specialization' => 'nullable|string|max:150',
            'education' => 'nullable|string|max:150',
            'bio' => 'nullable|string',
            'photo_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('photo_profile')) {

            if (
                $teacher->photo_profile &&
                Storage::disk('public')->exists($teacher->photo_profile)
            ) {
                Storage::disk('public')->delete($teacher->photo_profile);
            }

            $validated['photo_profile'] = $request
                ->file('photo_profile')
                ->store('teacher', 'public');
        }

        $teacher->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data teacher berhasil diperbarui.'
        ]);
    }

    public function destroy(string $id)
    {
        $teacher = Teacher::findOrFail($id);

        if (
            $teacher->photo_profile &&
            Storage::disk('public')->exists($teacher->photo_profile)
        ) {
            Storage::disk('public')->delete($teacher->photo_profile);
        }

        $teacher->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data teacher berhasil dihapus.'
        ]);
    }

    public function activate(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:teachers,id',
            'stat' => 'required|in:0,1',
        ]);

        $teacher = Teacher::findOrFail($validated['id']);
        $teacher->is_active = $validated['stat'];
        $teacher->save();

        return response()->json([
            'success' => true,
            'message' => 'Status teacher berhasil diperbarui.'
        ]);
    }
}
