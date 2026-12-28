<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@poltekparnusantara.ac.id'],
            [
                'name' => 'Administrator Poltekpar',
                'role' => 'admin',
                'password' => 'password',
            ]
        );

        $this->call([
            TourPackageSeeder::class,
            TourGallerySeeder::class,
            StudyProgramSeeder::class,
            NewsAnnouncementSeeder::class,
            FacilitySeeder::class,
            SiteProfileSeeder::class,
        ]);
    }
}
