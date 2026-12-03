<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login_new');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        

        $request->session()->regenerate();

        if ($request->input('account_type') === 'teacher') {
            return redirect()->route('teacher.dashboard');
        }

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        // Logout kedua guard
        Auth::guard('web')->logout();
        Auth::guard('teacher')->logout();

        // Hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
