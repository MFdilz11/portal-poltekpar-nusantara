<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Tampilkan halaman beranda portal Politeknik Pariwisata Nusantara.
     */
    public function home(): View
    {
        $stats = [
            ['value' => '4', 'label' => 'Program Studi'],
            ['value' => '12+', 'label' => 'Mitra Industri'],
            ['value' => 'A', 'label' => 'Akreditasi'],
        ];

        $programStudi = [
            [
                'icon' => 'hotel',
                'accreditation' => 'Akreditasi Unggul',
                'title' => 'D3 Perhotelan',
                'description' => 'Mempersiapkan tenaga operasional perhotelan yang terampil di bidang front office, housekeeping, dan food & beverage service.',
            ],
            [
                'icon' => 'restaurant',
                'accreditation' => 'Akreditasi Baik Sekali',
                'title' => 'D3 Seni Kuliner',
                'description' => 'Mengembangkan kompetensi pengolahan masakan, pastry & bakery, serta manajemen dapur profesional berbasis standar industri.',
            ],
            [
                'icon' => 'celebration',
                'accreditation' => 'Akreditasi Baik Sekali',
                'title' => 'D4 Pengelolaan Konvensi & Acara',
                'description' => 'Mencetak perencana acara profesional untuk MICE, pernikahan, dan event korporat dengan manajemen proyek yang matang.',
            ],
            [
                'icon' => 'flight_takeoff',
                'accreditation' => 'Akreditasi Baik',
                'title' => 'D4 Usaha Perjalanan Wisata',
                'description' => 'Membekali kemampuan perencanaan perjalanan, ticketing, pemanduan wisata, dan pengelolaan bisnis tour & travel.',
            ],
        ];

        $featuredPackages = collect(WisataEdukasiController::getPackages())
            ->take(3)
            ->values()
            ->all();

        $galleryPreview = collect(WisataEdukasiController::getGallery())
            ->take(4)
            ->values()
            ->all();

        $featuredNews = [
            'category' => 'Prestasi Mahasiswa',
            'date' => '12 November 2026',
            'title' => 'Mahasiswa Poltekpar Nusantara Raih Juara 1 Lomba Table Setting Nasional',
            'excerpt' => 'Tim mahasiswa Program Studi D3 Perhotelan berhasil mengharumkan nama kampus dalam ajang National Hospitality Competition 2026 setelah melewati tahap seleksi ketat dari 45 perguruan tinggi vokasi se-Indonesia.',
            'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=1400&auto=format&fit=crop',
            'image_alt' => 'Mahasiswa mengikuti kegiatan akademik dan kompetisi kampus pariwisata',
        ];

        $announcements = [
            [
                'date' => '15 November 2026',
                'title' => 'Pendaftaran Uji Kompetensi Sertifikasi Tata Hidang Periode Desember Dibuka',
            ],
            [
                'date' => '10 November 2026',
                'title' => 'Jadwal Wisuda Diploma dan Sarjana Terapan Angkatan 2022',
            ],
            [
                'date' => '5 November 2026',
                'title' => 'Kerja Sama Industri dengan Jaringan Hotel Bintang Lima untuk Magang Mahasiswa',
            ],
        ];

        $facilities = [
            [
                'title' => 'Teaching Hotel',
                'description' => 'Hotel praktik bintang tiga untuk simulasi layanan tamu nyata.',
                'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=1200&auto=format&fit=crop',
                'alt' => 'Teaching Hotel Politeknik Pariwisata Nusantara',
            ],
            [
                'title' => 'Lab Tata Boga & Pastry',
                'description' => 'Dapur modern dengan peralatan standar industri kuliner.',
                'image' => 'https://images.unsplash.com/photo-1577106263724-2c8e03bfe9cf?q=80&w=1200&auto=format&fit=crop',
                'alt' => 'Laboratorium Tata Boga dan Pastry Politeknik Pariwisata Nusantara',
            ],
            [
                'title' => 'Lab Travel & Ticketing',
                'description' => 'Simulasi reservasi, ticketing GDS, dan perencanaan tur.',
                'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=1200&auto=format&fit=crop',
                'alt' => 'Laboratorium Travel dan Ticketing Politeknik Pariwisata Nusantara',
            ],
            [
                'title' => 'Auditorium & Ruang MICE',
                'description' => 'Ruang serbaguna untuk seminar, pameran, dan praktik event.',
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1200&auto=format&fit=crop',
                'alt' => 'Auditorium dan Ruang MICE Politeknik Pariwisata Nusantara',
            ],
        ];

        return view('pages.beranda', compact(
            'stats',
            'programStudi',
            'featuredPackages',
            'galleryPreview',
            'featuredNews',
            'announcements',
            'facilities'
        ));
    }

    /**
     * Tampilkan halaman profil institusi, visi & misi, serta nilai dasar.
     */
    public function profil(): View
    {
        $milestones = [
            ['value' => '2008', 'label' => 'Tahun berdiri sebagai pusat pendidikan vokasi pariwisata.', 'highlight' => false],
            ['value' => '4.500+', 'label' => 'Alumni berkiprah di industri hospitality nasional & global.', 'highlight' => false],
            ['value' => '60+', 'label' => 'Mitra hotel, restoran, dan perusahaan perjalanan wisata.', 'highlight' => false],
            ['value' => 'Unggul', 'label' => 'Akreditasi institusi dari BAN-PT.', 'highlight' => true],
        ];

        $missions = [
            'Menyelenggarakan pendidikan vokasi pariwisata berkualitas yang berorientasi pada kebutuhan industri nasional dan internasional.',
            'Mengembangkan penelitian terapan dan pengabdian kepada masyarakat di bidang kepariwisataan dan hospitality.',
            'Membangun kemitraan strategis dengan industri pariwisata, pemerintah, dan lembaga pendidikan dalam dan luar negeri.',
            'Membentuk lulusan yang berkarakter, beretika profesi, dan menjunjung tinggi nilai-nilai budaya Nusantara.',
        ];

        $coreValues = [
            [
                'icon' => 'handshake',
                'title' => 'Ramah & Melayani',
                'description' => 'Mengutamakan sikap hormat, empati, dan pelayanan tulus dalam setiap interaksi.',
            ],
            [
                'icon' => 'verified',
                'title' => 'Profesional',
                'description' => 'Bekerja dengan standar kompetensi tinggi, disiplin, dan tanggung jawab.',
            ],
            [
                'icon' => 'lightbulb',
                'title' => 'Inovatif',
                'description' => 'Terus beradaptasi dan menciptakan solusi kreatif untuk tantangan industri pariwisata.',
            ],
            [
                'icon' => 'diversity_3',
                'title' => 'Berbudaya',
                'description' => 'Menjaga dan mempromosikan kekayaan budaya Nusantara sebagai identitas bangsa.',
            ],
        ];

        return view('pages.profil', compact('milestones', 'missions', 'coreValues'));
    }
}
