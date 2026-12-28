@props([
    'variant' => 'status',
])

@php
    $classes = match ($variant) {
        'numeric' => 'bg-primary-container text-on-primary-container',
        'success' => 'bg-success-container text-on-success-container',
        'primary' => 'bg-primary text-on-primary',
        'surface' => 'bg-surface-lowest/95 text-primary shadow-sm',
        default => 'bg-secondary-container text-on-secondary-container',
    };
@endphp

@if ($variant === 'dot')
    <span
        {{ $attributes->merge([
            'role' => 'status',
            'class' => 'inline-block w-2.5 h-2.5 rounded-full bg-secondary',
        ]) }}
    ></span>
@else
    <span
        {{ $attributes->merge([
            'role' => 'status',
            'class' => "inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-xs font-semibold {$classes}",
        ]) }}
    >
        {{ $slot }}
    </span>
@endif
