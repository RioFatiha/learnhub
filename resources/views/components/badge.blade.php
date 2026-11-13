@props([
    'type' => 'default',
    'text' => ''
])

@php
    $normalized = strtolower(trim($type));

    $defaults = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'draft' => 'Draf',
        'published' => 'Dipublikasikan',
        'issued' => 'Diterbitkan',
        'revoked' => 'Dicabut',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        'default' => 'Standar'
    ];

    $classes = match($normalized) {
        'pending', 'waiting', 'process' => 'bg-accent-500/15 text-accent-400 border-accent-500/30',
        'approved', 'issued', 'completed', 'active', 'success' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
        'rejected', 'revoked', 'failed', 'danger', 'inactive' => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
        'published', 'info', 'primary' => 'bg-primary-500/15 text-primary-400 border-primary-500/30',
        'draft', 'default', default => 'bg-dark-700/60 text-dark-300 border-dark-600/40'
    };

    $display = $text ?: ($defaults[$normalized] ?? ucfirst($type));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border backdrop-blur-xs select-none {$classes}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-75"></span>
    <span>{{ $display ?: $slot }}</span>
</span>
