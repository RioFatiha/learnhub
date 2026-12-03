@extends('layouts.admin')

@section('title', 'Kelola Pengajar')
@section('header_title', 'Kelola Akun Pengajar')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Akun Pengajar</h2>
            <p class="text-xs text-[#333438] mt-1">Admin dapat membuat akun dan mengatur kata sandi untuk pengajar kursus.</p>
        </div>
        <a href="{{ route('admin.teachers.create') }}" class="btn-primary text-xs bg-purple-600 hover:bg-purple-500">
            + Tambah Pengajar Baru
        </a>
    </div>

    {{-- Filter Search --}}
    <div class="p-4 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <form method="GET" action="{{ route('admin.teachers.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengajar..."
                class="input-light flex-1 bg-white border-[#D6EAFF] text-xs">
            <button type="submit" class="btn-primary text-xs px-6 bg-purple-600 hover:bg-purple-500">Cari</button>
            <a href="{{ route('admin.teachers.index') }}" class="btn-secondary text-xs px-4">Reset</a>
        </form>
    </div>

    {{-- Teachers Table --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Pengajar</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Kursus Diampu</th>
                        <th class="px-6 py-4">Tanggal Dibuat</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($teachers as $teacher)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-[#001623] text-xs">{{ $teacher->name }}</p>
                                        <p class="text-[11px] text-[#333438]">{{ $teacher->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Teacher
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#F0F7FF] text-[#161619] border border-[#D6EAFF] font-semibold">
                                    {{ $teacher->taught_courses_count }} kursus
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438]">
                                {{ $teacher->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn-secondary text-xs px-3 py-1 text-[#001623] hover:text-purple-700">
                                        Edit / Password
                                    </a>
                                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengajar {{ $teacher->name }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs px-2.5 py-1 rounded-lg text-rose-600 hover:text-rose-700 hover:bg-rose-50 border border-red-900/50 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-[#333438] text-xs">
                                Belum ada akun pengajar yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($teachers->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $teachers->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
