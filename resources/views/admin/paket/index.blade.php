@extends('layouts.admin')

@section('title', 'Kelola Paket Wisata Edukasi')
@section('page_title', 'Paket Wisata Edukasi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="font-body text-sm text-on-surface-variant">
            Kelola daftar paket wisata edukasi, status tayang, tarif, dan itinerary.
        </p>
        <a href="{{ route('admin.paket.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors shrink-0">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Tambah Paket</span>
        </a>
    </div>

    <div class="bg-surface-lowest rounded-xl border border-outline-variant shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-mid border-b border-outline-variant font-label text-xs font-semibold uppercase tracking-wide text-on-surface-variant">
                        <th class="px-4 py-3">Paket</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tarif</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Galeri</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant text-sm">
                    @forelse ($packages as $paket)
                        <tr class="hover:bg-surface/60">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3 min-w-[220px]">
                                    <img src="{{ $paket->thumbnail }}" alt="{{ $paket->title }}" class="w-12 h-9 rounded object-cover bg-surface-high shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-title font-semibold text-on-surface truncate max-w-[260px]">{{ $paket->title }}</p>
                                        <p class="font-body text-xs text-on-surface-variant">{{ $paket->duration_short }} &bull; Min. {{ $paket->min_participants }} org</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-xs font-semibold">
                                    {{ $paket->category_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-primary tabular-nums">
                                {{ $paket->price_formatted }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full font-label text-xs font-semibold {{ $paket->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-low text-on-surface-variant' }}">
                                    {{ $paket->is_active ? 'Tayang' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-on-surface-variant">
                                {{ $paket->galleries_count }} foto
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.paket.edit', $paket) }}" class="px-3 py-1.5 rounded-lg border border-outline-variant font-label text-xs font-semibold text-primary hover:bg-surface-mid">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('admin.paket.destroy', $paket) }}" onsubmit="return confirm('Yakin ingin menghapus paket ini? Foto galeri terkait juga akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-error/30 font-label text-xs font-semibold text-error hover:bg-error/10">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-on-surface-variant">Belum ada paket wisata edukasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
