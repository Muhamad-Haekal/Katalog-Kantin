<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'nama_product' => 'Dimsum',
                'kategori' => 'makanan',
                'deskripsi' => 'Dimsum ayam kukus lezat.',
                'stok' => 50,
                'harga' => 15000.00,
                'gambar' => 'dimsum.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_product' => 'Odeng',
                'kategori' => 'makanan',
                'deskripsi' => 'Odeng khas Korea dengan kuah gurih.',
                'stok' => 40,
                'harga' => 12000.00,
                'gambar' => 'odeng.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_product' => 'Spageti',
                'kategori' => 'makanan',
                'deskripsi' => 'Spaghetti bolognaise dengan saus tomat.',
                'stok' => 30,
                'harga' => 20000.00,
                'gambar' => 'spaghetti.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_product' => 'Pop Ice',
                'kategori' => 'minuman',
                'deskripsi' => 'Minuman serbuk dingin berbagai rasa.',
                'stok' => 100,
                'harga' => 5000.00,
                'gambar' => 'popice.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_product' => 'Stickymilk',
                'kategori' => 'minuman',
                'deskripsi' => 'Minuman susu dengan rasa manis legit.',
                'stok' => 60,
                'harga' => 10000.00,
                'gambar' => 'stickymilk.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_product' => 'Es Teh',
                'kategori' => 'minuman',
                'deskripsi' => 'Teh manis segar dengan es batu.',
                'stok' => 80,
                'harga' => 4000.00,
                'gambar' => 'esteh.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_product' => 'Nasi Cokot',
                'kategori' => 'makanan',
                'deskripsi' => 'Nasi bungkus cepat saji.',
                'stok' => 25,
                'harga' => 15000.00,
                'gambar' => 'nasicokot.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}