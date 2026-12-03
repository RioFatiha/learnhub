@extends('layouts.admin')

@section('title', 'Edit Akun Pengajar')
@section('header_title', 'Edit Akun Pengajar')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-purple-600/20 text-[#007CB1] flex items-center justify-center shrink-0 border border-purple-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold font-heading text-[#001623]">Edit Akun & Reset Password Pengajar</h2>
                <p class="text-xs text-[#333438] mt-0.5">Perbarui informasi profil pengajar atau atur ulang kata sandi bila diperlukan.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.teachers.update', $teacher->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                    Nama Lengkap Pengajar <span class="text-rose-600">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $teacher->name) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                @error('name')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                    Alamat Email <span class="text-rose-600">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email', $teacher->email) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                @error('email')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-[#D6EAFF] space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-[#001623]">Ganti / Reset Kata Sandi</h3>
                    <p class="text-xs text-[#333438]">Kosongkan kolom kata sandi di bawah jika tidak ingin mengubah kata sandi pengajar.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                            Kata Sandi Baru
                        </label>
                        <input type="password" id="password" name="password"
                            placeholder="Minimal 8 karakter"
                            class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                        @error('password')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-[#00354F] mb-1.5">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi kata sandi baru"
                            class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-purple-500 text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-[#D6EAFF]">
                <a href="{{ route('admin.teachers.index') }}" class="btn-secondary text-xs">
                    ← Kembali
                </a>
                <button type="submit" class="btn-primary text-xs bg-purple-600 hover:bg-purple-500">
                    Perbarui Akun Pengajar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
