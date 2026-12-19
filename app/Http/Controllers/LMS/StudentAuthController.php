<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\StudentAccount;

class StudentAuthController extends Controller
{
    public function showLogin()
    {
        return view('lms.frontend.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $account = StudentAccount::where('email', $credentials['email'])->first();

        if (!$account || !Hash::check($credentials['password'], $account->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        if (!$account->is_active) {
            return back()
                ->withErrors(['email' => 'Akun Anda sedang tidak aktif. Silakan hubungi administrator.'])
                ->onlyInput('email');
        }

        Auth::guard('student')->login($account);

        $request->session()->regenerate();

        $account->update([
            'last_login_at' => now(),
        ]);

        return redirect()->intended(
            route('lms.mahasiswa.dashboard')
        );
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('lms.mahasiswa.login');
    }
}
