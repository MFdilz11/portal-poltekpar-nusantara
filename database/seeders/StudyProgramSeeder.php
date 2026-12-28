<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'degree' => 'D3',
                'name' => 'Perhotelan',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'hotel',
                'description' => 'Mempersiapkan tenaga operasional perhotelan yang terampil di bidang front office, housekeeping, dan food & beverage service.',
                'career_prospects' => 'Front Office Supervisor, Housekeeping Coordinator, Guest Relations Officer, F&B Service Supervisor.',
                'sort_order' => 1,
            ],
            [
                'degree' => 'D3',
                'name' => 'Seni Kuliner',
                'accreditation' => 'Akreditasi Baik Sekali',
                'icon' => 'restaurant',
                'description' => 'Mengembangkan kompetensi pengolahan masakan, pastry & bakery, serta manajemen dapur profesional berbasis standar industri.',
                'career_prospects' => 'Chef de Partie, Pastry Chef, Sous Chef, Culinary Entrepreneur.',
                'sort_order' => 2,
            ],
            [
                'degree' => 'D4',
                'name' => 'Pengelolaan Konvensi & Acara',
                'accreditation' => 'Akreditasi Baik Sekali',
                'icon' => 'celebration',
                'description' => 'Mencetak perencana acara profesional untuk MICE, pernikahan, dan event korporat dengan manajemen proyek yang matang.',
                'career_prospects' => 'Event Manager, MICE Specialist, Exhibition Coordinator, Wedding & Banquet Planner.',
                'sort_order' => 3,
            ],
            [
                'degree' => 'D4',
                'name' => 'Usaha Perjalanan Wisata',
                'accreditation' => 'Akreditasi Baik',
                'icon' => 'flight_takeoff',
                'description' => 'Membekali kemampuan perencanaan perjalanan, ticketing, pemanduan wisata, dan pengelolaan bisnis tour & travel.',
                'career_prospects' => 'Tour Planner, Travel Operations Manager, Destination Marketing Specialist, Tour Leader.',
                'sort_order' => 4,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['degree' => $program['degree'], 'name' => $program['name']],
                $program
            );
        }
    }
}
