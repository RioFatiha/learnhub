@extends('layouts.app')

@section('title', $lesson->title . ' - ' . $course->title . ' - Jagoan IT')

@section('content')
<div class="min-h-screen bg-[#F0F7FF] flex flex-col">
    <!-- Top Learning Room Navbar -->
    <header class="bg-[#FDFDFD] border-b border-[#D6EAFF] px-4 sm:px-6 py-3.5 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            @if(!($mustSubmitReview ?? false))
                <a href="{{ ($isCourseCompleted ?? false) ? route('student.dashboard') : route('student.courses') }}" class="p-2 rounded-lg bg-[#F0F7FF] text-[#161619] hover:text-[#001623] hover:bg-[#EBEBED] transition-colors" title="{{ ($isCourseCompleted ?? false) ? 'Kembali ke Dashboard' : 'Kembali ke Kursus Saya' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
            @else
                <span class="p-2 rounded-lg bg-amber-50 border border-amber-200 text-amber-700" title="Berikan rating dan ulasan terlebih dahulu">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
            @endif
            <div>
                <span class="text-[11px] font-semibold text-[#007CB1] block truncate max-w-xs sm:max-w-md">
                    {{ $course->title }}
                </span>
                <h1 class="text-sm font-bold text-[#001623] truncate max-w-xs sm:max-w-md">
                    {{ $lesson->title }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($enrollment)
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F0F7FF] border border-[#D6EAFF] text-xs text-[#161619]">
                    <span>Progres:</span>
                    <span class="font-bold text-[#001623]">{{ $enrollment->getProgressPercentage() }}%</span>
                </div>
            @endif

            <!-- Mobile Curriculum Sidebar Toggle -->
            <label for="curriculum-toggle" class="lg:hidden btn-secondary text-xs px-3 py-1.5 cursor-pointer">
                Kurikulum
            </label>
        </div>
    </header>

    <!-- Main Container: Sidebar Kurikulum + Content Area -->
    <div class="flex-1 flex overflow-hidden relative">
        <!-- Curriculum Toggle for Mobile -->
        <input type="checkbox" id="curriculum-toggle" class="hidden peer">
        <label for="curriculum-toggle" class="fixed inset-0 bg-white/90 z-30 hidden peer-checked:block lg:peer-checked:hidden cursor-pointer"></label>

        <!-- Left Curriculum Sidebar (Fixed / Desktop 80 cols) -->
        <aside class="fixed inset-y-0 left-0 top-14 z-40 w-80 bg-[#FDFDFD] border-r border-[#D6EAFF] transform -translate-x-full transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-auto lg:h-[calc(100vh-3.5rem)] flex flex-col shrink-0 peer-checked:translate-x-0">
            <div class="p-4 border-b border-[#D6EAFF] flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#333438] font-heading">
                    Daftar Kurikulum
                </h2>
                <span class="text-xs text-[#333438] font-medium">
                    {{ $allLessons->count() }} Pelajaran
                </span>
            </div>

            <div class="flex-1 overflow-y-auto p-3 space-y-4">
                @foreach($course->chapters as $cIndex => $chapter)
                    <div class="space-y-1">
                        <div class="px-2 py-1.5 text-xs font-semibold text-[#161619] flex items-center gap-1.5">
                            <span class="text-[#007CB1] font-bold">Bab {{ $cIndex + 1 }}:</span>
                            <span class="truncate">{{ $chapter->title }}</span>
                        </div>

                        <div class="space-y-0.5">
                            @foreach($chapter->lessons as $chLesson)
                                @php
                                    $isActive = $chLesson->id === $lesson->id;
                                    $isItemDone = in_array($chLesson->id, $completedLessonIds);
                                @endphp
                                <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $chLesson->id]) }}"
                                   class="menu-link flex items-center justify-between px-3 py-2 rounded-lg text-xs {{ $isActive ? 'bg-[#D6EAFF] text-[#001623] font-semibold border-l-2 border-primary-500' : 'text-[#161619] hover:text-[#001623] hover:bg-[#F0F7FF]' }}">
                                    <div class="flex items-center gap-2.5 truncate">
                                        @if($isItemDone)
                                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        @else
                                            <span class="w-4 h-4 rounded-full border border-[#C2C3C7] shrink-0 flex items-center justify-center text-[9px] text-[#333438]">
                                                {{ $loop->iteration }}
                                            </span>
                                        @endif
                                        <span class="truncate">{{ $chLesson->title }}</span>
                                    </div>

                                    @if($chLesson->quiz)
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200 shrink-0 ml-2">
                                            Kuis
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>

        <!-- Right Content Area -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-8 lg:p-10 space-y-8 bg-[#F0F7FF]">
            <div class="max-w-4xl mx-auto space-y-8 scroll-animate">
                <!-- Lesson Header -->
                <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-[#F0F7FF] text-[#161619] border border-[#D6EAFF]">
                            {{ $lesson->chapter->title ?? 'Bab' }}
                        </span>
                        @if($isCompleted)
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Selesai
                            </span>
                        @endif
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold font-heading text-[#001623]">
                        {{ $lesson->title }}
                    </h2>
                </div>

                <!-- Lesson Contents (Text, Image, Video) -->
                @if($lesson->contents->count() > 0)
                    <div class="space-y-6">
                        @foreach($lesson->contents as $content)
                            <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
                                @if($content->content_type === 'video' && $content->video_url)
                                    <div class="aspect-video w-full rounded-xl overflow-hidden bg-black border border-[#D6EAFF]">
                                        <iframe src="{{ $content->youtube_embed_url }}"
                                                class="w-full h-full"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                @elseif($content->content_type === 'image' && $content->image_path)
                                    <div class="rounded-xl overflow-hidden border border-[#D6EAFF] bg-[#F0F7FF]">
                                        <img src="{{ asset('storage/' . $content->image_path) }}" alt="Materi" class="w-full h-auto object-cover">
                                    </div>
                                @endif

                                @if($content->body_text)
                                    <div class="prose prose-invert max-w-none text-sm sm:text-base leading-relaxed text-[#00354F] whitespace-pre-line">
                                        {{ $content->body_text }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] text-center text-[#333438] text-sm">
                        Materi pelajaran ini sedang dalam proses penyusunan konten.
                    </div>
                @endif

                <!-- Quiz Card if attached to this lesson -->
                @if($lesson->quiz)
                    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-700 border border-purple-200 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#007CB1] block">Kuis Evaluasi Modul</span>
                                <h3 class="text-base font-bold text-[#001623]">{{ $lesson->quiz->title }}</h3>
                                <p class="text-xs text-[#333438] mt-0.5">Skor kelulusan minimal: {{ $lesson->quiz->passing_score }}% • Dapatkan +50 XP</p>
                            </div>
                        </div>

                        <a href="{{ route('student.quizzes.show', ['course' => $course->slug, 'lesson' => $lesson->id, 'quiz' => $lesson->quiz->id]) }}" class="btn-primary text-xs sm:text-sm px-6 py-2.5 shrink-0 self-start sm:self-auto">
                            Mulai Kuis
                        </a>
                    </div>
                @endif

                <!-- Bottom Navigation & Action Bar -->
                <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        @if($previousLesson)
                            <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $previousLesson->id]) }}" class="btn-secondary text-xs px-4 py-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                                Pelajaran Sebelumnya
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                        @if($enrollment && !$isCompleted && (!$lesson->quiz || ($hasStartedQuiz ?? false)))
                            <form method="POST" action="{{ route('student.lessons.complete', ['course' => $course->slug, 'lesson' => $lesson->id]) }}">
                                @csrf
                                <button type="submit" class="btn-primary text-xs px-5 py-2.5 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Tandai Selesai (+25 XP)
                                </button>
                            </form>
                        @endif

                        @if($nextLesson)
                            <a href="{{ route('student.courses.learn', ['course' => $course->slug, 'lesson' => $nextLesson->id]) }}" class="btn-secondary text-xs px-4 py-2 flex items-center gap-2">
                                Pelajaran Berikutnya
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Review Section: Hanya tampil di akhir pembelajaran setelah kursus selesai 100% -->
                @if($enrollment && ($isCourseCompleted ?? false))
                    <div id="course-review-section" class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border-2 {{ ($mustSubmitReview ?? false) ? 'border-[#007CB1] shadow-lg' : 'border-[#D6EAFF]' }} space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-[#007CB1] block">Akhir Pembelajaran</span>
                                <h3 class="text-lg font-bold font-heading text-[#001623] mt-0.5">
                                    {{ $existingReview ? 'Rating & Ulasan Anda' : 'Selamat! Anda Telah Menyelesaikan Kursus 🎉' }}
                                </h3>
                            </div>
                            @if($existingReview)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Ulasan Telah Dikirim
                                </span>
                            @endif
                        </div>

                        @if(!$existingReview)
                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">
                                Silakan berikan <strong>rating bintang dan ulasan</strong> untuk kursus ini terlebih dahulu sebelum kembali ke dashboard.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('student.reviews.store', $course) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-[#001623] mb-2">Penilaian Bintang (1 - 5) <span class="text-rose-600">*</span></label>
                                <div class="flex flex-wrap items-center gap-3">
                                    @for($s = 5; $s >= 1; $s--)
                                        <label class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] cursor-pointer text-xs font-semibold text-[#001623] hover:border-[#007CB1] transition-colors">
                                            <input type="radio" name="rating" value="{{ $s }}" required {{ old('rating', $existingReview?->rating ?? 5) == $s ? 'checked' : '' }} class="text-primary-600 focus:ring-0">
                                            <span>{{ $s }} ⭐</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating')
                                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="comment" class="block text-xs font-semibold text-[#001623] mb-1.5">Ulasan Pembelajaran <span class="text-rose-600">*</span></label>
                                <textarea name="comment" id="comment" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#D6EAFF] text-[#001623] placeholder-[#53555B] text-xs font-medium focus:outline-none focus:border-[#007CB1]" placeholder="Bagikan pengalaman belajarmu di kursus ini...">{{ old('comment', $existingReview?->comment) }}</textarea>
                                @error('comment')
                                    <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                                <button type="submit" class="btn-primary text-xs sm:text-sm px-5 py-2.5">
                                    {{ $existingReview ? 'Perbarui Ulasan' : 'Kirim Rating & Ulasan' }}
                                </button>

                                @if($existingReview)
                                    <a href="{{ route('student.dashboard') }}" class="btn-secondary text-xs sm:text-sm px-5 py-2.5">
                                        Kembali ke Dashboard
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
