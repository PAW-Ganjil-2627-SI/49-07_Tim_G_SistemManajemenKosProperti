<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => 'admin12345', 'role' => 'admin']
        );

        User::updateOrCreate(
            ['username' => 'staff'],
            ['password' => 'staff12345', 'role' => 'staff']
        );

        $this->call([
            KamarSeeder::class,
            PenghuniSeeder::class,
            StaffSeeder::class,
            InventarisSeeder::class,
        ]);
    }
}
