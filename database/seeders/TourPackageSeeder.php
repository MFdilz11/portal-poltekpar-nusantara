<?php

namespace Database\Seeders;

use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TourPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'title' => 'Jelajah Dapur Rempah & Pastry Nusantara',
                'slug' => 'jelajah-dapur-rempah-pastry-nusantara',
                'category' => 'kuliner',
                'category_label' => 'Kuliner',
                'subtitle' => 'Paket wisata edukasi favorit untuk sekolah dan komunitas yang ingin mengenal kekayaan kuliner Indonesia melalui praktik langsung di laboratorium kampus.',
                'summary' => 'Praktik langsung meracik bumbu autentik dan teknik plating modern bersama chef instruktur.',
                'description' => [
                    'Program wisata edukasi ini mengajak peserta menyelami kekayaan gastronomi Indonesia secara langsung di dapur praktik berstandar industri. Peserta tidak hanya menyaksikan demonstrasi masak, tetapi juga mempraktikkan teknik pengolahan bumbu dasar Nusantara dan kreasi pastry modern dengan sentuhan lokal.',
                    'Dipandu oleh chef instruktur dan mahasiswa Program Studi Seni Kuliner, kegiatan ini dirancang untuk memberikan pengalaman belajar yang menyenangkan, informatif, dan aplikatif — cocok untuk kunjungan sekolah, komunitas kuliner, maupun program pengenalan vokasi.',
                ],
                'duration' => '1 Hari (08.00–16.00 WIB)',
                'duration_short' => '1 Hari',
                'duration_hours' => '08.00 – 16.00 WIB',
                'price' => 350000,
                'min_participants' => 20,
                'max_participants' => 40,
                'location' => 'Lab Kuliner Kampus Utama',
                'location_short' => 'Lab Kuliner',
                'itinerary' => [
                    [
                        'time' => '08.00 – 09.00 WIB',
                        'title' => 'Penyambutan & Tur Kampus',
                        'description' => 'Registrasi peserta, pengenalan profil kampus, serta tur singkat ke Teaching Hotel dan area laboratorium praktik.',
                    ],
                    [
                        'time' => '09.00 – 12.00 WIB',
                        'title' => 'Lokakarya Rempah & Hidangan Utama',
                        'description' => 'Pengenalan rempah Nusantara, praktik mengolah bumbu dasar, dan memasak satu menu hidangan utama khas daerah.',
                    ],
                    [
                        'time' => '12.00 – 13.00 WIB',
                        'title' => 'Istirahat & Santap Bersama',
                        'description' => 'Makan siang bersama dengan hidangan hasil praktik peserta di ruang makan kampus.',
                    ],
                    [
                        'time' => '13.00 – 16.00 WIB',
                        'title' => 'Kelas Pastry & Penutupan',
                        'description' => 'Praktik pembuatan pastry dan kue tradisional, sesi foto, penyerahan sertifikat partisipasi, dan penutupan.',
                    ],
                ],
                'facilities' => [
                    'Modul resep & materi praktik',
                    'Bahan baku & peralatan masak',
                    'Chef instruktur pendamping',
                    'Apron & perlengkapan higiene',
                    'Makan siang & coffee break',
                    'Sertifikat partisipasi',
                    'Dokumentasi foto kegiatan',
                    'P3K & pendampingan kru',
                ],
                'thumbnail' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Peserta praktik memasak di laboratorium kuliner Politeknik Pariwisata Nusantara',
                'is_active' => true,
            ],
            [
                'title' => 'Hospitality Immersion & Table Manner',
                'slug' => 'hospitality-immersion-table-manner',
                'category' => 'hospitality',
                'category_label' => 'Hospitality',
                'subtitle' => 'Pengalaman menginap dan praktik langsung standar layanan perhotelan profesional serta etika jamuan makan resmi.',
                'summary' => 'Simulasi layanan front office hotel berbintang, tata graha, dan etika jamuan resmi.',
                'description' => [
                    'Dirancang khusus bagi siswa SMK/SMA, mahasiswa, maupun instansi yang ingin memahami standar pelayanan prima perhotelan bintang lima. Peserta akan merasakan langsung operasional hotel praktik (Teaching Hotel) mulai dari check-in tamu hingga penataan kamar.',
                    'Selain simulasi operasional, peserta mengikuti sesi Table Manner lengkap dengan jamuan makan resmi berstandar internasional yang dipandu dosen senior Program Studi Perhotelan.',
                ],
                'duration' => '2 Hari 1 Malam',
                'duration_short' => '2 Hari 1 Malam',
                'duration_hours' => 'Check-in 09.00 – Check-out 15.00 WIB',
                'price' => 750000,
                'min_participants' => 20,
                'max_participants' => 35,
                'location' => 'Teaching Hotel Nusantara',
                'location_short' => 'Teaching Hotel',
                'itinerary' => [
                    [
                        'time' => 'Hari 1 • 09.00 – 12.00 WIB',
                        'title' => 'Orientasi Hospitality & Front Office',
                        'description' => 'Simulasi penyambutan tamu, teknik komunikasi resepsionis, dan sistem reservasi hotel.',
                    ],
                    [
                        'time' => 'Hari 1 • 13.30 – 17.00 WIB',
                        'title' => 'Praktik Housekeeping & Making Bed',
                        'description' => 'Pelatihan penataan kamar standar bintang lima, towel art, dan inspeksi kebersihan kamar.',
                    ],
                    [
                        'time' => 'Hari 1 • 19.00 – 21.00 WIB',
                        'title' => 'Gala Dinner & Table Manner',
                        'description' => 'Etika jamuan makan resmi internasional, pengenalan peralatan makan, dan praktik fine dining.',
                    ],
                    [
                        'time' => 'Hari 2 • 08.00 – 15.00 WIB',
                        'title' => 'F&B Service & Evaluasi',
                        'description' => 'Praktik penyajian minuman non-alkohol (mocktail), refleksi pembelajaran, dan penyerahan sertifikat.',
                    ],
                ],
                'facilities' => [
                    'Akomodasi 1 malam di Teaching Hotel',
                    'Set jamuan Table Manner (4 course)',
                    'Sarapan, 2x makan siang, & coffee break',
                    'Modul standar layanan hospitality',
                    'Instruktur praktisi perhotelan',
                    'Sertifikat kompetensi keikutsertaan',
                    'Dokumentasi foto & video kegiatan',
                    'Souvenir eksklusif kampus',
                ],
                'thumbnail' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Simulasi pelayanan tamu di Teaching Hotel Politeknik Pariwisata Nusantara',
                'is_active' => true,
            ],
            [
                'title' => 'Napak Tilas Kriya Batik & Seni Budaya',
                'slug' => 'napak-tilas-kriya-batik-seni-budaya',
                'category' => 'budaya',
                'category_label' => 'Budaya',
                'subtitle' => 'Mengenal filosofi kriya batik Nusantara, praktik membatik tulis, dan apresiasi seni pertunjukan tradisional.',
                'summary' => 'Kunjungan kampung batik, lokakarya membatik, dan pengenalan seni pertunjukan tradisi.',
                'description' => [
                    'Paket wisata budaya ini menghubungkan pelestarian kearifan lokal dengan manajemen pariwisata berbasis budaya. Peserta diajak mengenal filosofi motif batik Nusantara sekaligus mempraktikkan teknik canting dan pewarnaan alami.',
                    'Dipandu oleh pemandu wisata edukasi dari Program Studi Usaha Perjalanan Wisata dan pengrajin lokal mitra kampus, peserta juga belajar cara mengemas atraksi budaya menjadi produk wisata yang berdaya jual.',
                ],
                'duration' => '1 Hari (08.30–16.00 WIB)',
                'duration_short' => '1 Hari',
                'duration_hours' => '08.30 – 16.00 WIB',
                'price' => 275000,
                'min_participants' => 25,
                'max_participants' => 45,
                'location' => 'Kampung Batik Mitra & Kampus',
                'location_short' => 'Kampung Batik',
                'itinerary' => [
                    [
                        'time' => '08.30 – 09.30 WIB',
                        'title' => 'Pengenalan Wisata Budaya',
                        'description' => 'Pembukaan di kampus dan pemaparan singkat mengenai potensi wisata budaya Jawa Barat.',
                    ],
                    [
                        'time' => '09.30 – 12.00 WIB',
                        'title' => 'Lokakarya Membatik Canting',
                        'description' => 'Kunjungan ke sentra batik mitra, pengenalan motif klasik, dan praktik mencanting di atas kain.',
                    ],
                    [
                        'time' => '12.00 – 13.30 WIB',
                        'title' => 'Santap Siang Kuliner Tradisional',
                        'description' => 'Menikmati hidangan khas Sunda sambil berdiskusi santai dengan pengrajin lokal.',
                    ],
                    [
                        'time' => '13.30 – 16.00 WIB',
                        'title' => 'Apresiasi Seni & Penutupan',
                        'description' => 'Sesi pengenalan alat musik tradisional, penyerahan karya batik peserta, dan sertifikat.',
                    ],
                ],
                'facilities' => [
                    'Kain batik, canting, & pewarna alami',
                    'Hasil karya batik dibawa pulang peserta',
                    'Transportasi lokal kampus–sentra batik',
                    'Makan siang & kudapan tradisional',
                    'Pemandu wisata edukasi bersertifikat',
                    'Sertifikat partisipasi',
                    'Dokumentasi foto kegiatan',
                    'Air mineral & P3K',
                ],
                'thumbnail' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Peserta belajar membatik pada program wisata budaya kampus',
                'is_active' => true,
            ],
            [
                'title' => 'Jelajah Desa Ekowisata & Konservasi',
                'slug' => 'jelajah-desa-ekowisata-konservasi',
                'category' => 'ekowisata',
                'category_label' => 'Ekowisata',
                'subtitle' => 'Pembelajaran lapangan tentang pengelolaan desa wisata berkelanjutan, konservasi alam, dan pemberdayaan masyarakat.',
                'summary' => 'Kunjungan edukatif ke desa binaan untuk belajar pengelolaan wisata berkelanjutan.',
                'description' => [
                    'Melalui paket ini, peserta mempelajari praktik nyata pariwisata berkelanjutan (sustainable tourism) di desa wisata binaan Politeknik Pariwisata Nusantara. Kegiatan menggabungkan observasi lapangan, interaksi dengan kelompok sadar wisata (Pokdarwis), dan aksi konservasi ringan.',
                    'Peserta akan memahami bagaimana ekonomi kreatif desa, pelestarian lingkungan, dan tata kelola homestay dapat berjalan selaras untuk meningkatkan kesejahteraan masyarakat lokal.',
                ],
                'duration' => '1 Hari (07.30–15.30 WIB)',
                'duration_short' => '1 Hari',
                'duration_hours' => '07.30 – 15.30 WIB',
                'price' => 300000,
                'min_participants' => 20,
                'max_participants' => 40,
                'location' => 'Desa Wisata Binaan Lembang',
                'location_short' => 'Desa Wisata Lembang',
                'itinerary' => [
                    [
                        'time' => '07.30 – 09.00 WIB',
                        'title' => 'Keberangkatan & Briefing Lapangan',
                        'description' => 'Berkumpul di kampus, pengarahan keselamatan perjalanan, dan perjalanan menuju desa binaan.',
                    ],
                    [
                        'time' => '09.00 – 12.00 WIB',
                        'title' => 'Trekking Edukatif & Aksi Konservasi',
                        'description' => 'Jelajah jalur ekowisata, pengenalan flora lokal, dan penanaman bibit pohon bersama warga.',
                    ],
                    [
                        'time' => '12.00 – 13.30 WIB',
                        'title' => 'Santap Siang & Diskusi Pokdarwis',
                        'description' => 'Makan siang produk olahan desa dan dialog interaktif mengenai manajemen desa wisata.',
                    ],
                    [
                        'time' => '13.30 – 15.30 WIB',
                        'title' => 'Studi Kasus Homestay & Kembali',
                        'description' => 'Peninjauan standar kebersihan homestay desa wisata, refleksi, dan perjalanan kembali ke kampus.',
                    ],
                ],
                'facilities' => [
                    'Transportasi PP dari kampus',
                    'Bibit tanaman untuk aksi konservasi',
                    'Pemandu lapangan & pendamping Pokdarwis',
                    'Makan siang & kudapan organik desa',
                    'Modul studi kasus ekowisata',
                    'Sertifikat partisipasi',
                    'Dokumentasi foto kegiatan',
                    'Jas hujan ringan & P3K',
                ],
                'thumbnail' => 'https://images.unsplash.com/photo-1501854140801-50d01698950b?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Pemandangan alam hijau di desa ekowisata binaan Politeknik Pariwisata Nusantara',
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            TourPackage::updateOrCreate(
                ['slug' => $package['slug']],
                $package
            );
        }
    }
}
