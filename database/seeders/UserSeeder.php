<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun demo untuk pengujian lokal.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_DEMO_EMAIL', 'admin@poltekparnusantara.ac.id')],
            [
                'name' => 'Administrator Poltekpar',
                'password' => Hash::make(env('ADMIN_DEMO_PASSWORD', 'Poltekpar2026!')),
            ]
        );
        $admin->role = 'admin';
        $admin->save();

        $regularUser = User::updateOrCreate(
            ['email' => 'pengguna@poltekparnusantara.ac.id'],
            [
                'name' => 'Pengguna Biasa',
                'password' => Hash::make(env('USER_DEMO_PASSWORD', 'Pengguna2026!')),
            ]
        );
        $regularUser->role = 'user';
        $regularUser->save();
    }
}
