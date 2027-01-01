<?php

namespace Database\Seeders;

use App\Models\Inventaris;
use Illuminate\Database\Seeder;

class InventarisSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Lantai 1',  'WIFI',         'MyRepublic', 'Baik',         null],
            ['Lantai 1',  'Kulkas',       'LG',         'Baik',         null],
            ['Kamar 101', 'AC',           'Panasonic',  'Rusak Ringan', 'AC kurang dingin'],
            ['Kamar 101', 'Kasur',        'Comforta',   'Baik',         null],
            ['Kamar 102', 'Shower',       'TOTO',       'Rusak Ringan', 'Aliran air kecil'],
            ['Kamar 103', 'Water Heater', 'Ariston',    'Rusak Berat',  'Tidak dapat menghasilkan air panas'],
            ['Kamar 201', 'Kursi',        'Informa',    'Rusak Ringan', 'Kaki kursi longgar'],
            ['Kamar 202', 'Kasur',        'Comforta',   'Rusak Ringan', 'Permukaan kasur mulai rusak'],
            ['Kamar 203', 'Lemari',       'Olympic',    'Rusak Ringan', 'Pintu lemari sulit ditutup'],
            ['Kamar 301', 'Toilet',       'TOTO',       'Rusak Ringan', 'Flush tidak berfungsi dengan baik'],
            ['Kamar 302', 'Meja',         'Informa',    'Rusak Ringan', 'Permukaan meja tergores'],
        ];

        foreach ($data as [$lokasi, $barang, $merek, $kondisi, $keterangan]) {
            Inventaris::create([
                'lokasi'     => $lokasi,
                'barang'     => $barang,
                'merek'      => $merek,
                'kondisi'    => $kondisi,
                'keterangan' => $keterangan,
            ]);
        }
    }
}
