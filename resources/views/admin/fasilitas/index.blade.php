@extends('layouts.admin')

@section('title', 'Kelola Fasilitas Kampus')
@section('page_title', 'Fasilitas Kampus')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="font-body text-sm text-on-surface-variant">Kelola daftar fasilitas praktik yang tampil pada halaman beranda.</p>
        <a href="{{ route('admin.fasilitas.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep shrink-0">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Tambah Fasilitas</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($facilities as $item)
            <article class="bg-surface-lowest rounded-xl border border-outline-variant overflow-hidden shadow-soft flex flex-col">
                <div class="aspect-[4/3] bg-surface-high overflow-hidden">
                    <img src="{{ $item->image }}" alt="{{ $item->alt }}" class="w-full h-full object-cover">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <p class="font-label text-[11px] font-semibold text-primary uppercase tracking-wide">
                            Urutan #{{ $item->sort_order }} {{ $item->category ? '• ' . $item->category : '' }}
                        </p>
                        <h2 class="font-title text-base font-semibold text-on-surface mt-1">{{ $item->name }}</h2>
                        <p class="font-body text-xs text-on-surface-variant mt-1 leading-relaxed">{{ $item->description }}</p>
                    </div>
                    <div class="pt-3 border-t border-outline-variant flex items-center justify-end gap-2">
                        <a href="{{ route('admin.fasilitas.edit', $item) }}" class="px-3 py-1.5 rounded-lg border border-outline-variant font-label text-xs font-semibold text-primary hover:bg-surface-mid">Ubah</a>
                        <form method="POST" action="{{ route('admin.fasilitas.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-error/30 font-label text-xs font-semibold text-error hover:bg-error/10">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-surface-lowest rounded-xl border border-outline-variant p-8 text-center text-on-surface-variant">
                Belum ada data fasilitas kampus.
            </div>
        @endforelse
    </div>
@endsection
