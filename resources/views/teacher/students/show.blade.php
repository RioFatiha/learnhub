@extends('layouts.teacher')

@section('title', 'Detail Siswa: ' . $student->name)
@section('header_title', 'Detail Siswa')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 scroll-animate">
    {{-- Profile Card --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-emerald-600 flex items-center justify-center text-white text-xl font-bold shadow-lg shadow-emerald-900/30">
                {{ strtoupper(substr($student->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-xl font-bold font-heading text-[#001623]">{{ $student->name }}</h2>
                <p class="text-xs text-[#333438] mt-0.5">{{ $student->email }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#F0F7FF] text-[#00577E] border border-[#7EC7FF]">
                        {{ $student->getLevelName() }} ({{ $student->getTotalXp() }} XP)
                    </span>
                    <span class="text-xs text-[#333438]">
                        Terdaftar sejak {{ $student->created_at->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>
        <a href="{{ route('teacher.students.index') }}" class="btn-secondary text-xs self-start sm:self-auto">
            ← Kembali ke Daftar Siswa
        </a>
    </div>

    {{-- Kursus yang Diikuti di Bawah Bimbingan Guru --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
        <h3 class="text-base font-bold font-heading text-[#001623]">Progres Kursus yang Diikuti</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($enrollments as $enrollment)
                @php
                    $progress = $enrollment->getProgressPercentage();
                @endphp
                <div class="p-4 rounded-xl bg-[#F0F7FF]/60 border border-[#D6EAFF] space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-emerald-600">{{ $enrollment->course->category->name ?? '-' }}</span>
                            <h4 class="font-bold text-[#001623] text-sm mt-0.5">{{ $enrollment->course->title }}</h4>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 font-heading shrink-0">
                            {{ $progress }}%
                        </span>
                    </div>

                    <div class="w-full bg-[#EBEBED] h-2 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-[#333438]">
                        <span>{{ $enrollment->lessonProgress->count() }} materi selesai</span>
                        <span>Mulai: {{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('d M Y') : '-' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Riwayat Kuis Siswa di Kursus Anda --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
        <h3 class="text-base font-bold font-heading text-[#001623]">Riwayat Pengerjaan Kuis</h3>

        @if($quizAttempts->count() > 0)
            <div class="divide-y divide-[#D6EAFF]">
                @foreach($quizAttempts as $attempt)
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#001623]">{{ $attempt->quiz->title }}</p>
                            <p class="text-xs text-[#333438]">
                                {{ $attempt->quiz->lesson->chapter->course->title }} • {{ $attempt->submitted_at ? $attempt->submitted_at->format('d M Y, H:i') : '-' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-extrabold font-heading {{ $attempt->status === 'passed' ? 'text-emerald-600' : 'text-rose-600' }}">
                                Nilai: {{ round($attempt->score) }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                @if($attempt->status === 'passed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                {{ $attempt->status === 'passed' ? 'Lulus' : 'Gagal' }}
                            </span>
                            <a href="{{ route('teacher.scores.show', $attempt->id) }}" class="btn-secondary text-[11px] px-2.5 py-1 text-emerald-600 hover:text-emerald-700">
                                Detail Lembar Jawaban
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-[#333438] py-6 text-center">Siswa ini belum mengerjakan kuis pada materi kursus Anda.</p>
        @endif
    </div>
</div>
@endsection
