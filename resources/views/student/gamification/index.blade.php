@extends('layouts.student')

@section('title', 'XP & Level - LearnHub')
@section('header_title', 'XP & Tingkat Kemampuan')

@section('content')
<div class="space-y-8 scroll-animate">
    <!-- Level Hero Card -->
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-purple-900 text-purple-200 border border-purple-700 flex items-center justify-center shrink-0">
                    <span class="text-2xl font-bold font-heading">Lv.{{ $level }}</span>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-400">Status Belajar</span>
                    <h2 class="text-2xl font-extrabold font-heading text-white mt-0.5">
                        {{ $levelName }}
                    </h2>
                    <p class="text-xs text-dark-400 mt-1">
                        Kumpulkan XP melalui penyelesaian pelajaran (+25 XP) dan kelulusan kuis (+50 XP).
                    </p>
                </div>
            </div>

            <!-- Total XP Box -->
            <div class="p-4 rounded-xl bg-dark-800 border border-dark-700 text-left sm:text-right shrink-0">
                <span class="text-xs text-dark-400 block font-medium">Total Akumulasi XP</span>
                <span class="text-3xl font-extrabold font-heading text-amber-400 mt-1 block">
                    {{ number_format($totalXp) }} XP
                </span>
            </div>
        </div>

        <!-- Progress to next level -->
        <div class="mt-8 pt-6 border-t border-dark-800 space-y-2">
            <div class="flex items-center justify-between text-xs font-medium">
                <span class="text-dark-300">Progres Menuju Level {{ min(5, $level + 1) }}</span>
                <span class="text-white font-bold">{{ $levelProgress['percentage'] }}%</span>
            </div>
            <div class="w-full bg-dark-800 rounded-full h-3 overflow-hidden">
                <div class="bg-primary-500 h-full rounded-full transition-all duration-500" style="width: {{ $levelProgress['percentage'] }}%"></div>
            </div>
            <div class="flex items-center justify-between text-[11px] text-dark-400">
                <span>{{ $levelProgress['current'] }} XP pada tingkat ini</span>
                @if($levelProgress['needed'] > 0)
                    <span>Butuh {{ $levelProgress['needed'] }} XP lagi</span>
                @else
                    <span class="text-emerald-400 font-semibold">Tingkat Tertinggi Dicapai!</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Tiers Guide Table -->
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
        <h3 class="text-base font-bold font-heading text-white">Panduan Jenjang Level</h3>
        <p class="text-xs text-dark-400">Sistem LearnHub mengelompokkan siswa ke dalam 5 tingkatan kompetensi berdasarkan total XP.</p>

        <div class="overflow-x-auto pt-2">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-dark-800 text-dark-400 uppercase font-semibold">
                        <th class="py-3 px-4">Level</th>
                        <th class="py-3 px-4">Sebutan</th>
                        <th class="py-3 px-4">Rentang XP</th>
                        <th class="py-3 px-4 text-right">Status Akun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-800">
                    @foreach($tiers as $tier)
                        @php
                            $isCurrentTier = $tier['level'] === $level;
                        @endphp
                        <tr class="{{ $isCurrentTier ? 'bg-purple-950/40' : '' }} hover:bg-dark-800/40 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-white">
                                Level {{ $tier['level'] }}
                            </td>
                            <td class="py-3.5 px-4 font-medium {{ $tier['color'] }}">
                                {{ $tier['name'] }}
                            </td>
                            <td class="py-3.5 px-4 text-dark-300">
                                {{ $tier['range'] }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                @if($isCurrentTier)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-900 text-purple-200 border border-purple-700">
                                        Level Anda
                                    </span>
                                @elseif($tier['level'] < $level)
                                    <span class="text-emerald-400 font-semibold flex items-center justify-end gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Tuntas
                                    </span>
                                @else
                                    <span class="text-dark-500 font-medium">Terkunci</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- XP Transactions History -->
    <div class="p-6 sm:p-8 rounded-2xl bg-dark-900 border border-dark-800 space-y-4">
        <h3 class="text-base font-bold font-heading text-white">Riwayat Perolehan XP</h3>

        @if($transactions->count() > 0)
            <div class="divide-y divide-dark-800">
                @foreach($transactions as $trx)
                    <div class="py-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $trx->activity_type === 'quiz_passed' ? 'bg-purple-900 text-purple-200 border border-purple-700' : 'bg-primary-900 text-primary-200 border border-primary-700' }}">
                                @if($trx->activity_type === 'quiz_passed')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-white">{{ $trx->description }}</p>
                                <p class="text-[11px] text-dark-400">{{ $trx->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                        </div>

                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-900 text-amber-200 border border-amber-700 shrink-0">
                            +{{ $trx->points }} XP
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 border-t border-dark-800">
                {{ $transactions->links() }}
            </div>
        @else
            <div class="py-8 text-center text-dark-400 text-xs">
                Belum ada transaksi XP tercatat.
            </div>
        @endif
    </div>
</div>
@endsection
