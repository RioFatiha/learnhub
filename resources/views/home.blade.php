@extends('layouts.app')

@section('title', 'LearnHub - Platform Belajar Online Software Development & Computer Networking')

@section('content')
<!-- Hero Section -->
<section class="relative py-16 sm:py-24 border-b border-dark-800 bg-dark-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-animate">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-primary-900 border border-primary-700 text-primary-200 text-xs sm:text-sm font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-primary-400 animate-pulse"></span>
            Platform Belajar Gamifikasi #1 di Indonesia
        </div>

        <h1 class="text-4xl sm:text-6xl font-extrabold font-heading text-white tracking-tight leading-tight max-w-4xl mx-auto">
            Kuasai <span class="text-primary-400">Software</span> & <span class="text-purple-400">Jaringan</span> Lewat Praktik Nyata
        </h1>
        <p class="mt-5 max-w-2xl mx-auto text-base sm:text-lg text-dark-300 leading-relaxed">
            Tingkatkan keahlian digital mulai dari pemrograman web, sistem Linux, hingga keamanan jaringan. Kumpulkan XP di setiap pelajaran, naikkan level, dan raih sertifikat resmi.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('courses.index') }}" class="btn-primary text-base px-7 py-3">
                Jelajahi Kursus
            </a>
            @guest
                <a href="{{ route('register') }}" class="btn-secondary text-base px-7 py-3">
                    Mulai Belajar Gratis
                </a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="btn-secondary text-base px-7 py-3">
                    Buka Dashboard
                </a>
            @endguest
        </div>

        <!-- Quick Metrics -->
        <div class="mt-14 pt-10 border-t border-dark-800 grid grid-cols-2 sm:grid-cols-3 gap-6 max-w-3xl mx-auto">
            <div class="p-4 bg-dark-900 border border-dark-800 rounded-xl">
                <p class="text-3xl font-extrabold font-heading text-white">{{ $stats['courses'] }}+</p>
                <p class="text-xs sm:text-sm text-dark-400 mt-1">Kursus Pilihan</p>
            </div>
            <div class="p-4 bg-dark-900 border border-dark-800 rounded-xl">
                <p class="text-3xl font-extrabold font-heading text-primary-400">{{ $stats['lessons'] }}+</p>
                <p class="text-xs sm:text-sm text-dark-400 mt-1">Materi & Kuis</p>
            </div>
            <div class="col-span-2 sm:col-span-1 p-4 bg-dark-900 border border-dark-800 rounded-xl">
                <p class="text-3xl font-extrabold font-heading text-purple-400">{{ $stats['students'] }}+</p>
                <p class="text-xs sm:text-sm text-dark-400 mt-1">Siswa Terdaftar</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 sm:py-20 border-b border-dark-800 bg-dark-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 scroll-animate">
            <h2 class="text-2xl sm:text-3xl font-bold font-heading text-white">
                Dua Jalur Utama Masa Depan
            </h2>
            <p class="mt-3 text-dark-300 text-sm sm:text-base">
                Fokus materi mendalam yang dirancang sesuai kebutuhan industri teknologi saat ini.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($categories as $category)
                <div class="scroll-animate card-hover p-8 rounded-2xl bg-dark-800 border border-dark-700">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center {{ $category->slug === 'software-development' ? 'bg-primary-900 text-primary-300 border border-primary-700' : 'bg-purple-900 text-purple-300 border border-purple-700' }}">
                            @if($category->slug === 'software-development')
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                            @else
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                                </svg>
                            @endif
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-dark-900 text-dark-200 border border-dark-700">
                            {{ $category->courses_count }} Kursus
                        </span>
                    </div>

                    <h3 class="mt-6 text-xl font-bold font-heading text-white">
                        {{ $category->name }}
                    </h3>
                    <p class="mt-2 text-dark-300 text-sm leading-relaxed">
                        {{ $category->description }}
                    </p>

                    <div class="mt-6">
                        <a href="{{ route('courses.index', ['category' => $category->slug]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary-400 hover:text-primary-300">
                            Lihat Kurikulum
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="py-16 sm:py-20 border-b border-dark-800 bg-dark-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4 scroll-animate">
            <div>
                <span class="text-xs font-bold font-heading uppercase tracking-wider text-primary-400">Pilihan Terpopuler</span>
                <h2 class="text-2xl sm:text-3xl font-bold font-heading text-white mt-1">
                    Kursus Unggulan Siap Pelajari
                </h2>
            </div>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary-400 hover:text-primary-300">
                Semua Kursus
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        @if($featuredCourses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredCourses as $course)
                    <x-course-card :course="$course" />
                @endforeach
            </div>
        @else
            <div class="p-12 text-center rounded-2xl bg-dark-900 border border-dark-800 text-dark-400">
                Kursus sedang dipersiapkan oleh tim instruktur.
            </div>
        @endif
    </div>
