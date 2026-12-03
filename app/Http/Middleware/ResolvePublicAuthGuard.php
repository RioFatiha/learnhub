<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ResolvePublicAuthGuard
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('student')->check()) {
            Auth::shouldUse('student');
        } elseif (Auth::guard('teacher')->check()) {
            Auth::shouldUse('teacher');
        } elseif (Auth::guard('admin')->check()) {
            Auth::shouldUse('admin');
        }

        return $next($request);
    }
}
