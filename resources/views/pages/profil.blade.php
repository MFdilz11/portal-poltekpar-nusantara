@extends('layouts.app')

@section('title', 'Profil & Visi Misi - Politeknik Pariwisata Nusantara')
@section('meta_description', 'Profil institusi, visi, misi, dan nilai dasar Politeknik Pariwisata Nusantara.')

@section('content')
    {{-- Page Hero --}}
    <section class="relative bg-inverse-surface text-white overflow-hidden">
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1600&auto=format&fit=crop"
                alt="Mahasiswa vokasi pariwisata dalam kegiatan pembelajaran"
                class="w-full h-full object-cover opacity-25"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-inverse-surface/95 to-inverse-surface/60"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <nav aria-label="Breadcrumb" class="font-body text-sm text-surface-high mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors focus-visible:outline-2 focus-visible:outline-secondary rounded">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-secondary font-medium">Profil</span>
            </nav>
            <p class="font-label text-xs font-semibold tracking-widest uppercase text-secondary mb-3">Profil Institusi</p>
            <h1 class="font-headline text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight max-w-3xl">
                Mencetak Insan Hospitality <span class="text-secondary">Kelas Dunia</span>
            </h1>
            <p class="font-body text-base sm:text-lg text-surface-high mt-5 max-w-2xl leading-relaxed">
                Mengenal lebih dekat jati diri, visi, dan komitmen Politeknik Pariwisata Nusantara dalam memajukan pendidikan vokasi pariwisata Indonesia.
            </p>
        </div>
    </section>

    {{-- Tentang Kami & Milestones --}}
    <section class="py-16 sm:py-20 bg-surface-lowest">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start">
                <div>
                    <span class="font-label text-xs font-semibold tracking-widest uppercase text-primary">Tentang Kami</span>
                    <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface mt-3 mb-5 leading-tight">
                        Kampus Vokasi yang Tumbuh Bersama Industri
                    </h2>
                    <div class="space-y-4 font-body text-base text-on-surface-variant leading-relaxed">
                        <p>Politeknik Pariwisata Nusantara adalah perguruan tinggi vokasi negeri yang berfokus pada pengembangan sumber daya manusia di bidang perhotelan, seni kuliner, pengelolaan konvensi dan acara, serta usaha perjalanan wisata.</p>
                        <p>Berlokasi di Bandung, Jawa Barat, kampus ini hadir sebagai pusat pembelajaran berbasis praktik (<em>practice-based learning</em>) yang memadukan standar industri nasional dan internasional dengan nilai-nilai keramahan khas budaya Nusantara.</p>
                        <p>Melalui pendekatan <em>teaching factory</em>, laboratorium berstandar industri, serta kemitraan strategis dengan jaringan hotel dan perusahaan pariwisata, lulusan kami dipersiapkan untuk langsung berkontribusi di dunia kerja.</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    @foreach ($milestones as $item)
                        <div class="rounded-xl p-5 {{ $item['highlight'] ? 'bg-primary text-on-primary' : 'bg-surface-mid border border-outline-variant' }}">
                            <p class="font-headline text-2xl sm:text-3xl font-extrabold {{ $item['highlight'] ? 'text-secondary' : 'text-primary' }}">
                                {{ $item['value'] }}
                            </p>
                            <p class="font-body text-sm mt-2 {{ $item['highlight'] ? 'text-primary-container' : 'text-on-surface-variant' }}">
                                {{ $item['label'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-16 sm:py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <x-section-heading
                eyebrow="Arah & Tujuan"
                title="Visi & Misi"
            />

            <div class="bg-primary text-on-primary rounded-2xl p-8 sm:p-10 shadow-lift">
                <div class="flex items-center gap-3 mb-4">
                    <span class="material-symbols-outlined text-secondary text-3xl" aria-hidden="true">visibility</span>
                    <p class="font-label text-sm font-semibold tracking-widest uppercase text-secondary">Visi Institusi 2035</p>
                </div>
                <blockquote class="font-headline text-xl sm:text-2xl lg:text-3xl font-bold leading-snug max-w-4xl">
                    “Menjadi Politeknik Pariwisata unggulan di Asia Tenggara yang menghasilkan insan hospitality profesional, berdaya saing global, inovatif, dan berakar pada kearifan budaya Nusantara.”
                </blockquote>
            </div>

            <div class="bg-surface-lowest rounded-2xl border border-outline-variant p-8 sm:p-10 shadow-soft">
                <div class="flex items-center gap-3 mb-6">
                    <span class="material-symbols-outlined text-primary text-3xl" aria-hidden="true">flag</span>
                    <h3 class="font-headline text-xl sm:text-2xl font-bold text-on-surface">Misi Institusi</h3>
                </div>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($missions as $index => $mission)
                        <li class="flex gap-4">
                            <span class="w-8 h-8 rounded-full bg-primary-container text-primary font-label text-sm font-bold flex items-center justify-center shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <p class="font-body text-base text-on-surface-variant leading-relaxed">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Nilai Dasar --}}
    <section class="py-16 sm:py-20 bg-surface-lowest border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Nilai-Nilai Kami"
                title="Nilai Dasar Insan Poltekpar"
                class="mb-10"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($coreValues as $val)
                    <div class="bg-surface rounded-xl border border-outline-variant p-6 shadow-soft">
                        <div class="w-12 h-12 rounded-lg bg-secondary-container text-secondary flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined" aria-hidden="true">{{ $val['icon'] }}</span>
                        </div>
                        <h3 class="font-title text-lg font-semibold text-on-surface mb-2">{{ $val['title'] }}</h3>
                        <p class="font-body text-sm text-on-surface-variant leading-relaxed">{{ $val['description'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 bg-surface-mid rounded-2xl border border-outline-variant p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div>
                    <h3 class="font-headline text-xl font-bold text-on-surface">Tertarik Mengunjungi Kampus Kami?</h3>
                    <p class="font-body text-sm sm:text-base text-on-surface-variant mt-1">
                        Jelajahi paket wisata edukasi untuk merasakan langsung suasana belajar di Politeknik Pariwisata Nusantara.
                    </p>
                </div>
                <x-button href="{{ route('wisata.index') }}" variant="primary" class="shrink-0">
                    <span>Jelajahi Wisata Edukasi</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </x-button>
            </div>
        </div>
    </section>
@endsection
