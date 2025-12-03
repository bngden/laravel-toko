<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;   
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class karyawanTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('karyawan')->insert([
            [
                'nama' => 'Andi Wijaya',
                'tmp_lahir' => 'Yogyakarta',
                'tgl_lahir' => '1990-05-12',
                'alamat' => 'Jl. Malioboro No. 10, Yogyakarta',
                'no_hp' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ]);
    
        }
}
