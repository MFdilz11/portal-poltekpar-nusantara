# Portal Institusi Politeknik Pariwisata Nusantara (Project 15)

Portal web resmi **Politeknik Pariwisata Nusantara** yang menyajikan informasi akademik, profil kampus, program studi, berita, pengumuman, fasilitas praktik pariwisata/perhotelan, serta modul khusus **Paket Wisata Edukasi dan Galeri** bagi masyarakat umum, sekolah, instansi, dan calon mahasiswa.

---

## Identitas Penyusun

| Keterangan | Detail |
| :--- | :--- |
| **Nama** | Muhammad Fadilah |
| **NIM** | C030325074 |
| **Kelas** | TI 3A |
| **Mata Kuliah** | Interaksi Manusia dan Komputer (IMK) — Proyek UAS |
| **Program Studi** | D3 Teknik Informatika, Jurusan Teknik Elektro |
| **Institusi** | Politeknik Negeri Banjarmasin (2026) |

---

## Tautan Proyek

| Kebutuhan | Tautan |
| :--- | :--- |
| **Aplikasi Online (Vercel)** | [https://portal-poltekpar.vercel.app/](https://portal-poltekpar.vercel.app/) |
| **Repositori GitHub** | [https://github.com/MFdilz11/portal-poltekpar-nusantara](https://github.com/MFdilz11/portal-poltekpar-nusantara) |
| **Video Simulasi YouTube (5–8 menit)** | [Isi Link YouTube — status *Unlisted* atau *Public*](https://youtu.be/ISI_LINK_VIDEO_DISINI) |

---

## Fitur Utama

### Publik (tanpa login)
- **Informasi Kampus:** Hero section, Sambutan Direktur, Visi & Misi, Program Studi, Berita Kampus (lengkap dengan halaman detail), Pengumuman, Fasilitas Praktik, dan Footer resmi.
- **Paket Wisata Edukasi:** Katalog paket wisata edukasi dengan fitur pencarian nama paket, filter kategori, dan halaman detail paket (deskripsi, durasi, tarif, minimal peserta, lokasi/aktivitas, fasilitas, kontak info, dan status ketersediaan).
- **Galeri Wisata Edukasi:** Dokumentasi foto kegiatan dengan filter kategori/paket dan pratinjau *lightbox* menggunakan Alpine.js.
- **Responsif:** Tampilan disesuaikan untuk perangkat mobile (`360 px`) dan desktop (`1366 px`) dengan palet warna *Deep Ocean Teal* (`#0F4C5C`) dan *Warm Sand Gold* (`#D99B26`).

### Admin (wajib login)
- Autentikasi login/logout yang aman dan dashboard ringkasan statistik.
- Pengelolaan (CRUD) **Paket Wisata Edukasi (`tour_packages`)**, **Galeri (`tour_galleries`)**, Berita, Pengumuman, Program Studi, Fasilitas, dan Profil Institusi.

---

## Teknologi & Struktur Basis Data

- **Backend:** Laravel 13 (PHP 8.3+, Composer)
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Database:** MySQL (lokal `portal_poltekpar`) & PostgreSQL di Supabase (produksi)
- **Hosting:** Vercel
- **Desain & Alur Kerja:** Google Stitch (MCP), OpenCode, Antigravity IDE
- **Tabel Utama:** `tour_packages`, `tour_galleries`, `users`, `news`, `announcements`, `study_programs`, `facilities`, `site_profiles` (+ tabel bawaan Laravel `cache` dan `jobs`).

---

## Struktur Folder Utama

- `design/` — Aset desain hasil ekspor dari Google Stitch (termasuk token & HTML acuan).
- `docs/` — Dokumentasi proyek (`PRD.md`, berkas *prompt*, dan `screenshots/`).
- `prototype-html/` — Prototipe HTML statis hasil inisialisasi awal.
- `app/`, `database/`, `resources/`, `routes/` — Kode sumber aplikasi Laravel 13.

---

## Menjalankan Proyek Secara Lokal

1. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database MySQL lokal.
2. Pasang dependensi dan jalankan aplikasi:
   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan migrate --seed
   npm run build
   php artisan serve