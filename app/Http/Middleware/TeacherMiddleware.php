<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('teacher')->check() || !Auth::guard('teacher')->user()->isTeacher()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Pengajar (Teacher).');
        }

        Auth::shouldUse('teacher');

        return $next($request);
    }
}
