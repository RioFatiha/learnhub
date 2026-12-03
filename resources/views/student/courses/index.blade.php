@extends('layouts.student')

@section('title', 'Kursus Saya - Jagoan IT')
@section('header_title', 'Kursus Saya')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Kursus yang Anda Ikuti</h2>
            <p class="text-xs text-[#333438] mt-1">Akses materi dan kuis kapan saja dengan masa akses seumur hidup.</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn-primary text-xs shrink-0 self-start sm:self-auto">
            Jelajahi Kursus Lain
        </a>
    </div>

    @if($enrollments->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($enrollments as $enrollment)
                @php
                    $course = $enrollment->course;
                    $progress = $enrollment->getProgressPercentage();
                @endphp
                <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] flex flex-col justify-between space-y-4 hover:border-[#D6EAFF] transition-colors">
                    <div>
                        <div class="aspect-video w-full rounded-xl bg-[#F0F7FF] overflow-hidden border border-[#D6EAFF] mb-4">
                            @if($course->thumbnail)
                                <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[#007CB1]">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <span class="text-[11px] font-semibold text-[#007CB1] uppercase tracking-wider block">
                            {{ $course->category->name }}
                        </span>
                        <h3 class="text-base font-bold text-[#001623] mt-1 leading-snug">
                            {{ $course->title }}
                        </h3>
                    </div>

                    <div class="space-y-4 pt-3 border-t border-[#D6EAFF]">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#333438]">Progres Belajar</span>
                                <span class="font-bold text-[#001623]">{{ $progress }}%</span>
                            </div>
                            <div class="w-full bg-[#F0F7FF] rounded-full h-2 overflow-hidden">
                                <div class="bg-primary-500 h-full rounded-full" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('student.courses.learn', $course) }}" class="btn-primary w-full text-xs py-2.5 text-center flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Lanjutkan Belajar
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $enrollments->links() }}
        </div>
    @else
        <div class="p-12 text-center rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
            <h3 class="text-base font-bold text-[#001623]">Belum Ada Kursus</h3>
            <p class="text-xs text-[#333438] mt-1 max-w-sm mx-auto">
                Anda belum terdaftar pada kursus apapun. Kunjungi katalog untuk menemukan kursus favorit Anda.
            </p>
            <div class="mt-4">
                <a href="{{ route('courses.index') }}" class="btn-primary text-xs px-4 py-2">
                    Jelajahi Katalog
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
