@extends('layouts.teacher')

@section('title', 'Detail Koreksi Kuis Siswa')
@section('header_title', 'Detail Koreksi Kuis')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 scroll-animate">
    {{-- Header --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-xs text-emerald-600 font-semibold">
                {{ $attempt->quiz->lesson->chapter->course->title }} • {{ $attempt->quiz->lesson->title }}
            </span>
            <h2 class="text-xl font-bold font-heading text-[#001623] mt-1">{{ $attempt->quiz->title }}</h2>
            <p class="text-xs text-[#333438] mt-1">
                Diserahkan oleh: <strong class="text-[#001623]">{{ $attempt->enrollment->user->name }}</strong> ({{ $attempt->enrollment->user->email }})
                pada {{ $attempt->submitted_at ? $attempt->submitted_at->format('d M Y, H:i') : '-' }}
            </p>
        </div>
        <a href="{{ route('teacher.scores.index') }}" class="btn-secondary text-xs">
            ← Kembali ke Nilai Kuis
        </a>
    </div>

    {{-- Score Summary & Manual Adjustment --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col items-center justify-center text-center">
            <span class="text-xs text-[#333438] font-semibold mb-1">Nilai Pengerjaan</span>
            <div class="text-4xl font-extrabold font-heading {{ $attempt->status === 'passed' ? 'text-emerald-600' : 'text-rose-600' }}">
                {{ round($attempt->score) }}
            </div>
            <p class="text-xs text-[#333438] mt-1">Standar Lulus: {{ $attempt->quiz->passing_score }}%</p>
        </div>

        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col items-center justify-center text-center">
            <span class="text-xs text-[#333438] font-semibold mb-1">Status Kelulusan</span>
            <span class="px-3 py-1 rounded-full text-xs font-bold mt-2
                @if($attempt->status === 'passed') bg-emerald-50 text-emerald-700 border border-emerald-200
                @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                {{ $attempt->status === 'passed' ? 'Lulus (Passed)' : 'Tidak Lulus (Failed)' }}
            </span>
            <p class="text-[11px] text-[#333438] mt-2">{{ $attempt->answers->count() }} soal dijawab</p>
        </div>

        {{-- Form penyesuaian nilai manual oleh Guru --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
            <h4 class="text-xs font-bold text-[#001623] mb-2">Penyesuaian Nilai Guru</h4>
            <form method="POST" action="{{ route('teacher.scores.update', $attempt->id) }}" class="space-y-2">
                @csrf
                @method('PUT')
                <div class="flex gap-2">
                    <input type="number" name="score" value="{{ round($attempt->score) }}" min="0" max="100" required
                        class="input-light bg-white border-[#D6EAFF] text-xs w-20 text-[#001623]">
                    <select name="status" class="input-light bg-white border-[#D6EAFF] text-xs flex-1 text-[#001623]">
                        <option value="passed" {{ $attempt->status === 'passed' ? 'selected' : '' }}>Lulus</option>
                        <option value="failed" {{ $attempt->status === 'failed' ? 'selected' : '' }}>Tidak Lulus</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary text-xs w-full bg-emerald-600 hover:bg-emerald-500 py-1.5">
                    Update Nilai
                </button>
            </form>
        </div>
    </div>

    {{-- Detail Jawaban Per Soal --}}
    <div class="space-y-4">
        <h3 class="text-base font-bold font-heading text-[#001623]">Lembar Jawaban Siswa</h3>

        @php
            $answersByQuestion = $attempt->answers->keyBy('question_id');
        @endphp

        @foreach($attempt->quiz->questions as $index => $q)
            @php
                $userAnswer = $answersByQuestion->get($q->id);
                $selectedOptionId = $userAnswer?->selected_option_id;
                $isAnswerCorrect = $userAnswer?->selectedOption?->is_correct ?? false;
            @endphp

            <div class="p-5 rounded-xl bg-[#FDFDFD] border {{ $isAnswerCorrect ? 'border-[#D6EAFF]' : 'border-red-900/40' }} space-y-3">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-2">
                        <span class="w-6 h-6 rounded {{ $isAnswerCorrect ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-rose-50 text-rose-600 border border-rose-200' }} font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>
                        <p class="text-sm font-semibold text-[#001623] whitespace-pre-line">{{ $q->question_text }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold shrink-0
                        {{ $isAnswerCorrect ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $isAnswerCorrect ? '✓ Benar' : '✗ Salah' }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-2 border-t border-[#D6EAFF]">
                    @foreach($q->options as $optIdx => $option)
                        @php
                            $isSelected = ($option->id == $selectedOptionId);
                            $isCorrect = $option->is_correct;
                        @endphp
                        <div class="p-2.5 rounded-lg text-xs flex items-center justify-between
                            @if($isSelected && $isCorrect) bg-emerald-50 border border-emerald-600 text-emerald-700 font-semibold
                            @elseif($isSelected && !$isCorrect) bg-rose-50 border border-red-600 text-rose-700 font-semibold
                            @elseif($isCorrect) bg-emerald-50/20 border border-emerald-200/50 text-emerald-700/80
                            @else bg-[#F0F7FF] border border-[#D6EAFF] text-[#161619] @endif">
                            <div class="flex items-center gap-2">
                                <span class="font-bold">{{ chr(65 + $optIdx) }}.</span>
                                <span>{{ $option->option_text }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if($isSelected)
                                    <span class="text-[10px] uppercase font-bold {{ $isCorrect ? 'text-emerald-600' : 'text-rose-600' }}">
                                        [Pilihan Siswa]
                                    </span>
                                @endif
                                @if($isCorrect)
                                    <span class="text-[10px] uppercase font-bold text-emerald-600">
                                        ✓ Kunci
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
