@extends('layouts.admin')

@section('title', 'Tambah Akun Pengajar')
@section('header_title', 'Tambah Akun Pengajar')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-purple-600/20 text-[#007CB1] flex items-center justify-center shrink-0 border border-purple-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold font-heading text-[#001623]">Buat Akun & Password Pengajar</h2>
                <p class="text-xs text-[#333438] mt-0.5">Akun ini akan memiliki akses ke Dashboard Pengajar untuk mengelola kursus, bab, pelajaran, kuis, dan nilai siswa.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.teachers.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                    Nama Lengkap Pengajar <span class="text-rose-600">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                    placeholder="Contoh: Budi Pratama, S.Kom"
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                @error('name')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                    Alamat Email (Digunakan untuk Login) <span class="text-rose-600">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    placeholder="pengajar@jagoanit.com"
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                @error('email')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                        Kata Sandi / Password <span class="text-rose-600">*</span>
                    </label>
                    <input type="password" id="password" name="password" required
                        placeholder="Minimal 8 karakter"
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                    @error('password')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                        Konfirmasi Kata Sandi <span class="text-rose-600">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        placeholder="Ulangi kata sandi"
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-[#F0F7FF]/60 border border-[#C2C3C7] text-xs text-[#333438] flex items-start gap-2.5">
                <svg class="w-4 h-4 text-[#007CB1] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>
                    Setelah akun dibuat, berikan alamat email dan kata sandi kepada pengajar yang bersangkutan agar dapat langsung masuk melalui halaman login.
                </span>
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-[#D6EAFF]">
                <a href="{{ route('admin.teachers.index') }}" class="btn-secondary text-xs">
                    ← Kembali
                </a>
                <button type="submit" class="btn-primary text-xs bg-purple-600 hover:bg-purple-500">
                    Simpan & Buat Akun Pengajar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
