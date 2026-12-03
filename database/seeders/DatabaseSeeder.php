<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun login bersama (password otomatis di-hash oleh model User)
        User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => 'admin12345', 'role' => 'admin']
        );

        User::updateOrCreate(
            ['username' => 'staff'],
            ['password' => 'staff12345', 'role' => 'staff']
        );

        // Seeder data contoh tiap modul (opsional), contoh:
        // $this->call(KamarSeeder::class);
    }
}
