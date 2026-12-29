<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TeacherPasswordController extends Controller
{
    public function index()
    {
        return view('lms.dosen.password.index', [
            'view' => 'ubah-password'
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password:teacher'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
        ], [
            'current_password.required' =>
                'Password lama wajib diisi.',
            'current_password.current_password' =>
                'Password lama tidak sesuai.',
            'password.required' =>
                'Password baru wajib diisi.',
            'password.min' =>
                'Password baru minimal 8 karakter.',
            'password.confirmed' =>
                'Konfirmasi password baru tidak cocok.',
        ]);

        $teacher = Auth::guard('teacher')->user();

        $teacher->password = Hash::make($request->password);
        $teacher->save();

        return back()->with(
            'success',
            'Password berhasil diperbarui.'
        );
    }
}
