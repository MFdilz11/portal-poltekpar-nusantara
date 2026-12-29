# Prompt Implementasi Frontend — Portal Politeknik Pariwisata Nusantara (Laravel 13)

## Konteks Proyek
Proyek ini adalah aplikasi web **Portal Informasi & Katalog Paket Wisata Edukasi Politeknik Pariwisata Nusantara** (Proyek 15 — UAS IMK). Implementasikan tampilan frontend ke dalam struktur **Laravel 13** (Blade + Tailwind CSS + Alpine.js) yang konsisten dengan desain Google Stitch dan prototipe HTML yang sudah disetujui.

## Sumber Referensi Wajib (Baca Sebelum Menulis Kode)
1. `AGENTS.md` dan `docs/PRD.md` (aturan proyek, ruang lingkup fitur, dan tone bahasa).
2. `design/assets/DESIGN.md`, `design/assets/tokens.css`, dan `design/assets/tokens.json` (warna, tipografi, spacing, radius, shadow).
3. `design/assets/components/` (`badge.html`, `button.html`, `card.html`, `tabs.html`).
4. Referensi halaman di `design/beranda/`, `design/profil/`, `design/wisata-edukasi/`, `design/detail-paket/`, dan `design/mobile/`.
5. Referensi alur interaksi dan konten di `prototype-html/` (`index.html`, `profil.html`, `wisata-edukasi.html`, `detail-paket.html`).

## Batasan Teknis & Keamanan
- Periksa `package.json` dan `resources/css/app.css` terlebih dahulu untuk menyesuaikan konfigurasi Tailwind CSS (gunakan sintaks `@theme` jika Tailwind v4 terpasang, atau `tailwind.config.js` jika v3) dan **compile aset melalui Vite**, bukan Tailwind/Alpine CDN.
- Pasang Alpine.js melalui npm (`alpinejs`) dan inisialisasi di `resources/js/app.js`.
- Jangan mengubah atau menghapus file apa pun di dalam folder `design/` dan `prototype-html/`.
- Jangan menulis API key, kredensial database, atau rahasia apa pun ke dalam kode maupun dokumentasi.
- Gunakan data dummy realistis berbahasa Indonesia melalui array terstruktur di Controller pada tahap ini, agar mudah diganti query Eloquent saat integrasi database MySQL/Supabase di tahap berikutnya.

## Identitas Visual
- Warna utama: Deep Ocean Teal (`#0F4C5C`)
- Warna aksen: Warm Sand Gold (`#D99B26`)
- Tipografi: ikuti token di `design/assets/tokens.css` (Plus Jakarta Sans / Inter, dimuat dengan rapi).
- Pastikan kontras teks memenuhi standar aksesibilitas, semua gambar memiliki atribut `alt` deskriptif, serta elemen interaktif memiliki state `hover` dan `focus-visible`.

## Arsitektur Blade & Rute yang Harus Dibangun
1. **Layout & Komponen Reusable**
   - `resources/views/layouts/app.blade.php` (HTML semantik, meta title dinamis, `@vite`, navbar, main, footer).
   - `resources/views/partials/navbar.blade.php` (navigasi desktop dengan penanda halaman aktif + menu drawer/hamburger mobile via Alpine.js).
   - `resources/views/partials/footer.blade.php`.
   - Blade Components di `resources/views/components/` (mis. `badge`, `button`, `paket-card`, `section-heading`) yang selaras dengan `design/assets/components/`.
2. **Halaman & Route (`routes/web.php` + Controller)**
   - `GET /` (`home`) → `resources/views/pages/beranda.blade.php` (Hero, keunggulan/statistik singkat, highlight paket wisata edukasi, cuplikan galeri, CTA).
   - `GET /profil` (`profil`) → `resources/views/pages/profil.blade.php` (Profil institusi, Visi & Misi, nilai/program studi terkait pariwisata).
   - `GET /wisata-edukasi` (`wisata.index`) → `resources/views/pages/wisata-edukasi.blade.php` (Katalog paket wisata edukasi dengan filter kategori, kotak pencarian, tombol reset filter via Alpine.js + galeri foto dengan modal lightbox).
   - `GET /wisata-edukasi/{slug}` (`wisata.show`) → `resources/views/pages/detail-paket.blade.php` (Hero/gambar utama, informasi harga/durasi/kuota, deskripsi, tab/bagian itinerary & fasilitas, galeri terkait, tombol CTA reservasi/kontak yang jelas, dan tautan paket lainnya; kembalikan `404` jika `slug` tidak ditemukan).

## Kriteria Responsivitas & Selesai
- Tidak ada *horizontal overflow* di lebar **`360 px`** (mobile) maupun **`1366 px`** (desktop).
- Semua tautan navigasi, kartu paket → detail paket, menu mobile, filter/pencarian, dan modal lightbox berfungsi tanpa error di Console browser.
- Jalankan `npm run build` dan pastikan build Vite selesai tanpa error.
- Akhiri dengan ringkasan daftar file yang dibuat/diubah serta cara menjalankan proyek secara lokal.