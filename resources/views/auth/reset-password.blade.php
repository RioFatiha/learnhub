@extends('layouts.app')

@section('title', 'Reset Password - Jagoan IT')

@section('content')
<div class="min-h-[calc(100vh-160px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-[#F0F7FF] to-white">
    <div class="w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#007CB1] shadow-lg shadow-[#007CB1]/25 mb-4">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-heading text-[#001623] tracking-tight">
                Reset <span class="text-[#007CB1]">Password</span>
            </h1>
            <p class="mt-2 text-sm text-[#53555B]">
                Masukkan password baru untuk akun Jagoan IT Anda
            </p>
        </div>

        <!-- Auth Card -->
        <div class="bg-[#FDFDFD] border border-[#D6EAFF] rounded-[24px] shadow-[0_12px_40px_rgba(0,124,177,0.08)] p-6 sm:p-8">
            <form method="POST" action="{{ route('password.update') }}" autocomplete="off" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email Input (Readonly) -->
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
                               value="{{ old('email', $email) }}"
                               autocomplete="off"
                               data-lpignore="true"
                               readonly
                               required
                               class="w-full pl-11 pr-4 py-2.5 bg-[#EBEBED]/60 border border-[#C2C3C7] rounded-xl text-[#53555B] text-sm cursor-not-allowed">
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

                <!-- Password Baru Input -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                        Password Baru
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#767880]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password"
                               type="password"
                               name="password"
                               autocomplete="new-password"
                               required
                               autofocus
                               placeholder="Minimal 8 karakter"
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

                <!-- Konfirmasi Password Baru -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                        Konfirmasi Password Baru
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#767880]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               autocomplete="new-password"
                               required
                               placeholder="Ulangi password baru"
                               class="w-full pl-11 pr-4 py-2.5 bg-[#F0F7FF]/40 border border-[#D6EAFF] focus:border-[#007CB1] focus:ring-[#007CB1]/20 rounded-xl text-[#001623] placeholder-[#9B9CA3] text-sm focus:outline-none focus:ring-2 transition-all">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#007CB1] hover:bg-[#00577E] text-white font-semibold text-sm shadow-lg shadow-[#007CB1]/25 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <span>Reset Password</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Card Footer -->
            <div class="mt-6 pt-6 border-t border-[#D6EAFF] text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#007CB1] hover:text-[#00577E] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Halaman Masuk</span>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const emailInput = document.getElementById('email');
    const expectedEmail = @json(old('email', $email));
    if (emailInput && expectedEmail) {
        emailInput.value = expectedEmail;
        setTimeout(() => { emailInput.value = expectedEmail; }, 100);
    }
});
</script>
@endpush
@endsection
