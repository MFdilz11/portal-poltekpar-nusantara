<?php

namespace Database\Seeders;

use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TourGallerySeeder extends Seeder
{
    public function run(): void
    {
        $packages = TourPackage::pluck('id', 'slug');

        $galleries = [
            [
                'slug' => 'jelajah-dapur-rempah-pastry-nusantara',
                'title' => 'Lokakarya Dapur Rempah',
                'category' => 'Kuliner',
                'image_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1400&auto=format&fit=crop',
                'taken_at' => '2026-11-12',
            ],
            [
                'slug' => 'hospitality-immersion-table-manner',
                'title' => 'Simulasi Front Office',
                'category' => 'Hospitality',
                'image_path' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=1400&auto=format&fit=crop',
                'taken_at' => '2026-11-05',
            ],
            [
                'slug' => 'napak-tilas-kriya-batik-seni-budaya',
                'title' => 'Praktik Membatik Peserta',
                'category' => 'Budaya',
                'image_path' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=1400&auto=format&fit=crop',
                'taken_at' => '2026-10-28',
            ],
            [
                'slug' => 'jelajah-desa-ekowisata-konservasi',
                'title' => 'Studi Lapangan Ekowisata',
                'category' => 'Ekowisata',
                'image_path' => 'https://images.unsplash.com/photo-1501854140801-50d01698950b?q=80&w=1400&auto=format&fit=crop',
                'taken_at' => '2026-10-20',
            ],
            [
                'slug' => 'jelajah-dapur-rempah-pastry-nusantara',
                'title' => 'Sesi Plating & Penyajian',
                'category' => 'Kuliner',
                'image_path' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=1400&auto=format&fit=crop',
                'taken_at' => '2026-10-14',
            ],
            [
                'slug' => 'hospitality-immersion-table-manner',
                'title' => 'Penyerahan Sertifikat Peserta',
                'category' => 'Hospitality',
                'image_path' => 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?q=80&w=1400&auto=format&fit=crop',
                'taken_at' => '2026-10-02',
            ],
        ];

        foreach ($galleries as $item) {
            TourGallery::create([
                'tour_package_id' => $packages[$item['slug']] ?? null,
                'title' => $item['title'],
                'category' => $item['category'],
                'image_path' => $item['image_path'],
                'taken_at' => $item['taken_at'],
            ]);
        }
    }
}
