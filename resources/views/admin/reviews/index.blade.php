@extends('layouts.admin')

@section('title', 'Moderasi Ulasan')
@section('header_title', 'Moderasi Ulasan Siswa')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Ulasan Kursus</h2>
            <p class="text-xs text-[#333438] mt-1">Hanya ulasan dengan status 'Disetujui' yang akan ditampilkan pada halaman detail kursus publik.</p>
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="p-4 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex flex-col sm:flex-row gap-3">
            <select name="status" class="input-light bg-white border-[#D6EAFF] text-xs flex-1">
                <option value="">Semua Status Moderasi</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending (Menunggu Peninjauan)</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved (Ditampilkan)</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected (Ditolak / Disembunyikan)</option>
            </select>
            <button type="submit" class="btn-primary text-xs px-6">Filter</button>
            <a href="{{ route('admin.reviews.index') }}" class="btn-secondary text-xs px-4">Reset</a>
        </form>
    </div>

    {{-- Table Reviews --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kursus</th>
                        <th class="px-6 py-4">Rating</th>
                        <th class="px-6 py-4">Komentar Ulasan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Moderasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-[#001623] text-xs">{{ $review->enrollment->user->name ?? '-' }}</p>
                                <p class="text-[11px] text-[#333438]">{{ $review->enrollment->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-[#001623]">
                                {{ $review->enrollment->course->title ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-1 text-[#ED7634] text-xs font-bold">
                                    <span>{{ $review->rating }}</span>
                                    <span>★</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#161619] max-w-sm">
                                <p class="line-clamp-2">{{ $review->comment ?? 'Tidak ada komentar tertulis.' }}</p>
                                <span class="text-[10px] text-[#333438] block mt-1">{{ $review->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold
                                    @if($review->status === 'approved') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($review->status === 'rejected') bg-rose-50 text-rose-700 border border-rose-200
                                    @else bg-amber-50 text-amber-700 border border-amber-200 @endif">
                                    {{ ucfirst($review->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($review->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.reviews.approve', $review->id) }}">
                                            @csrf
                                            <button type="submit" class="btn-success text-[11px] px-2.5 py-1">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @if($review->status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.reviews.reject', $review->id) }}">
                                            @csrf
                                            <button type="submit" class="btn-secondary text-[11px] px-2.5 py-1 text-amber-700">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" onsubmit="return confirm('Hapus ulasan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger text-[11px] px-2 py-1">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-[#333438] text-xs">
                                Belum ada ulasan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
