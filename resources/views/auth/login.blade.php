@extends('layouts.app')

@section('title', 'Masuk - Jagoan IT')

@section('content')
<div class="min-h-[calc(100vh-160px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-[#F0F7FF] to-white">
    <div class="w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#007CB1] shadow-lg shadow-[#007CB1]/25 mb-4">
                <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-heading text-[#001623] tracking-tight">
                Selamat Datang di <span class="text-[#007CB1]">Jagoan IT</span>
            </h1>
            <p class="mt-2 text-sm text-[#53555B]">
                Masuk ke akun Anda untuk melanjutkan proses belajar
            </p>
        </div>

        <!-- Auth Card -->
        <div class="bg-[#FDFDFD] border border-[#D6EAFF] rounded-[24px] shadow-[0_12px_40px_rgba(0,124,177,0.08)] p-6 sm:p-8">
            @php
                $activeAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
                $activeTeacher = \Illuminate\Support\Facades\Auth::guard('teacher')->user();
                $activeStudent = \Illuminate\Support\Facades\Auth::guard('student')->user();
            @endphp

            @if($activeAdmin || $activeTeacher || $activeStudent)
                <div class="mb-5 p-3.5 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] text-xs space-y-2">
                    <p class="font-semibold text-[#00354F]">Sesi aktif di browser ini (tidak akan tertimpa oleh role lain):</p>
                    <div class="flex flex-wrap gap-2">
                        @if($activeAdmin)
                            <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 border border-purple-200 font-semibold hover:bg-purple-100">
                                Admin: {{ $activeAdmin->name }} →
                            </a>
                        @endif
                        @if($activeTeacher)
                            <a href="{{ route('teacher.dashboard') }}" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold hover:bg-emerald-100">
                                Teacher: {{ $activeTeacher->name }} →
                            </a>
                        @endif
                        @if($activeStudent)
                            <a href="{{ route('student.dashboard') }}" class="px-2.5 py-1 rounded-lg bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF] font-semibold hover:bg-[#7EC7FF]/40">
                                Student: {{ $activeStudent->name }} →
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Session Status / Alert -->
            @if (session('status'))
                <div class="mb-5 p-4 rounded-xl bg-[#F0F7FF] border border-[#7EC7FF] text-[#00577E] text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#007CB1] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#767880]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                        </div>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               placeholder="nama@email.com"
                               class="w-full pl-11 pr-4 py-2.5 bg-[#F0F7FF]/40 border @error('email') border-red-500 focus:border-red-500 focus:ring-red-500/20 @else border-[#D6EAFF] focus:border-[#007CB1] focus:ring-[#007CB1]/20 @enderror rounded-xl text-[#001623] placeholder-[#9B9CA3] text-sm focus:outline-none focus:ring-2 transition-all">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-[#00354F]">
                            Password
                        </label>
                        <a id="forgot-password-link" href="{{ route('password.request') }}" class="text-xs font-semibold text-[#007CB1] hover:text-[#00577E] transition-colors">
                            Lupa Password?
                        </a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#767880]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               placeholder="••••••••"
                               class="w-full pl-11 pr-4 py-2.5 bg-[#F0F7FF]/40 border @error('password') border-red-500 focus:border-red-500 focus:ring-red-500/20 @else border-[#D6EAFF] focus:border-[#007CB1] focus:ring-[#007CB1]/20 @enderror rounded-xl text-[#001623] placeholder-[#9B9CA3] text-sm focus:outline-none focus:ring-2 transition-all">
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center">
                    <input id="remember"
                           type="checkbox"
                           name="remember"
                           {{ old('remember') ? 'checked' : '' }}
                           class="w-4 h-4 rounded bg-white border-[#C2C3C7] text-[#007CB1] focus:ring-[#007CB1]/30 focus:ring-offset-0">
                    <label for="remember" class="ml-2 block text-sm text-[#53555B] select-none cursor-pointer">
                        Ingat Saya
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#007CB1] hover:bg-[#00577E] text-white font-semibold text-sm shadow-lg shadow-[#007CB1]/25 hover:shadow-[#00577E]/30 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <span>Masuk ke Akun</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Card Footer -->
            <div class="mt-6 pt-6 border-t border-[#D6EAFF] text-center">
                <p class="text-sm text-[#53555B]">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#007CB1] hover:text-[#00577E] transition-colors">
                        Daftar Sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forgotLink = document.getElementById('forgot-password-link');
    const emailInput = document.getElementById('email');

    if (forgotLink && emailInput) {
        forgotLink.addEventListener('click', function (e) {
            const email = emailInput.value.trim();
            if (email) {
                e.preventDefault();
                const baseUrl = "{{ route('password.request') }}";
                window.location.href = baseUrl + '?email=' + encodeURIComponent(email);
            }
        });
    }
});
</script>
@endpush
@endsection
