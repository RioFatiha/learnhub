@extends('layouts.teacher')

@section('title', 'Tambah Kursus Baru')
@section('header_title', 'Tambah Kursus Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <h2 class="text-xl font-bold font-heading text-[#001623] mb-4">Informasi Kursus Baru</h2>

        <form method="POST" action="{{ route('teacher.courses.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-semibold text-[#001623] mb-1">Judul Kursus</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Belajar Jaringan Komputer Dasar"
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                @error('title')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-[#001623] mb-1">Kategori</label>
                    <select id="category_id" name="category_id" required class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                        <option value="">Pilih Kategori...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-semibold text-[#001623] mb-1">Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', 0) }}" min="0" required
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                    @error('price')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="level" class="block text-sm font-semibold text-[#001623] mb-1">Tingkat Kesulitan</label>
                    <select id="level" name="level" required class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                        <option value="beginner" {{ old('level') == 'beginner' ? 'selected' : '' }}>Pemula (Beginner)</option>
                        <option value="intermediate" {{ old('level') == 'intermediate' ? 'selected' : '' }}>Menengah (Intermediate)</option>
                        <option value="advanced" {{ old('level') == 'advanced' ? 'selected' : '' }}>Lanjutan (Advanced)</option>
                    </select>
                    @error('level')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-[#001623] mb-1">Status Publikasi</label>
                    <select id="status" name="status" required class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Belum Tampil)</option>
                        <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>Published (Tampil di Katalog)</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived (Diarsipkan)</option>
                    </select>
                    @error('status')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#001623] mb-1">Deskripsi Lengkap Kursus</label>
                <textarea id="description" name="description" rows="5" required placeholder="Tuliskan gambaran kursus, materi yang diajarkan, dan target siswa..."
                    class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-semibold text-[#001623] mb-1">Thumbnail Gambar Kursus</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                    class="w-full text-xs text-[#333438] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-600 file:text-white file:font-semibold file:cursor-pointer hover:file:bg-emerald-700">
                <p class="text-[11px] text-[#333438] mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                @error('thumbnail')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#D6EAFF]">
                <a href="{{ route('teacher.courses.index') }}" class="btn-secondary text-xs">Batal</a>
                <button type="submit" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                    Simpan & Lanjutkan ke Kurikulum →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
