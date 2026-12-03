@extends('layouts.admin')

@section('title', 'Edit Kursus')
@section('header_title', 'Edit Kursus')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold font-heading text-[#001623]">Edit Kursus: {{ $course->title }}</h2>
            <a href="{{ route('admin.courses.manage', $course->slug) }}" class="btn-primary text-xs">
                Kelola Kurikulum (Bab & Materi) →
            </a>
        </div>

        <form method="POST" action="{{ route('admin.courses.update', $course->slug) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-semibold text-[#001623] mb-1">Judul Kursus</label>
                <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                @error('title')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-[#001623] mb-1">Kategori</label>
                    <select id="category_id" name="category_id" required class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $course->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-semibold text-[#001623] mb-1">Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', (int)$course->price) }}" min="0" required
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                    @error('price')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="level" class="block text-sm font-semibold text-[#001623] mb-1">Tingkat Kesulitan</label>
                    <select id="level" name="level" required class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                        <option value="beginner" {{ old('level', $course->level) == 'beginner' ? 'selected' : '' }}>Pemula (Beginner)</option>
                        <option value="intermediate" {{ old('level', $course->level) == 'intermediate' ? 'selected' : '' }}>Menengah (Intermediate)</option>
                        <option value="advanced" {{ old('level', $course->level) == 'advanced' ? 'selected' : '' }}>Lanjutan (Advanced)</option>
                    </select>
                    @error('level')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-[#001623] mb-1">Status Publikasi</label>
                    <select id="status" name="status" required class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">
                        <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft (Belum Tampil)</option>
                        <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Published (Tampil di Katalog)</option>
                        <option value="archived" {{ old('status', $course->status) == 'archived' ? 'selected' : '' }}>Archived (Diarsipkan)</option>
                    </select>
                    @error('status')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#001623] mb-1">Deskripsi Lengkap</label>
                <textarea id="description" name="description" rows="5" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-primary-500">{{ old('description', $course->description) }}</textarea>
                @error('description')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-semibold text-[#001623] mb-1">Ubah Thumbnail (opsional)</label>
                @if($course->thumbnail)
                    <div class="mb-2">
                        <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-32 h-20 rounded-lg object-cover border border-[#D6EAFF]">
                    </div>
                @endif
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                    class="w-full text-xs text-[#333438] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-600 file:text-white file:font-semibold file:cursor-pointer hover:file:bg-primary-700">
                @error('thumbnail')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-[#D6EAFF]">
                <a href="{{ route('admin.courses.index') }}" class="btn-secondary text-xs">
                    ← Kembali
                </a>
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
