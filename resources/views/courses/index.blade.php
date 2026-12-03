@extends('layouts.app')

@section('title', 'Katalog Kursus - Jagoan IT')

@section('content')
<div class="bg-gradient-to-b from-[#F0F7FF] via-white to-white min-h-screen">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <!-- Header -->
    <div class="max-w-2xl mb-8 scroll-animate">
        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-[#001623] tracking-tight">
            Katalog <span class="text-[#007CB1]">Kursus</span>
        </h1>
        <p class="text-[#53555B] mt-2 text-sm sm:text-base">
            Pilih kursus yang sesuai dengan minat dan target karir teknologi Anda.
        </p>
    </div>

    <!-- Filters & Search Form -->
    <form method="GET" action="{{ route('courses.index') }}" class="mb-10 space-y-4 scroll-animate">
        <div class="p-4 sm:p-5 rounded-[20px] bg-[#FDFDFD] border border-[#D6EAFF] shadow-[0_8px_30px_rgba(0,124,177,0.06)] space-y-4">
            <!-- Search & Quick Filters -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Search Input -->
                <div class="md:col-span-5 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#767880]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari judul atau topik kursus..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-[#F0F7FF]/50 border border-[#D6EAFF] text-[#001623] placeholder-[#9B9CA3] text-sm focus:outline-none focus:border-[#007CB1] focus:ring-2 focus:ring-[#007CB1]/20 transition-colors">
                </div>

                <!-- Category Dropdown -->
                <div class="md:col-span-3">
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F0F7FF]/50 border border-[#D6EAFF] text-[#001623] text-sm focus:outline-none focus:border-[#007CB1]">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Level Dropdown -->
                <div class="md:col-span-2">
                    <select name="level" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F0F7FF]/50 border border-[#D6EAFF] text-[#001623] text-sm focus:outline-none focus:border-[#007CB1]">
                        <option value="">Semua Level</option>
                        <option value="pemula" {{ request('level') === 'pemula' ? 'selected' : '' }}>Pemula</option>
                        <option value="menengah" {{ request('level') === 'menengah' ? 'selected' : '' }}>Menengah</option>
                        <option value="mahir" {{ request('level') === 'mahir' ? 'selected' : '' }}>Mahir</option>
                    </select>
                </div>

                <!-- Sort Dropdown -->
                <div class="md:col-span-2">
                    <select name="sort" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F0F7FF]/50 border border-[#D6EAFF] text-[#001623] text-sm focus:outline-none focus:border-[#007CB1]">
                        <option value="terbaru" {{ request('sort') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="populer" {{ request('sort') === 'populer' ? 'selected' : '' }}>Terpopuler</option>
                        <option value="termurah" {{ request('sort') === 'termurah' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="termahal" {{ request('sort') === 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex items-center justify-between pt-2 border-t border-[#D6EAFF]">
                <p class="text-xs text-[#53555B]">
                    Menampilkan <span class="font-semibold text-[#00354F]">{{ $courses->total() }}</span> kursus tersedia
                </p>
                <div class="flex items-center gap-2">
                    @if(request()->anyFilled(['q', 'category', 'level', 'sort']))
                        <a href="{{ route('courses.index') }}" class="text-xs text-[#53555B] hover:text-[#001623] px-3 py-1.5 rounded-lg border border-[#D6EAFF] hover:bg-[#F0F7FF] transition-colors">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit" class="btn-primary text-xs px-4 py-1.5 cursor-pointer">
                        Terapkan
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Course Grid -->
    @if($courses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $courses->links() }}
        </div>
    @else
        <div class="p-12 text-center rounded-[20px] bg-[#FDFDFD] border border-[#D6EAFF] shadow-sm scroll-animate">
            <div class="w-16 h-16 rounded-2xl bg-[#F0F7FF] text-[#007CB1] mx-auto flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold font-heading text-[#001623]">Tidak ada kursus yang cocok</h3>
            <p class="text-sm text-[#53555B] mt-1 max-w-sm mx-auto">
                Coba ubah kata kunci pencarian atau bersihkan filter yang dipilih.
            </p>
            <div class="mt-5">
                <a href="{{ route('courses.index') }}" class="btn-secondary text-xs px-4 py-2">
                    Lihat Semua Kursus
                </a>
            </div>
        </div>
    @endif
</div>
</div>
@endsection
