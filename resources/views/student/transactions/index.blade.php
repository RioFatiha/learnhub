@extends('layouts.student')

@section('title', 'Riwayat Transaksi - Jagoan IT')
@section('header_title', 'Riwayat Transaksi')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="p-6 sm:p-8 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Pembelian Kursus</h2>
                <p class="text-xs text-[#333438] mt-1">Pantau status transaksi dan akses materi kursus yang telah disetujui.</p>
            </div>
        </div>

        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#D6EAFF] text-[#333438] uppercase tracking-wider font-semibold">
                            <th class="py-3 px-4">No. Pesanan</th>
                            <th class="py-3 px-4">Kursus</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Status Pembayaran</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D6EAFF]">
                        @foreach($orders as $order)
                            @php
                                $item = $order->orderItems->first();
                                $course = $item?->course;
                                $payment = $order->payment;
                                $status = $payment?->status ?? $order->status;
                            @endphp
                            <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                                <td class="py-4 px-4 font-mono font-semibold text-[#001623]">
                                    {{ $order->order_number }}
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-[#001623] block">{{ $course->title ?? 'Kursus' }}</span>
                                    <span class="text-[11px] text-[#333438]">{{ $course->category->name ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-[#001623]">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4">
                                    @if($status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Disetujui
                                        </span>
                                    @elseif($status === 'rejected')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            Menunggu Verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-[#333438]">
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
                                        <span class="text-[#333438]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-[#D6EAFF]">
                {{ $orders->links() }}
            </div>
        @else
            <div class="py-12 text-center text-[#333438] text-xs">
                Belum ada transaksi. Silakan jelajahi katalog kursus dan lakukan pemesanan.
            </div>
        @endif
    </div>
</div>
@endsection
