@extends('layouts.teacher')

@section('title', 'Tambah Pelajaran Baru')
@section('header_title', 'Tambah Pelajaran')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="mb-4">
            <span class="text-xs text-emerald-600 font-semibold">{{ $chapter->course->title }} • {{ $chapter->title }}</span>
            <h2 class="text-xl font-bold font-heading text-[#001623] mt-1">Buat Materi Pelajaran Baru</h2>
        </div>

        <form method="POST" action="{{ route('teacher.lessons.store', $chapter->id) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-[#001623] mb-1">Judul Pelajaran</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pengenalan IP Address IPv4"
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                    @error('title')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="order_number" class="block text-sm font-semibold text-[#001623] mb-1">Urutan</label>
                    <input type="number" id="order_number" name="order_number" value="{{ old('order_number') }}" min="1" placeholder="Auto"
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_preview" value="1" {{ old('is_preview') ? 'checked' : '' }}
                        class="rounded border-[#D6EAFF] bg-[#F0F7FF] text-emerald-500 focus:ring-emerald-500">
                    <span class="text-sm text-[#001623]">Jadikan sebagai Pratinjau Gratis (Bisa diakses sebelum membeli kursus)</span>
                </label>
            </div>

            <div class="border-t border-[#D6EAFF] pt-5 space-y-4">
                <h3 class="text-sm font-bold font-heading text-[#001623]">Konten Pembelajaran</h3>
                <p class="text-xs text-[#333438]">Anda dapat mengisi teks penjelasan, tautan YouTube, dan atau mengunggah ilustrasi gambar pendukung materi.</p>

                {{-- YouTube Video URL --}}
                <div>
                    <label for="video_url" class="block text-xs font-semibold text-[#001623] mb-1">URL Video YouTube (Opsional)</label>
                    <input type="url" id="video_url" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=..."
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500">
                    <p class="text-[11px] text-[#333438] mt-1">Video akan di-embed langsung pada ruang belajar siswa (tidak menerima upload file video).</p>
                    @error('video_url')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Image Upload --}}
                <div>
                    <label for="image" class="block text-xs font-semibold text-[#001623] mb-1">Gambar Materi / Diagram (Opsional)</label>
                    <input type="file" id="image" name="image" accept="image/*"
                        class="w-full text-xs text-[#333438] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-600 file:text-white file:font-semibold file:cursor-pointer hover:file:bg-emerald-700">
                    @error('image')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Body Text --}}
                <div>
                    <label for="body_text" class="block text-xs font-semibold text-[#001623] mb-1">Materi Teks / Bacaan</label>
                    <textarea id="body_text" name="body_text" rows="8" placeholder="Tuliskan materi teks penjelasan pelajaran secara lengkap..."
                        class="input-light w-full bg-white border-[#D6EAFF] text-[#001623] focus:border-emerald-500 font-mono text-xs leading-relaxed">{{ old('body_text') }}</textarea>
                    @error('body_text')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-[#D6EAFF]">
                <a href="{{ route('teacher.courses.manage', $chapter->course->slug) }}" class="btn-secondary text-xs">
                    ← Kembali ke Kurikulum
                </a>
                <button type="submit" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                    Simpan Pelajaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
