@php
    $isEdit = isset($fasilitas);
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div class="sm:col-span-2">
        <label for="name" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Nama Fasilitas *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $fasilitas->name ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="category" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Kategori</label>
        <input id="category" name="category" type="text" placeholder="mis. Perhotelan, Kuliner" value="{{ old('category', $fasilitas->category ?? '') }}" class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="sort_order" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Urutan Tampil *</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $fasilitas->sort_order ?? 1) }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Deskripsi *</label>
        <textarea id="description" name="description" rows="3" required class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('description', $fasilitas->description ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="image_file" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">
            Gambar Fasilitas (JPG/PNG/WEBP, maks. 2 MB) {{ $isEdit ? '' : '*' }}
        </label>
        <input id="image_file" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp" {{ $isEdit ? '' : 'required' }} class="w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-container file:text-primary file:font-label file:font-semibold hover:file:bg-primary-container/80">
        @if ($isEdit && $fasilitas->image)
            <img src="{{ $fasilitas->image }}" alt="{{ $fasilitas->name }}" class="mt-2 h-24 rounded-lg object-cover border border-outline-variant">
        @endif
    </div>
</div>
