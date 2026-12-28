@extends('layouts.admin')

@section('title', 'Kelola Galeri Wisata Edukasi')
@section('page_title', 'Galeri Wisata Edukasi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="font-body text-sm text-on-surface-variant">
            Kelola foto dokumentasi kegiatan wisata edukasi yang tampil pada galeri publik.
        </p>
        <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors shrink-0">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add_photo_alternate</span>
            <span>Unggah Foto</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($galleries as $item)
            <article class="bg-surface-lowest rounded-xl border border-outline-variant overflow-hidden shadow-soft flex flex-col">
                <div class="aspect-[4/3] bg-surface-high overflow-hidden">
                    <img src="{{ $item->image_path }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-[11px] font-semibold">
                            {{ $item->category }}
                        </span>
                        <h2 class="font-title text-base font-semibold text-on-surface mt-2">{{ $item->title }}</h2>
                        <p class="font-body text-xs text-on-surface-variant mt-1">
                            {{ $item->date ?: '-' }}
                            @if ($item->tourPackage)
                                &bull; {{ $item->tourPackage->title }}
                            @endif
                        </p>
                    </div>
                    <div class="pt-3 border-t border-outline-variant flex items-center justify-end gap-2">
                        <a href="{{ route('admin.galeri.edit', $item) }}" class="px-3 py-1.5 rounded-lg border border-outline-variant font-label text-xs font-semibold text-primary hover:bg-surface-mid">
                            Ubah
                        </a>
                        <form method="POST" action="{{ route('admin.galeri.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-error/30 font-label text-xs font-semibold text-error hover:bg-error/10">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-surface-lowest rounded-xl border border-outline-variant p-8 text-center text-on-surface-variant">
                Belum ada foto dokumentasi pada galeri.
            </div>
        @endforelse
    </div>
@endsection
