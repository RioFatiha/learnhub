@extends('layouts.student')

@section('title', 'Dashboard Siswa - Jagoan IT')
@section('header_title', 'Dashboard Siswa')

@section('content')
<div class="space-y-8 scroll-animate">
    <!-- Welcome Greeting & Quick Stats Banner -->
    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#007CB1]">Selamat Belajar Kembali</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold font-heading text-[#001623] mt-1">
                    Halo, {{ auth()->user()->name }}! 👋
                </h2>
                <p class="text-sm text-[#161619] mt-1 max-w-xl">
                    Lanjutkan pelajaranmu hari ini. Setiap materi dan kuis yang diselesaikan memberikan XP untuk menaikkan level akunmu.
                </p>
            </div>
            <a href="{{ route('courses.index') }}" class="btn-primary text-sm shrink-0 self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Kursus
            </a>
        </div>

        <!-- Level & XP Progress Card (Solid style) -->
        <div class="mt-8 pt-6 border-t border-[#D6EAFF] grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF]">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-[#333438] font-medium">Level Saat Ini</span>
                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">
                        Level {{ $level }}
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="text-2xl font-bold font-heading text-[#001623]">{{ $totalXp }}</span>
                    <span class="text-xs text-[#333438]">Total XP Diperoleh</span>
                </div>
                <!-- XP progress bar to next level -->
                <div class="mt-3">
                    <div class="w-full bg-[#FDFDFD] rounded-full h-2 overflow-hidden border border-[#D6EAFF]">
                        <div class="bg-primary-500 h-full rounded-full transition-all duration-500" style="width: {{ $levelProgress['percentage'] }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-[#333438] mt-1.5">
                        <span>{{ $levelProgress['percentage'] }}% ke level berikutnya</span>
                        @if($levelProgress['needed'] > 0)
                            <span>Sisa {{ $levelProgress['needed'] }} XP</span>
                        @else
                            <span class="text-emerald-600">Level Maksimal!</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] flex flex-col justify-between">
                <div>
                    <span class="text-xs text-[#333438] font-medium">Kursus Terdaftar</span>
                    <p class="text-2xl font-bold font-heading text-[#001623] mt-3">{{ $enrollments->count() }}</p>
                </div>
                <p class="text-xs text-[#333438] mt-2">Akses seumur hidup</p>
            </div>

            <div class="p-4 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] flex flex-col justify-between">
                <div>
                    <span class="text-xs text-[#333438] font-medium">Materi Diselesaikan</span>
                    <p class="text-2xl font-bold font-heading text-[#001623] mt-3">{{ $completedLessonsCount }}</p>
                </div>
                <p class="text-xs text-[#333438] mt-2">Terus tingkatkan progres!</p>
            </div>
        </div>
    </div>

    <!-- Kursus Sedang Dipelajari Section -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold font-heading text-[#001623]">Kursus Saya</h3>
            @if($enrollments->count() > 0)
                <a href="{{ route('student.courses') }}" class="text-xs font-semibold text-[#007CB1] hover:text-[#00577E]">
                    Lihat Semua
                </a>
            @endif
        </div>

        @if($enrollments->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($enrollments as $enrollment)
                    @php
                        $progress = $enrollment->getProgressPercentage();
                        $course = $enrollment->course;
                    @endphp
                    <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col justify-between space-y-4 hover:border-[#D6EAFF] transition-colors">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-xl bg-[#F0F7FF] shrink-0 overflow-hidden border border-[#D6EAFF]">
                                @if($course->thumbnail)
                                    <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[#007CB1]">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[11px] font-semibold text-[#007CB1] uppercase tracking-wider block">
                                    {{ $course->category->name ?? 'Umum' }}
                                </span>
                                <h4 class="text-sm font-bold text-[#001623] truncate mt-0.5">
                                    {{ $course->title }}
                                </h4>
                                <span class="text-xs text-[#333438] mt-1 block">
                                    Mulai sejak {{ $enrollment->enrolled_at->translatedFormat('d M Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="space-y-1.5 pt-2 border-t border-[#D6EAFF]">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#333438]">Kelulusan</span>
                                <span class="font-bold text-[#001623]">{{ $progress }}%</span>
                            </div>
                            <div class="w-full bg-[#F0F7FF] rounded-full h-2 overflow-hidden">
                                <div class="bg-primary-500 h-full rounded-full" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <a href="{{ route('student.courses.learn', $course) }}" class="btn-primary text-xs px-4 py-2 w-full sm:w-auto text-center">
                                Lanjutkan Belajar
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
                <p class="text-sm text-[#161619]">Anda belum mendaftar kursus apapun.</p>
                <div class="mt-4">
                    <a href="{{ route('courses.index') }}" class="btn-primary text-xs px-4 py-2">
                        Pilih Kursus Sekarang
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Riwayat Aktivitas XP Terbaru -->
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
        <h3 class="text-base font-bold font-heading text-[#001623]">Aktivitas Belajar Terbaru</h3>

        @if($recentActivities->count() > 0)
            <div class="divide-y divide-[#D6EAFF]">
                @foreach($recentActivities as $activity)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $activity->activity_type === 'quiz_passed' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF]' }}">
                                @if($activity->activity_type === 'quiz_passed')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-[#001623]">{{ $activity->description }}</p>
                                <p class="text-[11px] text-[#333438]">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            +{{ $activity->points }} XP
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-[#333438] py-3 text-center">Belum ada aktivitas belajar. Selesaikan pelajaran pertamamu!</p>
        @endif
    </div>
</div>
@endsection
