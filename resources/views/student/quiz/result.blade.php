@extends('layouts.student')

@section('title', 'Hasil Kuis: ' . $quiz->title . ' - Jagoan IT')
@section('header_title', 'Hasil Evaluasi Kuis')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    <!-- Result Summary Card -->
    <div class="p-6 sm:p-10 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] text-center space-y-4">
        @if($attempt->status === 'passed')
            <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                LULUS KUIS
            </span>
            <h2 class="text-3xl font-extrabold font-heading text-[#001623]">
                Kerja Bagus! Anda Berhasil Lulus.
            </h2>
            <p class="text-xs sm:text-sm text-[#161619] max-w-md mx-auto">
                Anda telah menunjukkan pemahaman yang sangat baik terhadap materi bab ini.
            </p>
        @else
            <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-700 border border-rose-200 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                BELUM LULUS
            </span>
            <h2 class="text-3xl font-extrabold font-heading text-[#001623]">
                Jangan Menyerah, Coba Lagi!
            </h2>
            <p class="text-xs sm:text-sm text-[#161619] max-w-md mx-auto">
                Nilai Anda belum memenuhi batas kelulusan {{ $quiz->passing_score }}%. Silakan pelajari kembali materinya.
            </p>
        @endif

        <!-- Big Score Box (Solid style) -->
        <div class="p-4 bg-[#F0F7FF] border border-[#D6EAFF] rounded-xl max-w-xs mx-auto">
            <span class="text-xs text-[#333438] block font-medium">Skor Anda:</span>
            <span class="text-4xl font-extrabold font-heading {{ $attempt->status === 'passed' ? 'text-emerald-600' : 'text-rose-600' }} mt-1 block">
                {{ number_format($attempt->score, 0) }}%
            </span>
            <span class="text-[11px] text-[#333438] mt-1 block">
                Batas Lulus: {{ $quiz->passing_score }}% • Percobaan ke-{{ $attemptNumber }} dari {{ $maxAttempts }}
            </span>
        </div>

        @if($attemptNumber === 1 && $attempt->status !== 'passed')
            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs max-w-md mx-auto">
                Nilai kuis pertama di bawah batas minimal. Anda <strong>wajib mengulang kuis</strong> — nilai yang akan masuk ke data guru adalah <strong>nilai kuis kedua</strong>.
            </div>
        @elseif($attemptNumber === 2)
            <div class="p-3.5 rounded-xl bg-[#D6EAFF]/60 border border-[#7EC7FF] text-[#00354F] text-xs max-w-md mx-auto">
                Nilai pengerjaan kuis kedua ini dicatat sebagai nilai resmi pada data guru.
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id]) }}" class="btn-secondary text-xs sm:text-sm px-5 py-2.5">
                Kembali ke Pelajaran
            </a>

            @if($canRetake && ($attempt->status !== 'passed' || $attemptNumber === 1))
                <a href="{{ route('student.quizzes.show', ['course' => $course->slug, 'lesson' => $lesson->id, 'quiz' => $quiz->id]) }}" class="btn-primary text-xs sm:text-sm px-5 py-2.5">
                    Ulangi Kuis ({{ $maxAttempts - $totalAttemptsCount }} kesempatan tersisa)
                </a>
            @elseif(!$canRetake && $attempt->status !== 'passed')
                <span class="px-4 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    Batas maksimal {{ $maxAttempts }}x percobaan telah tercapai
                </span>
            @endif
        </div>
    </div>

    <!-- Review Answers Breakdown -->
    @if($showAnswerKey)
        <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-6">
            <h3 class="text-base font-bold font-heading text-[#001623]">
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
                    <div class="p-5 rounded-xl bg-[#F0F7FF] border {{ $isAnsCorrect ? 'border-emerald-200' : 'border-rose-200' }} space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-2.5">
                                <span class="text-xs font-bold text-[#333438] mt-0.5">#{{ $ansIndex + 1 }}</span>
                                <p class="text-xs sm:text-sm font-semibold text-[#001623] leading-relaxed">
                                    {{ $question->question_text }}
                                </p>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold shrink-0 {{ $isAnsCorrect ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $isAnsCorrect ? 'Benar' : 'Salah' }}
                            </span>
                        </div>

                        <div class="space-y-1.5 text-xs pt-1">
                            <div class="p-2.5 rounded-lg {{ $isAnsCorrect ? 'bg-emerald-50/80 text-emerald-700 border border-emerald-200' : 'bg-rose-50/80 text-rose-700 border border-rose-200' }}">
                                <span class="font-bold">Jawaban Anda:</span>
                                <span>{{ $selectedOption->option_text ?? 'Tidak dijawab' }}</span>
                            </div>

                            @if(!$isAnsCorrect && $correctOption)
                                <div class="p-2.5 rounded-lg bg-emerald-50/80 text-emerald-700 border border-emerald-200">
                                    <span class="font-bold">Kunci Jawaban Benar:</span>
                                    <span>{{ $correctOption->option_text }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] text-center space-y-2">
            <h3 class="text-base font-bold font-heading text-[#001623]">
                Kunci Jawaban Belum Ditampilkan
            </h3>
            <p class="text-xs sm:text-sm text-[#333438] max-w-lg mx-auto">
                Pada pengerjaan kuis pertama, kunci jawaban dan pembahasan tidak ditampilkan terlebih dahulu. Kunci jawaban akan diberikan pada pengerjaan kuis kedua.
            </p>
        </div>
    @endif
</div>
@endsection
