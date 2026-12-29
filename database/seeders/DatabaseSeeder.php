<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Rina Pratama',
            'email' => 'admin.lokal@maysea.test',
            'role' => 'admin',
            'password' => 'password123', // otomatis di-hash karena cast 'hashed' di User
        ]);

        $staff = User::create([
            'name' => 'ikhsan',
            'email' => 'kasir@maysea.test',
            'role' => 'staff',
            'password' => 'password123',
        ]);

        $menus = [
            ['nama_produk' => 'Es Teh Original Maysea', 'kategori' => 'Teh', 'harga' => 8000, 'tersedia' => true],
            ['nama_produk' => 'Es Teh Lemon Segar', 'kategori' => 'Teh', 'harga' => 10000, 'tersedia' => true],
            ['nama_produk' => 'Es Teh Leci', 'kategori' => 'Teh', 'harga' => 12000, 'tersedia' => true],
            ['nama_produk' => 'Thai Tea Original', 'kategori' => 'Teh Susu', 'harga' => 13000, 'tersedia' => true],
            ['nama_produk' => 'Green Tea Latte', 'kategori' => 'Teh Susu', 'harga' => 15000, 'tersedia' => true],
            ['nama_produk' => 'Brown Sugar Milk Tea', 'kategori' => 'Teh Susu', 'harga' => 16000, 'tersedia' => true],
            ['nama_produk' => 'Mango Tea', 'kategori' => 'Teh Buah', 'harga' => 14000, 'tersedia' => true],
            ['nama_produk' => 'Peach Tea', 'kategori' => 'Teh Buah', 'harga' => 14000, 'tersedia' => true],
            ['nama_produk' => 'Kopi Susu Gula Aren', 'kategori' => 'Kopi', 'harga' => 15000, 'tersedia' => true],
            ['nama_produk' => 'Es Kopi Hitam', 'kategori' => 'Kopi', 'harga' => 10000, 'tersedia' => true],
        ];

        $produkRecords = [];
        foreach ($menus as $menu) {
            $produkRecords[] = Produk::create($menu);
        }

        $transaksiList = [
            [
                'kode_transaksi' => 'TRX-MAYSEA-001',
                'gerobak_id' => 1,
                'user_id' => $staff->id,
                'items' => [
                    ['produk_id' => $produkRecords[0]->id, 'nama_produk' => 'Es Teh Original Maysea', 'qty' => 2, 'harga' => 8000],
                    ['produk_id' => $produkRecords[3]->id, 'nama_produk' => 'Thai Tea Original', 'qty' => 1, 'harga' => 13000],
                ],
                'total_harga' => 29000,
                'metode_pembayaran' => 'tunai',
                'status' => 'selesai',
            ],
            [
                'kode_transaksi' => 'TRX-MAYSEA-002',
                'gerobak_id' => 1,
                'user_id' => $staff->id,
                'items' => [
                    ['produk_id' => $produkRecords[5]->id, 'nama_produk' => 'Brown Sugar Milk Tea', 'qty' => 2, 'harga' => 16000],
                ],
                'total_harga' => 32000,
                'metode_pembayaran' => 'qris',
                'status' => 'selesai',
            ],
            [
                'kode_transaksi' => 'TRX-MAYSEA-003',
                'gerobak_id' => 1,
                'user_id' => $admin->id,
                'items' => [
                    ['produk_id' => $produkRecords[1]->id, 'nama_produk' => 'Es Teh Lemon Segar', 'qty' => 1, 'harga' => 10000],
                    ['produk_id' => $produkRecords[8]->id, 'nama_produk' => 'Kopi Susu Gula Aren', 'qty' => 1, 'harga' => 15000],
                ],
                'total_harga' => 25000,
                'metode_pembayaran' => 'qris',
                'status' => 'selesai',
            ],
            [
                'kode_transaksi' => 'TRX-MAYSEA-004',
                'gerobak_id' => 1,
                'user_id' => $staff->id,
                'items' => [
                    ['produk_id' => $produkRecords[6]->id, 'nama_produk' => 'Mango Tea', 'qty' => 2, 'harga' => 14000],
                ],
                'total_harga' => 28000,
                'metode_pembayaran' => 'tunai',
                'status' => 'selesai',
            ],
            [
                'kode_transaksi' => 'TRX-MAYSEA-005',
                'gerobak_id' => 1,
                'user_id' => $staff->id,
                'items' => [
                    ['produk_id' => $produkRecords[4]->id, 'nama_produk' => 'Green Tea Latte', 'qty' => 1, 'harga' => 15000],
                ],
                'total_harga' => 15000,
                'metode_pembayaran' => 'tunai',
                'status' => 'batal',
            ],
        ];

        foreach ($transaksiList as $trx) {
            Transaksi::create($trx);
        }
    }
}