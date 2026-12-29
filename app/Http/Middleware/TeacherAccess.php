<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class TeacherAccess
{
    public function handle(Request $request, Closure $next): Response
    {


        Log::info('TEACHER ACCESS REQUEST', [
            'method' => $request->method(),
            'path' => $request->path(),
            'teacher_check' => Auth::guard('teacher')->check(),
            'teacher_id' => Auth::guard('teacher')->id(),
            'session_id' => $request->session()->getId(),
        ]);

        if (!Auth::guard('teacher')->check()) {
            return redirect()->route('login');
        }

        $teacher = Auth::guard('teacher')->user();

        if ((int) $teacher->is_active !== 1) {
            Auth::guard('teacher')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akun dosen Anda tidak aktif.'
                ]);
        }

        return $next($request);
    }
}
