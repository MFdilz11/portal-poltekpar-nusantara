@props([
    'paket',
])

<article class="bg-surface-lowest rounded-xl border border-outline-variant overflow-hidden shadow-soft hover:shadow-lift transition-shadow flex flex-col h-full">
    <div class="relative aspect-[4/3] bg-surface-high overflow-hidden">
        <img
            src="{{ $paket['thumbnail'] }}"
            alt="{{ $paket['thumbnail_alt'] ?? $paket['title'] }}"
            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
            loading="lazy"
        >
        <x-badge variant="surface" class="absolute top-3 left-3">{{ $paket['category_label'] }}</x-badge>
        @if ($paket['is_active'] ?? true)
            <x-badge variant="success" class="absolute top-3 right-3 text-[11px]">Tersedia</x-badge>
        @endif
    </div>

    <div class="p-5 flex flex-col gap-3 flex-1">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-on-surface-variant font-body text-xs">
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">schedule</span>
                <span>{{ $paket['duration_short'] ?? $paket['duration'] }}</span>
            </span>
            @if (!empty($paket['min_participants']))
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">group</span>
                    <span>Min. {{ $paket['min_participants'] }} orang</span>
                </span>
            @endif
        </div>

        <h3 class="font-title text-lg font-semibold text-on-surface leading-snug">
            <a
                href="{{ route('wisata.show', $paket['slug']) }}"
                class="hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-primary rounded"
            >
                {{ $paket['title'] }}
            </a>
        </h3>

        <p class="font-body text-sm text-on-surface-variant leading-relaxed flex-1">{{ $paket['summary'] }}</p>

        @if (!empty($paket['location']))
            <p class="font-body text-xs text-on-surface-variant flex items-start gap-1">
                <span class="material-symbols-outlined text-base text-primary shrink-0" aria-hidden="true">location_on</span>
                <span>{{ $paket['location'] }}</span>
            </p>
        @endif

        <div class="pt-3 border-t border-outline-variant flex items-center justify-between gap-3 mt-auto">
            <div>
                <p class="font-label text-[11px] text-on-surface-variant uppercase tracking-wide">Mulai dari</p>
                <p class="font-title text-base font-bold text-primary tabular-nums">
                    {{ $paket['price_formatted'] }}<span class="text-xs font-medium text-on-surface-variant"> /orang</span>
                </p>
            </div>
            <a
                href="{{ route('wisata.show', $paket['slug']) }}"
                class="inline-flex items-center px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-xs font-semibold hover:bg-primary-deep transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                Lihat Detail
            </a>
        </div>
    </div>
</article>
