<?php

namespace Database\Seeders;

use App\Models\SiteProfile;
use Illuminate\Database\Seeder;

class SiteProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            [
                'key' => 'home_stats',
                'value' => [
                    ['value' => '4', 'label' => 'Program Studi'],
                    ['value' => '12+', 'label' => 'Mitra Industri'],
                    ['value' => 'A', 'label' => 'Akreditasi'],
                ],
            ],
            [
                'key' => 'profil_milestones',
                'value' => [
                    ['value' => '2008', 'label' => 'Tahun berdiri sebagai pusat pendidikan vokasi pariwisata.', 'highlight' => false],
                    ['value' => '4.500+', 'label' => 'Alumni berkiprah di industri hospitality nasional & global.', 'highlight' => false],
                    ['value' => '60+', 'label' => 'Mitra hotel, restoran, dan perusahaan perjalanan wisata.', 'highlight' => false],
                    ['value' => 'Unggul', 'label' => 'Akreditasi institusi dari BAN-PT.', 'highlight' => true],
                ],
            ],
            [
                'key' => 'missions',
                'value' => [
                    'Menyelenggarakan pendidikan vokasi pariwisata berkualitas yang berorientasi pada kebutuhan industri nasional dan internasional.',
                    'Mengembangkan penelitian terapan dan pengabdian kepada masyarakat di bidang kepariwisataan dan hospitality.',
                    'Membangun kemitraan strategis dengan industri pariwisata, pemerintah, dan lembaga pendidikan dalam dan luar negeri.',
                    'Membentuk lulusan yang berkarakter, beretika profesi, dan menjunjung tinggi nilai-nilai budaya Nusantara.',
                ],
            ],
            [
                'key' => 'core_values',
                'value' => [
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
                ],
            ],
        ];

        foreach ($profiles as $profile) {
            SiteProfile::updateOrCreate(
                ['key' => $profile['key']],
                ['value' => $profile['value']]
            );
        }
    }
}
