# Portal Politeknik Pariwisata Nusantara (Project 15)

Portal web resmi **Politeknik Pariwisata Nusantara** berbasis **Laravel 13**, **Blade**, **Tailwind CSS v4**, **Alpine.js**, dan **MySQL** (pengembangan lokal) / **PostgreSQL Supabase** (produksi).

## Fitur Utama
- **Halaman Publik:** Beranda (Hero, Sambutan Direktur, Program Studi, Highlight Paket Wisata Edukasi, Cuplikan Galeri, Berita & Pengumuman, Fasilitas Kampus), Profil & Visi Misi, Katalog Paket Wisata Edukasi dengan filter kategori/pencarian & modal lightbox galeri, serta Detail Paket.
- **Panel Admin (`/admin`):** Autentikasi berbasis sesi + hak akses peran (`admin` / `user`), Dashboard statistik database, serta CRUD penuh untuk Paket Wisata Edukasi (`tour_packages`), Galeri Wisata (`tour_galleries`), Program Studi, Berita, Pengumuman, dan Fasilitas.

## Cara Menjalankan Secara Lokal
1. Salin `.env.example` menjadi `.env` dan sesuaikan koneksi database MySQL (`portal_poltekpar`).
2. Pasang dependensi & bangun aset frontend:
   ```powershell
   composer install
   npm install
   npm run build
   ```
3. Buat symbolic link storage, jalankan migrasi dan seeder:
   ```powershell
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```
4. Jalankan server lokal:
   ```powershell
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000` (publik) atau `http://127.0.0.1:8000/login` (panel admin).

## Akun Demo Lokal (Seeder)
> Hanya untuk pengujian di environment lokal. Nilai dapat diubah melalui variabel `ADMIN_DEMO_EMAIL`, `ADMIN_DEMO_PASSWORD`, dan `USER_DEMO_PASSWORD` di `.env` sebelum menjalankan seeder.

- **Administrator (`/admin`):**
  - Email: `admin@poltekparnusantara.ac.id`
  - Kata sandi default: `Poltekpar2026!`
- **Pengguna Non-Admin (uji penolakan akses `403` ke `/admin`):**
  - Email: `pengguna@poltekparnusantara.ac.id`
  - Kata sandi default: `Pengguna2026!`

## Deployment Online (Vercel + PostgreSQL Supabase)
Proyek ini telah dilengkapi `vercel.json`, `api/index.php`, dan `.vercelignore` untuk deployment ke Vercel:

1. **Siapkan Database PostgreSQL di Supabase:**
   - Buat proyek baru di [Supabase](https://supabase.com) dan catat kredensial koneksi PostgreSQL (`Host`, `Port`, `Database`, `User`, `Password`).
   - Jalankan migrasi dan seeder ke database Supabase dari lokal (pastikan ekstensi PHP `pdo_pgsql` aktif):
     ```powershell
     php artisan migrate --seed --force
     ```
2. **Deploy ke Vercel:**
   - Push repositori ke GitHub (pastikan `.env` tidak ikut ter-commit).
   - Import repositori di dashboard [Vercel](https://vercel.com).
   - Tambahkan **Environment Variables** di Project Settings Vercel:
     - `APP_NAME="Politeknik Pariwisata Nusantara"`
     - `APP_ENV=production`
     - `APP_DEBUG=false`
     - `APP_KEY=<hasil dari php artisan key:generate --show>`
     - `APP_URL=https://<domain-anda>.vercel.app`
     - `DB_CONNECTION=pgsql`
     - `DB_HOST=<host-supabase>`
     - `DB_PORT=5432`
     - `DB_DATABASE=postgres`
     - `DB_USERNAME=postgres`
     - `DB_PASSWORD=<password-supabase>`
     - `DB_SSLMODE=require`
   - Klik **Deploy**. Setelah selesai, portal dapat diakses publik melalui URL Vercel Anda.
