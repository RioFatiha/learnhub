@extends('layouts.app')

@section('title', 'Jagoan IT - A Smarter Way to Learn, An Easier Way to Grow')

@section('content')
<div class="bg-white text-[#001623] overflow-x-clip">

    {{-- 1. HERO SECTION (Gradient #007CB1 -> White + Clouds Overlay) --}}
    <section class="relative -mt-24 pt-36 sm:pt-44 pb-16 sm:pb-24 overflow-hidden"
             style="background: linear-gradient(180deg, #007CB1 7.8%, #FFFFFF 85.5%, #FFFFFF 100%);">
        {{-- Decorative Clouds --}}
        <div class="absolute inset-0 pointer-events-none opacity-65 select-none overflow-hidden">
            <img src="{{ asset('images/figma/clouds.png') }}" alt="" class="absolute -left-32 -top-24 w-[780px] max-w-none object-cover opacity-70">
            <img src="{{ asset('images/figma/clouds.png') }}" alt="" class="absolute -right-32 -top-16 w-[820px] max-w-none object-cover opacity-70">
        </div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            {{-- Hero Headline --}}
            <h1 class="text-4xl sm:text-5xl lg:text-[64px] leading-[1.15] tracking-tight mb-6 scroll-animate"
                style="font-family: 'Inter', var(--font-sans);">
                <span class="text-[#00354F]">A</span>
                <span class="font-heading font-bold text-[#D6EAFF]"> Smarter</span>
                <span class="text-[#00354F]"> Way to Learn </span>
                <span class="text-[#00395A]">An</span>
                <span class="font-heading font-bold text-[#D6EAFF]"> Easier</span>
                <span class="text-[#00395A]"> Way to Grow</span>
            </h1>

            {{-- Hero Subtitle --}}
            <p class="font-heading text-lg sm:text-2xl lg:text-[28px] leading-snug text-[#001623] max-w-4xl mx-auto mb-10 scroll-animate delay-100">
                Platform kursus online bidang Teknologi Informasi dengan materi video dan kuis interaktif. Belajar sesuai ritmemu, pantau progresmu, dan raih sertifikat kelulusan.
            </p>

            {{-- Primary CTA Button --}}
            <div class="scroll-animate delay-200">
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center gap-2.5 bg-[#00577E] hover:bg-[#00354F] border-4 border-[#007CB1] text-[#E2F2FF] hover:text-white font-sans font-semibold text-lg sm:text-xl px-10 py-4 rounded-[15px] shadow-[0_4px_10px_rgba(0,0,0,0.2)] transition-all hover:-translate-y-0.5">
                    <span>Mulai Belajar</span>
                    <span>➔</span>
                </a>
            </div>

            {{-- Sub-Headline Gradient --}}
            <h2 style="font-family: var(--font-display);"
                class="mt-16 sm:mt-24 text-2xl sm:text-4xl lg:text-[44px] leading-tight figma-gradient-title max-w-4xl mx-auto scroll-animate delay-300">
                Belajar lebih mudah dengan materi terstruktur, video, kuis interaktif, dan sertifikat kelulusan.
            </h2>
        </div>
    </section>

    {{-- 2. LAPTOP SHOWCASE + MASCOTS --}}
    <section class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-16 scroll-animate">
        <div class="relative mx-auto max-w-4xl">
            {{-- Left Floating Mascot --}}
            <div class="hidden sm:block absolute -left-8 lg:-left-14 top-1/4 z-20 w-32 lg:w-48 -rotate-12 drop-shadow-xl pointer-events-none">
                <img src="{{ asset('images/figma/mascot-head.png') }}" alt="Maskot Jagoan IT" class="w-full h-auto object-contain">
            </div>

            {{-- Laptop Frame --}}
            <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-[#D6EAFF] bg-white">
                <img src="{{ asset('images/figma/laptop-hero.png') }}" alt="Preview Belajar Jagoan IT" class="w-full h-auto object-cover">
            </div>

            {{-- Right Floating Mascot --}}
            <div class="hidden sm:block absolute -right-8 lg:-right-14 -bottom-8 z-20 w-36 lg:w-52 rotate-6 drop-shadow-xl pointer-events-none">
                <img src="{{ asset('images/figma/mascot-01.png') }}" alt="Maskot Jagoan IT" class="w-full h-auto object-contain">
            </div>
        </div>
    </section>

    {{-- 3. 4 FEATURE CARDS --}}
    <section id="fitur" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 scroll-animate">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Card 1: Materi Terstruktur --}}
            <div class="bg-[#FDFDFD] border-2 border-[#D6EAFF] rounded-[16px] p-6 card-hover flex flex-col">
                <div class="w-16 h-16 rounded-2xl bg-[#F0F7FF] border border-[#D6EAFF] flex items-center justify-center mb-5 text-[#007CB1]">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="font-heading font-semibold text-2xl text-[#00354F] mb-2">Materi Terstruktur</h3>
                <p class="font-sans text-[15px] text-[#00354F]/85 leading-relaxed">
                    Belajar IT jadi lebih runtut lewat modul yang tersusun sesuai kurikulum.
                </p>
            </div>

            {{-- Card 2: Video Materi --}}
            <div class="bg-[#FDFDFD] border-2 border-[#D6EAFF] rounded-[16px] p-6 card-hover flex flex-col">
                <div class="w-16 h-16 rounded-2xl bg-[#F0F7FF] border border-[#D6EAFF] flex items-center justify-center mb-5 text-[#007CB1]">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-heading font-semibold text-2xl text-[#00354F] mb-2">Video Materi</h3>
                <p class="font-sans text-[15px] text-[#00354F]/85 leading-relaxed">
                    Tonton video dan baca modul dari pengajar, kapan saja dan di mana saja lewat browser.
                </p>
            </div>

            {{-- Card 3: Kuis --}}
            <div class="bg-[#FDFDFD] border-2 border-[#D6EAFF] rounded-[16px] p-6 card-hover flex flex-col">
                <div class="w-16 h-16 rounded-2xl bg-[#F0F7FF] border border-[#D6EAFF] flex items-center justify-center mb-5 text-[#007CB1]">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <h3 class="font-heading font-semibold text-2xl text-[#00354F] mb-2">Kuis</h3>
                <p class="font-sans text-[15px] text-[#00354F]/85 leading-relaxed">
                    Kerjakan kuis di setiap course dan lihat hasil capaianmu.
                </p>
            </div>

            {{-- Card 4: Sertifikat --}}
            <div class="bg-[#FDFDFD] border-2 border-[#D6EAFF] rounded-[16px] p-6 card-hover flex flex-col">
                <div class="w-16 h-16 rounded-2xl bg-[#F0F7FF] border border-[#D6EAFF] flex items-center justify-center mb-5 text-[#007CB1]">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="font-heading font-semibold text-2xl text-[#00354F] mb-2">Sertifikat</h3>
                <p class="font-sans text-[15px] text-[#00354F]/85 leading-relaxed">
                    Selesaikan seluruh materi dan kuis, lalu unduh sertifikat kelulusanmu.
                </p>
            </div>
        </div>
    </section>

    {{-- 4. PROMO BANNER ("Ayo mulai belajar IT di JagoanIT.") --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 scroll-animate">
        <div class="relative rounded-3xl overflow-hidden shadow-xl p-8 sm:p-12 lg:p-14"
             style="background: linear-gradient(90.2deg, #00577E 0%, #007CB1 30%);">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Copy --}}
                <div class="lg:col-span-4 text-white text-xl sm:text-2xl leading-relaxed">
                    Pilih <span class="font-bold italic">course IT</span> yang kamu mau, ikuti video dan modulnya, lalu <span class="font-bold">pantau progres belajarmu</span> sampai tuntas.
                </div>

                {{-- Center Glass Card --}}
                <div class="lg:col-span-5 relative rounded-[24px] border-2 border-[#1883FF] p-7 sm:p-8 shadow-lg"
                     style="background: linear-gradient(180deg, #00A3E7 0%, #7EC7FF 100%);">
                    <div class="flex items-center gap-3 mb-5">
                        <img src="{{ asset('images/figma/logo-jagoanit.png') }}" alt="Jagoan IT" class="h-10 w-auto object-contain">
                        <span class="font-heading font-bold text-xl text-white">Jagoan IT</span>
                    </div>
                    <h3 class="text-3xl sm:text-4xl font-bold italic text-white leading-tight mb-6">
                        Ayo mulai belajar IT di <span class="font-extrabold text-[#FFE000]">JagoanIT.</span>
                    </h3>
                    <div class="flex justify-end">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center bg-[#ED7634] hover:bg-[#d96424] border-2 border-[#BF5D27] text-white font-bold text-lg px-7 py-2.5 rounded-full shadow-md transition-all">
                            Daftar Sekarang
                        </a>
                    </div>
                </div>

                {{-- Right Student Image --}}
                <div class="lg:col-span-3 flex justify-center lg:justify-end">
                    <img src="{{ asset('images/figma/student-glasses.png') }}" alt="Pelajar Jagoan IT" class="h-64 sm:h-72 w-auto object-contain drop-shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    {{-- 5. KURSUS PILIHAN (Dynamic Featured Courses in Figma Ocean Light Style) --}}
    @if(isset($featuredCourses) && $featuredCourses->count() > 0)
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 scroll-animate">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h2 style="font-family: var(--font-display);" class="text-3xl sm:text-4xl figma-gradient-title">
                    Kursus IT Pilihan
                </h2>
                <p class="text-[#00354F]/80 text-base mt-1">
                    Mulai perjalanan belajarmu dari materi terstruktur yang disusun pengajar berpengalaman.
                </p>
            </div>
            <a href="{{ route('courses.index') }}" class="btn-secondary text-sm shrink-0">
                Lihat Semua Kursus →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredCourses->take(3) as $course)
                <div class="bg-[#FDFDFD] border-2 border-[#D6EAFF] rounded-[16px] overflow-hidden card-hover flex flex-col">
                    <div class="relative h-44 bg-[#D6EAFF]/40 overflow-hidden">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#007CB1] to-[#00354F] text-white font-heading font-bold text-xl px-4 text-center">
                                {{ $course->title }}
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-white/95 text-[#00354F] border border-[#D6EAFF]">
                            {{ $course->category->name ?? 'IT Course' }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-[#00354F] line-clamp-2">{{ $course->title }}</h3>
                            <p class="text-xs text-[#53555B] mt-1.5 line-clamp-2">{{ Str::limit(strip_tags($course->description), 90) }}</p>
                        </div>
                        <div class="pt-3 border-t border-[#EBEBED] flex items-center justify-between">
                            <span class="font-heading font-bold text-base text-[#007CB1]">
                                {{ $course->price > 0 ? 'Rp ' . number_format($course->price, 0, ',', '.') : 'Gratis' }}
                            </span>
                            <a href="{{ route('courses.show', $course->slug) }}" class="text-xs font-bold text-[#00577E] hover:text-[#00354F] underline underline-offset-4">
                                Detail Kursus →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- 6. TESTIMONIALS & STATS SECTION ("Apa Kata Pengguna JagoanIT?") --}}
    <section class="relative pt-14 pb-8 overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header with Mascot & School Trophy --}}
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-6 text-center mb-14 scroll-animate">
                <img src="{{ asset('images/figma/mascot-02.png') }}" alt="" class="hidden lg:block w-44 h-auto -rotate-6 object-contain">

                <div class="max-w-2xl mx-auto">
                    <h2 style="font-family: var(--font-display);" class="text-3xl sm:text-5xl figma-gradient-title leading-tight">
                        Apa Kata Pengguna JagoanIT?
                    </h2>
                    <p class="font-sans text-lg sm:text-2xl text-[#001623] mt-3">
                        Kisah nyata dari para pelajar yang berani mencoba cara belajar baru.
                    </p>
                </div>

                <img src="{{ asset('images/figma/school-trophy.png') }}" alt="" class="hidden lg:block w-48 h-auto object-contain">
            </div>

            {{-- 3 Big Stats --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center mb-16 scroll-animate">
                <div class="flex flex-col items-center">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/figma/stat-users.svg') }}" alt="" class="w-11 h-11">
                        <span class="font-heading font-bold text-4xl sm:text-5xl text-[#007CB1]">
                            {{ ($stats['students'] ?? 0) > 100 ? number_format($stats['students']) . '+' : '2.000.000+' }}
                        </span>
                    </div>
                    <p class="text-lg sm:text-2xl text-[#00354F] mt-2">Pengguna aktif</p>
                </div>

                <div class="flex flex-col items-center">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/figma/stat-star.svg') }}" alt="" class="w-12 h-12">
                        <span class="font-heading font-bold text-4xl sm:text-5xl text-[#007CB1]">4.9/5</span>
                    </div>
                    <p class="text-lg sm:text-2xl text-[#00354F] mt-2">Rating pengguna</p>
                </div>

                <div class="flex flex-col items-center">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/figma/stat-courses.svg') }}" alt="" class="w-11 h-11">
                        <span class="font-heading font-bold text-4xl sm:text-5xl text-[#007CB1]">
                            {{ ($stats['lessons'] ?? 0) > 50 ? $stats['lessons'] . '+' : '500+' }}
                        </span>
                    </div>
                    <p class="text-lg sm:text-2xl text-[#00354F] mt-2">Materi pembelajaran</p>
                </div>
            </div>

            {{-- 3 Testimonial Cards --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-stretch scroll-animate">
                {{-- Featured Testimonial Card (Riky Ahmad) --}}
                <div class="relative bg-[#D6EAFF]/60 border-2 border-[#007CB1] rounded-[32px] p-7 shadow-[0_10px_20px_rgba(0,0,0,0.12)] flex flex-col justify-between">
                    {{-- Badge Testimoni Pilihan --}}
                    <div class="absolute -top-4 right-6 bg-[#ED7634] border border-[#BF5D27] rounded-xl px-3 py-1.5 flex items-center gap-2 shadow-sm">
                        <img src="{{ asset('images/figma/crown.svg') }}" alt="" class="w-5 h-5">
                        <div class="text-[11px] font-bold text-white leading-tight">
                            Testimoni<br>Pilihan
                        </div>
                    </div>

                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-20 h-20 rounded-[10px] bg-[#007CB1] overflow-hidden shrink-0">
                            <img src="{{ asset('images/figma/avatar-riky.png') }}" alt="Riky Ahmad" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-2xl text-[#00354F]">Riky Ahmad</h4>
                            <span class="inline-block bg-[#7EC7FF] text-[#00354F] font-heading font-semibold text-[11px] px-2.5 py-0.5 rounded-full mt-1">
                                Siswa SMA
                            </span>
                            <div class="text-sm mt-1">⭐⭐⭐⭐⭐</div>
                        </div>
                    </div>

                    <p class="text-base sm:text-lg text-[#001623] leading-relaxed">
                        <span class="text-3xl font-bold text-[#00577E] leading-none">“</span>
                        Akhirnya ada platform yang ngerti cara belajarku. Tampilannya bisa diatur sesuai kebutuhan, jadi nyaman banget.
                        <span class="text-3xl font-bold text-[#00577E] leading-none">”</span>
                    </p>
                </div>

                {{-- Card 2 (Catherine) --}}
                <div class="bg-[#FDFDFD] border border-[#D6EAFF] rounded-[28px] p-7 shadow-[0_0_12px_rgba(0,0,0,0.08)] flex flex-col justify-between">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-20 h-20 rounded-[10px] overflow-hidden shrink-0">
                            <img src="{{ asset('images/figma/avatar-catherine.png') }}" alt="Catherine" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-2xl text-[#00354F]">Catherine</h4>
                            <span class="inline-block bg-[#7EC7FF] text-[#00354F] font-heading font-semibold text-[11px] px-2.5 py-0.5 rounded-full mt-1">
                                Mahasiswa
                            </span>
                            <div class="text-sm mt-1">⭐⭐⭐⭐⭐</div>
                        </div>
                    </div>

                    <p class="text-base text-[#001623] leading-relaxed">
                        <span class="text-3xl font-bold text-[#00577E] leading-none">“</span>
                        AUTO JADI DEVELOPER LOH YA, makasih buat yang udah nyiptain JagoanIT.
                        <span class="text-3xl font-bold text-[#00577E] leading-none">”</span>
                    </p>
                </div>

                {{-- Card 3 (Cintya) --}}
                <div class="bg-[#FDFDFD] border border-[#D6EAFF] rounded-[28px] p-7 shadow-[0_0_12px_rgba(0,0,0,0.08)] flex flex-col justify-between">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-20 h-20 rounded-[10px] overflow-hidden shrink-0">
                            <img src="{{ asset('images/figma/avatar-cintya.png') }}" alt="Cintya" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-2xl text-[#00354F]">Cintya</h4>
                            <span class="inline-block bg-[#7EC7FF] text-[#00354F] font-heading font-semibold text-[11px] px-2.5 py-0.5 rounded-full mt-1">
                                Wali
                            </span>
                            <div class="text-sm mt-1">⭐⭐⭐⭐⭐</div>
                        </div>
                    </div>

                    <p class="text-base text-[#001623] leading-relaxed">
                        <span class="text-3xl font-bold text-[#00577E] leading-none">“</span>
                        Anak saya yang dulu males belajar, sekarang minta lanjut sendiri. Saya nggak nyangka sebesar itu bedanya.
                        <span class="text-3xl font-bold text-[#00577E] leading-none">”</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Decorative Wave Divider from Figma --}}
        <div class="mt-12 w-full">
            <img src="{{ asset('images/figma/wave-divider.png') }}" alt="" class="w-full h-36 sm:h-56 object-cover">
        </div>
    </section>

    {{-- 7. FAQ SECTION (Interactive Accordion) --}}
    <section id="faq" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 scroll-animate">
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-10">
            <div>
                <h2 class="font-heading font-semibold leading-tight">
                    <span class="block text-3xl sm:text-4xl lg:text-[48px] text-[#00354F]">Frequently Asked</span>
                    <span class="block text-5xl sm:text-6xl lg:text-[72px] text-[#007CB1]">Questions</span>
                </h2>
                <p class="font-sans text-lg sm:text-2xl text-[#00354F] mt-3 max-w-xl">
                    Temukan jawaban dari pertanyaan yang sering ditanyakan di sini!
                </p>
            </div>
            <img src="{{ asset('images/figma/mascot-faq.png') }}" alt="FAQ Jagoan IT" class="w-48 sm:w-64 h-auto -rotate-6 object-contain">
        </div>

        @php
            $faqs = [
                [
                    'q' => 'Apa itu JagoanIT?',
                    'a' => 'JagoanIT adalah platform kursus online berbasis web di bidang Teknologi Informasi. Kamu belajar lewat video dan modul, mengerjakan kuis, memantau progres, dan mendapat sertifikat kelulusan.',
                ],
                [
                    'q' => 'Siapa saja yang bisa menggunakan JagoanIT?',
                    'a' => 'Pelajar SMA/SMK, mahasiswa, maupun profesional atau pemula yang ingin belajar teknologi informasi dari dasar hingga mahir dapat mendaftar dan belajar di JagoanIT.',
                ],
                [
                    'q' => 'Bagaimana cara mendapatkan sertifikat?',
                    'a' => 'Selesaikan seluruh materi pelajaran dan kuis pada kursus yang kamu ikuti, lalu ajukan atau unduh sertifikat kelulusanmu langsung dari dashboard siswa.',
                ],
                [
                    'q' => 'Apakah pengajar bisa mengelola materi dan kuis sendiri?',
                    'a' => 'Ya! Melalui akun Pengajar (Teacher), pengajar dapat membuat kursus, menyusun bab dan pelajaran (video, gambar, atau teks), membuat kuis pilihan ganda, serta memantau nilai siswa.',
                ],
                [
                    'q' => 'Apa saja fitur yang tersedia di JagoanIT?',
                    'a' => 'Tersedia katalog kursus IT terstruktur, ruang belajar interaktif, kuis otomatis dengan penilaian langsung, sistem gamifikasi XP & Level, serta sertifikat kelulusan resmi.',
                ],
            ];
        @endphp

        <div class="space-y-4">
            @foreach($faqs as $idx => $faq)
                <details {{ $idx === 0 ? 'open' : '' }} class="group bg-[#FDFDFD] border-2 border-[#007CB1] rounded-[16px] shadow-[0_2px_4px_rgba(0,0,0,0.12)] overflow-hidden transition-all">
                    <summary class="list-none cursor-pointer px-6 sm:px-10 py-5 flex items-center justify-between gap-4 select-none">
                        <div class="flex items-center gap-5 sm:gap-8 text-left">
                            <span class="font-sans font-semibold text-xl sm:text-2xl text-[#00354F] shrink-0">Q{{ $idx + 1 }}</span>
                            <span class="font-heading font-semibold text-lg sm:text-2xl text-[#00354F]">{{ $faq['q'] }}</span>
                        </div>
                        <span class="text-3xl sm:text-4xl font-light text-[#00354F] transition-transform duration-200 group-open:rotate-45 shrink-0">+</span>
                    </summary>
                    <div class="bg-[#EDEDED] px-6 sm:px-10 py-5 text-base sm:text-lg text-[#00354F] font-medium leading-relaxed border-t border-[#D6EAFF]">
                        {{ $faq['a'] }}
                    </div>
                </details>
            @endforeach
        </div>
    </section>

    {{-- 8. MOBILE APP BANNER ("Belajar jadi lebih fleksibel, di mana pun kamu berada") --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 mb-8 scroll-animate">
        <div class="relative rounded-[36px] border-2 border-[#00A7FB] p-8 sm:p-12 lg:p-14 shadow-xl overflow-hidden"
             style="background: linear-gradient(180deg, #00A3E7 0%, #007CB1 100%);">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 flex justify-center">
                    <img src="{{ asset('images/figma/phone-mockup.png') }}" alt="Aplikasi Mobile Jagoan IT" class="max-h-[420px] w-auto object-contain drop-shadow-2xl">
                </div>
                <div class="lg:col-span-7 text-center lg:text-right space-y-6">
                    <h2 class="font-heading font-bold text-3xl sm:text-4xl lg:text-[52px] text-white leading-tight">
                        Belajar jadi lebih <span class="text-[#FFCD0F]">fleksibel</span>, di mana pun kamu berada
                    </h2>
                    <p class="font-sans font-medium text-lg sm:text-xl lg:text-2xl text-white/95 leading-relaxed">
                        Akses materi belajar kapan saja dan ubah informasi yang kamu butuhkan menjadi catatan, flashcard, hingga kuis dalam satu platform.
                    </p>
                    <div class="flex flex-wrap items-center justify-center lg:justify-end gap-4 pt-2">
                        <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 bg-black text-white px-6 py-3.5 rounded-xl font-semibold text-sm hover:bg-[#161619] transition-colors shadow-md">
                            Mulai di Web Sekarang →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
