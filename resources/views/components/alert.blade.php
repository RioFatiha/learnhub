@props([
    'type' => 'info',
    'message' => ''
])

@php
    $id = 'alert-' . \Illuminate\Support\Str::random(8);
    $normalizedType = match(strtolower($type)) {
        'error', 'danger' => 'danger',
        'warn', 'warning' => 'warning',
        'success' => 'success',
        default => 'info'
    };

    $config = match($normalizedType) {
        'success' => [
            'bg' => 'bg-emerald-950/40 border-emerald-500/30 text-emerald-200',
            'iconColor' => 'text-emerald-400',
            'badge' => 'Sukses'
        ],
        'warning' => [
            'bg' => 'bg-amber-950/40 border-amber-500/30 text-amber-200',
            'iconColor' => 'text-amber-400',
            'badge' => 'Peringatan'
        ],
        'danger' => [
            'bg' => 'bg-rose-950/40 border-rose-500/30 text-rose-200',
            'iconColor' => 'text-rose-400',
            'badge' => 'Perhatian'
        ],
        'info' => [
            'bg' => 'bg-blue-950/40 border-blue-500/30 text-blue-200',
            'iconColor' => 'text-blue-400',
            'badge' => 'Info'
        ]
    };
@endphp

<div class="relative my-2 fade-in">
    <!-- CSS-only dismissal checkbox -->
    <input type="checkbox" id="{{ $id }}" class="hidden peer">

    <div class="peer-checked:hidden flex items-start justify-between gap-3 p-4 rounded-xl border backdrop-blur-md shadow-lg transition-all duration-300 {{ $config['bg'] }}">
        <div class="flex items-start gap-3">
            <!-- Icon per type -->
            <div class="shrink-0 mt-0.5 {{ $config['iconColor'] }}">
                @if($normalizedType === 'success')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @elseif($normalizedType === 'warning')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                @elseif($normalizedType === 'danger')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @endif
            </div>

            <!-- Content Area -->
            <div class="text-sm font-medium leading-relaxed">
                {{ $message ?: $slot }}
            </div>
        </div>

        <!-- Close Button (Triggers Checkbox) -->
        <label for="{{ $id }}" class="shrink-0 p-1 rounded-lg text-dark-400 hover:text-white hover:bg-dark-800/40 cursor-pointer transition-colors" aria-label="Tutup notifikasi">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </label>
    </div>
</div>
