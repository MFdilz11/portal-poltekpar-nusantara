@extends('layouts.admin')

@section('title', 'Kelola Berita Kampus')
@section('page_title', 'Berita Kampus')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="font-body text-sm text-on-surface-variant">Kelola berita dan liputan kegiatan Politeknik Pariwisata Nusantara.</p>
        <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep shrink-0">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Tulis Berita</span>
        </a>
    </div>

    <div class="bg-surface-lowest rounded-xl border border-outline-variant shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-mid border-b border-outline-variant font-label text-xs font-semibold uppercase tracking-wide text-on-surface-variant">
                        <th class="px-4 py-3">Judul Berita</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant text-sm">
                    @forelse ($newsList as $item)
                        <tr class="hover:bg-surface/60">
                            <td class="px-4 py-3.5">
                                <p class="font-title font-semibold text-on-surface">{{ $item->title }}</p>
                                @if ($item->is_featured)
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-primary-container text-primary font-label text-[11px] font-semibold">Berita Utama</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">{{ $item->category }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-on-surface-variant">{{ $item->date }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.berita.edit', $item) }}" class="px-3 py-1.5 rounded-lg border border-outline-variant font-label text-xs font-semibold text-primary hover:bg-surface-mid">Ubah</a>
                                    <form method="POST" action="{{ route('admin.berita.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-error/30 font-label text-xs font-semibold text-error hover:bg-error/10">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-on-surface-variant">Belum ada berita kampus.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
