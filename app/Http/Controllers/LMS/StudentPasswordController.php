<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentPasswordController extends Controller
{
    public function edit()
    {
        $student = auth('student')->user();
        $student->load('customer');

        return view('lms.frontend.password', compact('student'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $student = auth('student')->user();

        if (!Hash::check($request->current_password, $student->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Password lama yang Anda masukkan salah.',
                ])
                ->withInput();
        }

        $student->password = Hash::make($request->password);
        $student->save();

        return redirect()
            ->route('lms.mahasiswa.password.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
