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
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-primary-600 text-white font-extrabold text-2xl flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold font-heading text-[#001623]">{{ $student->name }}</h2>
                    <p class="text-xs text-[#333438]">{{ $student->email }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-accent-500 text-dark-950 font-heading">
                            {{ number_format($student->getTotalXp()) }} XP
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-600 text-white font-heading">
                            Level {{ $student->getLevel() }}
                        </span>
                        <span class="text-xs text-[#333438]">
                            Terdaftar: {{ $student->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 text-center sm:text-right">
                <div class="p-3 bg-[#F0F7FF] rounded-xl border border-[#D6EAFF] min-w-28">
                    <span class="text-xs text-[#333438]">Kursus</span>
                    <p class="text-xl font-bold font-heading text-[#001623]">{{ $student->enrollments->count() }}</p>
                </div>
                <div class="p-3 bg-[#F0F7FF] rounded-xl border border-[#D6EAFF] min-w-28">
                    <span class="text-xs text-[#333438]">Sertifikat</span>
                    <p class="text-xl font-bold font-heading text-[#001623]">{{ $student->certificates->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Kursus yang Diikuti --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
        <h3 class="text-base font-bold font-heading text-[#001623]">Kursus yang Diikuti</h3>
        <div class="divide-y divide-[#D6EAFF]">
            @forelse($student->enrollments as $enr)
                <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <span class="text-[11px] text-[#007CB1] font-semibold">{{ $enr->course->category->name ?? '-' }}</span>
                        <h4 class="text-sm font-bold text-[#001623]">{{ $enr->course->title }}</h4>
                        <p class="text-xs text-[#333438] mt-0.5">Enrolled: {{ $enr->enrolled_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded bg-[#F0F7FF] text-[#161619] text-xs font-semibold border border-[#D6EAFF]">
                            {{ $enr->lessonProgress->count() }} Pelajaran Diselesaikan
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-[#333438] py-4 text-center">Siswa belum memiliki kursus aktif.</p>
            @endforelse
        </div>
    </div>

    {{-- Aktivitas XP Terakhir --}}
    <div class="p-6 rounded-2xl bg-[#FDFDFD] border border-[#D6EAFF] space-y-4">
        <h3 class="text-base font-bold font-heading text-[#001623]">Riwayat Perolehan XP Terakhir</h3>
        <div class="divide-y divide-[#D6EAFF]">
            @forelse($student->xpTransactions as $xp)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <p class="font-semibold text-[#001623]">{{ $xp->description }}</p>
                        <p class="text-[11px] text-[#333438]">{{ $xp->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        +{{ $xp->amount ?? $xp->points }} XP
                    </span>
                </div>
            @empty
                <p class="text-xs text-[#333438] py-4 text-center">Belum ada riwayat aktivitas XP.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
