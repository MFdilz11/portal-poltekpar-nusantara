@php
    $isEdit = isset($pengumuman);
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Judul Pengumuman *</label>
        <input id="title" name="title" type="text" value="{{ old('title', $pengumuman->title ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="published_at" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Tanggal Terbit *</label>
        <input id="published_at" name="published_at" type="date" value="{{ old('published_at', $isEdit && $pengumuman->published_at ? $pengumuman->published_at->format('Y-m-d') : now()->toDateString()) }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="content" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Isi Pengumuman *</label>
        <textarea id="content" name="content" rows="4" required class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('content', $pengumuman->content ?? '') }}</textarea>
    </div>

    <div>
        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $pengumuman->is_pinned ?? false)) class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
            <span class="font-label text-sm font-semibold text-on-surface">Sematkan di urutan teratas</span>
        </label>
    </div>
</div>
