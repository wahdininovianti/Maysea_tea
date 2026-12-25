<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['nama_produk' => 'Original Milk Tea', 'kategori' => 'Classic Tea', 'harga' => 18000, 'tersedia' => true],
            ['nama_produk' => 'Jasmine Green Tea', 'kategori' => 'Classic Tea', 'harga' => 16000, 'tersedia' => true],
            ['nama_produk' => 'Roasted Oolong Tea', 'kategori' => 'Classic Tea', 'harga' => 18000, 'tersedia' => true],
            ['nama_produk' => 'Brown Sugar Pearl Milk Tea', 'kategori' => 'Brown Sugar & Boba', 'harga' => 23000, 'tersedia' => true],
            ['nama_produk' => 'Tiger Sugar Fresh Milk', 'kategori' => 'Brown Sugar & Boba', 'harga' => 24000, 'tersedia' => true],
            ['nama_produk' => 'Lychee Jasmine Tea', 'kategori' => 'Fruit Tea', 'harga' => 21000, 'tersedia' => true],
            ['nama_produk' => 'Peach Oolong Tea', 'kategori' => 'Fruit Tea', 'harga' => 21000, 'tersedia' => true],
            ['nama_produk' => 'Uji Matcha Latte', 'kategori' => 'Matcha Series', 'harga' => 25000, 'tersedia' => true],
            ['nama_produk' => 'Cheese Foam Black Tea', 'kategori' => 'Cheese Foam', 'harga' => 22000, 'tersedia' => true],
        ];

        foreach ($menus as $menu) {
            Produk::updateOrCreate(
                ['nama_produk' => $menu['nama_produk']],
                $menu
            );
        }
    }
}