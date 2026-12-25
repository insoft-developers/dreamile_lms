<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentAccountType
{
    public function handle(Request $request, Closure $next, string $type): Response
    {
        $account = auth('student')->user();

        if (!$account || $account->account_type !== $type) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
