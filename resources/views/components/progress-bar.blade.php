@props([
    'percentage' => 0,
    'showLabel' => true,
    'size' => 'md'
])

@php
    $pct = max(0, min(100, (float) $percentage));
    $rounded = round($pct);

    $heightClass = match($size) {
        'sm' => 'h-1.5',
        'lg' => 'h-3.5',
        default => 'h-2.5'
    };

    $labelClass = match($size) {
        'sm' => 'text-[11px]',
        'lg' => 'text-sm font-semibold',
        default => 'text-xs'
    };
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if($showLabel)
        <div class="flex items-center justify-between gap-2 mb-1.5 {{ $labelClass }}">
            <span class="text-dark-300 font-medium">
                {{ $slot->isNotEmpty() ? $slot : 'Progres' }}
            </span>
            <span class="text-primary-400 font-semibold font-mono">
                {{ $rounded }}%
            </span>
        </div>
    @endif

    <div class="w-full bg-dark-800 rounded-full {{ $heightClass }} overflow-hidden p-0.5 border border-dark-700/40 shadow-inner">
        <div class="h-full rounded-full bg-primary-500 shadow-md shadow-primary-500/20 transition-all duration-1000 ease-out"
             style="width: {{ $pct }}%;">
        </div>
    </div>
</div>
