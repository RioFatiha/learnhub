@props(['course'])

@php
    // Safe extraction whether $course is Eloquent model or array/object
    $id = is_array($course) ? ($course['id'] ?? null) : ($course->id ?? null);
    $slug = is_array($course) ? ($course['slug'] ?? $id) : ($course->slug ?? $id);
    $title = is_array($course) ? ($course['title'] ?? 'Kursus Tanpa Judul') : ($course->title ?? 'Kursus Tanpa Judul');
    
    // Description
    $descRaw = is_array($course) 
        ? ($course['short_description'] ?? $course['description'] ?? '') 
        : ($course->short_description ?? $course->description ?? '');
    $shortDesc = \Illuminate\Support\Str::limit(strip_tags($descRaw), 85);

    // Thumbnail URL resolution
    $thumbnail = is_array($course) ? ($course['thumbnail'] ?? null) : ($course->thumbnail ?? null);
    if ($thumbnail) {
        $thumbnailUrl = str_starts_with($thumbnail, 'http') ? $thumbnail : asset('storage/' . $thumbnail);
    } else {
        $thumbnailUrl = null;
    }

    // Category Name
    if (is_array($course)) {
        $categoryName = is_array($course['category'] ?? null) ? ($course['category']['name'] ?? 'Umum') : ($course['category'] ?? 'Umum');
    } else {
        $categoryName = $course->category->name ?? ($course->category ?? 'Umum');
    }

    // Level & Color code
    $levelRaw = is_array($course) ? ($course['level'] ?? 'pemula') : ($course->level ?? 'pemula');
    $levelKey = strtolower($levelRaw);
    $levelLabels = [
        'beginner' => 'Pemula',
        'pemula' => 'Pemula',
        'intermediate' => 'Menengah',
        'menengah' => 'Menengah',
        'advanced' => 'Mahir',
        'mahir' => 'Mahir',
        'all' => 'Semua Level',
        'all_levels' => 'Semua Level',
        'semua level' => 'Semua Level',
    ];
    $levelLabel = $levelLabels[$levelKey] ?? ucfirst($levelRaw);

    $levelClasses = match($levelKey) {
        'beginner', 'pemula' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'intermediate', 'menengah' => 'bg-[#D6EAFF] text-[#00577E] border-[#7EC7FF]',
        'advanced', 'mahir' => 'bg-purple-50 text-purple-700 border-purple-200',
        default => 'bg-[#EBEBED] text-[#53555B] border-[#C2C3C7]'
    };

    // Price
    $price = is_array($course) ? ($course['price'] ?? 0) : ($course->price ?? 0);
    $isFree = ((int) $price) === 0;

    // Stats
    $lessonsCount = is_array($course) 
        ? ($course['lessons_count'] ?? (isset($course['lessons']) ? count($course['lessons']) : 0))
        : ($course->lessons_count ?? (isset($course->lessons) ? $course->lessons->count() : 0));

    $rating = is_array($course)
        ? ($course['rating'] ?? 5.0)
        : ($course->rating ?? $course->average_rating ?? $course->reviews_avg_rating ?? 5.0);
    $ratingFormatted = number_format((float) $rating, 1);

    // XP Reward
    $xp = is_array($course) ? ($course['xp_reward'] ?? null) : ($course->xp_reward ?? null);

    // Course URL
    $courseUrl = Route::has('courses.show') ? route('courses.show', $slug) : url('/courses/' . $slug);
@endphp

<div class="scroll-animate card-hover bg-[#FDFDFD] border border-[#D6EAFF] rounded-[20px] overflow-hidden flex flex-col group h-full shadow-[0_8px_30px_rgba(0,124,177,0.06)]">
    <!-- Thumbnail Container -->
    <a href="{{ $courseUrl }}" class="relative block aspect-video overflow-hidden bg-[#F0F7FF]">
        @if($thumbnailUrl)
            <img src="{{ $thumbnailUrl }}"
                 alt="{{ $title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
        @else
            <!-- Light ocean placeholder -->
            <div class="w-full h-full bg-gradient-to-br from-[#D6EAFF] to-[#F0F7FF] flex items-center justify-center group-hover:scale-105 transition-transform duration-500">
                <svg class="w-12 h-12 text-[#007CB1]/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
        @endif

        <!-- Subtle overlay -->
        <div class="absolute inset-0 bg-[#001623]/10 group-hover:opacity-0 transition-opacity"></div>

        <!-- Badges on top -->
        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 z-10">
            <!-- Category Badge (Top Left) -->
            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/90 backdrop-blur-md text-[#00577E] border border-[#D6EAFF] shadow-sm truncate max-w-[140px]">
                {{ $categoryName }}
            </span>

            <!-- Level Badge (Top Right) -->
            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold border backdrop-blur-md shadow-sm shrink-0 {{ $levelClasses }}">
                {{ $levelLabel }}
            </span>
        </div>

        @if($xp)
            <!-- XP Pill Overlay (Bottom Right of Image) -->
            <div class="absolute bottom-2.5 right-3 z-10">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/95 backdrop-blur-md text-[#ED7634] border border-[#ED7634]/30 shadow-sm">
                    <svg class="w-3.5 h-3.5 fill-[#ED7634] text-[#ED7634]" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    +{{ $xp }} XP
                </span>
            </div>
        @endif
    </a>

    <!-- Card Content -->
    <div class="p-5 flex-1 flex flex-col justify-between">
        <div class="space-y-2">
            <!-- Title -->
            <h3 class="font-heading font-bold text-[#001623] text-base sm:text-lg group-hover:text-[#007CB1] transition-colors line-clamp-2 leading-snug">
                <a href="{{ $courseUrl }}">
                    {{ $title }}
                </a>
            </h3>

            <!-- Short Description -->
            @if($shortDesc)
                <p class="text-[#53555B] text-xs sm:text-sm line-clamp-2 leading-relaxed">
                    {{ $shortDesc }}
                </p>
            @endif
        </div>

        <div class="pt-4 mt-4 border-t border-[#D6EAFF]/70 space-y-3">
            <!-- Stats: Lessons & Rating -->
            <div class="flex items-center justify-between text-xs text-[#53555B]">
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#007CB1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span>{{ $lessonsCount }} Pelajaran</span>
                </div>

                <div class="flex items-center gap-1 text-[#ED7634] font-semibold">
                    <svg class="w-4 h-4 fill-[#FFCD0F] text-[#FFCD0F]" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <span>{{ $ratingFormatted }}</span>
                </div>
            </div>

            <!-- Price & Action Button -->
            <div class="flex items-center justify-between pt-1">
                <div>
                    @if($isFree)
                        <span class="text-base font-bold text-emerald-600">Gratis</span>
                    @else
                        <span class="text-base sm:text-lg font-bold text-[#00354F] font-heading">
                            Rp {{ number_format((float) $price, 0, ',', '.') }}
                        </span>
                    @endif
                </div>

                <a href="{{ $courseUrl }}"
                   class="inline-flex items-center gap-1 text-xs font-semibold text-[#007CB1] hover:text-[#00577E] group-hover:translate-x-0.5 transition-all">
                    <span>Lihat Detail</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
