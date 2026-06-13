<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::create([
            'nama_kategori' => 'Elektronik'
        ]);

        Kategori::create([
            'nama_kategori' => 'Fashion'
        ]);

        Kategori::create([
            'nama_kategori' => 'Makanan'
        ]);

        Kategori::create([
            'nama_kategori' => 'Olahraga'
        ]);

        Kategori::create([
            'nama_kategori' => 'Aksesoris'
        ]);
    }
}