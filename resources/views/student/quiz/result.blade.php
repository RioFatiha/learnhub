@extends('layouts.student')

@section('title', 'Hasil Kuis: ' . $quiz->title . ' - LearnHub')
@section('header_title', 'Hasil Evaluasi Kuis')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    <!-- Result Summary Card -->
    <div class="p-6 sm:p-10 rounded-2xl bg-dark-900 border border-dark-800 text-center space-y-4">
        @if($attempt->status === 'passed')
            <div class="w-16 h-16 rounded-full bg-emerald-900 text-emerald-300 border border-emerald-700 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-900 text-emerald-200 border border-emerald-700">
                LULUS KUIS
            </span>
            <h2 class="text-3xl font-extrabold font-heading text-white">
                Kerja Bagus! Anda Berhasil Lulus.
            </h2>
            <p class="text-xs sm:text-sm text-dark-300 max-w-md mx-auto">
                Anda telah menunjukkan pemahaman yang sangat baik terhadap materi bab ini.
            </p>
        @else
            <div class="w-16 h-16 rounded-full bg-red-900 text-red-300 border border-red-700 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-red-900 text-red-200 border border-red-700">
                BELUM LULUS
            </span>
            <h2 class="text-3xl font-extrabold font-heading text-white">
                Jangan Menyerah, Coba Lagi!
            </h2>
            <p class="text-xs sm:text-sm text-dark-300 max-w-md mx-auto">
                Nilai Anda belum memenuhi batas kelulusan {{ $quiz->passing_score }}%. Silakan pelajari kembali materinya.
            </p>
        @endif

        <!-- Big Score Box (Solid style) -->
        <div class="p-4 bg-dark-800 border border-dark-700 rounded-xl max-w-xs mx-auto">
            <span class="text-xs text-dark-400 block font-medium">Skor Anda:</span>
            <span class="text-4xl font-extrabold font-heading {{ $attempt->status === 'passed' ? 'text-emerald-400' : 'text-red-400' }} mt-1 block">
                {{ number_format($attempt->score, 0) }}%
            </span>
            <span class="text-[11px] text-dark-400 mt-1 block">Batas Lulus: {{ $quiz->passing_score }}%</span>
        </div>

        <!-- Action Buttons -->
        <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id]) }}" class="btn-secondary text-xs sm:text-sm px-5 py-2.5">
                Kembali ke Pelajaran
            </a>

            @if($attempt->status !== 'passed')
                <a href="{{ route('student.quizzes.show', ['course' => $course->slug, 'lesson' => $lesson->id, 'quiz' => $quiz->id]) }}" class="btn-primary text-xs sm:text-sm px-5 py-2.5">
                    Ulangi Kuis
                </a>
            @endif
        </div>
    </div>

    <!-- Review Answers Breakdown -->
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800 space-y-6">
        <h3 class="text-base font-bold font-heading text-white">
            Pembahasan Jawaban Anda
        </h3>

        <div class="space-y-4">
            @foreach($attempt->answers as $ansIndex => $ans)
                @php
                    $question = $ans->question;
                    $selectedOption = $ans->selectedOption;
                    $correctOption = $question->options->firstWhere('is_correct', true);
                    $isAnsCorrect = $selectedOption && $selectedOption->is_correct;
                @endphp
                <div class="p-5 rounded-xl bg-dark-800 border {{ $isAnsCorrect ? 'border-emerald-700' : 'border-red-700' }} space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <span class="text-xs font-bold text-dark-400 mt-0.5">#{{ $ansIndex + 1 }}</span>
                            <p class="text-xs sm:text-sm font-semibold text-white leading-relaxed">
                                {{ $question->question_text }}
                            </p>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold shrink-0 {{ $isAnsCorrect ? 'bg-emerald-900 text-emerald-200' : 'bg-red-900 text-red-200' }}">
                            {{ $isAnsCorrect ? 'Benar' : 'Salah' }}
                        </span>
                    </div>

                    <div class="space-y-1.5 text-xs pt-1">
                        <div class="p-2.5 rounded-lg {{ $isAnsCorrect ? 'bg-emerald-950/80 text-emerald-200 border border-emerald-800' : 'bg-red-950/80 text-red-200 border border-red-800' }}">
                            <span class="font-bold">Jawaban Anda:</span>
                            <span>{{ $selectedOption->option_text ?? 'Tidak dijawab' }}</span>
                        </div>

                        @if(!$isAnsCorrect && $correctOption)
                            <div class="p-2.5 rounded-lg bg-emerald-950/80 text-emerald-200 border border-emerald-800">
                                <span class="font-bold">Kunci Jawaban Benar:</span>
                                <span>{{ $correctOption->option_text }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
