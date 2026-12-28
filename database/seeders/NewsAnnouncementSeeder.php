<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\News;
use Illuminate\Database\Seeder;

class NewsAnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        News::updateOrCreate(
            ['slug' => 'mahasiswa-poltekpar-nusantara-raih-juara-1-lomba-table-setting-nasional'],
            [
                'title' => 'Mahasiswa Poltekpar Nusantara Raih Juara 1 Lomba Table Setting Nasional',
                'category' => 'Prestasi Mahasiswa',
                'excerpt' => 'Tim mahasiswa Program Studi D3 Perhotelan berhasil mengharumkan nama kampus dalam ajang National Hospitality Competition 2026 setelah melewati tahap seleksi ketat dari 45 perguruan tinggi vokasi se-Indonesia.',
                'content' => 'Tim mahasiswa Program Studi D3 Perhotelan Politeknik Pariwisata Nusantara berhasil meraih Juara 1 dalam ajang National Hospitality Competition 2026. Penilaian mencakup ketepatan tata hidang internasional, kreativitas tema Nusantara, serta kecepatan dan kerapian pelayanan.',
                'thumbnail' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=1400&auto=format&fit=crop',
                'thumbnail_alt' => 'Mahasiswa mengikuti kegiatan akademik dan kompetisi kampus pariwisata',
                'is_featured' => true,
                'published_at' => '2026-11-12',
            ]
        );

        $announcements = [
            [
                'slug' => 'pendaftaran-uji-kompetensi-sertifikasi-tata-hidang-desember',
                'title' => 'Pendaftaran Uji Kompetensi Sertifikasi Tata Hidang Periode Desember Dibuka',
                'content' => 'Mahasiswa tingkat akhir Program Studi D3 Perhotelan dan D3 Seni Kuliner dipersilakan mendaftar uji kompetensi LSP P1 melalui bagian akademik.',
                'published_at' => '2026-11-15',
                'is_pinned' => true,
            ],
            [
                'slug' => 'jadwal-wisuda-diploma-dan-sarjana-terapan-angkatan-2022',
                'title' => 'Jadwal Wisuda Diploma dan Sarjana Terapan Angkatan 2022',
                'content' => 'Pelaksanaan wisuda akan diselenggarakan di Auditorium Utama Politeknik Pariwisata Nusantara. Gladi bersih wajib dihadiri seluruh calon wisudawan.',
                'published_at' => '2026-11-10',
                'is_pinned' => false,
            ],
            [
                'slug' => 'kerja-sama-industri-jaringan-hotel-bintang-lima-magang',
                'title' => 'Kerja Sama Industri dengan Jaringan Hotel Bintang Lima untuk Magang Mahasiswa',
                'content' => 'Poltekpar Nusantara memperluas kemitraan program magang industri selama 6 bulan di jaringan hotel bintang lima di Bali, Bandung, dan Jakarta.',
                'published_at' => '2026-11-05',
                'is_pinned' => false,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
