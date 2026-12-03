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
            <span class="text-[#53555B] font-medium">
                {{ $slot->isNotEmpty() ? $slot : 'Progres' }}
            </span>
            <span class="text-[#007CB1] font-semibold font-mono">
                {{ $rounded }}%
            </span>
        </div>
    @endif

    <div class="w-full bg-[#EBEBED] rounded-full {{ $heightClass }} overflow-hidden p-0.5 border border-[#D6EAFF]">
        <div class="h-full rounded-full bg-[#007CB1] transition-all duration-1000 ease-out"
             style="width: {{ $pct }}%;">
        </div>
    </div>
</div>
