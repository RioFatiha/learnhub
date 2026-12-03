@extends('layouts.teacher')

@section('title', 'Tambah Kategori Baru')
@section('header_title', 'Tambah Kategori')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <h2 class="text-xl font-bold font-heading text-[#001623] mb-4">Buat Kategori Kursus Baru</h2>

        <form method="POST" action="{{ route('teacher.categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-[#001623] mb-1">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Web Development"
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                @error('name')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#001623] mb-1">Deskripsi Singkat (Opsional)</label>
                <textarea id="description" name="description" rows="3" placeholder="Penjelasan bidang kategori ini..."
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#D6EAFF]">
                <a href="{{ route('teacher.categories.index') }}" class="btn-secondary text-xs">Batal</a>
                <button type="submit" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
