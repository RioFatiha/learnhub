<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('student')->check() || !Auth::guard('student')->user()->isStudent()) {
            abort(403, 'Akses ditolak.');
        }

        Auth::shouldUse('student');

        return $next($request);
    }
}
