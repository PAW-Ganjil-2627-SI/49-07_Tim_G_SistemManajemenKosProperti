<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Asep Kimpul',        'Bandung, 12-03-1990',   'Cleaning Service', 36, '081400000001', 'Lantai 1'],
            ['Puspi Nugrari',      'Garut, 05-07-1995',     'Cleaning Service', 31, '081400000002', 'Lantai 2'],
            ['Mahmud Hasnu',       'Surakarta, 03-09-1988', 'Security Guard',   38, '081400000003', 'Lantai 1'],
            ['Aliyah Fathiyah',    'Jakarta, 21-01-1997',   'Cleaning Service', 29, '081400000004', 'Lantai 3'],
        ];

        foreach ($data as [$nama, $ttl, $jobdesk, $usia, $telepon, $area]) {
            Staff::create([
                'nama'       => $nama,
                'ttl'        => $ttl,
                'jobdesk'    => $jobdesk,
                'usia'       => $usia,
                'no_telepon' => $telepon,
                'area_kerja' => $area,
            ]);
        }
    }
}
