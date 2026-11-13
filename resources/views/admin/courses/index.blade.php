@extends('layouts.admin')

@section('title', 'Manajemen Kursus')
@section('header_title', 'Manajemen Kursus')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-white">Daftar Kursus</h2>
            <p class="text-xs text-dark-400 mt-1">Kelola katalog kursus, status publikasi, harga, dan silabus kurikulum.</p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="btn-primary text-xs">
            + Tambah Kursus Baru
        </a>
    </div>

    {{-- Filter bar --}}
    <div class="p-4 rounded-xl bg-dark-900 border border-dark-800">
        <form method="GET" action="{{ route('admin.courses.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul kursus..."
                class="input-dark bg-dark-800 border-dark-700 text-xs">
            
            <select name="category" class="input-dark bg-dark-800 border-dark-700 text-xs">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="input-dark bg-dark-800 border-dark-700 text-xs">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary text-xs w-full">Filter</button>
                <a href="{{ route('admin.courses.index') }}" class="btn-secondary text-xs px-3">Reset</a>
            </div>
        </form>
    </div>

    {{-- Course Table --}}
    <div class="rounded-2xl bg-dark-900 border border-dark-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-dark-300">
                <thead class="bg-dark-800 text-xs text-dark-400 uppercase font-semibold">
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
                <tbody class="divide-y divide-dark-800">
                    @forelse($courses as $course)
                        <tr class="hover:bg-dark-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-dark-800 border border-dark-700 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($course->thumbnail)
                                            <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-5 h-5 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white truncate max-w-xs">{{ $course->title }}</p>
                                        <p class="text-xs text-dark-400 font-mono">{{ $course->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full bg-dark-800 text-dark-300 border border-dark-700">
                                    {{ $course->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-accent-400 text-xs">
                                Rp {{ number_format($course->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2 py-0.5 rounded font-bold
                                    @if($course->level === 'beginner') bg-emerald-900 text-emerald-200 border border-emerald-700
                                    @elseif($course->level === 'intermediate') bg-amber-900 text-amber-200 border border-amber-700
                                    @else bg-purple-900 text-purple-200 border border-purple-700 @endif">
                                    {{ ucfirst($course->level) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold
                                    @if($course->status === 'published') bg-emerald-900 text-emerald-200 border border-emerald-700
                                    @elseif($course->status === 'draft') bg-dark-800 text-dark-300 border border-dark-700
                                    @else bg-red-900 text-red-200 border border-red-700 @endif">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-dark-400">
                                <div>{{ $course->chapters_count }} Bab</div>
                                <div class="text-[11px] text-dark-500">{{ $course->enrollments_count }} Siswa</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.courses.manage', $course->slug) }}" class="btn-primary text-xs px-2.5 py-1">
                                        Kurikulum
                                    </a>
                                    <a href="{{ route('admin.courses.edit', $course->slug) }}" class="btn-secondary text-xs px-2.5 py-1">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course->slug) }}" onsubmit="return confirm('Hapus kursus ini?');">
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
                            <td colspan="7" class="px-6 py-8 text-center text-dark-400">
                                Belum ada kursus yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($courses->hasPages())
            <div class="p-4 border-t border-dark-800">
                {{ $courses->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
