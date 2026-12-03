@extends('layouts.teacher')

@section('title', 'Edit Kategori: ' . $category->name)
@section('header_title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <h2 class="text-xl font-bold font-heading text-[#001623] mb-4">Edit Kategori Kursus</h2>

        <form method="POST" action="{{ route('teacher.categories.update', $category->slug) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-[#001623] mb-1">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                @error('name')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#001623] mb-1">Deskripsi Singkat (Opsional)</label>
                <textarea id="description" name="description" rows="3"
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#D6EAFF]">
                <a href="{{ route('teacher.categories.index') }}" class="btn-secondary text-xs">Kembali</a>
                <button type="submit" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
