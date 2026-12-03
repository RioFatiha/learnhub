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
        'pending', 'waiting', 'process' => 'bg-amber-50 text-amber-700 border-amber-200',
        'approved', 'issued', 'completed', 'active', 'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'rejected', 'revoked', 'failed', 'danger', 'inactive' => 'bg-rose-50 text-rose-700 border-rose-200',
        'published', 'info', 'primary' => 'bg-[#D6EAFF]/60 text-[#00577E] border-[#7EC7FF]/50',
        'draft', 'default', default => 'bg-[#EBEBED] text-[#53555B] border-[#C2C3C7]'
    };

    $display = $text ?: ($defaults[$normalized] ?? ucfirst($type));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border backdrop-blur-xs select-none {$classes}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-75"></span>
    <span>{{ $display ?: $slot }}</span>
</span>
