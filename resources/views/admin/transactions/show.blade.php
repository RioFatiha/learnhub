@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $order->order_number)
@section('header_title', 'Detail & Verifikasi Transaksi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 scroll-animate">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.transactions.index') }}" class="btn-secondary text-xs">
            ← Kembali ke Daftar Transaksi
        </a>
        <span class="px-3 py-1 rounded-full text-xs font-bold
            @if($order->status === 'approved') bg-emerald-900 text-emerald-200 border border-emerald-700
            @elseif($order->status === 'rejected') bg-red-900 text-red-200 border border-red-700
            @elseif($order->status === 'waiting_verification') bg-primary-900 text-primary-200 border border-primary-700
            @else bg-amber-900 text-amber-200 border border-amber-700 @endif">
            Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Detail Pesanan & Siswa --}}
        <div class="space-y-6">
            <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
                <h3 class="text-sm font-bold font-heading text-white border-b border-dark-800 pb-2">Informasi Pesanan</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1">
                        <span class="text-dark-400">Nomor Pesanan</span>
                        <span class="font-mono text-white font-semibold">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-dark-400">Waktu Pembelian</span>
                        <span class="text-dark-200">{{ $order->created_at->format('d M Y, H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-dark-400">Total Tagihan</span>
                        <span class="text-sm font-bold text-accent-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
                <h3 class="text-sm font-bold font-heading text-white border-b border-dark-800 pb-2">Informasi Siswa</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1">
                        <span class="text-dark-400">Nama Siswa</span>
                        <span class="text-white font-semibold">{{ $order->user->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-dark-400">Email</span>
                        <span class="text-dark-200">{{ $order->user->email ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-dark-400">Bergabung</span>
                        <span class="text-dark-400">{{ $order->user->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-3">
                <h3 class="text-sm font-bold font-heading text-white border-b border-dark-800 pb-2">Kursus yang Dibeli</h3>
                @foreach($order->orderItems as $item)
                    <div class="flex items-center justify-between text-xs">
                        <div>
                            <p class="font-semibold text-white">{{ $item->course->title ?? '-' }}</p>
                            <p class="text-[11px] text-dark-400">{{ $item->course->category->name ?? '-' }} • {{ ucfirst($item->course->level ?? '') }}</p>
                        </div>
                        <span class="font-semibold text-white">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Bukti Pembayaran & Aksi --}}
        <div class="space-y-6">
            <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
                <h3 class="text-sm font-bold font-heading text-white border-b border-dark-800 pb-2">Bukti Pembayaran QRIS</h3>
                
                @if($order->payment && $order->payment->proof_image)
                    <div>
                        <a href="{{ asset('storage/' . $order->payment->proof_image) }}" target="_blank" class="block group relative overflow-hidden rounded-xl border border-dark-700 bg-dark-800">
                            <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Pembayaran" class="w-full max-h-72 object-contain group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-dark-950/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-xs text-white font-semibold transition-opacity">
                                Klik untuk melihat ukuran penuh ↗
                            </div>
                        </a>
                    </div>
                @else
                    <div class="p-8 text-center rounded-xl bg-dark-800 border border-dark-700 text-xs text-dark-400">
                        Siswa belum mengunggah file bukti pembayaran.
                    </div>
                @endif

                @if($order->payment)
                    <div class="space-y-1 text-xs pt-2">
                        <div class="flex justify-between">
                            <span class="text-dark-400">Metode:</span>
                            <span class="font-semibold text-white uppercase">{{ $order->payment->payment_method }}</span>
                        </div>
                        @if($order->payment->paid_at)
                            <div class="flex justify-between">
                                <span class="text-dark-400">Waktu Konfirmasi:</span>
                                <span class="text-dark-200">{{ $order->payment->paid_at->format('d M Y, H:i') }}</span>
                            </div>
                        @endif
                        @if($order->payment->notes)
                            <div class="pt-2">
                                <span class="text-dark-400 block mb-1">Catatan Siswa:</span>
                                <p class="p-2.5 rounded bg-dark-800 text-dark-300 text-[11px]">{{ $order->payment->notes }}</p>
                            </div>
                        @endif
                        @if($order->payment->verifier)
                            <div class="flex justify-between pt-2 border-t border-dark-800 text-[11px] text-dark-400">
                                <span>Diverifikasi oleh:</span>
                                <span class="text-white">{{ $order->payment->verifier->name }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Tombol Aksi Verifikasi --}}
            <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
                <h3 class="text-sm font-bold font-heading text-white mb-2">Tindakan Admin</h3>
                
                @if($order->status !== 'approved')
                    <form method="POST" action="{{ route('admin.transactions.approve', $order->id) }}">
                        @csrf
                        <button type="submit" class="btn-success w-full py-2.5 text-xs font-bold" onclick="return confirm('Setujui transaksi ini dan berikan akses kursus kepada siswa?');">
                            ✓ Setujui Pembayaran (Beri Akses Kursus)
                        </button>
                    </form>
                @else
                    <div class="p-3 rounded-lg bg-emerald-950/60 border border-emerald-700 text-emerald-200 text-xs text-center font-semibold">
                        ✓ Transaksi ini telah disetujui. Siswa sudah memiliki enrollment aktif seumur hidup.
                    </div>
                @endif

                @if($order->status !== 'rejected')
                    <form method="POST" action="{{ route('admin.transactions.reject', $order->id) }}">
                        @csrf
                        <button type="submit" class="btn-danger w-full py-2.5 text-xs font-bold" onclick="return confirm('Tolak transaksi ini?');">
                            ✕ Tolak Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
