@extends('layouts.app')

@section('title', 'Paket Wisata Edukasi & Galeri - Politeknik Pariwisata Nusantara')
@section('meta_description', 'Daftar paket wisata edukasi Politeknik Pariwisata Nusantara dengan filter kategori, pencarian, dan galeri dokumentasi kegiatan.')

@section('content')
    {{-- Header Halaman --}}
    <section class="bg-surface-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <nav aria-label="Breadcrumb" class="font-body text-sm text-on-surface-variant mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-primary rounded">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-primary font-medium">Wisata Edukasi</span>
            </nav>
            <div class="max-w-3xl">
                <span class="font-label text-xs font-semibold tracking-widest uppercase text-secondary">Modul Khusus</span>
                <h1 class="font-headline text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface mt-3 leading-tight">
                    Paket Wisata Edukasi &amp; Galeri
                </h1>
                <p class="font-body text-base sm:text-lg text-on-surface-variant mt-4 leading-relaxed">
                    Rasakan pengalaman belajar langsung di lingkungan kampus vokasi pariwisata. Pilih paket tematik untuk sekolah, komunitas, maupun instansi.
                </p>
            </div>
        </div>
    </section>

    {{-- Katalog & Galeri Interaktif (Alpine.js) --}}
    <section class="py-10 sm:py-14 bg-surface" x-data="wisataPage()" x-init="init()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Filter Bar --}}
            <div class="bg-surface-lowest rounded-xl border border-outline-variant p-4 sm:p-5 shadow-soft mb-8">
                <div class="flex flex-col lg:flex-row lg:items-end gap-4">
                    <div class="flex-1">
                        <label for="cari-paket" class="block font-label text-xs font-semibold text-on-surface mb-2">Cari paket wisata</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl" aria-hidden="true">search</span>
                            <input
                                id="cari-paket"
                                type="search"
                                x-model="q"
                                placeholder="Cari nama paket, mis. kuliner..."
                                class="w-full h-11 pl-10 pr-4 rounded-lg border border-outline-variant bg-surface-low font-body text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="flex-1">
                        <p class="block font-label text-xs font-semibold text-on-surface mb-2">Filter kategori</p>
                        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Kategori paket wisata edukasi">
                            <template x-for="cat in categories" :key="cat.value">
                                <button
                                    type="button"
                                    role="tab"
                                    @click="active = cat.value"
                                    :aria-selected="(active === cat.value).toString()"
                                    :class="active === cat.value ? 'bg-primary text-on-primary border-primary' : 'bg-surface-low text-on-surface-variant border-outline-variant hover:border-primary hover:text-primary'"
                                    class="px-4 h-10 rounded-full border font-label text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                >
                                    <span x-text="cat.label"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="lg:pb-0">
                        <button
                            type="button"
                            @click="reset()"
                            class="h-10 px-4 rounded-lg border border-outline-variant text-on-surface-variant font-label text-sm font-semibold hover:bg-surface-mid inline-flex items-center gap-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">restart_alt</span>
                            <span>Reset</span>
                        </button>
                    </div>
                </div>
                <p class="mt-4 font-body text-sm text-on-surface-variant">
                    Menampilkan <span class="font-semibold text-primary" x-text="filtered().length"></span> paket wisata edukasi.
                </p>
            </div>

            {{-- Grid Paket Wisata --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
                <template x-for="p in filtered()" :key="p.slug">
                    <article class="bg-surface-lowest rounded-xl border border-outline-variant overflow-hidden shadow-soft hover:shadow-lift transition-shadow flex flex-col h-full">
                        <div class="relative aspect-[4/3] bg-surface-high overflow-hidden">
                            <img
                                :src="p.img"
                                :alt="p.alt"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                            <span
                                class="absolute top-3 left-3 px-3 py-1 rounded-full bg-surface-lowest/95 text-primary font-label text-xs font-semibold shadow-sm"
                                x-text="p.categoryLabel"
                            ></span>
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-label text-[11px] font-semibold">
                                Tersedia
                            </span>
                        </div>

                        <div class="p-5 flex flex-col gap-3 flex-1">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-on-surface-variant font-body text-xs">
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">schedule</span>
                                    <span x-text="p.duration"></span>
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">group</span>
                                    <span x-text="'Min. ' + p.min + ' orang'"></span>
                                </span>
                            </div>

                            <h2 class="font-title text-lg font-semibold text-on-surface leading-snug">
                                <a :href="p.url" class="hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-primary rounded" x-text="p.title"></a>
                            </h2>

                            <p class="font-body text-sm text-on-surface-variant leading-relaxed flex-1" x-text="p.summary"></p>

                            <p class="font-body text-xs text-on-surface-variant flex items-start gap-1">
                                <span class="material-symbols-outlined text-base text-primary shrink-0" aria-hidden="true">location_on</span>
                                <span x-text="p.location"></span>
                            </p>

                            <div class="pt-3 border-t border-outline-variant flex items-center justify-between gap-3 mt-auto">
                                <div>
                                    <p class="font-label text-[11px] text-on-surface-variant uppercase tracking-wide">Mulai dari</p>
                                    <p class="font-title text-base font-bold text-primary tabular-nums">
                                        <span x-text="p.price"></span><span class="text-xs font-medium text-on-surface-variant"> /orang</span>
                                    </p>
                                </div>
                                <a
                                    :href="p.url"
                                    class="inline-flex items-center px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-xs font-semibold hover:bg-primary-deep transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            {{-- Empty State --}}
            <div x-show="filtered().length === 0" x-cloak class="mt-6 bg-surface-lowest border border-outline-variant rounded-xl p-10 text-center">
                <span class="material-symbols-outlined text-5xl text-outline mb-3" aria-hidden="true">search_off</span>
                <h3 class="font-title text-lg font-semibold text-on-surface">Paket tidak ditemukan</h3>
                <p class="font-body text-sm text-on-surface-variant mt-2">Coba kata kunci lain atau pilih kategori "Semua Paket".</p>
                <button
                    type="button"
                    @click="reset()"
                    class="mt-4 inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    Reset Filter
                </button>
            </div>
        </div>

        {{-- Galeri Wisata Edukasi --}}
        <div id="galeri-wisata" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 sm:mt-20">
            <x-section-heading
                eyebrow="Dokumentasi Kegiatan"
                title="Galeri Wisata Edukasi"
                subtitle="Momen belajar seru peserta dari berbagai sekolah dan instansi di lingkungan kampus kami."
                class="mb-8"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <template x-for="(g, idx) in gallery" :key="idx">
                    <button
                        type="button"
                        @click="openLightbox(idx)"
                        class="group text-left bg-surface-lowest rounded-xl border border-outline-variant overflow-hidden shadow-soft hover:shadow-lift transition-shadow focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                    >
                        <div class="relative aspect-[4/3] bg-surface-high overflow-hidden">
                            <img
                                :src="g.img"
                                :alt="g.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                            <div class="absolute inset-0 bg-inverse-surface/0 group-hover:bg-inverse-surface/25 transition-colors flex items-center justify-center">
                                <span class="w-11 h-11 rounded-full bg-surface-lowest/90 text-primary flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lift">
                                    <span class="material-symbols-outlined" aria-hidden="true">zoom_in</span>
                                </span>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="font-label text-[11px] font-semibold text-primary uppercase tracking-wide" x-text="g.category"></p>
                            <h3 class="font-title text-base font-semibold text-on-surface mt-1" x-text="g.title"></h3>
                            <p class="font-body text-xs text-on-surface-variant mt-1" x-text="g.date"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        {{-- Modal Lightbox --}}
        <div
            x-show="lightboxOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-[80] bg-inverse-surface/90 flex items-center justify-center p-4"
            @keydown.escape.window="closeLightbox()"
            @click.self="closeLightbox()"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau foto galeri"
        >
            <div class="relative w-full max-w-5xl" @click.stop>
                <div class="flex items-center justify-between gap-4 mb-3 text-white">
                    <div class="min-w-0">
                        <p class="font-label text-xs text-secondary uppercase tracking-wide" x-text="gallery[lbIndex]?.category"></p>
                        <h3 class="font-title text-base sm:text-lg font-semibold truncate" x-text="gallery[lbIndex]?.title"></h3>
                    </div>
                    <button
                        type="button"
                        @click="closeLightbox()"
                        class="w-10 h-10 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center shrink-0 focus-visible:outline-2 focus-visible:outline-secondary"
                        aria-label="Tutup pratinjau"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="relative bg-black/30 rounded-xl overflow-hidden">
                    <img
                        :src="gallery[lbIndex]?.img"
                        :alt="gallery[lbIndex]?.title"
                        class="w-full max-h-[75vh] object-contain mx-auto"
                    >
                    <button
                        type="button"
                        @click="prev()"
                        class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center focus-visible:outline-2 focus-visible:outline-secondary"
                        aria-label="Foto sebelumnya"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                    </button>
                    <button
                        type="button"
                        @click="next()"
                        class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center focus-visible:outline-2 focus-visible:outline-secondary"
                        aria-label="Foto berikutnya"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                    </button>
                </div>

                <p class="text-center font-body text-sm text-surface-high mt-3">
                    <span x-text="lbIndex + 1"></span> / <span x-text="gallery.length"></span>
                    <span class="mx-2">&bull;</span>
                    <span x-text="gallery[lbIndex]?.date"></span>
                </p>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function wisataPage() {
            return {
                q: @js($initialQuery ?? ''),
                active: @js($initialCategory ?? 'all'),
                categories: @js($categories),
                packages: @js($packages),
                gallery: @js($gallery),
                lightboxOpen: false,
                lbIndex: 0,
                filtered() {
                    const query = this.q.toLowerCase().trim();
                    return this.packages.filter((p) => {
                        const matchCat = this.active === 'all' || p.category === this.active;
                        const haystack = `${p.title} ${p.summary} ${p.categoryLabel} ${p.location}`.toLowerCase();
                        const matchQ = !query || haystack.includes(query);
                        return matchCat && matchQ;
                    });
                },
                reset() {
                    this.q = '';
                    this.active = 'all';
                },
                openLightbox(index) {
                    this.lbIndex = index;
                    this.lightboxOpen = true;
                    document.body.style.overflow = 'hidden';
                },
                closeLightbox() {
                    this.lightboxOpen = false;
                    document.body.style.overflow = '';
                },
                next() {
                    this.lbIndex = (this.lbIndex + 1) % this.gallery.length;
                },
                prev() {
                    this.lbIndex = (this.lbIndex - 1 + this.gallery.length) % this.gallery.length;
                },
                init() {
                    window.addEventListener('keydown', (e) => {
                        if (!this.lightboxOpen) return;
                        if (e.key === 'ArrowRight') this.next();
                        if (e.key === 'ArrowLeft') this.prev();
                    });
                },
            };
        }
    </script>
@endpush
