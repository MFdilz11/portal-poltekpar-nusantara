<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Teaching Hotel',
                'category' => 'Perhotelan',
                'description' => 'Hotel praktik bintang tiga untuk simulasi layanan tamu nyata.',
                'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=1200&auto=format&fit=crop',
                'image_alt' => 'Teaching Hotel Politeknik Pariwisata Nusantara',
                'sort_order' => 1,
            ],
            [
                'name' => 'Lab Tata Boga & Pastry',
                'category' => 'Kuliner',
                'description' => 'Dapur modern dengan peralatan standar industri kuliner.',
                'image' => 'https://images.unsplash.com/photo-1577106263724-2c8e03bfe9cf?q=80&w=1200&auto=format&fit=crop',
                'image_alt' => 'Laboratorium Tata Boga dan Pastry Politeknik Pariwisata Nusantara',
                'sort_order' => 2,
            ],
            [
                'name' => 'Lab Travel & Ticketing',
                'category' => 'Perjalanan Wisata',
                'description' => 'Simulasi reservasi, ticketing GDS, dan perencanaan tur.',
                'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=1200&auto=format&fit=crop',
                'image_alt' => 'Laboratorium Travel dan Ticketing Politeknik Pariwisata Nusantara',
                'sort_order' => 3,
            ],
            [
                'name' => 'Auditorium & Ruang MICE',
                'category' => 'Konvensi & Acara',
                'description' => 'Ruang serbaguna untuk seminar, pameran, dan praktik event.',
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1200&auto=format&fit=crop',
                'image_alt' => 'Auditorium dan Ruang MICE Politeknik Pariwisata Nusantara',
                'sort_order' => 4,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name']],
                $facility
            );
        }
    }
}
