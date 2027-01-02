<?php

namespace Database\Seeders;

use App\Models\Penghuni;
use Illuminate\Database\Seeder;

class PenghuniSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Budi Santoso',  '3200000000000001', 'Mahasiswa', '081200000001', '081300000001', '101'],
            ['Citra Lestari', '3200000000000002', 'Karyawan',  '081200000002', '081300000002', '102'],
            ['Dewi Anggraini', '3200000000000003', 'Mahasiswa', '081200000003', '081300000003', '201'],
        ];

        foreach ($data as [$nama, $ktp, $pekerjaan, $hp, $darurat, $kamar]) {
            Penghuni::create([
                'nama'           => $nama,
                'no_ktp'         => $ktp,
                'pekerjaan'      => $pekerjaan,
                'no_hp'          => $hp,
                'kontak_darurat' => $darurat,
                'no_kamar'       => $kamar,
            ]);
        }
    }
}
