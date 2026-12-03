<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Level;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function table(Request $request)
    {
        if ($request->ajax()) {
            $data = User::query()->where('is_lms_admin', 1);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('photo_profile', function ($row) {
                    if (!empty($row->photo_profile)) {
                        return '<img class="user-image" src="'.asset('/storage/'.$row->photo_profile).'">';
                    } else {
                        return '<center> -</center>';
                    }
                })
                ->addColumn('updated_at', function ($row) {
                    return date('d-m-Y H:i', strtotime($row->updated_at));
                })
                ->addColumn('branch_id', function ($row) {
                    return $row->branch_id == null ? 'All Branch' : $row->branch->branch_name ?? '';
                })
                ->addColumn('level', function ($row) {
                    return $row->levels->level_name ?? '';
                })

                ->addColumn('position', function ($row) {
                    if($row->position === 'consultant') {
                        return 'Education Consultant';
                    } 
                    else if($row->position === 'agent') {
                        return 'Sales Agent';
                    }
                    else if($row->position === 'supervisor') {
                        return 'Supervisor';
                    }
                    else if($row->position === 'admin') {
                        return 'Admin';
                    } 
                    
                })

                ->addColumn('activity', function($row){
                    if($row->isOnline()) {
                       return  '<span class="text-success">
                            <strong>Online</strong>
                        </span>';
                    } else {
                        return '<span class="text-danger">
                            Offline
                        </span>';
                    }
                })
                ->addColumn('is_active', function ($row) {
                    return $row->is_active == 1 ? '<span class="badge bg-success rounded-pill">active</span>' : '<span class="badge bg-danger rounded-pill">not active</span>';
                })
                ->addColumn('action', function ($row) {
                    $button = '';
                   
                    return $button;
                })
                ->rawColumns(['action','photo_profile','is_active','activity'])
                ->make(true);
        }
    }


    public function index()
    {
        $view = 'user';
        $branches = Branch::all();
        $levels = Level::all();
        $positions = Position::all();
        return view('crm.user.user.index', compact('view', 'branches', 'levels', 'positions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->all();

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'branch_id' => 'nullable',
            'level' => 'required',
            'position' => 'required',
            'password' => 'required|min:6',
            'photo_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'phone_number' => 'required|regex:/^62[0-9]{9,11}$/|unique:users,phone_number',

        ]);

        $input['password'] = bcrypt($request->password);


        $path = null;

        if ($request->hasFile('photo_profile')) {
            $path = $request->file('photo_profile')->store('users', 'public');
        }

        $input['photo_profile'] = $path;
        User::create($input);


        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = User::find($id);
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $input = $request->all();
        $user = User::find($id);
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|'.Rule::unique('users')->ignore($user->id),
            'branch_id' => 'nullable',
            'level' => 'required',
            'position' => 'required',
            'password' => 'nullable|string|min:6',
            'photo_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'phone_number' => 'required|regex:/^62[0-9]{9,11}$/|' . Rule::unique('users')->ignore($user->id),

        ]);

        $path = $user->photo_profile;

        if ($request->hasFile('photo_profile')) {

            // hapus foto lama (kalau ada)
            if ($user->photo_profile && Storage::disk('public')->exists($user->photo_profile)) {
                Storage::disk('public')->delete($user->photo_profile);
            }

            // upload foto baru
            $path = $request->file('photo_profile')->store('users', 'public');
        }


        if (!empty($request->password)) {
            $input['password'] = bcrypt($request->password);
        } else {
            $input['password'] = $user->password;
        }

        $input['photo_profile'] = $path;
        $user->update($input);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);


        if ($user->photo_profile && Storage::disk('public')->exists($user->photo_profile)) {
            Storage::disk('public')->delete($user->photo_profile);
        }

        // hapus data user
        $user->delete();
    }

    public function activate(Request $request)
    {
        $input = $request->all();
        $id = $input['id'];

        $user = User::find($id);
        $user->is_active = $input['stat'];
        $user->save();

        return response()->json([
            "success" => true,
            "message" => "success"
        ]);
    }


    public function lmsActivate(Request $request)
    {
        $input = $request->all();
        $id = $input['id'];

        $user = User::find($id);
        $user->is_lms_admin = $input['stat'];
        $user->save();

        return response()->json([
            "success" => true,
            "message" => "success"
        ]);
    }
}
