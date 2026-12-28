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


        if ($account->account_type === 'general') {
            return redirect()->route('lms.mahasiswa.general.dashboard');
        }

        // Mahasiswa diarahkan ke dashboard mahasiswa
        return redirect()->route('lms.mahasiswa.dashboard');
    }


    public function logout(Request $request)
    {
        Auth::guard('student')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('lms.mahasiswa.login');
    }


    public function showRegister()
    {
        return view('lms.frontend.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone_number' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150', 'unique:dc_student_accounts,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone_number.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $account = StudentAccount::create([
            'customer_id' => null,
            'name' => $validated['name'],
            'account_type' => 'general',
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect()
            ->route('lms.mahasiswa.login')
            ->with('success', 'Pendaftaran berhasil. Silakan login untuk membeli course.');
    }
}
