<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun login bersama
        User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => 'admin12345', 'role' => 'admin']
        );

        User::updateOrCreate(
            ['username' => 'staff'],
            ['password' => 'staff12345', 'role' => 'staff']
        );
<<<<<<< HEAD

        // Data contoh tiap modul
        $this->call([
            KamarSeeder::class,
            PenghuniSeeder::class,
            StaffSeeder::class,
            InventarisSeeder::class,
        ]);
=======
>>>>>>> 8ee5911e8e12af2f91ba3e8b8993c09f41cd9ddb
    }
}
