@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page_title', 'Pengumuman Kampus')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="font-body text-sm text-on-surface-variant">Kelola pengumuman akademik dan informasi resmi kampus.</p>
        <a href="{{ route('admin.pengumuman.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep shrink-0">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Tambah Pengumuman</span>
        </a>
    </div>

    <div class="bg-surface-lowest rounded-xl border border-outline-variant shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-mid border-b border-outline-variant font-label text-xs font-semibold uppercase tracking-wide text-on-surface-variant">
                        <th class="px-4 py-3">Judul Pengumuman</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant text-sm">
                    @forelse ($announcements as $item)
                        <tr class="hover:bg-surface/60">
                            <td class="px-4 py-3.5 font-title font-semibold text-on-surface">{{ $item->title }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-on-surface-variant">{{ $item->date }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if ($item->is_pinned)
                                    <span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-xs font-semibold">Disematkan</span>
                                @else
                                    <span class="text-xs text-on-surface-variant">Reguler</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.pengumuman.edit', $item) }}" class="px-3 py-1.5 rounded-lg border border-outline-variant font-label text-xs font-semibold text-primary hover:bg-surface-mid">Ubah</a>
                                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-error/30 font-label text-xs font-semibold text-error hover:bg-error/10">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-on-surface-variant">Belum ada pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
