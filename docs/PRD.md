# Product Requirements Document (PRD)
## Portal Institusi Politeknik Pariwisata Nusantara (Project 15)

## 1. Gambaran Umum
Portal web resmi **Politeknik Pariwisata Nusantara** yang menyajikan informasi akademik, profil kampus, berita, pengumuman, program studi, fasilitas praktikum pariwisata/perhotelan, serta modul khusus **Paket Wisata Edukasi dan Galeri** bagi masyarakat umum, sekolah, instansi, dan calon mahasiswa.

## 2. Daftar Fitur

### A. Fitur Publik (Dapat diakses tanpa login)
1. **Hero Section:** Banner utama bertema pariwisata vokasi, headline, subheadline, dan tombol CTA ke Program Studi serta Paket Wisata Edukasi.
2. **Sambutan Direktur:** Foto pimpinan, nama, jabatan, dan kutipan sambutan resmi.
3. **Visi & Misi:** Halaman/section visi, misi, dan tujuan institusi.
4. **Program Studi:** Daftar program studi pariwisata (mis. D3 Perhotelan, D4 Pengelolaan Konvensi dan Acara, D4 Usaha Perjalanan Wisata, D3 Seni Kuliner) lengkap dengan jenjang, akreditasi, dan ringkasan prospek karier.
5. **Berita Kampus:** Daftar berita dengan gambar, tanggal terbit, kategori, ringkasan, dan halaman detail berita.
6. **Pengumuman:** Daftar pengumuman akademik/kampus dengan tanggal dan detail isi.
7. **Fasilitas Kampus:** Katalog fasilitas praktik (Hotel Praktik/Teaching Factory, Lab Tata Boga, Lab Travel & Ticketing, Mock-up Kabin/Front Office, Auditorium).
8. **Modul Khusus — Paket Wisata Edukasi & Galeri:**
   - Daftar paket wisata edukasi yang dikelola kampus (mis. *Edu-Tour Hospitality*, *Cultural Heritage Tour*, *Culinary Workshop Tour*, *Eco-Tourism Campus Trip*).
   - Filter berdasarkan kategori paket atau pencarian berdasarkan nama paket.
   - Halaman detail paket berisi deskripsi, durasi, harga/estimasi biaya, kapasitas peserta, destinasi/aktivitas, fasilitas paket, kontak pemesanan/info, dan status ketersediaan.
   - **Galeri Wisata Edukasi:** Grid foto dokumentasi kegiatan wisata edukasi dengan fitur pratinjau gambar (modal/lightbox) dan filter kategori/paket.
9. **Footer:** Logo, alamat kampus, kontak telepon/email, tautan cepat, jam layanan, media sosial, dan hak cipta.

### B. Fitur Admin (Wajib login)
1. **Autentikasi Admin:** Login dan logout aman untuk pengelola portal.
2. **Dashboard Ringkasan:** Statistik jumlah paket wisata edukasi, foto galeri, berita, pengumuman, program studi, dan fasilitas.
3. **CRUD Modul Khusus (`tour_packages` & Galeri):**
   - Tambah, lihat, ubah, dan hapus data Paket Wisata Edukasi (termasuk unggah gambar utama dan pengaturan status aktif/nonaktif).
   - Tambah dan hapus foto dokumentasi pada galeri yang terhubung ke paket wisata edukasi.
4. **CRUD Konten Portal Dasar:** Kelola Berita, Pengumuman, Program Studi, Fasilitas, dan Profil/Sambutan/Visi-Misi.

## 3. Hak Akses (Role & Permissions)
| Fitur / Modul | Pengunjung (Publik) | Admin |
| :--- | :--- | :--- |
| Melihat seluruh halaman portal dasar | Ya | Ya |
| Melihat, mencari, memfilter Paket Wisata Edukasi & Galeri | Ya | Ya |
| Login ke panel admin | Tidak | Ya |
| CRUD Paket Wisata Edukasi (`tour_packages`) & Galeri | Tidak | Ya |
| CRUD Berita, Pengumuman, Prodi, Fasilitas, Profil | Tidak | Ya |

