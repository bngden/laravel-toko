<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class produkTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        db::table('produk')->insert([
            [
                'id' => '1',
                'nama' => 'Aqua',
                'id_kategori' => 1,
                'qty' => 100,
                'harga_beli' => 5000,
                'harga_jual' => 7000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '2',
                'nama' => 'Le Mineral',
                'id_kategori' => 2,
                'qty' => 150,
                'harga_beli' => 8000,
                'harga_jual' => 10000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '3',
                'nama' => 'Cleo',
                'id_kategori' => 1,
                'qty' => 200,
                'harga_beli' => 6000,
                'harga_jual' => 9000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
