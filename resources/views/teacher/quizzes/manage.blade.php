@extends('layouts.teacher')

@section('title', 'Kelola Kuis: ' . $lesson->title)
@section('header_title', 'Kelola Kuis Pelajaran')

@section('content')
<div class="space-y-6 scroll-animate">
    {{-- Header --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-xs text-emerald-600 font-semibold">{{ $lesson->chapter->course->title }} • {{ $lesson->chapter->title }}</span>
            <h2 class="text-xl font-bold font-heading text-[#001623] mt-1">Kuis: {{ $lesson->title }}</h2>
            <p class="text-xs text-[#333438] mt-1">Kuis pilihan ganda otomatis. Kuis ini akan dievaluasi oleh sistem ketika siswa menyelesaikannya.</p>
        </div>
        <a href="{{ route('teacher.courses.manage', $lesson->chapter->course->slug) }}" class="btn-secondary text-xs">
            ← Kembali ke Kurikulum
        </a>
    </div>

    {{-- Form Pengaturan Kuis --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <h3 class="text-sm font-bold font-heading text-[#001623] mb-4">Pengaturan Dasar Kuis</h3>
        <form method="POST" action="{{ route('teacher.quizzes.store', $lesson->id) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @csrf
            <div class="sm:col-span-2">
                <label for="title" class="block text-xs font-semibold text-[#001623] mb-1">Judul Kuis</label>
                <input type="text" id="title" name="title" value="{{ old('title', $quiz?->title ?? 'Kuis: ' . $lesson->title) }}" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-xs text-[#001623] focus:border-emerald-500">
            </div>
            <div>
                <label for="passing_score" class="block text-xs font-semibold text-[#001623] mb-1">Nilai Kelulusan Minimum (%)</label>
                <input type="number" id="passing_score" name="passing_score" value="{{ old('passing_score', $quiz?->passing_score ?? 70) }}" min="1" max="100" required
                    class="input-light w-full bg-white border-[#D6EAFF] text-xs text-[#001623] focus:border-emerald-500">
            </div>
            <div class="sm:col-span-3 flex justify-end">
                <button type="submit" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                    Simpan Pengaturan Kuis
                </button>
            </div>
        </form>
    </div>

    @if($quiz)
        {{-- Form Tambah Pertanyaan Baru --}}
        <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
            <h3 class="text-sm font-bold font-heading text-[#001623]">+ Tambah Soal Pilihan Ganda</h3>
            
            <form method="POST" action="{{ route('teacher.quizzes.questions.store', $quiz->id) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="question_text" class="block text-xs font-semibold text-[#001623] mb-1">Teks Pertanyaan</label>
                    <textarea id="question_text" name="question_text" rows="3" required placeholder="Tuliskan soal pertanyaan di sini..."
                        class="input-light w-full bg-white border-[#D6EAFF] text-xs text-[#001623] focus:border-emerald-500">{{ old('question_text') }}</textarea>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-[#001623]">Pilihan Jawaban (Pilih radio untuk jawaban yang benar):</label>
                    
                    @for($i = 0; $i < 4; $i++)
                        <div class="flex items-center gap-3">
                            <input type="radio" name="correct_option" value="{{ $i }}" {{ old('correct_option', 0) == $i ? 'checked' : '' }} required
                                class="text-emerald-500 bg-[#F0F7FF] border-[#D6EAFF] focus:ring-emerald-500">
                            <span class="text-xs font-bold text-[#333438] w-6">{{ chr(65 + $i) }}.</span>
                            <input type="text" name="options[{{ $i }}]" value="{{ old('options.' . $i) }}" required placeholder="Pilihan jawaban {{ chr(65 + $i) }}..."
                                class="input-light flex-1 bg-white border-[#D6EAFF] text-xs text-[#001623] focus:border-emerald-500">
                        </div>
                    @endfor
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                        Tambah Soal ke Kuis
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Pertanyaan Yang Ada --}}
        <div class="space-y-4">
            <h3 class="text-base font-bold font-heading text-[#001623]">Daftar Soal ({{ $quiz->questions->count() }} Soal)</h3>

            @forelse($quiz->questions as $index => $q)
                <div class="p-5 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-3">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-2">
                            <span class="w-6 h-6 rounded bg-[#F0F7FF] text-emerald-600 font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <p class="text-sm font-semibold text-[#001623] whitespace-pre-line">{{ $q->question_text }}</p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <a href="{{ route('teacher.quizzes.questions.edit', $q->id) }}" class="text-emerald-600 hover:text-emerald-700 text-xs font-semibold">
                                Edit Soal
                            </a>
                            <form method="POST" action="{{ route('teacher.quizzes.questions.destroy', $q->id) }}" onsubmit="return confirm('Hapus soal ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-700 text-xs font-semibold">
                                    Hapus Soal
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-2 border-t border-[#D6EAFF]">
                        @foreach($q->options as $optIdx => $option)
                            <div class="p-2.5 rounded-lg text-xs flex items-center justify-between
                                {{ $option->is_correct ? 'bg-emerald-50 border border-emerald-200 text-emerald-700 font-semibold' : 'bg-[#F0F7FF] border border-[#D6EAFF] text-[#161619]' }}">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold">{{ chr(65 + $optIdx) }}.</span>
                                    <span>{{ $option->option_text }}</span>
                                </div>
                                @if($option->is_correct)
                                    <span class="text-[10px] uppercase font-bold text-emerald-600">✓ Benar</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="p-8 text-center rounded-xl bg-[#FDFDFD] border border-[#D6EAFF] text-[#333438] text-xs">
                    Belum ada soal pada kuis ini. Tambahkan soal pertama dengan form di atas.
                </div>
            @endforelse
        </div>
    @endif
</div>
@endsection
