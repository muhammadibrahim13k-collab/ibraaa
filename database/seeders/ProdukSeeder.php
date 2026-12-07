<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'nama' => 'Kaos Polos',
                'deskripsi' => 'Kaos katun nyaman untuk harian',
                'harga' => 75000,
                'stok' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Topi Baseball',
                'deskripsi' => 'Topi kasual gaya modern',
                'harga' => 45000,
                'stok' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Tumbler',
                'deskripsi' => 'Botol minum tahan panas dan dingin',
                'harga' => 90000,
                'stok' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Tote Bag',
                'deskripsi' => 'Tas serbaguna untuk kuliah dan kerja',
                'harga' => 60000,
                'stok' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}