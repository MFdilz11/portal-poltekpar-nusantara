@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
    {{-- Kartu Statistik Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-label text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Paket Wisata</p>
                    <p class="font-headline text-3xl font-extrabold text-primary mt-1 tabular-nums">{{ $stats['total_packages'] }}</p>
                    <p class="font-body text-xs text-on-surface-variant mt-1">{{ $stats['active_packages'] }} aktif tayang</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">tour</span>
                </div>
            </div>
        </div>

        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-label text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Kategori Wisata</p>
                    <p class="font-headline text-3xl font-extrabold text-primary mt-1 tabular-nums">{{ $stats['total_categories'] }}</p>
                    <p class="font-body text-xs text-on-surface-variant mt-1">Kategori unik paket</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-secondary-container text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">category</span>
                </div>
            </div>
        </div>

        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-label text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Foto Galeri</p>
                    <p class="font-headline text-3xl font-extrabold text-primary mt-1 tabular-nums">{{ $stats['total_galleries'] }}</p>
                    <p class="font-body text-xs text-on-surface-variant mt-1">Dokumentasi kegiatan</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">photo_library</span>
                </div>
            </div>
        </div>

        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-5 shadow-soft">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-label text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Konten Portal</p>
                    <p class="font-headline text-3xl font-extrabold text-primary mt-1 tabular-nums">
                        {{ $stats['total_programs'] + $stats['total_news'] + $stats['total_announcements'] + $stats['total_facilities'] }}
                    </p>
                    <p class="font-body text-xs text-on-surface-variant mt-1">
                        {{ $stats['total_programs'] }} Prodi &bull; {{ $stats['total_news'] }} Berita &bull; {{ $stats['total_facilities'] }} Fasilitas
                    </p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-secondary-container text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">web</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Aksi Cepat & Paket Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface-lowest rounded-xl border border-outline-variant shadow-soft overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between gap-3">
                <h2 class="font-title text-base font-semibold text-on-surface">Paket Wisata Edukasi Terbaru</h2>
                <a href="{{ route('admin.paket.index') }}" class="font-label text-xs font-semibold text-primary hover:text-primary-deep">
                    Kelola Semua &rarr;
                </a>
            </div>
            <div class="divide-y divide-outline-variant">
                @forelse ($recentPackages as $paket)
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-title text-sm font-semibold text-on-surface truncate">{{ $paket->title }}</p>
                            <p class="font-body text-xs text-on-surface-variant mt-0.5">
                                {{ $paket->category_label }} &bull; {{ $paket->price_formatted }} /orang
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2.5 py-1 rounded-full font-label text-[11px] font-semibold {{ $paket->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-low text-on-surface-variant' }}">
                                {{ $paket->is_active ? 'Tayang' : 'Draft' }}
                            </span>
                            <a href="{{ route('admin.paket.edit', $paket) }}" class="px-3 py-1.5 rounded-lg border border-outline-variant font-label text-xs font-semibold text-primary hover:bg-surface-mid">
                                Ubah
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-6 text-sm text-on-surface-variant text-center">Belum ada data paket wisata edukasi.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-surface-lowest rounded-xl border border-outline-variant p-5 shadow-soft flex flex-col justify-between gap-4">
            <div>
                <h2 class="font-title text-base font-semibold text-on-surface mb-3">Aksi Cepat</h2>
                <div class="space-y-2.5">
                    <a href="{{ route('admin.paket.create') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                        <span>Tambah Paket Wisata</span>
                    </a>
                    <a href="{{ route('admin.galeri.create') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-secondary text-on-secondary font-label text-sm font-semibold hover:bg-secondary-container transition-colors">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">add_photo_alternate</span>
                        <span>Unggah Foto Galeri</span>
                    </a>
                    <a href="{{ route('admin.berita.create') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-outline-variant text-on-surface font-label text-sm font-semibold hover:bg-surface-mid transition-colors">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">edit_note</span>
                        <span>Tulis Berita Kampus</span>
                    </a>
                </div>
            </div>
            <div class="pt-4 border-t border-outline-variant text-xs text-on-surface-variant">
                Total <strong class="text-on-surface">{{ $stats['total_announcements'] }}</strong> pengumuman &bull;
                <strong class="text-on-surface">{{ $stats['total_programs'] }}</strong> program studi
            </div>
        </div>
    </div>
@endsection
