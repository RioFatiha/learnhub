@extends('layouts.app')

@section('title', $course->title . ' - Jagoan IT')

@section('content')
<div class="py-10 sm:py-14 bg-gradient-to-b from-[#F0F7FF] via-white to-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#767880] mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#007CB1] transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('courses.index') }}" class="hover:text-[#007CB1] transition-colors">Kursus</a>
            <span>/</span>
            <a href="{{ route('courses.index', ['category' => $course->category->slug]) }}" class="hover:text-[#007CB1] transition-colors">{{ $course->category->name }}</a>
            <span>/</span>
            <span class="text-[#00354F] font-medium truncate max-w-xs">{{ $course->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Course Main Details (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Header Info -->
                <div class="p-6 sm:p-8 rounded-[20px] bg-[#FDFDFD] border border-[#D6EAFF] shadow-[0_8px_30px_rgba(0,124,177,0.06)] space-y-4 scroll-animate">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF]">
                            {{ $course->category->name }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $course->level === 'pemula' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($course->level === 'menengah' ? 'bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF]' : 'bg-purple-50 text-purple-700 border border-purple-200') }}">
                            Level {{ ucfirst($course->level) }}
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-[#001623] tracking-tight leading-tight">
                        {{ $course->title }}
                    </h1>

                    <p class="text-base text-[#53555B] leading-relaxed">
                        {{ $course->description }}
                    </p>

                    <!-- Meta specs bar -->
                    <div class="flex flex-wrap items-center gap-6 pt-3 text-xs sm:text-sm text-[#53555B] border-t border-[#D6EAFF]">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#007CB1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span>{{ $totalLessons }} Pelajaran</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $totalQuizzes }} Kuis Evaluasi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#ED7634]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Akses Seumur Hidup</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[#FFCD0F]">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span class="font-bold text-[#001623]">{{ $course->getAverageRating() > 0 ? number_format($course->getAverageRating(), 1) : 'Baru' }}</span>
                            <span class="text-[#767880]">({{ $course->reviews->count() }} ulasan)</span>
                        </div>
                    </div>
                </div>

                <!-- Kurikulum Pembelajaran -->
                <div class="p-6 sm:p-8 rounded-[20px] bg-[#FDFDFD] border border-[#D6EAFF] shadow-[0_8px_30px_rgba(0,124,177,0.06)] scroll-animate">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-bold font-heading text-[#001623]">Kurikulum Kursus</h2>
                            <p class="text-xs text-[#767880] mt-0.5">{{ $course->chapters->count() }} Bab • {{ $totalLessons }} Materi Pelajaran</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @forelse($course->chapters as $index => $chapter)
                            <div class="rounded-xl border border-[#D6EAFF] bg-white overflow-hidden">
                                <div class="px-5 py-3.5 bg-[#F0F7FF] border-b border-[#D6EAFF] flex items-center justify-between">
                                    <h3 class="text-sm font-bold font-heading text-[#001623] flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-md bg-white text-xs flex items-center justify-center text-[#007CB1] border border-[#D6EAFF]">
                                            {{ $index + 1 }}
                                        </span>
                                        {{ $chapter->title }}
                                    </h3>
                                    <span class="text-xs text-[#53555B] font-medium">
                                        {{ $chapter->lessons->count() }} materi
                                    </span>
                                </div>

                                <div class="divide-y divide-[#D6EAFF]/60">
                                    @foreach($chapter->lessons as $lesson)
                                        <div class="px-5 py-3.5 flex items-center justify-between bg-white hover:bg-[#F0F7FF]/50 transition-colors">
                                            <div class="flex items-center gap-3">
                                                @if($lesson->quiz)
                                                    <span class="text-purple-600" title="Kuis">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </span>
                                                @else
                                                    <span class="text-[#007CB1]">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </span>
                                                @endif
                                                <span class="text-xs sm:text-sm text-[#00354F] font-medium">
                                                    {{ $lesson->title }}
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                @if($lesson->is_preview)
                                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                        Pratinjau Gratis
                                                    </span>
                                                    @auth
                                                        <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id]) }}" class="text-xs text-[#007CB1] hover:text-[#00577E] font-semibold">
                                                            Buka
                                                        </a>
                                                    @else
                                                        <a href="{{ route('login') }}" class="text-xs text-[#007CB1] hover:text-[#00577E] font-semibold">
                                                            Buka
                                                        </a>
                                                    @endauth
                                                @else
                                                    <span class="text-[#9B9CA3]" title="Terkunci">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                        </svg>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-[#767880] text-center py-6">Materi kurikulum sedang disusun.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Ulasan Siswa Section -->
                <div class="p-6 sm:p-8 rounded-[20px] bg-[#FDFDFD] border border-[#D6EAFF] shadow-[0_8px_30px_rgba(0,124,177,0.06)] scroll-animate">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold font-heading text-[#001623]">Ulasan Siswa</h2>
                        <span class="text-xs text-[#767880]">{{ $course->reviews->count() }} ulasan</span>
                    </div>

                    @if($course->reviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($course->reviews as $rev)
                                <div class="p-4 rounded-xl bg-[#F0F7FF]/50 border border-[#D6EAFF] space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF] font-bold text-xs flex items-center justify-center">
                                                {{ substr($rev->enrollment->user->name ?? 'S', 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-[#001623]">{{ $rev->enrollment->user->name ?? 'Siswa' }}</p>
                                                <p class="text-[10px] text-[#767880]">{{ $rev->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center text-[#FFCD0F]">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'fill-current' : 'text-[#C2C3C7]' }}" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($rev->comment)
                                        <p class="text-xs text-[#53555B] leading-relaxed">{{ $rev->comment }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-[#767880] text-xs sm:text-sm">
                            Belum ada ulasan untuk kursus ini. Jadilah siswa pertama yang memberikan ulasan!
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Sticky Action & Purchase Box (4 cols) -->
            <div class="lg:col-span-4 sticky top-24 space-y-6 scroll-animate">
                <div class="rounded-[20px] bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden shadow-[0_12px_40px_rgba(0,124,177,0.1)]">
                    <!-- Thumbnail -->
                    <div class="aspect-video w-full bg-[#F0F7FF] overflow-hidden relative">
                        @if($course->thumbnail)
                            <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#D6EAFF] to-[#F0F7FF] text-[#007CB1]/50 border-b border-[#D6EAFF]">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Price Tag -->
                        <div>
                            <span class="text-xs text-[#767880] block font-medium">Investasi Belajar:</span>
                            <div class="text-3xl font-extrabold font-heading text-[#00354F] mt-1">
                                {{ $course->getFormattedPrice() }}
                            </div>
                        </div>

                        <!-- CTA Button based on state -->
                        @if($isEnrolled)
                            <a href="{{ route('student.courses.learn', $course) }}" class="btn-primary w-full py-3.5 text-center flex items-center justify-center gap-2 text-sm font-semibold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Lanjutkan Belajar
                            </a>
                        @elseif($pendingOrder)
                            @if($pendingOrder->status === 'waiting_verification')
                                <div class="space-y-3">
                                    <div class="p-3.5 rounded-xl bg-[#F0F7FF] border border-[#7EC7FF] text-[#00577E] text-xs font-semibold">
                                        Pembayaran Anda sudah dikirim dan sedang menunggu verifikasi admin.
                                    </div>
                                    <button type="button" disabled class="w-full py-3 rounded-xl bg-[#EBEBED] text-[#53555B] text-sm font-semibold cursor-not-allowed">
                                        Menunggu Verifikasi Admin
                                    </button>
                                </div>
                            @else
                                <div class="space-y-3">
                                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                                        Pesanan Anda belum dibayar. Silakan selesaikan pembayaran.
                                    </div>
                                    <a href="{{ route('student.orders.payment', $pendingOrder) }}" class="btn-primary w-full py-3 text-center flex items-center justify-center gap-2 text-sm font-semibold">
                                        Instruksi Pembayaran
                                    </a>
                                </div>
                            @endif
                        @else
                            @auth
                                <a href="{{ route('student.checkout', $course) }}" class="btn-cta w-full py-3.5 text-center flex items-center justify-center gap-2 text-sm font-semibold">
                                    Beli Kursus Sekarang
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary w-full py-3.5 text-center flex items-center justify-center gap-2 text-sm font-semibold">
                                    Masuk untuk Membeli
                                </a>
                            @endauth
                        @endif

                        <!-- Feature list -->
                        <div class="space-y-3 pt-4 border-t border-[#D6EAFF] text-xs text-[#53555B]">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Akses penuh seumur hidup</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Kuis interaktif pilihan ganda</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Poin XP & kenaikan level</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Sertifikat kelulusan resmi terverifikasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
