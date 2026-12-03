@extends('layouts.teacher')

@section('title', 'Kelola Kursus Saya')
@section('header_title', 'Kelola Kursus')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Kursus Anda</h2>
            <p class="text-xs text-[#333438] mt-1">Kelola silabus, tambah bab dan materi pelajaran, serta atur kuis untuk siswa Anda.</p>
        </div>
        <a href="{{ route('teacher.courses.create') }}" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
            + Tambah Kursus Baru
        </a>
    </div>

    {{-- Filter bar --}}
    <div class="p-4 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <form method="GET" action="{{ route('teacher.courses.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul kursus..."
                class="input-light bg-white border-[#D6EAFF] text-xs">
            
            <select name="category" class="input-light bg-white border-[#D6EAFF] text-xs">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="input-light bg-white border-[#D6EAFF] text-xs">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary text-xs w-full bg-emerald-600 hover:bg-emerald-500">Filter</button>
                <a href="{{ route('teacher.courses.index') }}" class="btn-secondary text-xs px-3">Reset</a>
            </div>
        </form>
    </div>

    {{-- Course Table --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Kursus</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Level</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Bab / Siswa</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($courses as $course)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-[#F0F7FF] border border-[#D6EAFF] overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($course->thumbnail)
                                            <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-5 h-5 text-[#333438]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-[#001623] truncate max-w-xs">{{ $course->title }}</p>
                                        <p class="text-xs text-[#333438] font-mono">{{ $course->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#F0F7FF] text-[#161619] border border-[#D6EAFF]">
                                    {{ $course->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-600 text-xs">
                                Rp {{ number_format($course->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2 py-0.5 rounded font-bold
                                    @if($course->level === 'beginner') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($course->level === 'intermediate') bg-amber-50 text-amber-700 border border-amber-200
                                    @else bg-purple-50 text-purple-700 border border-purple-200 @endif">
                                    {{ ucfirst($course->level) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold
                                    @if($course->status === 'published') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($course->status === 'draft') bg-[#F0F7FF] text-[#161619] border border-[#D6EAFF]
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438]">
                                <div>{{ $course->chapters_count }} Bab</div>
                                <div class="text-[11px] text-[#333438]">{{ $course->enrollments_count }} Siswa</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('teacher.courses.manage', $course->slug) }}" class="btn-primary text-xs px-2.5 py-1 bg-emerald-600 hover:bg-emerald-500">
                                        Kurikulum
                                    </a>
                                    <a href="{{ route('teacher.courses.edit', $course->slug) }}" class="btn-secondary text-xs px-2.5 py-1">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('teacher.courses.destroy', $course->slug) }}" onsubmit="return confirm('Hapus kursus ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger text-xs px-2 py-1">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-[#333438]">
                                Belum ada kursus yang dibuat. Klik tombol di atas untuk menambahkan kursus baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($courses->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $courses->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
