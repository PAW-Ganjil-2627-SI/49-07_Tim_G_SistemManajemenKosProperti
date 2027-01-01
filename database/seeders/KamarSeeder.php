<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Kamar 101', 'Standard', 3, 3, 800000,  'Terisi',   'Kasur, Lemari'],
            ['Kamar 102', 'Standard', 3, 3, 800000,  'Terisi',   'Kasur, Lemari'],
            ['Kamar 201', 'Deluxe',   3, 4, 1200000, 'Terisi',   'Kasur, Lemari, WiFi'],
            ['Kamar 202', 'Deluxe',   3, 4, 1200000, 'Tersedia', 'Kasur, Lemari, WiFi'],
            ['Kamar 301', 'Premium',  4, 4, 1800000, 'Tersedia', 'Kasur, Lemari, WiFi, AC, Kamar Mandi Dalam'],
        ];

        foreach ($data as [$kode, $tipe, $panjang, $lebar, $harga, $status, $fasilitas]) {
            Kamar::create([
                'kode_kamar' => $kode,
                'tipe'       => $tipe,
                'panjang'    => $panjang,
                'lebar'      => $lebar,
                'harga_sewa' => $harga,
                'status'     => $status,
                'fasilitas'  => $fasilitas,
            ]);
        }
    }
}
