@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'eyebrowColor' => 'text-primary',
])

<div {{ $attributes->merge(['class' => 'flex flex-col md:flex-row md:items-end md:justify-between gap-4']) }}>
    <div class="max-w-2xl">
        @if ($eyebrow)
            <span class="font-label text-xs font-semibold tracking-widest uppercase {{ $eyebrowColor }}">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-2xl sm:text-3xl lg:text-4xl font-bold text-on-surface mt-3 leading-tight">{{ $title }}</h2>
        @if ($subtitle)
            <p class="font-body text-base text-on-surface-variant mt-3 leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>
    @if (isset($action))
        <div class="shrink-0">
            {{ $action }}
        </div>
    @endif
</div>
