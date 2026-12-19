<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Login khusus mahasiswa
        if ($request->is('lms/mahasiswa', 'lms/mahasiswa/*')) {
            return route('lms.mahasiswa.login');
        }

        // Login Admin dan Dosen tetap menggunakan login utama
        return route('login');
    }
}
