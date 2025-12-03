<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class absensikaryawan_seeder_table extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        db::table('absensi_karyawan')->insert([
            [
                'id_karyawan' => 1,
                'tanggal' => '2023-10-01',
                'jam_masuk' => '08:00:00',
                'jam_keluar' => '17:00:00',
                'status' => 'Hadir',
                'keterangan' => 'Masuk tepat waktu',
            ],
            [
                'id_karyawan' => 2,
                'tanggal' => '2023-10-01',
                'jam_masuk' => '08:15:00',
                'jam_keluar' => '17:00:00',
                'status' => 'Hadir',
                'keterangan' => 'Terlambat 15 menit',
            ],
            
        ]);
    }
}
