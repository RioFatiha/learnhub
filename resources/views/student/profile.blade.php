@extends('layouts.student')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Header Info --}}
    <div class="bg-[#FDFDFD] border border-[#D6EAFF] rounded-xl p-6 scroll-animate">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-xl bg-primary-600 flex items-center justify-center text-2xl font-bold font-heading text-white">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-xl font-heading font-bold">{{ $user->name }}</h2>
                <p class="text-sm text-[#333438]">{{ $user->email }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-accent-500 text-dark-950 font-heading">
                        {{ number_format($user->getTotalXp()) }} XP
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-600 text-white font-heading">
                        Level {{ $user->getLevel() }}
                    </span>
                    <span class="text-xs text-[#333438]">
                        Bergabung sejak {{ $user->created_at->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Edit Profil --}}
    <div class="bg-[#FDFDFD] border border-[#D6EAFF] rounded-xl p-6 scroll-animate delay-100">
        <h3 class="text-lg font-heading font-semibold mb-4 text-[#001623]">Informasi Akun</h3>
        <form method="POST" action="{{ route('student.profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-[#001623] mb-1">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                @error('name')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-[#001623] mb-1">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                @error('email')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-[#D6EAFF]">
                <h4 class="text-sm font-heading font-semibold text-[#001623] mb-3">Ubah Password (opsional)</h4>
                
                <div class="space-y-3">
                    <div>
                        <label for="current_password" class="block text-xs font-semibold text-[#333438] mb-1">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password"
                            class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                        @error('current_password')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-semibold text-[#333438] mb-1">Password Baru</label>
                        <input type="password" id="new_password" name="new_password"
                            class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                        @error('new_password')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-semibold text-[#333438] mb-1">Konfirmasi Password Baru</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                            class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
