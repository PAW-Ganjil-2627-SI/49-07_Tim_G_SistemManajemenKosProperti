<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        // Akun login bersama
=======
>>>>>>> fa93728cadb86db709061a5ba3202856c457732a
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
=======
>>>>>>> fa93728cadb86db709061a5ba3202856c457732a
        $this->call([
            KamarSeeder::class,
            PenghuniSeeder::class,
            StaffSeeder::class,
            InventarisSeeder::class,
        ]);
    }
}
