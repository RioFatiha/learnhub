@extends('layouts.student')

@section('title', 'Riwayat Transaksi - LearnHub')
@section('header_title', 'Riwayat Transaksi')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold font-heading text-white">Daftar Pembelian Kursus</h2>
                <p class="text-xs text-dark-400 mt-1">Pantau status transaksi dan akses materi kursus yang telah disetujui.</p>
            </div>
        </div>

        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-dark-800 text-dark-400 uppercase tracking-wider font-semibold">
                            <th class="py-3 px-4">No. Pesanan</th>
                            <th class="py-3 px-4">Kursus</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Status Pembayaran</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-dark-800">
                        @foreach($orders as $order)
                            @php
                                $item = $order->orderItems->first();
                                $course = $item?->course;
                                $payment = $order->payment;
                                $status = $payment?->status ?? $order->status;
                            @endphp
                            <tr class="hover:bg-dark-800/50 transition-colors">
                                <td class="py-4 px-4 font-mono font-semibold text-white">
                                    {{ $order->order_number }}
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-white block">{{ $course->title ?? 'Kursus' }}</span>
                                    <span class="text-[11px] text-dark-400">{{ $course->category->name ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-white">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4">
                                    @if($status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-900 text-emerald-200 border border-emerald-700">
                                            Disetujui
                                        </span>
                                    @elseif($status === 'rejected')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-900 text-red-200 border border-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-900 text-amber-200 border border-amber-700">
                                            Menunggu Verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-dark-400">
                                    {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-4 text-right">
                                    @if($status === 'approved' && $course)
                                        <a href="{{ route('student.courses.learn', $course) }}" class="btn-primary text-xs px-3 py-1.5">
                                            Belajar
                                        </a>
                                    @elseif($status === 'pending')
                                        <a href="{{ route('student.orders.payment', $order) }}" class="btn-secondary text-xs px-3 py-1.5">
                                            Instruksi Bayar
                                        </a>
                                    @else
                                        <span class="text-dark-500">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-dark-800">
                {{ $orders->links() }}
            </div>
        @else
            <div class="py-12 text-center text-dark-400 text-xs">
                Belum ada transaksi. Silakan jelajahi katalog kursus dan lakukan pemesanan.
            </div>
        @endif
    </div>
</div>
@endsection
