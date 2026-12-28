@php
    $isEdit = isset($paket);
    $descriptionText = old('description_text', $isEdit ? implode("\n\n", $paket->description ?? []) : '');
    $facilitiesText = old('facilities_text', $isEdit ? implode("\n", $paket->facilities ?? []) : '');
    $itineraryText = old(
        'itinerary_text',
        $isEdit
            ? collect($paket->itinerary ?? [])->map(fn ($item) => "{$item['time']} | {$item['title']} | {$item['description']}")->implode("\n")
            : ''
    );
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label for="title" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Nama Paket *</label>
        <input id="title" name="title" type="text" value="{{ old('title', $paket->title ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="category" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Kategori *</label>
        <select id="category" name="category" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}" @selected(old('category', $paket->category ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="price" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Tarif per Peserta (IDR) *</label>
        <input id="price" name="price" type="number" min="0" value="{{ old('price', $paket->price ?? 350000) }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="duration_short" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Durasi Singkat *</label>
        <input id="duration_short" name="duration_short" type="text" placeholder="mis. 1 Hari" value="{{ old('duration_short', $paket->duration_short ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="duration" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Durasi Lengkap *</label>
        <input id="duration" name="duration" type="text" placeholder="mis. 1 Hari (08.00–16.00 WIB)" value="{{ old('duration', $paket->duration ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="duration_hours" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Jam Operasional</label>
        <input id="duration_hours" name="duration_hours" type="text" placeholder="mis. 08.00 – 16.00 WIB" value="{{ old('duration_hours', $paket->duration_hours ?? '') }}" class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="location" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Lokasi Kegiatan *</label>
        <input id="location" name="location" type="text" value="{{ old('location', $paket->location ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="min_participants" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Minimal Peserta *</label>
        <input id="min_participants" name="min_participants" type="number" min="1" value="{{ old('min_participants', $paket->min_participants ?? 20) }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="max_participants" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Maksimal Peserta</label>
        <input id="max_participants" name="max_participants" type="number" min="1" value="{{ old('max_participants', $paket->max_participants ?? 40) }}" class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div class="md:col-span-2">
        <label for="summary" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Ringkasan Kartu *</label>
        <textarea id="summary" name="summary" rows="2" required class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('summary', $paket->summary ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="description_text" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Deskripsi Lengkap (pisahkan paragraf dengan baris kosong) *</label>
        <textarea id="description_text" name="description_text" rows="4" required class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ $descriptionText }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="itinerary_text" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Itinerary (1 baris = Waktu | Judul | Deskripsi)</label>
        <textarea id="itinerary_text" name="itinerary_text" rows="4" placeholder="08.00 – 09.00 WIB | Penyambutan & Tur Kampus | Registrasi peserta dan pengenalan profil kampus." class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ $itineraryText }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="facilities_text" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Fasilitas Termasuk (1 fasilitas per baris)</label>
        <textarea id="facilities_text" name="facilities_text" rows="4" placeholder="Modul resep & materi praktik&#10;Makan siang & coffee break" class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ $facilitiesText }}</textarea>
    </div>

    <div>
        <label for="thumbnail_file" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">
            Unggah Gambar Sampul (JPG/PNG/WEBP, maks. 2 MB) {{ $isEdit ? '' : '*' }}
        </label>
        <input id="thumbnail_file" name="thumbnail_file" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-container file:text-primary file:font-label file:font-semibold hover:file:bg-primary-container/80">
        @if ($isEdit && $paket->thumbnail)
            <img src="{{ $paket->thumbnail }}" alt="{{ $paket->title }}" class="mt-2 h-20 rounded-lg object-cover border border-outline-variant">
        @endif
    </div>

    <div>
        <label for="thumbnail_url" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Atau URL Gambar Sampul (opsional)</label>
        <input id="thumbnail_url" name="thumbnail_url" type="text" value="{{ old('thumbnail_url') }}" placeholder="https://..." class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div class="md:col-span-2 pt-2">
        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $paket->is_active ?? true)) class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
            <span class="font-label text-sm font-semibold text-on-surface">Tayangkan paket di halaman publik (centang = Tayang, kosong = Draft)</span>
        </label>
    </div>
</div>
