@extends('layouts.app')

@section('title', 'Detail Paket: ' . $paket['title'] . ' - Politeknik Pariwisata Nusantara')
@section('meta_description', $paket['summary'])

@section('content')
    {{-- Header Paket --}}
    <section class="bg-surface-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <nav aria-label="Breadcrumb" class="font-body text-sm text-on-surface-variant mb-4 flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-primary rounded">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('wisata.index') }}" class="hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-primary rounded">Wisata Edukasi</a>
                <span aria-hidden="true">/</span>
                <span class="text-primary font-medium">{{ $paket['title'] }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-3 mb-4">
                <x-badge variant="status">{{ $paket['category_label'] }}</x-badge>
                @if ($paket['is_active'])
                    <x-badge variant="success">
                        <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span>
                        <span>Tersedia</span>
                    </x-badge>
                @endif
            </div>

            <h1 class="font-headline text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface leading-tight max-w-4xl">
                {{ $paket['title'] }}
            </h1>
            <p class="font-body text-base sm:text-lg text-on-surface-variant mt-4 max-w-3xl leading-relaxed">
                {{ $paket['subtitle'] }}
            </p>
        </div>
    </section>

    {{-- Konten Utama & Sidebar --}}
    <section class="py-10 sm:py-14 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Kolom Kiri: Konten Detail --}}
                <div class="lg:col-span-2 space-y-8">
                    <div class="rounded-2xl overflow-hidden border border-outline-variant shadow-soft bg-surface-high">
                        <img
                            src="{{ $paket['thumbnail'] }}"
                            alt="{{ $paket['thumbnail_alt'] }}"
                            class="w-full aspect-[16/9] object-cover"
                        >
                    </div>

                    {{-- Info Ringkas --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-4">
                            <p class="font-label text-[11px] uppercase tracking-wide text-on-surface-variant mb-1">Durasi</p>
                            <p class="font-title text-sm font-semibold text-on-surface">{{ $paket['duration_short'] }}</p>
                            <p class="font-body text-xs text-on-surface-variant mt-0.5">{{ $paket['duration_hours'] }}</p>
                        </div>
                        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-4">
                            <p class="font-label text-[11px] uppercase tracking-wide text-on-surface-variant mb-1">Lokasi</p>
                            <p class="font-title text-sm font-semibold text-on-surface">{{ $paket['location_short'] }}</p>
                            <p class="font-body text-xs text-on-surface-variant mt-0.5">{{ $paket['location'] }}</p>
                        </div>
                        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-4">
                            <p class="font-label text-[11px] uppercase tracking-wide text-on-surface-variant mb-1">Kapasitas</p>
                            <p class="font-title text-sm font-semibold text-on-surface">Min. {{ $paket['min_participants'] }} Orang</p>
                            <p class="font-body text-xs text-on-surface-variant mt-0.5">Maks. {{ $paket['max_participants'] }} orang/sesi</p>
                        </div>
                        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-4">
                            <p class="font-label text-[11px] uppercase tracking-wide text-on-surface-variant mb-1">Kategori</p>
                            <p class="font-title text-sm font-semibold text-on-surface">{{ $paket['category_label'] }}</p>
                            <p class="font-body text-xs text-on-surface-variant mt-0.5">Edukasi praktik</p>
                        </div>
                    </div>

                    {{-- Deskripsi Program --}}
                    <article class="bg-surface-lowest rounded-2xl border border-outline-variant p-6 sm:p-8 shadow-soft">
                        <h2 class="font-headline text-xl sm:text-2xl font-bold text-on-surface mb-4">Deskripsi Program</h2>
                        <div class="space-y-4 font-body text-base text-on-surface-variant leading-relaxed">
                            @foreach ($paket['description'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </article>

                    {{-- Tab Interaktif: Itinerary & Fasilitas --}}
                    <div
                        x-data="{ tab: 'itinerary' }"
                        class="bg-surface-lowest rounded-2xl border border-outline-variant p-6 sm:p-8 shadow-soft"
                    >
                        <div role="tablist" aria-label="Rincian paket wisata" class="flex flex-wrap items-center gap-2 mb-6 pb-4 border-b border-outline-variant">
                            <button
                                type="button"
                                role="tab"
                                id="tab-itinerary"
                                aria-controls="panel-itinerary"
                                :aria-selected="(tab === 'itinerary').toString()"
                                @click="tab = 'itinerary'"
                                :class="tab === 'itinerary' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-low text-on-surface-variant border-outline-variant hover:bg-surface-mid'"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full border font-label text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                            >
                                <span class="material-symbols-outlined text-base" aria-hidden="true">event_note</span>
                                <span>Rencana Kegiatan (Itinerary)</span>
                            </button>
                            <button
                                type="button"
                                role="tab"
                                id="tab-fasilitas"
                                aria-controls="panel-fasilitas"
                                :aria-selected="(tab === 'fasilitas').toString()"
                                @click="tab = 'fasilitas'"
                                :class="tab === 'fasilitas' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-low text-on-surface-variant border-outline-variant hover:bg-surface-mid'"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full border font-label text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                            >
                                <span class="material-symbols-outlined text-base" aria-hidden="true">checklist</span>
                                <span>Fasilitas yang Didapat</span>
                            </button>
                        </div>

                        {{-- Panel Itinerary --}}
                        <div
                            id="panel-itinerary"
                            role="tabpanel"
                            aria-labelledby="tab-itinerary"
                            x-show="tab === 'itinerary'"
                            x-transition.opacity
                        >
                            <h2 class="font-headline text-xl sm:text-2xl font-bold text-on-surface mb-6">Rencana Kegiatan (Itinerary)</h2>
                            <ol class="space-y-5">
                                @foreach ($paket['itinerary'] as $index => $step)
                                    <li class="flex gap-4">
                                        <div class="flex flex-col items-center">
                                            <span class="w-9 h-9 rounded-full bg-primary text-on-primary font-label text-sm font-bold flex items-center justify-center shrink-0">
                                                {{ $index + 1 }}
                                            </span>
                                            @if (!$loop->last)
                                                <span class="w-px flex-1 bg-outline-variant mt-2"></span>
                                            @endif
                                        </div>
                                        <div class="{{ !$loop->last ? 'pb-2' : '' }}">
                                            <p class="font-label text-xs font-semibold text-primary mb-1">{{ $step['time'] }}</p>
                                            <h3 class="font-title text-base font-semibold text-on-surface">{{ $step['title'] }}</h3>
                                            <p class="font-body text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $step['description'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </div>

                        {{-- Panel Fasilitas --}}
                        <div
                            id="panel-fasilitas"
                            role="tabpanel"
                            aria-labelledby="tab-fasilitas"
                            x-show="tab === 'fasilitas'"
                            x-cloak
                            x-transition.opacity
                        >
                            <h2 class="font-headline text-xl sm:text-2xl font-bold text-on-surface mb-5">Fasilitas yang Didapat</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                @foreach ($paket['facilities'] as $facility)
                                    <div class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-success mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                        <span class="font-body text-sm text-on-surface-variant">{{ $facility }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Galeri Terkait --}}
                    @if ($relatedGallery->isNotEmpty())
                        <article class="bg-surface-lowest rounded-2xl border border-outline-variant p-6 sm:p-8 shadow-soft">
                            <div class="flex items-center justify-between gap-4 mb-5">
                                <h2 class="font-headline text-xl font-bold text-on-surface">Dokumentasi Kegiatan Terkait</h2>
                                <a href="{{ route('wisata.index') }}#galeri-wisata" class="font-label text-xs font-semibold text-primary hover:text-primary-deep">
                                    Lihat Semua Galeri
                                </a>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach ($relatedGallery as $foto)
                                    <div class="rounded-xl overflow-hidden border border-outline-variant bg-surface">
                                        <div class="aspect-[4/3] bg-surface-high overflow-hidden">
                                            <img src="{{ $foto['img'] }}" alt="{{ $foto['title'] }}" class="w-full h-full object-cover" loading="lazy">
                                        </div>
                                        <div class="p-3.5">
                                            <p class="font-title text-sm font-semibold text-on-surface">{{ $foto['title'] }}</p>
                                            <p class="font-body text-xs text-on-surface-variant mt-0.5">{{ $foto['date'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endif
                </div>

                {{-- Kolom Kanan: Sidebar Harga & CTA --}}
                <aside class="lg:col-span-1">
                    <div class="bg-surface-lowest rounded-2xl border border-outline-variant p-6 shadow-lift sticky top-24">
                        <p class="font-label text-xs uppercase tracking-wide text-on-surface-variant mb-1">Harga per peserta</p>
                        <p class="font-headline text-3xl font-extrabold text-primary tabular-nums mb-1">{{ $paket['price_formatted'] }}</p>
                        <p class="font-body text-sm text-on-surface-variant mb-6">*Harga dapat menyesuaikan jumlah peserta</p>

                        <div class="space-y-3 mb-6 font-body text-sm">
                            <div class="flex justify-between gap-4 py-2 border-b border-outline-variant">
                                <span class="text-on-surface-variant">Durasi</span>
                                <span class="font-medium text-on-surface text-right">{{ $paket['duration_short'] }}</span>
                            </div>
                            <div class="flex justify-between gap-4 py-2 border-b border-outline-variant">
                                <span class="text-on-surface-variant">Minimal peserta</span>
                                <span class="font-medium text-on-surface text-right">{{ $paket['min_participants'] }} orang</span>
                            </div>
                            <div class="flex justify-between gap-4 py-2 border-b border-outline-variant">
                                <span class="text-on-surface-variant">Lokasi</span>
                                <span class="font-medium text-on-surface text-right">{{ $paket['location'] }}</span>
                            </div>
                            <div class="flex justify-between gap-4 py-2">
                                <span class="text-on-surface-variant">Ketersediaan</span>
                                <span class="inline-flex items-center font-medium text-success">
                                    <span class="w-1.5 h-1.5 rounded-full bg-success mr-2" aria-hidden="true"></span>
                                    Buka
                                </span>
                            </div>
                        </div>

                        @php
                            $waText = rawurlencode("Halo Poltekpar Nusantara, saya ingin menanyakan reservasi paket {$paket['title']}.");
                            $mailSubject = rawurlencode("Permintaan Info Paket: {$paket['title']}");
                        @endphp

                        <a
                            href="https://wa.me/6281234567890?text={{ $waText }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors shadow-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">chat</span>
                            <span>Hubungi via WhatsApp</span>
                        </a>

                        <a
                            href="mailto:info@poltekparnusantara.ac.id?subject={{ $mailSubject }}"
                            class="mt-3 w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-lg bg-surface-mid border border-outline-variant text-on-surface font-label text-sm font-semibold hover:bg-surface-high transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">mail</span>
                            <span>Kirim Email</span>
                        </a>

                        <div class="mt-6 p-4 rounded-lg bg-secondary-container/60 border border-secondary/20">
                            <p class="font-title text-sm font-semibold text-on-secondary-container mb-1">Butuh penyesuaian paket?</p>
                            <p class="font-body text-xs text-on-secondary-container leading-relaxed">
                                Kami dapat menyesuaikan durasi, materi, dan jumlah peserta sesuai kebutuhan rombongan Anda.
                            </p>
                        </div>
                    </div>
                </aside>
            </div>

            <div class="mt-10">
                <a
                    href="{{ route('wisata.index') }}"
                    class="inline-flex items-center gap-2 font-label text-sm font-semibold text-primary hover:text-primary-deep transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded"
                >
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke daftar paket</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Paket Wisata Edukasi Lainnya --}}
    @if ($relatedPackages->isNotEmpty())
        <section class="py-14 sm:py-16 bg-surface-lowest border-t border-outline-variant">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    eyebrow="Pilihan Lainnya"
                    title="Paket Wisata Edukasi Lainnya"
                    class="mb-8"
                />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedPackages as $item)
                        <x-paket-card :paket="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
