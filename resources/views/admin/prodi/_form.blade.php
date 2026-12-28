<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="degree" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Jenjang *</label>
        <input id="degree" name="degree" type="text" placeholder="mis. D3 atau D4" value="{{ old('degree', $prodi->degree ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="name" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Nama Program Studi *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $prodi->name ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="accreditation" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Akreditasi *</label>
        <input id="accreditation" name="accreditation" type="text" placeholder="mis. Akreditasi Unggul" value="{{ old('accreditation', $prodi->accreditation ?? '') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="icon" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Ikon Material Symbols *</label>
        <input id="icon" name="icon" type="text" placeholder="mis. hotel, restaurant, school" value="{{ old('icon', $prodi->icon ?? 'school') }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div>
        <label for="sort_order" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Urutan Tampil *</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $prodi->sort_order ?? 1) }}" required class="w-full h-11 px-3.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Deskripsi *</label>
        <textarea id="description" name="description" rows="3" required class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('description', $prodi->description ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="career_prospects" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-1.5">Prospek Karier</label>
        <textarea id="career_prospects" name="career_prospects" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-low text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('career_prospects', $prodi->career_prospects ?? '') }}</textarea>
    </div>
</div>
