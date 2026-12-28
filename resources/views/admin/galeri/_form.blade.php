@php
    $isEdit = isset($galeri);
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Judul / Keterangan Foto *</label>
        <input id="title" name="title" type="text" value="{{ old('title', $galeri->title ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="category" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Kategori *</label>
            <input id="category" name="category" type="text" placeholder="mis. Kuliner, Hospitality, Budaya" value="{{ old('category', $galeri->category ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
        </div>

        <div>
            <label for="taken_at" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Tanggal Dokumentasi</label>
            <input id="taken_at" name="taken_at" type="date" value="{{ old('taken_at', $isEdit && $galeri->taken_at ? $galeri->taken_at->format('Y-m-d') : now()->toDateString()) }}" class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
        </div>
    </div>

    <div>
        <label for="tour_package_id" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Paket Wisata Terkait (opsional)</label>
        <select id="tour_package_id" name="tour_package_id" class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            <option value="">— Tidak terhubung ke paket tertentu —</option>
            @foreach ($packages as $pkg)
                <option value="{{ $pkg->id }}" @selected((string) old('tour_package_id', $galeri->tour_package_id ?? '') === (string) $pkg->id)>
                    {{ $pkg->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="image_file" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">
            File Gambar (JPG/PNG/WEBP, maks. 2 MB) {{ $isEdit ? '' : '*' }}
        </label>
        <input id="image_file" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp" {{ $isEdit ? '' : 'required' }} class="w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-container file:text-primary file:font-label file:font-semibold hover:file:bg-primary-container/80">
        @if ($isEdit && $galeri->image_path)
            <img src="{{ $galeri->image_path }}" alt="{{ $galeri->title }}" class="mt-3 h-28 rounded-lg object-cover border border-outline-variant">
        @endif
    </div>
</div>