</section>

<!-- Gamification / How it Works Section -->
<section class="py-16 sm:py-20 border-b border-dark-800 bg-dark-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 scroll-animate">
            <span class="text-xs font-bold font-heading uppercase tracking-wider text-purple-400">Sistem Belajar Gamifikasi</span>
            <h2 class="text-2xl sm:text-3xl font-bold font-heading text-white mt-1">
                Cara Seru Menyelesaikan Kursus
            </h2>
            <p class="mt-3 text-dark-300 text-sm sm:text-base">
                Belajar bukan lagi hal yang membosankan. Dapatkan reward instan untuk setiap langkah progres Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="scroll-animate card-hover p-6 rounded-2xl bg-dark-800 border border-dark-700 text-center">
                <div class="w-12 h-12 rounded-xl mx-auto flex items-center justify-center bg-primary-900 text-primary-300 border border-primary-700 mb-5 font-heading font-bold text-lg">
                    1
                </div>
                <h3 class="text-lg font-bold font-heading text-white mb-2">Pelajari Materi Interaktif</h3>
                <p class="text-sm text-dark-300 leading-relaxed">
                    Akses bab terstruktur berisi penjelasan teks padat, infografis, dan video tutorial YouTube.
                </p>
            </div>

            <div class="scroll-animate card-hover p-6 rounded-2xl bg-dark-800 border border-dark-700 text-center delay-100">
                <div class="w-12 h-12 rounded-xl mx-auto flex items-center justify-center bg-purple-900 text-purple-300 border border-purple-700 mb-5 font-heading font-bold text-lg">
                    2
                </div>
                <h3 class="text-lg font-bold font-heading text-white mb-2">Uji Pemahaman & Kuis</h3>
                <p class="text-sm text-dark-300 leading-relaxed">
                    Selesaikan kuis pilihan ganda di setiap modul. Jawaban diperiksa langsung secara otomatis di server.
                </p>
            </div>

            <div class="scroll-animate card-hover p-6 rounded-2xl bg-dark-800 border border-dark-700 text-center delay-200">
                <div class="w-12 h-12 rounded-xl mx-auto flex items-center justify-center bg-amber-900 text-amber-300 border border-amber-700 mb-5 font-heading font-bold text-lg">
                    3
                </div>
                <h3 class="text-lg font-bold font-heading text-white mb-2">Raih XP & Sertifikat</h3>
                <p class="text-sm text-dark-300 leading-relaxed">
                    Tingkatkan level akun hingga Level 5 dan peroleh sertifikat resmi yang diverifikasi admin.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 sm:py-24 bg-dark-950">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 scroll-animate">
        <div class="rounded-3xl p-8 sm:p-14 bg-dark-900 border border-dark-800 text-center shadow-xl">
            <h2 class="text-3xl sm:text-4xl font-extrabold font-heading text-white">
                Siap Memulai Perjalanan Belajarmu?
            </h2>
            <p class="mt-4 text-base sm:text-lg text-dark-300 max-w-xl mx-auto">
                Bergabunglah bersama komunitas pembelajar di LearnHub hari ini. Akses kursus selamanya setelah pendaftaran.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('courses.index') }}" class="btn-primary text-base px-8 py-3">
                    Mulai Eksplorasi
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn-secondary text-base px-8 py-3">
                        Daftar Akun Baru
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>
@endsection
