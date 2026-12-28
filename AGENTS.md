# AGENTS.md — Pedoman Agen AI Proyek Portal Politeknik Pariwisata (Project 15)

## 1. Konteks Proyek
Proyek ini adalah Portal Institusi **Politeknik Pariwisata Nusantara** (UAS Praktik IMK / WEB — Project 15).
- **Dokumen acuan utama:** `docs/PRD.md`
- **Referensi desain visual:** folder `design/` (hasil ekspor MCP Google Stitch)
- **Modul khusus wajib:** Paket Wisata Edukasi dan Galeri (tabel utama: `tour_packages` dan `tour_galleries`)

## 2. Stack Teknologi Wajib
- **Backend & Templating:** Laravel 13, Blade Components/Layouts
- **Styling:** Tailwind CSS (utility-first, hindari CSS inline berlebihan)
- **Interaktivitas Frontend:** Alpine.js (navigasi mobile, filter/pencarian, modal lightbox galeri)
- **Database:** MySQL (pengembangan lokal), PostgreSQL di Supabase (produksi)
- **Deployment:** Vercel

## 3. Konvensi Struktur & Kode
- Gunakan layout utama `resources/views/layouts/app.blade.php` untuk halaman publik dan pisahkan komponen reusable di `resources/views/components/` (mis. `navbar.blade.php`, `footer.blade.php`, `package-card.blade.php`).
- Pastikan seluruh komponen responsif dan diuji pada lebar layar **360 px** (mobile) dan **1366 px** (desktop). Tidak boleh ada horizontal overflow (`overflow-x`).
- Gunakan Bahasa Indonesia yang natural dan realistis bertema pendidikan tinggi pariwisata (jangan gunakan *Lorem ipsum*).
- Gunakan semantik HTML5 (`header`, `nav`, `main`, `section`, `article`, `footer`) dan atribut `alt` pada setiap gambar.
- Untuk database, wajib gunakan nama tabel utama `tour_packages` beserta migration dan seeder data contoh realistis.

## 4. Aturan Keamanan & Git
- DILARANG menulis, menyimpan, atau meng-commit file `.env`, API key (Stitch/Supabase/Vercel), maupun password ke repositori Git.
- Gunakan `.env.example` sebagai template variabel lingkungan.
- Setiap perubahan besar harus diuji terlebih dahulu dan dijelaskan perubahannya secara ringkas.

## 5. Daftar Perintah Penting
- Jalankan server lokal: `php artisan serve`
- Jalankan build aset frontend: `npm run dev` / `npm run build`
- Jalankan migrasi & seeder: `php artisan migrate --seed`