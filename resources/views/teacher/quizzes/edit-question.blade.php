@extends('layouts.teacher')

@section('title', 'Edit Soal Kuis: ' . $lesson->title)
@section('header_title', 'Edit Soal Kuis')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    {{-- Header --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-xs text-emerald-600 font-semibold">{{ $lesson->chapter->course->title }} • {{ $lesson->chapter->title }}</span>
            <h2 class="text-xl font-bold font-heading text-[#001623] mt-1">Edit Soal Kuis: {{ $lesson->title }}</h2>
            <p class="text-xs text-[#333438] mt-1">Perbarui teks pertanyaan, pilihan jawaban, atau kunci jawaban yang benar.</p>
        </div>
        <a href="{{ route('teacher.quizzes.manage', $lesson->id) }}" class="btn-secondary text-xs shrink-0">
            ← Kembali ke Kelola Kuis
        </a>
    </div>

    {{-- Form Edit Pertanyaan --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
        <form method="POST" action="{{ route('teacher.quizzes.questions.update', $question->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="question_text" class="block text-xs font-semibold text-[#001623] mb-1.5">Teks Pertanyaan</label>
                <textarea id="question_text" name="question_text" rows="3" required placeholder="Tuliskan soal pertanyaan di sini..."
                    class="input-light w-full bg-white border-[#D6EAFF] text-xs text-[#001623] focus:border-emerald-500">{{ old('question_text', $question->question_text) }}</textarea>
                @error('question_text')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            @php
                $options = $question->options->values();
                $defaultCorrectIndex = $options->search(fn($opt) => (bool) $opt->is_correct);
                if ($defaultCorrectIndex === false) {
                    $defaultCorrectIndex = 0;
                }
            @endphp

            <div class="space-y-3">
                <label class="block text-xs font-semibold text-[#001623]">Pilihan Jawaban (Pilih radio untuk jawaban yang benar):</label>

                @for($i = 0; $i < 4; $i++)
                    @php
                        $optionValue = old('options.' . $i, $options[$i]->option_text ?? '');
                        $isChecked = (string) old('correct_option', $defaultCorrectIndex) === (string) $i;
                    @endphp
                    <div class="flex items-center gap-3">
                        <input type="radio" name="correct_option" value="{{ $i }}" {{ $isChecked ? 'checked' : '' }} required
                            class="text-emerald-500 bg-[#F0F7FF] border-[#D6EAFF] focus:ring-emerald-500">
                        <span class="text-xs font-bold text-[#333438] w-6">{{ chr(65 + $i) }}.</span>
                        <input type="text" name="options[{{ $i }}]" value="{{ $optionValue }}" required placeholder="Pilihan jawaban {{ chr(65 + $i) }}..."
                            class="input-light flex-1 bg-white border-[#D6EAFF] text-xs text-[#001623] focus:border-emerald-500">
                    </div>
                @endfor

                @error('options.*')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
                @error('correct_option')
                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-[#D6EAFF] flex items-center justify-between">
                <a href="{{ route('teacher.quizzes.manage', $lesson->id) }}" class="btn-secondary text-xs">
                    Batal
                </a>
                <button type="submit" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                    Simpan Perubahan Soal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
