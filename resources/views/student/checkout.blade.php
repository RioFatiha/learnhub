@extends('layouts.student')

@section('title', 'Checkout Kursus - LearnHub')
@section('header_title', 'Checkout Kursus')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 scroll-animate">
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800">
        <h2 class="text-xl font-bold font-heading text-white">Ringkasan Pesanan</h2>
        <p class="text-xs text-dark-400 mt-1">Periksa detail kursus sebelum melanjutkan ke pembayaran.</p>

        <div class="mt-6 pt-6 border-t border-dark-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-xl bg-dark-800 shrink-0 overflow-hidden border border-dark-700">
                    @if($course->thumbnail)
                        <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-primary-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    @endif
                </div>

                <div>
                    <span class="text-[11px] font-semibold text-primary-400 uppercase tracking-wider block">
                        {{ $course->category->name }}
                    </span>
                    <h3 class="text-base font-bold text-white mt-0.5">
                        {{ $course->title }}
                    </h3>
                    <div class="flex items-center gap-2 mt-1 text-xs text-dark-400">
                        <span>Level {{ ucfirst($course->level) }}</span>
                        <span>•</span>
                        <span>Akses Seumur Hidup</span>
                    </div>
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-xs text-dark-400 block font-medium">Harga Kursus:</span>
                <span class="text-2xl font-bold font-heading text-white">
                    {{ $course->getFormattedPrice() }}
                </span>
            </div>
        </div>

        <!-- Simulation Warning Banner (Solid style) -->
        <div class="mt-8 p-4 rounded-xl bg-amber-900 border border-amber-700 text-amber-200 text-xs sm:text-sm flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <span class="font-bold block">Simulasi Pembayaran QRIS</span>
                LearnHub MVP menggunakan sistem pembayaran simulasi. Anda tidak akan dikenakan biaya riil. Setelah konfirmasi dikirimkan, admin akan memverifikasi dan membuka akses kursus Anda.
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-dark-800 flex items-center justify-between">
            <a href="{{ route('courses.show', $course) }}" class="btn-secondary text-xs sm:text-sm">
                Batal
            </a>

            <form method="POST" action="{{ route('student.checkout.store', $course) }}">
                @csrf
                <button type="submit" class="btn-primary text-xs sm:text-sm px-6 py-2.5">
                    Lanjutkan ke Pembayaran QRIS
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