## 4. Rancangan Data (Skema Database)

### Tabel Utama Modul Khusus
1. **`tour_packages`** (Tabel wajib)
   - `id` (bigint, PK, auto-increment)
   - `title` (varchar 150) — nama paket wisata edukasi
   - `slug` (varchar 180, unique)
   - `category` (varchar 80) — mis. Hospitality, Kuliner, Budaya, Ekowisata
   - `summary` (text) — ringkasan singkat untuk kartu
   - `description` (longtext) — deskripsi lengkap & rencana kegiatan (itinerary)
   - `duration` (varchar 80) — mis. "1 Hari (08.00–16.00)" atau "2 Hari 1 Malam"
   - `price` (integer/decimal) — tarif per peserta (IDR)
   - `min_participants` (integer) — minimal peserta
   - `location` (varchar 150) — lokasi/destinasi kegiatan
   - `facilities` (text) — fasilitas termasuk (modul, sertifikat, makan, pemandu)
   - `thumbnail` (varchar 255) — path/URL gambar sampul
   - `is_active` (boolean, default true) — tampil di publik atau arsip
   - `created_at`, `updated_at` (timestamp)

2. **`tour_galleries`** (Tabel pendukung galeri modul khusus)
   - `id` (bigint, PK)
   - `tour_package_id` (bigint, FK -> `tour_packages.id`, nullable, onDelete cascade)
   - `title` (varchar 150) — judul/caption foto
   - `image_path` (varchar 255)
   - `taken_at` (date, nullable)
   - `created_at`, `updated_at` (timestamp)

### Tabel Fitur Dasar Portal
3. **`users`**: `id`, `name`, `email`, `password`, `role` (`admin`), timestamps.
4. **`news`**: `id`, `title`, `slug`, `excerpt`, `content`, `thumbnail`, `published_at`, timestamps.
5. **`announcements`**: `id`, `title`, `slug`, `content`, `published_at`, `is_pinned`, timestamps.
6. **`study_programs`**: `id`, `name`, `degree` (D3/D4), `accreditation`, `description`, `career_prospects`, `image`, timestamps.
7. **`facilities`**: `id`, `name`, `category`, `description`, `image`, timestamps.
8. **`site_profiles`**: `id`, `key` (sambutan, visi, misi, alamat, kontak), `value`, `image`, timestamps.

## 5. Kebutuhan Non-Fungsional & Stack Teknis
- **Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js.
- **Database:** MySQL (lokal), PostgreSQL di Supabase (produksi/online).
- **Hosting:** Vercel (online, dapat diakses publik tanpa login).
- **Responsivitas:** Tampilan bersih, proporsional, tanpa overflow horizontal pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- **Keamanan:** Validasi input form, proteksi CSRF, autentikasi admin, tidak menyimpan `.env`/API key di repositori Git.

## 6. Kriteria Selesai (Acceptance Criteria)
1. Seluruh fitur dasar portal (hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer) tampil lengkap dan konsisten dengan desain di `design/`.
2. Halaman publik **Paket Wisata Edukasi** menampilkan daftar paket dari tabel `tour_packages`, dapat dicari/difilter berdasarkan kategori, dan memiliki halaman detail paket yang informatif.
3. Bagian **Galeri** menampilkan dokumentasi foto wisata edukasi dengan fitur pratinjau (lightbox) menggunakan Alpine.js.
4. Admin dapat login serta melakukan operasi Tambah, Lihat, Ubah, dan Hapus (CRUD) pada `tour_packages` dan galeri, dan perubahan langsung tercermin di halaman publik.
5. Layout halaman publik telah diuji dan rapi tanpa elemen terpotong atau horizontal scroll pada viewport **360 px** dan **1366 px**.
6. Aplikasi berjalan lokal dengan MySQL dan dapat diakses online di Vercel terhubung PostgreSQL Supabase tanpa error.

