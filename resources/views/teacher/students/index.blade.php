@extends('layouts.teacher')

@section('title', 'Data Siswa Binaan')
@section('header_title', 'Data Siswa Binaan')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Siswa Binaan</h2>
            <p class="text-xs text-[#333438] mt-1">Daftar siswa yang telah terdaftar dan belajar di kursus yang Anda ampu.</p>
        </div>
    </div>

    {{-- Filter bar --}}
    <div class="p-4 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <form method="GET" action="{{ route('teacher.students.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email siswa..."
                class="input-light bg-white border-[#D6EAFF] text-xs text-[#001623]">

            <select name="course_id" class="input-light bg-white border-[#D6EAFF] text-xs text-[#001623]">
                <option value="">Semua Kursus Saya</option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->title }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary text-xs w-full bg-emerald-600 hover:bg-emerald-500">Filter</button>
                <a href="{{ route('teacher.students.index') }}" class="btn-secondary text-xs px-3">Reset</a>
            </div>
        </form>
    </div>

    {{-- Students Table --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kursus yang Diikuti</th>
                        <th class="px-6 py-4">Tanggal Bergabung</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($students as $student)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-emerald-600 flex items-center justify-center text-white text-xs font-bold">
                                        {{ strtoupper(substr($student->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-[#001623] text-sm">{{ $student->name }}</p>
                                        <p class="text-xs text-[#333438]">{{ $student->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1 max-w-md">
                                    @foreach($student->enrollments as $enr)
                                        <span class="px-2 py-0.5 rounded text-[11px] bg-[#F0F7FF] border border-[#D6EAFF] text-emerald-600 font-medium">
                                            {{ $enr->course->title ?? '-' }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438]">
                                {{ $student->created_at ? $student->created_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('teacher.students.show', $student->id) }}" class="btn-secondary text-xs px-2.5 py-1 text-emerald-600 hover:text-emerald-700">
                                    Lihat Progres Belajar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-[#333438]">
                                Belum ada siswa yang terdaftar di kursus Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
