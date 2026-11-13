@props(['user'])

@php
    $userData = $user ?? auth()->user();

    $currentXp = is_array($userData) 
        ? ($userData['xp'] ?? 0) 
        : ($userData->xp ?? 0);

    $level = is_array($userData) 
        ? ($userData['level'] ?? 1) 
        : ($userData->level ?? 1);

    // XP calculation: each level needs level * 250 XP
    // If the model provides next_level_xp or xp_to_next_level, use it
    if (is_object($userData) && isset($userData->next_level_xp)) {
        $nextLevelXp = $userData->next_level_xp;
        $prevLevelXp = $userData->prev_level_xp ?? (($level - 1) * 250);
    } elseif (is_array($userData) && isset($userData['next_level_xp'])) {
        $nextLevelXp = $userData['next_level_xp'];
        $prevLevelXp = $userData['prev_level_xp'] ?? (($level - 1) * 250);
    } else {
        $prevLevelXp = ($level - 1) * 250;
        $nextLevelXp = $level * 250;
    }

    $xpInCurrentLevel = max(0, $currentXp - $prevLevelXp);
    $xpSpan = max(1, $nextLevelXp - $prevLevelXp);
    $percentage = max(0, min(100, round(($xpInCurrentLevel / $xpSpan) * 100)));
    $remainingXp = max(0, $nextLevelXp - $currentXp);

    // Gamification titles based on level
    $levelTitles = [
        1 => 'Pemula Antusias',
        2 => 'Penjelajah Kode',
        3 => 'Pengembang Aktif',
        4 => 'Arsitek Solusi',
        5 => 'Pakar Komputasi',
        6 => 'Grandmaster LearnHub'
    ];
    $levelTitle = $levelTitles[$level] ?? 'Master Teknologi';
@endphp

<div {{ $attributes->merge(['class' => 'bg-dark-900 border border-dark-800 rounded-2xl p-5 shadow-xl']) }}>
    <div class="flex items-center justify-between gap-4 mb-4">
        <!-- Level Badge with Glow Effect -->
        <div class="flex items-center gap-3">
            <div class="relative">
                <div class="w-12 h-12 rounded-xl bg-accent-500 flex items-center justify-center text-dark-950 font-black text-lg font-heading shadow-lg">
                    {{ $level }}
                </div>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs uppercase tracking-wider text-accent-400 font-bold font-heading">
                        Level {{ $level }}
                    </span>
                    <span class="text-dark-600">•</span>
                    <span class="text-xs text-dark-300 font-medium">
                        {{ $levelTitle }}
                    </span>
                </div>
                <h4 class="text-white font-semibold text-sm">Kemajuan Level</h4>
            </div>
        </div>

        <!-- Total XP Pill -->
        <div class="text-right">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-accent-500/10 border border-accent-500/30 text-accent-400 text-xs font-bold font-mono">
                <svg class="w-3.5 h-3.5 fill-accent-400" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <span>{{ number_format($currentXp) }} XP</span>
            </div>
        </div>
    </div>

    <!-- XP Progress Bar to next level -->
    <div class="space-y-1.5">
        <div class="flex items-center justify-between text-xs text-dark-300">
            <span>Progress Menuju Level {{ $level + 1 }}</span>
            <span class="font-mono font-semibold text-white">
                {{ number_format($currentXp) }} / {{ number_format($nextLevelXp) }} XP
            </span>
        </div>

        <div class="w-full bg-dark-950 rounded-full h-3 p-0.5 border border-dark-800 overflow-hidden shadow-inner">
            <div class="h-full rounded-full bg-accent-500 transition-all duration-1000 ease-out shadow-sm"
                 style="width: {{ $percentage }}%;">
            </div>
        </div>

        <div class="flex items-center justify-between text-[11px] text-dark-400 pt-1">
            <span>{{ $percentage }}% tercapai</span>
            @if($remainingXp > 0)
                <span class="text-accent-400/90 font-medium">
                    Kurang {{ number_format($remainingXp) }} XP lagi
                </span>
            @else
                <span class="text-emerald-400 font-medium">Siap naik level!</span>
            @endif
        </div>
    </div>
</div>
