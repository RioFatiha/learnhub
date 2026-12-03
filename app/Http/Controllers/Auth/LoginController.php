<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the application login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password yang Anda masukkan salah.'],
            ]);
        }

        $guard = in_array($user->role, ['admin', 'teacher', 'student']) ? $user->role : 'student';

        Auth::guard($guard)->login($user, $remember);
        Auth::shouldUse($guard);

        // Preserve existing role sessions and CSRF token across open browser tabs
        $request->session()->regenerate(false);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    /**
     * Log the user out of the specified role guard (without breaking other active role tabs).
     */
    public function logout(Request $request): RedirectResponse
    {
        $guard = $request->input('guard');

        if ($guard && in_array($guard, ['admin', 'teacher', 'student', 'web'])) {
            Auth::guard($guard)->logout();
        } else {
            foreach (['admin', 'teacher', 'student', 'web'] as $g) {
                Auth::guard($g)->logout();
            }
        }

        $hasOtherSession = Auth::guard('admin')->check()
            || Auth::guard('teacher')->check()
            || Auth::guard('student')->check();

        if (!$hasOtherSession) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}
