@extends('layouts.teacher')

@section('title', 'Nilai & Kuis Siswa')
@section('header_title', 'Nilai & Kuis Siswa')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-[#001623]">Daftar Nilai Kuis Siswa</h2>
            <p class="text-xs text-[#333438] mt-1">Pantau nilai pengerjaan kuis, status kelulusan, dan tinjau jawaban tiap siswa.</p>
        </div>
    </div>

    {{-- Filter bar --}}
    <div class="p-4 rounded-xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <form method="GET" action="{{ route('teacher.scores.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email siswa..."
                class="input-light bg-white border-[#D6EAFF] text-xs text-[#001623]">

            <select name="course_id" class="input-light bg-white border-[#D6EAFF] text-xs text-[#001623]">
                <option value="">Semua Kursus</option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->title }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="input-light bg-white border-[#D6EAFF] text-xs text-[#001623]">
                <option value="">Semua Status</option>
                <option value="passed" {{ request('status') === 'passed' ? 'selected' : '' }}>Lulus (Passed)</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Tidak Lulus (Failed)</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary text-xs w-full bg-emerald-600 hover:bg-emerald-500">Filter</button>
                <a href="{{ route('teacher.scores.index') }}" class="btn-secondary text-xs px-3">Reset</a>
            </div>
        </form>
    </div>

    {{-- Scores Table --}}
    <div class="rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#161619]">
                <thead class="bg-[#F0F7FF] text-xs text-[#333438] uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kuis & Pelajaran</th>
                        <th class="px-6 py-4">Kursus</th>
                        <th class="px-6 py-4">Nilai</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Waktu Submit</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D6EAFF]">
                    @forelse($attempts as $attempt)
                        <tr class="hover:bg-[#F0F7FF]/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-600 flex items-center justify-center text-white text-xs font-bold">
                                        {{ strtoupper(substr($attempt->enrollment->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-[#001623] text-sm">{{ $attempt->enrollment->user->name ?? 'Siswa' }}</p>
                                        <p class="text-xs text-[#333438]">{{ $attempt->enrollment->user->email ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-[#001623]">{{ $attempt->quiz->title ?? 'Kuis' }}</p>
                                <p class="text-xs text-[#333438]">{{ $attempt->quiz->lesson->title ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#161619]">
                                {{ $attempt->quiz->lesson->chapter->course->title ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-base font-extrabold font-heading {{ $attempt->score >= ($attempt->quiz->passing_score ?? 70) ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ round($attempt->score) }}
                                </span>
                                <span class="text-xs text-[#333438]">/ 100</span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold
                                    @if($attempt->status === 'passed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ $attempt->status === 'passed' ? 'Lulus' : 'Tidak Lulus' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#333438]">
                                {{ $attempt->submitted_at ? $attempt->submitted_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('teacher.scores.show', $attempt->id) }}" class="btn-secondary text-xs px-2.5 py-1 text-emerald-600 hover:text-emerald-700">
                                    Detail Koreksi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-[#333438]">
                                Belum ada data pengerjaan kuis dari siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attempts->hasPages())
            <div class="p-4 border-t border-[#D6EAFF]">
                {{ $attempts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
