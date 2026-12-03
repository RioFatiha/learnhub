@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')
@section('header_title', 'Manajemen Transaksi')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Transaksi Siswa</h2>
            <p class="text-xs text-[#333438] mt-1">Verifikasi pembayaran QRIS simulasi dan kelola status enrollment kursus.</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="p-4 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Order / Nama / Email..."
                class="input-light sm:col-span-2 bg-white border-[#D6EAFF] text-xs">
            
            <select name="status" class="input-light bg-white border-[#D6EAFF] text-xs">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending (Menunggu Pembayaran)</option>
                <option value="waiting_verification" {{ request('status') === 'waiting_verification' ? 'selected' : '' }}>Menunggu Verifikasi Bukti</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved (Disetujui)</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary text-xs w-full">Filter</button>
                <a href="{{ route('admin.transactions.index') }}" class="btn-secondary text-xs px-3">Reset</a>
            </div>
        </form>
    </div>

    {{-- Table Transaksi --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">No. Order</th>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kursus</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($orders as $order)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-[#001623] text-xs">
                                {{ $order->order_number }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-[#001623] text-xs">{{ $order->user->name ?? 'User' }}</p>
                                <p class="text-[11px] text-[#333438]">{{ $order->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-[#00354F]">
                                @foreach($order->orderItems as $item)
                                    <div>{{ $item->course->title ?? '-' }}</div>
                                @endforeach
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-[#ED7634]">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold
                                    @if($order->status === 'approved') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($order->status === 'rejected') bg-rose-50 text-rose-700 border border-rose-200
                                    @elseif($order->status === 'waiting_verification') bg-[#D6EAFF] text-[#00577E] border border-[#7EC7FF]
                                    @else bg-amber-50 text-amber-700 border border-amber-200 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438]">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.transactions.show', $order->id) }}" class="btn-primary text-xs px-3 py-1">
                                    Detail / Periksa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-[#333438] text-xs">
                                Belum ada transaksi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $orders->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
