@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg font-label text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

    $variants = match ($variant) {
        'secondary' => 'px-6 py-3 bg-secondary text-on-secondary shadow-soft hover:bg-secondary-container hover:text-on-secondary-container focus-visible:outline-secondary',
        'tertiary' => 'px-6 py-3 bg-surface-lowest border border-outline-variant text-primary hover:bg-surface-mid focus-visible:outline-primary',
        'ghost-light' => 'px-6 py-3 bg-white/10 border border-white/30 text-white hover:bg-white/20 focus-visible:outline-secondary',
        'icon' => 'w-10 h-10 bg-surface-lowest border border-outline-variant text-on-surface hover:bg-surface-mid focus-visible:outline-primary',
        default => 'px-6 py-3 bg-primary text-on-primary shadow-soft hover:bg-primary-deep focus-visible:outline-primary',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$base} {$variants}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$base} {$variants}"]) }}>
        {{ $slot }}
    </button>
@endif
