@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('header_title', 'Tambah Kategori')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <h2 class="text-xl font-bold font-heading text-[#001623] mb-4">Buat Kategori Baru</h2>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-[#001623] mb-1">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Software Development"
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                @error('name')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#001623] mb-1">Deskripsi Kategori</label>
                <textarea id="description" name="description" rows="3" placeholder="Deskripsi ringkas mengenai kategori kursus..."
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-[#D6EAFF]">
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary text-xs">
                    ← Kembali
                </a>
                <button type="submit" class="btn-primary">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
