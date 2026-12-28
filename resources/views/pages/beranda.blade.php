@extends('layouts.app')

@section('title', 'Beranda - Politeknik Pariwisata Nusantara')
@section('meta_description', 'Portal resmi Politeknik Pariwisata Nusantara — pendidikan vokasi perhotelan, kuliner, konvensi acara, dan paket wisata edukasi.')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-inverse-surface text-white overflow-hidden">
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1600&auto=format&fit=crop"
                alt="Suasana hotel praktik dan lingkungan kampus Politeknik Pariwisata Nusantara"
                class="w-full h-full object-cover opacity-35"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-inverse-surface/95 via-inverse-surface/75 to-inverse-surface/30"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 font-label text-xs font-semibold tracking-wide text-secondary mb-5">
                    <span class="w-2 h-2 rounded-full bg-secondary"></span>
                    Pendidikan Vokasi Pariwisata Terdepan
                </span>

                <h1 class="font-headline text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight mb-5">
                    Membangun Generasi <span class="text-secondary">Hospitality</span> Berdaya Saing Global
                </h1>

                <p class="font-body text-base sm:text-lg text-surface-high leading-relaxed mb-8 max-w-xl">
                    Politeknik Pariwisata Nusantara mencetak profesional perhotelan, kuliner, dan pariwisata yang kompeten, berkarakter, dan berakar pada kearifan budaya Nusantara.
                </p>

                <div class="flex flex-col sm:flex-row gap-3">
                    <x-button href="#program-studi" variant="primary" class="shadow-lift">
                        <span>Lihat Program Studi</span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                    </x-button>
                    <x-button href="{{ route('wisata.index') }}" variant="ghost-light">
                        <span class="material-symbols-outlined text-base text-secondary" aria-hidden="true">explore</span>
                        <span>Jelajahi Wisata Edukasi</span>
                    </x-button>
                </div>

                <div class="mt-10 grid grid-cols-3 gap-4 max-w-md">
                    @foreach ($stats as $stat)
                        <div>
                            <p class="font-headline text-2xl sm:text-3xl font-extrabold text-secondary">{{ $stat['value'] }}</p>
                            <p class="font-body text-xs sm:text-sm text-surface-high mt-1">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur --}}
    <section class="py-16 sm:py-20 bg-surface-lowest">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                <div class="relative">
                    <div class="aspect-[4/5] max-h-[520px] rounded-2xl overflow-hidden bg-surface-high shadow-lift">
                        <img
                            src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=900&auto=format&fit=crop"
                            alt="Dr. Hendrawan Kusuma, M.Par., Direktur Politeknik Pariwisata Nusantara"
                            class="w-full h-full object-cover object-top"
                        >
                    </div>
                    <div class="absolute -bottom-4 right-2 sm:right-6 bg-surface-lowest border border-outline-variant rounded-xl shadow-lift px-5 py-4 max-w-[260px]">
                        <p class="font-title text-sm font-semibold text-on-surface">Dr. Hendrawan Kusuma, M.Par.</p>
                        <p class="font-body text-xs text-primary mt-0.5">Direktur Politeknik Pariwisata Nusantara</p>
                    </div>
                </div>

                <div class="pt-4 lg:pt-0">
                    <span class="font-label text-xs font-semibold tracking-widest uppercase text-primary">Sambutan Direktur</span>
                    <h2 class="font-headline text-2xl sm:text-3xl lg:text-4xl font-bold text-on-surface mt-3 mb-6 leading-tight">
                        Menyiapkan Talenta Pariwisata yang Tangguh dan Beretika
                    </h2>
                    <div class="space-y-4 font-body text-base text-on-surface-variant leading-relaxed">
                        <p>Selamat datang di Politeknik Pariwisata Nusantara. Kami berkomitmen menyelenggarakan pendidikan vokasi yang relevan dengan kebutuhan industri perhotelan, kuliner, dan perjalanan wisata, tanpa meninggalkan nilai-nilai keramahan khas Indonesia.</p>
                        <p>Melalui pembelajaran berbasis praktik, teaching factory, dan kolaborasi dengan mitra industri, kami membekali mahasiswa dengan kompetensi teknis, sikap profesional, serta jiwa melayani yang menjadi ciri utama insan hospitality.</p>
                    </div>
                    <div class="mt-8 pl-4 border-l-4 border-secondary">
                        <p class="font-headline text-lg text-primary italic">"Unggul dalam karya, hangat dalam layanan."</p>
                    </div>
                    <a
                        href="{{ route('profil') }}"
                        class="mt-8 inline-flex items-center gap-2 font-label text-sm font-semibold text-primary hover:text-primary-deep transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded"
                    >
                        <span>Baca profil &amp; visi misi</span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="py-16 sm:py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Program Studi"
                title="Pilihan Program Vokasi Siap Industri"
                subtitle="Kurikulum berbasis kompetensi dengan porsi praktik dominan dan sertifikasi profesi."
                class="mb-10"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($programStudi as $prodi)
                    <article class="bg-surface-lowest rounded-xl border border-outline-variant p-6 shadow-soft hover:shadow-lift transition-shadow flex flex-col">
                        <div class="w-12 h-12 rounded-lg bg-primary-container text-primary flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined" aria-hidden="true">{{ $prodi['icon'] }}</span>
                        </div>
                        <x-badge variant="status" class="self-start text-[11px] mb-3">{{ $prodi['accreditation'] }}</x-badge>
                        <h3 class="font-title text-lg font-semibold text-on-surface mb-2">{{ $prodi['title'] }}</h3>
                        <p class="font-body text-sm text-on-surface-variant leading-relaxed">{{ $prodi['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Paket Wisata Edukasi Unggulan --}}
    <section class="py-16 sm:py-20 bg-surface-lowest border-y border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Modul Unggulan"
                eyebrow-color="text-secondary"
                title="Paket Wisata Edukasi"
                subtitle="Belajar langsung di lingkungan kampus vokasi pariwisata melalui paket kunjungan tematik untuk sekolah, komunitas, dan instansi."
                class="mb-10"
            >
                <x-slot:action>
                    <x-button href="{{ route('wisata.index') }}" variant="primary">
                        <span>Lihat Semua Paket</span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                    </x-button>
                </x-slot:action>
            </x-section-heading>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($featuredPackages as $paket)
                    <x-paket-card :paket="$paket" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cuplikan Galeri Kegiatan --}}
    <section class="py-16 sm:py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Dokumentasi"
                title="Cuplikan Galeri Wisata Edukasi"
                subtitle="Momen praktik kuliner, simulasi hospitality, dan kunjungan lapangan peserta bersama instruktur kami."
                class="mb-10"
            >
                <x-slot:action>
                    <x-button href="{{ route('wisata.index') }}#galeri-wisata" variant="tertiary">
                        <span>Buka Galeri Lengkap</span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">photo_library</span>
                    </x-button>
                </x-slot:action>
            </x-section-heading>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($galleryPreview as $item)
                    <a
                        href="{{ route('wisata.index') }}#galeri-wisata"
                        class="group bg-surface-lowest rounded-xl border border-outline-variant overflow-hidden shadow-soft hover:shadow-lift transition-shadow focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <div class="relative aspect-[4/3] bg-surface-high overflow-hidden">
                            <img
                                src="{{ $item['img'] }}"
                                alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                            <x-badge variant="surface" class="absolute top-3 left-3 text-[11px]">{{ $item['category'] }}</x-badge>
                        </div>
                        <div class="p-4">
                            <h3 class="font-title text-base font-semibold text-on-surface group-hover:text-primary transition-colors">{{ $item['title'] }}</h3>
                            <p class="font-body text-xs text-on-surface-variant mt-1">{{ $item['date'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section id="berita" class="py-16 sm:py-20 bg-surface-lowest border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Informasi Terkini"
                title="Berita & Pengumuman"
                class="mb-10"
            />

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <article class="lg:col-span-2 bg-surface rounded-2xl border border-outline-variant overflow-hidden shadow-soft">
                    <div class="aspect-[16/9] bg-surface-high">
                        <img
                            src="{{ $featuredNews['image'] }}"
                            alt="{{ $featuredNews['image_alt'] }}"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                    </div>
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-3 mb-3">
                            <x-badge variant="status">{{ $featuredNews['category'] }}</x-badge>
                            <span class="font-body text-sm text-on-surface-variant">{{ $featuredNews['date'] }}</span>
                        </div>
                        <h3 class="font-headline text-xl sm:text-2xl font-bold text-on-surface mb-3">{{ $featuredNews['title'] }}</h3>
                        <p class="font-body text-base text-on-surface-variant leading-relaxed mb-5">{{ $featuredNews['excerpt'] }}</p>
                        <a
                            href="{{ route('profil') }}"
                            class="inline-flex items-center gap-2 font-label text-sm font-semibold text-primary hover:text-primary-deep transition-colors focus-visible:outline-2 focus-visible:outline-primary rounded"
                        >
                            <span>Lihat profil prestasi kampus</span>
                            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>

                <div class="bg-surface rounded-2xl border border-outline-variant p-6 shadow-soft">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <h3 class="font-title text-lg font-semibold text-on-surface">Pengumuman</h3>
                        <x-badge variant="numeric">Terbaru</x-badge>
                    </div>
                    <ul class="space-y-4">
                        @foreach ($announcements as $item)
                            <li class="{{ !$loop->last ? 'border-b border-outline-variant pb-4' : '' }}">
                                <p class="font-label text-xs font-semibold text-primary mb-1">{{ $item['date'] }}</p>
                                <p class="font-body text-sm text-on-surface leading-relaxed">{{ $item['title'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="py-16 sm:py-20 bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Fasilitas Kampus"
                title="Lingkungan Belajar Berstandar Industri"
                subtitle="Fasilitas praktik nyata untuk mengasah kompetensi mahasiswa sejak semester awal."
                class="mb-10"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($facilities as $facility)
                    <article class="group rounded-xl overflow-hidden border border-outline-variant bg-surface-lowest shadow-soft">
                        <div class="aspect-[4/3] overflow-hidden bg-surface-high">
                            <img
                                src="{{ $facility['image'] }}"
                                alt="{{ $facility['alt'] }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                        </div>
                        <div class="p-4">
                            <h3 class="font-title text-base font-semibold text-on-surface">{{ $facility['title'] }}</h3>
                            <p class="font-body text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $facility['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-16 bg-primary text-on-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <h2 class="font-headline text-2xl sm:text-3xl font-bold">Rencanakan Kunjungan Edukasi ke Kampus Kami</h2>
                <p class="font-body text-base text-primary-container mt-3 leading-relaxed">
                    Kami menerima kunjungan studi banding dari sekolah, komunitas, dan instansi dengan paket pembelajaran yang dapat disesuaikan.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <x-button href="{{ route('wisata.index') }}" variant="secondary">
                    <span>Lihat Paket Wisata</span>
                </x-button>
                <x-button href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" variant="ghost-light">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">chat</span>
                    <span>Hubungi Kami</span>
                </x-button>
            </div>
        </div>
    </section>
@endsection
