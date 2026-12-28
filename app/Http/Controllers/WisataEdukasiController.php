<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class WisataEdukasiController extends Controller
{
    /**
     * Data paket wisata edukasi terstruktur (siap diganti query Eloquent tour_packages).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getPackages(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Jelajah Dapur Rempah & Pastry Nusantara',
                'slug' => 'jelajah-dapur-rempah-pastry-nusantara',
                'category' => 'kuliner',
                'category_label' => 'Kuliner',
                'summary' => 'Praktik langsung meracik bumbu autentik dan teknik plating modern bersama chef instruktur.',
                'description' => [
                    'Program wisata edukasi ini mengajak peserta menyelami kekayaan gastronomi Indonesia secara langsung di dapur praktik berstandar industri. Peserta tidak hanya menyaksikan demonstrasi masak, tetapi juga mempraktikkan teknik pengolahan bumbu dasar Nusantara dan kreasi pastry modern dengan sentuhan lokal.',
                    'Dipandu oleh chef instruktur dan mahasiswa Program Studi Seni Kuliner, kegiatan ini dirancang untuk memberikan pengalaman belajar yang menyenangkan, informatif, dan aplikatif — cocok untuk kunjungan sekolah, komunitas kuliner, maupun program pengenalan vokasi.',
                ],
                'duration' => '1 Hari (08.00–16.00 WIB)',
                'duration_short' => '1 Hari',
                'duration_hours' => '08.00 – 16.00 WIB',
                'price' => 350000,
                'price_formatted' => 'Rp 350.000',
                'min_participants' => 20,
                'max_participants' => 40,
                'location' => 'Lab Kuliner Kampus Utama',
                'location_short' => 'Lab Kuliner',
                'subtitle' => 'Paket wisata edukasi favorit untuk sekolah dan komunitas yang ingin mengenal kekayaan kuliner Indonesia melalui praktik langsung di laboratorium kampus.',
                'thumbnail' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Peserta praktik memasak di laboratorium kuliner Politeknik Pariwisata Nusantara',
                'is_active' => true,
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
            ],
            [
                'id' => 2,
                'title' => 'Hospitality Immersion & Table Manner',
                'slug' => 'hospitality-immersion-table-manner',
                'category' => 'hospitality',
                'category_label' => 'Hospitality',
                'summary' => 'Simulasi layanan front office hotel berbintang, tata graha, dan etika jamuan resmi.',
                'description' => [
                    'Dirancang khusus bagi siswa SMK/SMA, mahasiswa, maupun instansi yang ingin memahami standar pelayanan prima perhotelan bintang lima. Peserta akan merasakan langsung operasional hotel praktik (Teaching Hotel) mulai dari check-in tamu hingga penataan kamar.',
                    'Selain simulasi operasional, peserta mengikuti sesi Table Manner lengkap dengan jamuan makan resmi berstandar internasional yang dipandu dosen senior Program Studi Perhotelan.',
                ],
                'duration' => '2 Hari 1 Malam',
                'duration_short' => '2 Hari 1 Malam',
                'duration_hours' => 'Check-in 09.00 – Check-out 15.00 WIB',
                'price' => 750000,
                'price_formatted' => 'Rp 750.000',
                'min_participants' => 20,
                'max_participants' => 35,
                'location' => 'Teaching Hotel Nusantara',
                'location_short' => 'Teaching Hotel',
                'subtitle' => 'Pengalaman menginap dan praktik langsung standar layanan perhotelan profesional serta etika jamuan makan resmi.',
                'thumbnail' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Simulasi pelayanan tamu di Teaching Hotel Politeknik Pariwisata Nusantara',
                'is_active' => true,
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
            ],
            [
                'id' => 3,
                'title' => 'Napak Tilas Kriya Batik & Seni Budaya',
                'slug' => 'napak-tilas-kriya-batik-seni-budaya',
                'category' => 'budaya',
                'category_label' => 'Budaya',
                'summary' => 'Kunjungan kampung batik, lokakarya membatik, dan pengenalan seni pertunjukan tradisi.',
                'description' => [
                    'Paket wisata budaya ini menghubungkan pelestarian kearifan lokal dengan manajemen pariwisata berbasis budaya. Peserta diajak mengenal filosofi motif batik Nusantara sekaligus mempraktikkan teknik canting dan pewarnaan alami.',
                    'Dipandu oleh pemandu wisata edukasi dari Program Studi Usaha Perjalanan Wisata dan pengrajin lokal mitra kampus, peserta juga belajar cara mengemas atraksi budaya menjadi produk wisata yang berdaya jual.',
                ],
                'duration' => '1 Hari (08.30–16.00 WIB)',
                'duration_short' => '1 Hari',
                'duration_hours' => '08.30 – 16.00 WIB',
                'price' => 275000,
                'price_formatted' => 'Rp 275.000',
                'min_participants' => 25,
                'max_participants' => 45,
                'location' => 'Kampung Batik Mitra & Kampus',
                'location_short' => 'Kampung Batik',
                'subtitle' => 'Mengenal filosofi kriya batik Nusantara, praktik membatik tulis, dan apresiasi seni pertunjukan tradisional.',
                'thumbnail' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Peserta belajar membatik pada program wisata budaya kampus',
                'is_active' => true,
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
            ],
            [
                'id' => 4,
                'title' => 'Jelajah Desa Ekowisata & Konservasi',
                'slug' => 'jelajah-desa-ekowisata-konservasi',
                'category' => 'ekowisata',
                'category_label' => 'Ekowisata',
                'summary' => 'Kunjungan edukatif ke desa binaan untuk belajar pengelolaan wisata berkelanjutan.',
                'description' => [
                    'Melalui paket ini, peserta mempelajari praktik nyata pariwisata berkelanjutan (sustainable tourism) di desa wisata binaan Politeknik Pariwisata Nusantara. Kegiatan menggabungkan observasi lapangan, interaksi dengan kelompok sadar wisata (Pokdarwis), dan aksi konservasi ringan.',
                    'Peserta akan memahami bagaimana ekonomi kreatif desa, pelestarian lingkungan, dan tata kelola homestay dapat berjalan selaras untuk meningkatkan kesejahteraan masyarakat lokal.',
                ],
                'duration' => '1 Hari (07.30–15.30 WIB)',
                'duration_short' => '1 Hari',
                'duration_hours' => '07.30 – 15.30 WIB',
                'price' => 300000,
                'price_formatted' => 'Rp 300.000',
                'min_participants' => 20,
                'max_participants' => 40,
                'location' => 'Desa Wisata Binaan Lembang',
                'location_short' => 'Desa Wisata Lembang',
                'subtitle' => 'Pembelajaran lapangan tentang pengelolaan desa wisata berkelanjutan, konservasi alam, dan pemberdayaan masyarakat.',
                'thumbnail' => 'https://images.unsplash.com/photo-1501854140801-50d01698950b?q=80&w=1200&auto=format&fit=crop',
                'thumbnail_alt' => 'Pemandangan alam hijau di desa ekowisata binaan Politeknik Pariwisata Nusantara',
                'is_active' => true,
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
            ],
        ];
    }

    /**
     * Data galeri dokumentasi kegiatan (siap diganti query Eloquent tour_galleries).
     *
     * @return array<int, array<string, string>>
     */
    public static function getGallery(): array
    {
        return [
            [
                'img' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1400&auto=format&fit=crop',
                'title' => 'Lokakarya Dapur Rempah',
                'category' => 'Kuliner',
                'date' => '12 November 2026',
                'package_slug' => 'jelajah-dapur-rempah-pastry-nusantara',
            ],
            [
                'img' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=1400&auto=format&fit=crop',
                'title' => 'Simulasi Front Office',
                'category' => 'Hospitality',
                'date' => '5 November 2026',
                'package_slug' => 'hospitality-immersion-table-manner',
            ],
            [
                'img' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=1400&auto=format&fit=crop',
                'title' => 'Praktik Membatik Peserta',
                'category' => 'Budaya',
                'date' => '28 Oktober 2026',
                'package_slug' => 'napak-tilas-kriya-batik-seni-budaya',
            ],
            [
                'img' => 'https://images.unsplash.com/photo-1501854140801-50d01698950b?q=80&w=1400&auto=format&fit=crop',
                'title' => 'Studi Lapangan Ekowisata',
                'category' => 'Ekowisata',
                'date' => '20 Oktober 2026',
                'package_slug' => 'jelajah-desa-ekowisata-konservasi',
            ],
            [
                'img' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=1400&auto=format&fit=crop',
                'title' => 'Sesi Plating & Penyajian',
                'category' => 'Kuliner',
                'date' => '14 Oktober 2026',
                'package_slug' => 'jelajah-dapur-rempah-pastry-nusantara',
            ],
            [
                'img' => 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?q=80&w=1400&auto=format&fit=crop',
                'title' => 'Penyerahan Sertifikat Peserta',
                'category' => 'Hospitality',
                'date' => '2 Oktober 2026',
                'package_slug' => 'hospitality-immersion-table-manner',
            ],
        ];
    }

    /**
     * Tampilkan halaman katalog paket wisata edukasi dan galeri.
     */
    public function index(): View
    {
        $packages = self::getPackages();
        $gallery = self::getGallery();

        $categories = [
            ['value' => 'all', 'label' => 'Semua Paket'],
            ['value' => 'hospitality', 'label' => 'Hospitality'],
            ['value' => 'kuliner', 'label' => 'Kuliner'],
            ['value' => 'budaya', 'label' => 'Budaya'],
            ['value' => 'ekowisata', 'label' => 'Ekowisata'],
        ];

        $alpinePackages = array_map(static function (array $pkg): array {
            return [
                'slug' => $pkg['slug'],
                'title' => $pkg['title'],
                'category' => $pkg['category'],
                'categoryLabel' => $pkg['category_label'],
                'summary' => $pkg['summary'],
                'duration' => $pkg['duration'],
                'price' => $pkg['price_formatted'],
                'min' => $pkg['min_participants'],
                'location' => $pkg['location'],
                'img' => $pkg['thumbnail'],
                'alt' => $pkg['thumbnail_alt'],
                'url' => route('wisata.show', $pkg['slug']),
            ];
        }, $packages);

        return view('pages.wisata-edukasi', [
            'categories' => $categories,
            'packages' => $alpinePackages,
            'gallery' => $gallery,
        ]);
    }

    /**
     * Tampilkan halaman detail paket wisata edukasi berdasarkan slug.
     */
    public function show(string $slug): View
    {
        $packages = self::getPackages();
        $paket = collect($packages)->firstWhere('slug', $slug);

        if (! $paket) {
            abort(404);
        }

        $relatedPackages = collect($packages)
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->take(3)
            ->values()
            ->all();

        $relatedGallery = collect(self::getGallery())
            ->filter(fn (array $item) => $item['package_slug'] === $slug)
            ->values()
            ->all();

        return view('pages.detail-paket', [
            'paket' => $paket,
            'relatedPackages' => $relatedPackages,
            'relatedGallery' => $relatedGallery,
        ]);
    }
}
