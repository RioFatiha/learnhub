@extends('layouts.admin')

@section('title', 'Manajemen Siswa')
@section('header_title', 'Manajemen Siswa')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-white">Daftar Siswa Terdaftar</h2>
            <p class="text-xs text-dark-400 mt-1">Pantau kemajuan belajar, perolehan XP, level, dan kursus yang diikuti siswa.</p>
        </div>
    </div>

    {{-- Filter Search --}}
    <div class="p-4 rounded-xl bg-dark-900 border border-dark-800">
        <form method="GET" action="{{ route('admin.students.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email siswa..."
                class="input-dark flex-1 bg-dark-800 border-dark-700 text-xs">
            <button type="submit" class="btn-primary text-xs px-6">Cari</button>
            <a href="{{ route('admin.students.index') }}" class="btn-secondary text-xs px-4">Reset</a>
        </form>
    </div>

    {{-- Students Table --}}
    <div class="rounded-2xl bg-dark-900 border border-dark-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-dark-300">
                <thead class="bg-dark-800 text-xs text-dark-400 uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Total XP</th>
                        <th class="px-6 py-4">Level</th>
                        <th class="px-6 py-4">Kursus Terdaftar</th>
                        <th class="px-6 py-4">Tanggal Bergabung</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-800">
                    @forelse($students as $student)
                        <tr class="hover:bg-dark-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-primary-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white text-xs">{{ $student->name }}</p>
                                        <p class="text-[11px] text-dark-400">{{ $student->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-accent-400 text-xs">
                                {{ number_format($student->getTotalXp()) }} XP
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-purple-900 text-purple-200 border border-purple-700">
                                    Level {{ $student->getLevel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full bg-dark-800 text-dark-300 border border-dark-700 font-semibold">
                                    {{ $student->enrollments_count }} kursus
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-dark-400">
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
                            <td colspan="6" class="px-6 py-8 text-center text-dark-400 text-xs">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="p-4 border-t border-dark-800">
                {{ $students->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
