@extends('layouts.admin')

@section('title', 'Detail Siswa: ' . $student->name)
@section('header_title', 'Profil Siswa')

@section('content')
<div class="space-y-6 scroll-animate">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.students.index') }}" class="btn-secondary text-xs">
            ← Kembali ke Daftar Siswa
        </a>
    </div>

    {{-- Student Overview Card --}}
    <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-primary-600 text-white font-extrabold text-2xl flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold font-heading text-white">{{ $student->name }}</h2>
                    <p class="text-xs text-dark-400">{{ $student->email }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-accent-500 text-dark-950 font-heading">
                            {{ number_format($student->getTotalXp()) }} XP
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-600 text-white font-heading">
                            Level {{ $student->getLevel() }}
                        </span>
                        <span class="text-xs text-dark-400">
                            Terdaftar: {{ $student->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 text-center sm:text-right">
                <div class="p-3 bg-dark-800 rounded-xl border border-dark-700 min-w-28">
                    <span class="text-xs text-dark-400">Kursus</span>
                    <p class="text-xl font-bold font-heading text-white">{{ $student->enrollments->count() }}</p>
                </div>
                <div class="p-3 bg-dark-800 rounded-xl border border-dark-700 min-w-28">
                    <span class="text-xs text-dark-400">Sertifikat</span>
                    <p class="text-xl font-bold font-heading text-white">{{ $student->certificates->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Kursus yang Diikuti --}}
    <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
        <h3 class="text-base font-bold font-heading text-white">Kursus yang Diikuti</h3>
        <div class="divide-y divide-dark-800">
            @forelse($student->enrollments as $enr)
                <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <span class="text-[11px] text-primary-400 font-semibold">{{ $enr->course->category->name ?? '-' }}</span>
                        <h4 class="text-sm font-bold text-white">{{ $enr->course->title }}</h4>
                        <p class="text-xs text-dark-400 mt-0.5">Enrolled: {{ $enr->enrolled_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded bg-dark-800 text-dark-300 text-xs font-semibold border border-dark-700">
                            {{ $enr->lessonProgress->count() }} Pelajaran Diselesaikan
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-dark-400 py-4 text-center">Siswa belum memiliki kursus aktif.</p>
            @endforelse
        </div>
    </div>

    {{-- Aktivitas XP Terakhir --}}
    <div class="p-6 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
        <h3 class="text-base font-bold font-heading text-white">Riwayat Perolehan XP Terakhir</h3>
        <div class="divide-y divide-dark-800">
            @forelse($student->xpTransactions as $xp)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <p class="font-semibold text-white">{{ $xp->description }}</p>
                        <p class="text-[11px] text-dark-400">{{ $xp->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full font-bold bg-amber-900 text-amber-200 border border-amber-700">
                        +{{ $xp->amount ?? $xp->points }} XP
                    </span>
                </div>
            @empty
                <p class="text-xs text-dark-400 py-4 text-center">Belum ada riwayat aktivitas XP.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
