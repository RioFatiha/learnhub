@extends('layouts.student')

@section('title', 'Kuis: ' . $quiz->title . ' - LearnHub')
@section('header_title', 'Kuis Pembelajaran')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 scroll-animate">
    <!-- Quiz Header Banner -->
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800">
        <div class="flex items-center gap-2 mb-2 text-xs text-dark-400">
            <span>{{ $course->title }}</span>
            <span>/</span>
            <span class="text-white">{{ $lesson->title }}</span>
        </div>

        <h2 class="text-2xl font-bold font-heading text-white">
            {{ $quiz->title }}
        </h2>
        <p class="text-xs text-dark-300 mt-1">
            Pilihlah satu jawaban yang paling tepat untuk masing-masing pertanyaan di bawah ini.
        </p>

        <div class="mt-4 pt-4 border-t border-dark-800 flex flex-wrap items-center gap-4 text-xs">
            <span class="px-3 py-1 rounded-full font-semibold bg-dark-800 text-dark-300 border border-dark-700">
                Jumlah Soal: {{ $quiz->questions->count() }}
            </span>
            <span class="px-3 py-1 rounded-full font-semibold bg-purple-900 text-purple-200 border border-purple-700">
                Target Kelulusan: {{ $quiz->passing_score }}%
            </span>
            <span class="px-3 py-1 rounded-full font-bold bg-amber-900 text-amber-200 border border-amber-700">
                Reward: +50 XP
            </span>
        </div>
    </div>

    <!-- Questions Form -->
    <form method="POST" action="{{ route('student.quizzes.submit', ['course' => $course->slug, 'lesson' => $lesson->id, 'quiz' => $quiz->id]) }}" class="space-y-6">
        @csrf

        @foreach($quiz->questions as $qIndex => $question)
            <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-dark-800 border border-dark-700 text-xs font-bold text-primary-400 flex items-center justify-center shrink-0">
                        {{ $qIndex + 1 }}
                    </span>
                    <h3 class="text-sm sm:text-base font-semibold text-white leading-relaxed">
                        {{ $question->question_text }}
                    </h3>
                </div>

                <div class="space-y-2.5 pt-2">
                    @foreach($question->options as $option)
                        <label class="flex items-center gap-3 p-3.5 rounded-xl bg-dark-800 border border-dark-700 hover:border-primary-500 cursor-pointer transition-colors">
                            <input type="radio"
                                   name="answers[{{ $question->id }}]"
                                   value="{{ $option->id }}"
                                   required
                                   class="text-primary-600 focus:ring-0 focus:ring-offset-0 bg-dark-900 border-dark-600">
                            <span class="text-xs sm:text-sm text-dark-200">
                                {{ $option->option_text }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="p-5 rounded-2xl bg-dark-900 border border-dark-800 flex items-center justify-between">
            <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id]) }}" class="btn-secondary text-xs px-4 py-2">
                Kembali ke Pelajaran
            </a>

            <button type="submit" class="btn-primary text-xs sm:text-sm px-6 py-2.5 font-semibold">
                Kirim Jawaban Kuis
            </button>
        </div>
    </form>

    <!-- Previous Attempts Section if any -->
    @if($previousAttempts->count() > 0)
        <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-3">
            <h4 class="text-xs font-bold uppercase tracking-wider text-dark-400 font-heading">
                Riwayat Pengerjaan Sebelumnya
            </h4>

            <div class="divide-y divide-dark-800">
                @foreach($previousAttempts as $attempt)
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="font-bold {{ $attempt->status === 'passed' ? 'text-emerald-400' : 'text-red-400' }}">
                                Skor: {{ number_format($attempt->score, 0) }}%
                            </span>
                            <span class="text-dark-500">•</span>
                            <span class="text-dark-400">{{ $attempt->created_at->diffForHumans() }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $attempt->status === 'passed' ? 'bg-emerald-900 text-emerald-200 border border-emerald-700' : 'bg-red-900 text-red-200 border border-red-700' }}">
                            {{ $attempt->status === 'passed' ? 'Lulus' : 'Belum Lulus' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
