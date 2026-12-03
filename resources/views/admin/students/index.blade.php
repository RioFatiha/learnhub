@extends('layouts.admin')

@section('title', 'Manajemen Siswa')
@section('header_title', 'Manajemen Siswa')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Siswa Terdaftar</h2>
            <p class="text-xs text-[#333438] mt-1">Pantau kemajuan belajar, perolehan XP, level, dan kursus yang diikuti siswa.</p>
        </div>
    </div>

    {{-- Filter Search --}}
    <div class="p-4 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <form method="GET" action="{{ route('admin.students.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email siswa..."
                class="input-light flex-1 bg-white border-[#D6EAFF] text-xs">
            <button type="submit" class="btn-primary text-xs px-6">Cari</button>
            <a href="{{ route('admin.students.index') }}" class="btn-secondary text-xs px-4">Reset</a>
        </form>
    </div>

    {{-- Students Table --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Total XP</th>
                        <th class="px-6 py-4">Level</th>
                        <th class="px-6 py-4">Kursus Terdaftar</th>
                        <th class="px-6 py-4">Tanggal Bergabung</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($students as $student)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-primary-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-[#001623] text-xs">{{ $student->name }}</p>
                                        <p class="text-[11px] text-[#333438]">{{ $student->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-[#ED7634] text-xs">
                                {{ number_format($student->getTotalXp()) }} XP
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                    Level {{ $student->getLevel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#F0F7FF] text-[#161619] border border-[#D6EAFF] font-semibold">
                                    {{ $student->enrollments_count }} kursus
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438]">
                                {{ $student->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn-secondary text-xs px-3 py-1">
                                    Profil Belajar →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-[#333438] text-xs">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $students->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
