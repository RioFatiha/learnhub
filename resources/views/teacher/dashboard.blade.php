@extends('layouts.teacher')

@section('title', 'Dashboard Pengajar')
@section('header_title', 'Dashboard Pengajar')

@section('content')
<div class="space-y-8 scroll-animate">
    {{-- Welcome Banner --}}
    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Selamat Bertugas</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold font-heading text-[#001623] mt-1">
                    Halo, {{ Auth::user()?->name ?? 'Pengajar' }}! 👨‍🏫
                </h2>
                <p class="text-sm text-[#161619] mt-1 max-w-xl">
                    Kelola materi kursus, pantau keaktifan siswa, dan tinjau hasil pengerjaan kuis siswa Anda.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('teacher.courses.create') }}" class="btn-primary text-xs bg-emerald-600 hover:bg-emerald-500">
                    + Tambah Kursus Baru
                </a>
                <a href="{{ route('teacher.scores.index') }}" class="btn-secondary text-xs">
                    Tinjau Nilai Siswa
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Kursus --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Kursus Diajar</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">{{ $coursesCount }}</p>
            <p class="text-xs text-[#333438] mt-1">Total kursus aktif Anda</p>
        </div>

        {{-- Total Siswa --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Siswa Belajar</span>
                <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">{{ number_format($totalStudents) }}</p>
            <p class="text-xs text-[#333438] mt-1">Siswa terdaftar di kursus Anda</p>
        </div>

        {{-- Total Materi --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-300">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Total Pelajaran</span>
                <div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">{{ $totalLessons }}</p>
            <p class="text-xs text-[#333438] mt-1">Materi pelajaran tersusun</p>
        </div>

        {{-- Rata-rata Nilai --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-400">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Rata-rata Nilai Kuis</span>
                <div class="w-8 h-8 rounded-lg bg-amber-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">{{ $averageQuizScore }}</p>
            <p class="text-xs text-[#333438] mt-1">Dari {{ $totalQuizAttempts }} submission kuis</p>
        </div>
    </div>

    {{-- Two Columns: Recent Courses & Recent Quiz Submissions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Kursus Terbaru --}}
        <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold font-heading text-[#001623]">Kursus Anda</h3>
                <a href="{{ route('teacher.courses.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                    Lihat Semua →
                </a>
            </div>

            @if($recentCourses->count() > 0)
                <div class="divide-y divide-[#D6EAFF]">
                    @foreach($recentCourses as $course)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-[#001623]">{{ $course->title }}</p>
                                <p class="text-[11px] text-[#333438]">
                                    {{ $course->category->name ?? '-' }} • {{ $course->enrollments_count }} siswa terdaftar
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#F0F7FF] text-[#161619] border border-[#D6EAFF]">
                                    {{ ucfirst($course->status) }}
                                </span>
                                <a href="{{ route('teacher.courses.manage', $course->slug) }}" class="btn-primary text-[11px] px-2.5 py-1 bg-emerald-600 hover:bg-emerald-500">
                                    Kurikulum
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center space-y-2">
                    <p class="text-xs text-[#333438]">Anda belum membuat kursus.</p>
                    <a href="{{ route('teacher.courses.create') }}" class="inline-block text-xs font-semibold text-emerald-600 hover:underline">
                        + Buat kursus pertama Anda sekarang
                    </a>
                </div>
            @endif
        </div>

        {{-- Submission Kuis Siswa Terbaru --}}
        <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold font-heading text-[#001623]">Pengerjaan Kuis Terbaru</h3>
                <a href="{{ route('teacher.scores.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                    Lihat Semua →
                </a>
            </div>

            @if($recentAttempts->count() > 0)
                <div class="divide-y divide-[#D6EAFF]">
                    @foreach($recentAttempts as $attempt)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-[#001623]">{{ $attempt->enrollment->user->name ?? 'Siswa' }}</p>
                                <p class="text-[11px] text-[#333438]">
                                    {{ $attempt->quiz->title ?? 'Kuis' }} • {{ $attempt->quiz->lesson->chapter->course->title ?? '' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    @if($attempt->status === 'passed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    Nilai: {{ round($attempt->score) }} ({{ $attempt->status === 'passed' ? 'Lulus' : 'Gagal' }})
                                </span>
                                <a href="{{ route('teacher.scores.show', $attempt->id) }}" class="btn-secondary text-[11px] px-2.5 py-1">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-[#333438] py-8 text-center">Belum ada siswa yang mengerjakan kuis di kursus Anda.</p>
            @endif
        </div>
    </div>
</div>
@endsection
