@extends('layouts.student')

@section('title', 'Kuis: ' . $quiz->title . ' - Jagoan IT')
@section('header_title', 'Kuis Pembelajaran')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    <!-- Quiz Header Banner -->
    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex items-center gap-2 mb-2 text-xs text-[#333438]">
            <span>{{ $course->title }}</span>
            <span>/</span>
            <span class="text-[#001623]">{{ $lesson->title }}</span>
        </div>

        <h2 class="text-2xl font-bold font-heading text-[#001623]">
            {{ $quiz->title }}
        </h2>
        <p class="text-xs text-[#161619] mt-1">
            Pilihlah satu jawaban yang paling tepat untuk masing-masing pertanyaan di bawah ini.
        </p>

        <div class="mt-4 pt-4 border-t border-[#D6EAFF] flex flex-wrap items-center gap-4 text-xs">
            <span class="px-3 py-1 rounded-full font-semibold bg-[#F0F7FF] text-[#161619] border border-[#D6EAFF]">
                Jumlah Soal: {{ $quiz->questions->count() }}
            </span>
            <span class="px-3 py-1 rounded-full font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                Target Kelulusan: {{ $quiz->passing_score }}%
            </span>
            <span class="px-3 py-1 rounded-full font-bold bg-amber-50 text-amber-700 border border-amber-200">
                Reward: +50 XP
            </span>
            <span class="px-3 py-1 rounded-full font-semibold {{ $canAttempt ? 'bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF]' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                @if($canAttempt)
                    Percobaan ke-{{ $attemptsCount + 1 }} dari {{ $maxAttempts }}
                @else
                    Batas Percobaan Tercapai ({{ $attemptsCount }}/{{ $maxAttempts }})
                @endif
            </span>
        </div>
    </div>

    @if($canAttempt)
        <!-- Questions Form -->
        <form method="POST" action="{{ route('student.quizzes.submit', ['course' => $course->slug, 'lesson' => $lesson->id, 'quiz' => $quiz->id]) }}" class="space-y-6">
            @csrf

            @foreach($quiz->questions as $qIndex => $question)
                <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F0F7FF] border border-[#D6EAFF] text-xs font-bold text-[#007CB1] flex items-center justify-center shrink-0">
                            {{ $qIndex + 1 }}
                        </span>
                        <h3 class="text-sm sm:text-base font-semibold text-[#001623] leading-relaxed">
                            {{ $question->question_text }}
                        </h3>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        @foreach($question->options as $option)
                            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] hover:border-primary-500 cursor-pointer transition-colors">
                                <input type="radio"
                                       name="answers[{{ $question->id }}]"
                                       value="{{ $option->id }}"
                                       required
                                       class="text-primary-600 focus:ring-0 focus:ring-offset-0 bg-[#FDFDFD] border-[#C2C3C7]">
                                <span class="text-xs sm:text-sm text-[#00354F]">
                                    {{ $option->option_text }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex items-center justify-between">
                <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id]) }}" class="btn-secondary text-xs px-4 py-2">
                    Kembali ke Pelajaran
                </a>

                <button type="submit" class="btn-primary text-xs sm:text-sm px-6 py-2.5 font-semibold">
                    Kirim Jawaban Kuis
                </button>
            </div>
        </form>
    @else
        <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-rose-200 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-rose-50 text-rose-600 border border-rose-200 mx-auto flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold font-heading text-[#001623]">Batas Pengerjaan Kuis Tercapai</h3>
            <p class="text-xs sm:text-sm text-[#333438] max-w-md mx-auto">
                Anda sudah menggunakan seluruh kesempatan mengerjakan kuis ini (maksimal {{ $maxAttempts }} kali).
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id]) }}" class="btn-secondary text-xs px-5 py-2.5">
                    Kembali ke Pelajaran
                </a>
                @if($previousAttempts->first())
                    <a href="{{ route('student.quizzes.result', ['course' => $course->slug, 'lesson' => $lesson->id, 'quiz' => $quiz->id, 'attempt' => $previousAttempts->first()->id]) }}" class="btn-primary text-xs px-5 py-2.5">
                        Lihat Hasil Terakhir
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- Previous Attempts Section if any -->
    @if($previousAttempts->count() > 0)
        <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-3">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#333438] font-heading">
                Riwayat Pengerjaan Sebelumnya
            </h4>

            <div class="divide-y divide-[#D6EAFF]">
                @foreach($previousAttempts as $attempt)
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="font-bold {{ $attempt->status === 'passed' ? 'text-emerald-600' : 'text-rose-600' }}">
                                Skor: {{ number_format($attempt->score, 0) }}%
                            </span>
                            <span class="text-[#333438]">•</span>
                            <span class="text-[#333438]">{{ $attempt->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $attempt->status === 'passed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $attempt->status === 'passed' ? 'Lulus' : 'Belum Lulus' }}
                            </span>
                            <a href="{{ route('student.quizzes.result', ['course' => $course->slug, 'lesson' => $lesson->id, 'quiz' => $quiz->id, 'attempt' => $attempt->id]) }}" class="text-[#007CB1] hover:underline font-semibold">
                                Hasil
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
