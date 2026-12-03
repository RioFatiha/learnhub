@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Admin')

@section('content')
<div class="space-y-8 scroll-animate">
    {{-- Welcome Banner --}}
    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#007CB1]">Panel Administrator</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold font-heading text-[#001623] mt-1">
                    Halo, {{ Auth::user()?->name ?? 'Admin' }}! 👋
                </h2>
                <p class="text-sm text-[#161619] mt-1 max-w-xl">
                    Kelola verifikasi pembayaran siswa, terbitkan sertifikat kelulusan, dan pantau direktori siswa Jagoan IT.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.transactions.index') }}" class="btn-primary text-xs bg-purple-600 hover:bg-purple-500">
                    Periksa Transaksi
                </a>
                <a href="{{ route('admin.certificates.index') }}" class="btn-secondary text-xs">
                    Kelola Sertifikat
                </a>
                <a href="{{ route('admin.students.index') }}" class="btn-secondary text-xs">
                    Data Siswa
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Pendapatan --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Total Pendapatan</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-[#333438] mt-1">Dari transaksi disetujui</p>
        </div>

        {{-- Perlu Verifikasi --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Perlu Verifikasi</span>
                <div class="w-8 h-8 rounded-lg bg-amber-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">{{ $pendingPaymentsCount }}</p>
            <p class="text-xs text-[#333438] mt-1">Pembayaran menunggu verifikasi</p>
        </div>

        {{-- Sertifikat Diterbitkan --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-300">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Sertifikat Terbit</span>
                <div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">{{ number_format($totalCertificates) }}</p>
            <p class="text-xs text-[#333438] mt-1">Sertifikat kelulusan siswa</p>
        </div>

        {{-- Total Siswa --}}
        <div class="p-5 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] scroll-animate delay-400">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#333438]">Total Siswa</span>
                <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold font-heading text-[#001623]">{{ number_format($totalStudents) }}</p>
            <p class="text-xs text-[#333438] mt-1">Akun siswa terdaftar</p>
        </div>
    </div>

    {{-- Two Columns: Recent Orders & Recent Certificates --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Transaksi Terbaru --}}
        <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold font-heading text-[#001623]">Transaksi Pembayaran Terbaru</h3>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-semibold text-[#007CB1] hover:text-purple-700">
                    Lihat Semua →
                </a>
            </div>

            @if($recentOrders->count() > 0)
                <div class="divide-y divide-[#D6EAFF]">
                    @foreach($recentOrders as $order)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-[#001623]">{{ $order->user->name ?? 'Pengguna' }}</p>
                                <p class="text-[11px] text-[#333438]">
                                    {{ $order->order_number }} • Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    @if($order->status === 'approved') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($order->status === 'rejected') bg-rose-50 text-rose-700 border border-rose-200
                                    @else bg-amber-50 text-amber-700 border border-amber-200 @endif">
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
                <p class="text-xs text-[#333438] py-6 text-center">Belum ada transaksi pembayaran.</p>
            @endif
        </div>

        {{-- Sertifikat Terbaru --}}
        <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold font-heading text-[#001623]">Sertifikat Terbaru Diterbitkan</h3>
                <a href="{{ route('admin.certificates.index') }}" class="text-xs font-semibold text-[#007CB1] hover:text-purple-700">
                    Lihat Semua →
                </a>
            </div>

            @if($recentCertificates->count() > 0)
                <div class="divide-y divide-[#D6EAFF]">
                    @foreach($recentCertificates as $cert)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-[#001623]">{{ $cert->enrollment->user->name ?? 'Siswa' }}</p>
                                <p class="text-[11px] text-[#333438]">
                                    {{ $cert->enrollment->course->title ?? 'Kursus' }} • No: {{ $cert->certificate_number }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] text-[#333438]">
                                    {{ $cert->issued_at ? $cert->issued_at->format('d M Y') : '-' }}
                                </span>
                                <a href="{{ Storage::url($cert->file_path) }}" target="_blank" class="btn-secondary text-[11px] px-2.5 py-1">
                                    Lihat PDF
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-[#333438] py-6 text-center">Belum ada sertifikat diterbitkan.</p>
            @endif
        </div>
    </div>
</div>
@endsection
