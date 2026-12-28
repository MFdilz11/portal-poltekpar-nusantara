@php
    $isEdit = isset($berita);
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div class="sm:col-span-2">
        <label for="title" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Judul Berita *</label>
        <input id="title" name="title" type="text" value="{{ old('title', $berita->title ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="category" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Kategori *</label>
        <input id="category" name="category" type="text" placeholder="mis. Prestasi Mahasiswa" value="{{ old('category', $berita->category ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="published_at" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Tanggal Terbit *</label>
        <input id="published_at" name="published_at" type="date" value="{{ old('published_at', $isEdit && $berita->published_at ? $berita->published_at->format('Y-m-d') : now()->toDateString()) }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div class="sm:col-span-2">
        <label for="excerpt" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Ringkasan *</label>
        <textarea id="excerpt" name="excerpt" rows="2" required class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('excerpt', $berita->excerpt ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="content" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Isi Berita *</label>
        <textarea id="content" name="content" rows="5" required class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('content', $berita->content ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="thumbnail_file" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Gambar Berita (JPG/PNG/WEBP, maks. 2 MB)</label>
        <input id="thumbnail_file" name="thumbnail_file" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-container file:text-primary file:font-label file:font-semibold hover:file:bg-primary-container/80">
        @if ($isEdit && $berita->thumbnail)
            <img src="{{ $berita->thumbnail }}" alt="{{ $berita->title }}" class="mt-2 h-24 rounded-lg object-cover border border-outline-variant">
        @endif
    </div>

    <div class="sm:col-span-2">
        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $berita->is_featured ?? false)) class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
            <span class="font-label text-sm font-semibold text-on-surface">Jadikan Berita Utama di Beranda</span>
        </label>
    </div>
</div>
