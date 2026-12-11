<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function create()
    {
        $menus = [
            ['id' => 1, 'kode' => 'Kopi', 'nama' => 'Kopi Susu Gula Aren', 'harga' => 18000, 'status' => 'Tersedia'],
            ['id' => 2, 'kode' => 'Teh', 'nama' => 'Es Teh Melati', 'harga' => 10000, 'status' => 'Tersedia'],
        ];

        $pesanan = session('pesanan_aktif', [
            1 => ['id' => 1, 'nama' => 'Kopi Susu Gula Aren', 'harga' => 18000, 'jumlah' => 1],
            2 => ['id' => 2, 'nama' => 'Es Teh Melati', 'harga' => 10000, 'jumlah' => 1],
        ]);

        return view('transaksi.catat', compact('menus', 'pesanan'));
    }

    public function toPembayaran(Request $request)
    {
        $items = $request->input('items', []);
        $pesanan = [];

        foreach ($items as $id => $item) {
            $jumlah = max(0, (int) ($item['jumlah'] ?? 0));
            if ($jumlah > 0) {
                $pesanan[$id] = [
                    'id' => $id,
                    'nama' => $item['nama'],
                    'harga' => (int) $item['harga'],
                    'jumlah' => $jumlah,
                ];
            }
        }

        session(['pesanan_aktif' => $pesanan]);

        return redirect()->route('transaksi.pembayaran');
    }

    public function pembayaran()
    {
        $pesanan = session('pesanan_aktif', []);
        $totalBayar = collect($pesanan)->sum(fn($item) => $item['harga'] * $item['jumlah']);

        return view('transaksi.pembayaran', compact('pesanan', 'totalBayar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string',
        ]);

        session()->forget('pesanan_aktif');

        return redirect()->route('transaksi.riwayat')
            ->with('status', 'Transaksi berhasil disimpan.');
    }

    public function riwayat(Request $request)
    {
        $tanggal = $request->input('tanggal', '2026-08-22');

        $transaksiList = [
            ['id' => 'TRX-0822-038', 'waktu' => '14.32 WIB', 'gerobak' => 'Gerobak 01', 'total' => 38000, 'status' => 'Lunas', 'ada_detail' => true],
            ['id' => 'TRX-0822-037', 'waktu' => '14.17 WIB', 'gerobak' => 'Gerobak 02', 'total' => 20000, 'status' => 'Lunas', 'ada_detail' => false],
            ['id' => 'TRX-0822-036', 'waktu' => '13.56 WIB', 'gerobak' => 'Gerobak 01', 'total' => 28000, 'status' => 'Lunas', 'ada_detail' => false],
            ['id' => 'TRX-0822-035', 'waktu' => '13.42 WIB', 'gerobak' => 'Gerobak 02', 'total' => 16000, 'status' => 'Lunas', 'ada_detail' => false],
        ];

        return view('transaksi.riwayat', compact('tanggal', 'transaksiList'));
    }

    public function laporan(Request $request)
    {
        $tanggal = $request->input('tanggal', '2026-08-22');

        $ringkasan = [
            'omzet_harian' => 1052000,
            'transaksi' => 38,
            'minuman_terjual' => 65,
        ];

        $omzetPerJam = [
            ['jam' => '08.00', 'nilai' => 96, 'highlight' => false],
            ['jam' => '10.00', 'nilai' => 164, 'highlight' => false],
            ['jam' => '12.00', 'nilai' => 284, 'highlight' => true],
            ['jam' => '14.00', 'nilai' => 208, 'highlight' => false],
            ['jam' => '16.00', 'nilai' => 196, 'highlight' => false],
            ['jam' => '17.00', 'nilai' => 104, 'highlight' => false],
        ];

        $menuTerlaris = [
            ['rank' => '01', 'nama' => 'Kopi Susu Gula Aren', 'terjual' => '22 gelas'],
            ['rank' => '02', 'nama' => 'Es Teh Melati', 'terjual' => '16 gelas'],
            ['rank' => '03', 'nama' => 'Teh Lemon', 'terjual' => '11 gelas'],
        ];

        return view('laporan.penjualan', compact('tanggal', 'ringkasan', 'omzetPerJam', 'menuTerlaris'));
    }
}
