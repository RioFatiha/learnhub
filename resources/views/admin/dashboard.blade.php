@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Admin')

@section('content')
<div class="space-y-8 scroll-animate">
    {{-- Welcome Banner --}}
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-primary-400">Selamat Datang</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold font-heading text-white mt-1">
                    Halo, {{ Auth::user()?->name ?? 'Admin' }}! 👋
                </h2>
                <p class="text-sm text-dark-300 mt-1 max-w-xl">
                    Pantau aktivitas platform, persetujuan transaksi, katalog materi, dan kemajuan siswa LearnHub.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.courses.create') }}" class="btn-primary text-xs">
                    + Tambah Kursus
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="btn-secondary text-xs">
                    Periksa Transaksi
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-dark-900 border border-dark-800 scroll-animate delay-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-dark-400">Total Siswa</span>
                <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-white">{{ number_format($totalStudents) }}</p>
            <p class="text-xs text-dark-400 mt-1">Siswa terdaftar aktif</p>
        </div>

        <div class="p-5 rounded-2xl bg-dark-900 border border-dark-800 scroll-animate delay-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-dark-400">Total Kursus</span>
                <div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-white">{{ $totalCourses }}</p>
            <p class="text-xs text-dark-400 mt-1">{{ $totalLessons }} total materi pelajaran</p>
        </div>

        <div class="p-5 rounded-2xl bg-dark-900 border border-dark-800 scroll-animate delay-300">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-dark-400">Total Pendapatan</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-dark-400 mt-1">Dari transaksi disetujui</p>
        </div>

        <div class="p-5 rounded-2xl bg-dark-900 border border-dark-800 scroll-animate delay-400">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-dark-400">Perlu Verifikasi</span>
                <div class="w-8 h-8 rounded-lg bg-amber-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-white">{{ $pendingPaymentsCount }}</p>
            <p class="text-xs text-dark-400 mt-1">Pembayaran menunggu respon</p>
        </div>
    </div>

    {{-- Two Columns: Recent Orders & Recent Courses --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Transaksi Terbaru --}}
        <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold font-heading text-white">Transaksi Terbaru</h3>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-semibold text-primary-400 hover:text-primary-300">
                    Lihat Semua →
                </a>
            </div>

            @if($recentOrders->count() > 0)
                <div class="divide-y divide-dark-800">
                    @foreach($recentOrders as $order)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-white">{{ $order->user->name ?? 'Pengguna' }}</p>
                                <p class="text-[11px] text-dark-400">
                                    {{ $order->order_number }} • Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    @if($order->status === 'approved') bg-emerald-900 text-emerald-200 border border-emerald-700
                                    @elseif($order->status === 'rejected') bg-red-900 text-red-200 border border-red-700
                                    @else bg-amber-900 text-amber-200 border border-amber-700 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                                <a href="{{ route('admin.transactions.show', $order->id) }}" class="btn-secondary text-[11px] px-2.5 py-1">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-dark-400 py-4 text-center">Belum ada transaksi.</p>
            @endif
        </div>

        {{-- Kursus Terbaru --}}
        <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold font-heading text-white">Kursus Terbaru</h3>
                <a href="{{ route('admin.courses.index') }}" class="text-xs font-semibold text-primary-400 hover:text-primary-300">
                    Lihat Semua →
                </a>
            </div>

            @if($recentCourses->count() > 0)
                <div class="divide-y divide-dark-800">
                    @foreach($recentCourses as $course)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-white">{{ $course->title }}</p>
                                <p class="text-[11px] text-dark-400">
                                    {{ $course->category->name ?? '-' }} • {{ $course->enrollments_count }} siswa terdaftar
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-dark-800 text-dark-300 border border-dark-700">
                                    {{ ucfirst($course->status) }}
                                </span>
                                <a href="{{ route('admin.courses.manage', $course->slug) }}" class="btn-primary text-[11px] px-2.5 py-1">
                                    Kurikulum
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-dark-400 py-4 text-center">Belum ada kursus.</p>
            @endif
        </div>
    </div>
</div>
@endsection
