@extends('layouts.admin')

@section('title', 'Kurikulum: ' . $course->title)
@section('header_title', 'Kelola Kurikulum Kursus')

@section('content')
<div class="space-y-6 scroll-animate">
    {{-- Course Header Info --}}
    <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-dark-800 text-primary-400 border border-dark-700">
                    {{ $course->category->name ?? '-' }}
                </span>
                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-dark-800 text-dark-300 border border-dark-700">
                    {{ ucfirst($course->level) }}
                </span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold font-heading text-white">{{ $course->title }}</h2>
            <p class="text-xs text-dark-400 mt-1">Total: {{ $course->chapters->count() }} Bab • {{ $course->chapters->flatMap->lessons->count() }} Pelajaran</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.courses.edit', $course->slug) }}" class="btn-secondary text-xs">
                Edit Detail Kursus
            </a>
            <a href="{{ route('courses.show', $course->slug) }}" target="_blank" class="btn-primary text-xs">
                Pratinjau Kursus ↗
            </a>
        </div>
    </div>

    {{-- Form Tambah Bab Baru --}}
    <div class="p-5 rounded-xl bg-dark-900 border border-dark-800">
        <h3 class="text-sm font-bold font-heading text-white mb-3">+ Tambah Bab Baru</h3>
        <form method="POST" action="{{ route('admin.chapters.store', $course->slug) }}" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <input type="text" name="title" required placeholder="Judul bab baru (misal: Bab 1 - Pengenalan)..."
                class="input-dark flex-1 bg-dark-800 border-dark-700 text-xs">
            <input type="number" name="order_number" placeholder="Urutan (opsional)" min="1"
                class="input-dark sm:w-32 bg-dark-800 border-dark-700 text-xs">
            <button type="submit" class="btn-primary text-xs whitespace-nowrap">
                Tambah Bab
            </button>
        </form>
    </div>

    {{-- Daftar Bab dan Pelajaran --}}
    <div class="space-y-4">
        @forelse($course->chapters as $chapter)
            <div class="rounded-xl bg-dark-900 border border-dark-800 overflow-hidden">
                {{-- Chapter Header --}}
                <div class="p-4 bg-dark-800/80 border-b border-dark-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded bg-primary-600 text-white text-xs font-bold flex items-center justify-center">
                            {{ $chapter->order_number }}
                        </span>
                        <h4 class="font-bold text-white font-heading text-sm">{{ $chapter->title }}</h4>
                        <span class="text-xs text-dark-400">({{ $chapter->lessons->count() }} Pelajaran)</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.lessons.create', $chapter->id) }}" class="btn-primary text-[11px] px-2.5 py-1">
                            + Pelajaran
                        </a>
                        {{-- Form edit chapter inline toggle modal or delete --}}
                        <form method="POST" action="{{ route('admin.chapters.destroy', $chapter->id) }}" onsubmit="return confirm('Hapus bab ini beserta semua materi di dalamnya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger text-[11px] px-2 py-1">
                                Hapus Bab
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Lessons List inside Chapter --}}
                <div class="divide-y divide-dark-800">
                    @forelse($chapter->lessons as $lesson)
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-dark-800/30 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-mono text-dark-500 w-5 text-right">{{ $lesson->order_number }}.</span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-semibold text-white">{{ $lesson->title }}</p>
                                        @if($lesson->is_preview)
                                            <span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-primary-900 text-primary-200 border border-primary-700">
                                                Pratinjau Gratis
                                            </span>
                                        @endif
                                        @if($lesson->quiz)
                                            <span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-purple-900 text-purple-200 border border-purple-700">
                                                Kuis ({{ $lesson->quiz->questions->count() }} Soal)
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-dark-400 mt-1">
                                        <span>{{ $lesson->contents->count() }} bagian materi</span>
                                        @foreach($lesson->contents as $cnt)
                                            <span class="text-[10px] px-1 bg-dark-800 rounded border border-dark-700">{{ ucfirst($cnt->content_type) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.quizzes.manage', $lesson->id) }}" class="btn-secondary text-[11px] px-2.5 py-1 text-purple-300">
                                    {{ $lesson->quiz ? 'Kelola Kuis' : '+ Kuis' }}
                                </a>
                                <a href="{{ route('admin.lessons.edit', $lesson->id) }}" class="btn-secondary text-[11px] px-2.5 py-1">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.lessons.destroy', $lesson->id) }}" onsubmit="return confirm('Hapus pelajaran ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger text-[11px] px-2 py-1">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-dark-400">
                            Belum ada materi pelajaran dalam bab ini.
                            <a href="{{ route('admin.lessons.create', $chapter->id) }}" class="text-primary-400 underline ml-1">Tambah materi sekarang</a>
                        </div>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="p-8 text-center rounded-2xl bg-dark-900 border border-dark-800 text-dark-400 text-sm">
                Belum ada bab yang dibuat. Gunakan form di atas untuk menambahkan bab pertama kursus ini.
            </div>
        @endforelse
    </div>
</div>
@endsection
