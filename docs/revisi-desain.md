# Log Revisi Desain — Google Stitch (Project 15)

## Revisi 1 — Konsistensi Visual Global & Halaman Detail
- **Kekurangan sebelumnya:** Sudut tombol tajam tidak seragam dengan kartu/badge membulat; tombol putih di Hero bersaing dengan tombol utama emas; header halaman Profil belum memiliki breadcrumb dan terlihat datar; di Detail Paket, kartu sidebar kanan tidak sejajar dengan foto utama dan teks durasi/lokasi berbeda dari halaman daftar.
- **Prompt revisi:** [Revisi 2 — Penyempurnaan Modul Paket Wisata Edukasi, Galeri & Responsivitas Mobile (360 px):

1. Perbaiki kesejajaran grid & kelengkapan kartu Paket Wisata Edukasi:
   - Tambahkan kartu ke-4 untuk kategori "Ekowisata" (mis. "Jelajah Desa Ekowisata & Konservasi", durasi "1 Hari (07.30 – 16.30 WIB)", lokasi "Desa Ekowisata Binaan", "Min. 20 Peserta", "Rp 290.000 / org") sehingga seluruh tab filter kategori memiliki contoh paket yang lengkap dalam grid 2x2 (atau grid 3 kolom + 1 kartu di baris berikutnya yang rapi).
   - Seragamkan tinggi judul kartu menggunakan area tinggi minimum (atau batasi 2 baris dengan line-clamp) sehingga baris metadata durasi, lokasi, minimal peserta, serta footer harga & tombol "Lihat Detail" sejajar rapi di semua kartu.
   - Tambahkan 1 kalimat deskripsi singkat pada tiap kartu dan badge status kecil "Tersedia" di pojok atas foto.
   - Pastikan bentuk kolom pencarian "Cari nama paket wisata..." selaras (`rounded-lg`, tinggi sejajar dengan tab filter) dan tambahkan tombol reset filter ringan.

2. Perjelas & lengkapi section Galeri Wisata Edukasi tepat di bawah daftar paket:
   - Tambahkan judul section "Galeri Dokumentasi Wisata Edukasi", subjudul singkat, dan grid foto 3–4 kolom (rasio 4:3 seragam) yang masing-masing menampilkan caption judul foto, label nama paket terkait, tanggal kegiatan, serta ikon pratinjau/zoom halus saat di-hover untuk menandakan fitur lightbox.

3. Optimalkan tampilan navigasi & responsivitas untuk Desktop (1366 px) dan Mobile (360 px):
   - Sederhanakan teks menu navbar agar tidak padat atau terbungkus 2 baris pada layar laptop 1366 px (mis. "Berita", "Wisata Edukasi").
   - Buatkan versi tampilan mobile (lebar 360 px) untuk Beranda dan halaman Paket Wisata Edukasi: ubah navbar menjadi logo ringkas + ikon menu hamburger di kanan, jadikan tab filter kategori dapat digeser horizontal dalam satu baris (scroll-x) dengan kolom pencarian selebar layar (full-width) di atasnya, dan susun seluruh kartu paket serta galeri menjadi 1 kolom tanpa overflow horizontal.]
- **Hasil perbaikan:** [Sudut tombol menjadi seragam dengan kartu/badge membulat; tombol putih di Hero bersaing dengan tombol utama emas; header halaman Profil jadi memiliki breadcrumb; di Detail Paket, kartu sidebar kanan sejajar dengan foto utama dan teks durasi/lokasi sama dengan halaman daftar]

## Revisi 2 — Modul Khusus, Galeri & Responsivitas 360 px
- **Kekurangan sebelumnya:** Kartu pertama pada Paket Wisata Edukasi memiliki judul 2 baris yang menggeser posisi metadata; kategori Ekowisata belum memiliki kartu; section Galeri belum tampak lengkap; navigasi dan bar filter berisiko padat di lebar 360 px.
- **Prompt revisi:** [Revisi 2 — Penyempurnaan Modul Paket Wisata Edukasi, Galeri & Responsivitas Mobile (360 px):

1. Perbaiki kesejajaran grid & kelengkapan kartu Paket Wisata Edukasi:
   - Tambahkan kartu ke-4 untuk kategori "Ekowisata" (mis. "Jelajah Desa Ekowisata & Konservasi", durasi "1 Hari (07.30 – 16.30 WIB)", lokasi "Desa Ekowisata Binaan", "Min. 20 Peserta", "Rp 290.000 / org") sehingga seluruh tab filter kategori memiliki contoh paket yang lengkap dalam grid 2x2 (atau grid 3 kolom + 1 kartu di baris berikutnya yang rapi).
   - Seragamkan tinggi judul kartu menggunakan area tinggi minimum (atau batasi 2 baris dengan line-clamp) sehingga baris metadata durasi, lokasi, minimal peserta, serta footer harga & tombol "Lihat Detail" sejajar rapi di semua kartu.
   - Tambahkan 1 kalimat deskripsi singkat pada tiap kartu dan badge status kecil "Tersedia" di pojok atas foto.
   - Pastikan bentuk kolom pencarian "Cari nama paket wisata..." selaras (`rounded-lg`, tinggi sejajar dengan tab filter) dan tambahkan tombol reset filter ringan.

2. Perjelas & lengkapi section Galeri Wisata Edukasi tepat di bawah daftar paket:
   - Tambahkan judul section "Galeri Dokumentasi Wisata Edukasi", subjudul singkat, dan grid foto 3–4 kolom (rasio 4:3 seragam) yang masing-masing menampilkan caption judul foto, label nama paket terkait, tanggal kegiatan, serta ikon pratinjau/zoom halus saat di-hover untuk menandakan fitur lightbox.

3. Optimalkan tampilan navigasi & responsivitas untuk Desktop (1366 px) dan Mobile (360 px):
   - Sederhanakan teks menu navbar agar tidak padat atau terbungkus 2 baris pada layar laptop 1366 px (mis. "Berita", "Wisata Edukasi").
   - Buatkan versi tampilan mobile (lebar 360 px) untuk Beranda dan halaman Paket Wisata Edukasi: ubah navbar menjadi logo ringkas + ikon menu hamburger di kanan, jadikan tab filter kategori dapat digeser horizontal dalam satu baris (scroll-x) dengan kolom pencarian selebar layar (full-width) di atasnya, dan susun seluruh kartu paket serta galeri menjadi 1 kolom tanpa overflow horizontal.]
- **Hasil perbaikan:** [Kartu pertama pada Paket Wisata Edukasi memiliki judul 2 baris yang tidak lagi menggeser posisi metadata; kategori Ekowisata sudah memiliki kartu; section Galeri jadi tampak lengkap; adanya tampilan mobile]