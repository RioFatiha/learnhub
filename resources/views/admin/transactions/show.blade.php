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
            @if($order->status === 'approved') bg-emerald-50 text-emerald-700 border border-emerald-200
            @elseif($order->status === 'rejected') bg-rose-50 text-rose-700 border border-rose-200
            @elseif($order->status === 'waiting_verification') bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF]
            @else bg-amber-50 text-amber-700 border border-amber-200 @endif">
            Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Detail Pesanan & Siswa --}}
        <div class="space-y-6">
            <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
                <h3 class="text-sm font-bold font-heading text-[#001623] border-b border-[#D6EAFF] pb-2">Informasi Pesanan</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1">
                        <span class="text-[#333438]">Nomor Pesanan</span>
                        <span class="font-mono text-[#001623] font-semibold">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-[#333438]">Waktu Pembelian</span>
                        <span class="text-[#00354F]">{{ $order->created_at->format('d M Y, H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-[#333438]">Total Tagihan</span>
                        <span class="text-sm font-bold text-[#ED7634]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
                <h3 class="text-sm font-bold font-heading text-[#001623] border-b border-[#D6EAFF] pb-2">Informasi Siswa</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1">
                        <span class="text-[#333438]">Nama Siswa</span>
                        <span class="text-[#001623] font-semibold">{{ $order->user->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-[#333438]">Email</span>
                        <span class="text-[#00354F]">{{ $order->user->email ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-[#333438]">Bergabung</span>
                        <span class="text-[#333438]">{{ $order->user->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-3">
                <h3 class="text-sm font-bold font-heading text-[#001623] border-b border-[#D6EAFF] pb-2">Kursus yang Dibeli</h3>
                @foreach($order->orderItems as $item)
                    <div class="flex items-center justify-between text-xs">
                        <div>
                            <p class="font-semibold text-[#001623]">{{ $item->course->title ?? '-' }}</p>
                            <p class="text-[11px] text-[#333438]">{{ $item->course->category->name ?? '-' }} • {{ ucfirst($item->course->level ?? '') }}</p>
                        </div>
                        <span class="font-semibold text-[#001623]">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Bukti Pembayaran & Aksi --}}
        <div class="space-y-6">
            <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
                <h3 class="text-sm font-bold font-heading text-[#001623] border-b border-[#D6EAFF] pb-2">Bukti Pembayaran QRIS</h3>
                
                @if($order->payment && $order->payment->proof_image)
                    <div>
                        @if(str_ends_with(strtolower($order->payment->proof_image), '.pdf'))
                            <a href="{{ asset('storage/' . $order->payment->proof_image) }}" target="_blank" class="flex items-center justify-center gap-2 p-6 rounded-xl border border-[#D6EAFF] bg-[#F0F7FF] hover:bg-[#EBEBED] text-xs font-semibold text-[#00577E] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                Buka Dokumen Bukti Transaksi (PDF) ↗
                            </a>
                        @else
                            <a href="{{ asset('storage/' . $order->payment->proof_image) }}" target="_blank" class="block group relative overflow-hidden rounded-xl border border-[#D6EAFF] bg-[#F0F7FF]">
                                <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Pembayaran" class="w-full max-h-72 object-contain group-hover:scale-105 transition-transform">
                                <div class="absolute inset-0 bg-[#F0F7FF]/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-xs text-[#001623] font-semibold transition-opacity">
                                    Klik untuk melihat ukuran penuh ↗
                                </div>
                            </a>
                        @endif
                    </div>
                @else
                    <div class="p-8 text-center rounded-xl bg-[#F0F7FF] border border-[#D6EAFF] text-xs text-[#333438]">
                        Siswa belum mengunggah file bukti pembayaran.
                    </div>
                @endif

                @if($order->payment)
                    <div class="space-y-1 text-xs pt-2">
                        <div class="flex justify-between">
                            <span class="text-[#333438]">Metode:</span>
                            <span class="font-semibold text-[#001623] uppercase">{{ $order->payment->payment_method }}</span>
                        </div>
                        @if($order->payment->paid_at)
                            <div class="flex justify-between">
                                <span class="text-[#333438]">Waktu Konfirmasi:</span>
                                <span class="text-[#00354F]">{{ $order->payment->paid_at->format('d M Y, H:i') }}</span>
                            </div>
                        @endif
                        @if($order->payment->notes)
                            <div class="pt-2">
                                <span class="text-[#333438] block mb-1">Catatan Siswa:</span>
                                <p class="p-2.5 rounded bg-[#F0F7FF] text-[#161619] text-[11px]">{{ $order->payment->notes }}</p>
                            </div>
                        @endif
                        @if($order->payment->verifier)
                            <div class="flex justify-between pt-2 border-t border-[#D6EAFF] text-[11px] text-[#333438]">
                                <span>Diverifikasi oleh:</span>
                                <span class="text-[#001623]">{{ $order->payment->verifier->name }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Tombol Aksi Verifikasi --}}
            <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
                <h3 class="text-sm font-bold font-heading text-[#001623] mb-2">Tindakan Admin</h3>
                
                @if($order->status !== 'approved')
                    <form method="POST" action="{{ route('admin.transactions.approve', $order->id) }}">
                        @csrf
                        <button type="submit" class="btn-success w-full py-2.5 text-xs font-bold" onclick="return confirm('Setujui transaksi ini dan berikan akses kursus kepada siswa?');">
                            ✓ Setujui Pembayaran (Beri Akses Kursus)
                        </button>
                    </form>
                @else
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs text-center font-semibold">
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
