# Prompt Implementasi Backend & Database — Portal Politeknik Pariwisata Nusantara (Laravel 13)

## Konteks
Koneksi MySQL (`portal_poltekpar`) sudah aktif dan migrasi awal Laravel sudah berhasil dijalankan. Tahap ini memindahkan seluruh data dummy array di Controller ke database MySQL menggunakan Migration, Eloquent Model, dan Seeder, serta melengkapi fitur dinamis sesuai ruang lingkup PRD.

## Referensi Wajib (Baca Sebelum Menulis Kode)
1. `AGENTS.md` dan `docs/PRD.md`.
2. `routes/web.php`, seluruh Controller di `app/Http/Controllers/`, dan view di `resources/views/`.

## Batasan Teknis & Keamanan
- Jangan mengubah atau menghapus file di dalam folder `design/` dan `prototype-html/`.
- Jangan menulis kredensial database, API key, atau isi `.env` ke dalam kode maupun dokumentasi.
- Gunakan Query Builder / Eloquent dengan proteksi mass assignment (`$fillable`), validasi server-side (`Form Request` atau `$request->validate()`), serta `@csrf` pada setiap form POST/PUT/DELETE.
- Jangan merusak tampilan, responsivitas (`360 px` dan `1366 px`), maupun interaksi Alpine.js yang sudah berjalan.

## Tugas Implementasi
1. **Desain Skema, Migration, dan Model**
   - Rancang tabel database yang selaras dengan data yang saat ini dipakai di Controller dan kebutuhan pada `docs/PRD.md` (mis. paket wisata edukasi, kategori, galeri, serta tabel tambahan bila tercantum di PRD seperti reservasi/pesan kontak atau profil/program studi).
   - Gunakan `slug` unik untuk paket wisata edukasi dan relasi foreign key yang rapi.
   - Buat Eloquent Model lengkap dengan `$fillable`, `$casts` (untuk kolom array/JSON seperti itinerary atau fasilitas bila ada), dan relasi antarmodel.
2. **Seeder Data Awal**
   - Pindahkan seluruh data dummy berbahasa Indonesia yang saat ini ada di Controller ke Seeder (`DatabaseSeeder` + seeder terpisah per entitas) agar bersifat konsisten dan mudah dijalankan ulang (`migrate:fresh --seed`).
3. **Pembaruan Controller & Fitur Dinamis**
   - Ganti array statis di Controller dengan query Eloquent.
   - Pastikan route `/wisata-edukasi/{slug}` memakai `firstOrFail()` (atau *route model binding*) agar otomatis mengembalikan `404` jika `slug` tidak ditemukan.
   - Pertahankan fungsi filter kategori, pencarian, dan reset di katalog (baik lewat query backend maupun sinkronisasi state Alpine.js). Jika `docs/PRD.md` mencantumkan formulir reservasi/pertanyaan, bangun endpoint penyimpanan dengan validasi, pesan sukses (*flash message*), dan tampilan error yang jelas.
4. **Verifikasi**
   - Jalankan `php artisan migrate:fresh --seed` dan pastikan tidak ada error.
   - Uji seluruh route (`php artisan route:list`) dan pastikan tidak ada error query atau missing variable pada view Blade.
   - Akhiri dengan ringkasan skema tabel, daftar file yang dibuat/diubah, serta catatan cara pengujian lokal.