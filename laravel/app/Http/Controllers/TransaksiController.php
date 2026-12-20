<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TransaksiController extends Controller
{
    public function create()
    {
        $menus = Produk::where('tersedia', true)
            ->orderBy('nama_produk')
            ->get()
            ->map(function ($produk) {
                return [
                    'id' => $produk->id,
                    'kode' => $produk->kategori ?? 'Menu',
                    'nama' => $produk->nama_produk,
                    'harga' => (int) $produk->harga,
                    'status' => $produk->tersedia ? 'Tersedia' : 'Habis',
                ];
            });

        $pesanan = session('pesanan_aktif', []);

        return view('transaksi.catat', compact('menus', 'pesanan'));
    }

    public function toPembayaran(Request $request)
    {
        $items = $request->input('items', []);
        $pesanan = [];

        foreach ($items as $id => $item) {
            $jumlah = max(0, (int) ($item['jumlah'] ?? 0));
            if ($jumlah > 0) {
                $produk = Produk::find($id);
                $nama = $produk->nama_produk ?? ($item['nama'] ?? 'Menu');
                $harga = isset($produk->harga) ? (int) $produk->harga : (int) ($item['harga'] ?? 0);

                $pesanan[$id] = [
                    'id' => (int) $id,
                    'nama' => $nama,
                    'harga' => $harga,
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
        $totalBayar = collect($pesanan)->sum(fn ($item) => $item['harga'] * $item['jumlah']);

        return view('transaksi.pembayaran', compact('pesanan', 'totalBayar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string',
            'gerobak_id' => 'nullable|integer',
        ]);

        $pesanan = session('pesanan_aktif', []);

        if (empty($pesanan)) {
            return redirect()->route('transaksi.create')
                ->with('status', 'Belum ada pesanan yang dipilih.');
        }

        $totalHarga = collect($pesanan)->sum(fn ($item) => $item['harga'] * $item['jumlah']);
        $kodeTransaksi = 'TRX-' . now()->format('md') . '-' . str_pad((string) (Transaksi::count() + 1), 3, '0', STR_PAD_LEFT);

        Transaksi::create([
            'kode_transaksi' => $kodeTransaksi,
            'gerobak_id' => $request->input('gerobak_id'),
            'user_id' => auth()->id(),
            'items' => array_values($pesanan),
            'total_harga' => $totalHarga,
            'metode_pembayaran' => $request->input('metode_pembayaran'),
            'status' => 'Lunas',
        ]);

        session()->forget('pesanan_aktif');

        return redirect()->route('transaksi.riwayat')
            ->with('status', 'Transaksi berhasil disimpan.');
    }

    public function riwayat(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $transaksiList = Transaksi::with('gerobak')
            ->whereDate('created_at', $tanggal)
            ->latest()
            ->get()
            ->map(function ($trx) {
                return [
                    'id' => $trx->kode_transaksi,
                    'waktu' => Carbon::parse($trx->created_at)->format('H.i') . ' WIB',
                    'gerobak' => $trx->gerobak->nama_gerobak ?? ('Gerobak ' . ($trx->gerobak_id ?? '-')),
                    'total' => (int) $trx->total_harga,
                    'status' => $trx->status,
                    'ada_detail' => !empty($trx->items),
                    'items' => $trx->items ?? [],
                ];
            });

        return view('transaksi.riwayat', compact('tanggal', 'transaksiList'));
    }

    public function laporan(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $transaksis = Transaksi::whereDate('created_at', $tanggal)->get();

        $minumanTerjual = 0;
        $rekapMenu = [];

        foreach ($transaksis as $trx) {
            foreach (($trx->items ?? []) as $item) {
                $qty = (int) ($item['jumlah'] ?? 0);
                $namaMenu = $item['nama'] ?? 'Menu';
                $minumanTerjual += $qty;
                $rekapMenu[$namaMenu] = ($rekapMenu[$namaMenu] ?? 0) + $qty;
            }
        }

        arsort($rekapMenu);

        $ringkasan = [
            'omzet_harian' => (int) $transaksis->sum('total_harga'),
            'transaksi' => $transaksis->count(),
            'minuman_terjual' => $minumanTerjual,
        ];

        $jamSlots = ['08.00', '10.00', '12.00', '14.00', '16.00', '17.00'];
        $maxNilai = max(1, ...array_map(function ($slot) use ($transaksis) {
            $jamInt = (int) substr($slot, 0, 2);
            return (int) $transaksis->filter(fn ($t) => (int) $t->created_at->format('H') === $jamInt)->sum('total_harga');
        }, $jamSlots));

        $omzetPerJam = collect($jamSlots)->map(function ($slot) use ($transaksis, $maxNilai) {
            $jamInt = (int) substr($slot, 0, 2);
            $totalJam = (int) $transaksis->filter(fn ($t) => (int) $t->created_at->format('H') === $jamInt)->sum('total_harga');
            $persen = (int) round(($totalJam / $maxNilai) * 100);

            return [
                'jam' => $slot,
                'nilai' => $persen,
                'nominal' => $totalJam,
                'highlight' => $totalJam > 0 && $totalJam === $maxNilai,
            ];
        })->all();

        $menuTerlaris = collect($rekapMenu)
            ->take(3)
            ->values()
            ->map(function ($qty, $nama) {
                return [
                    'rank' => '01',
                    'nama' => $nama,
                    'terjual' => $qty . ' gelas',
                ];
            })->all();

        foreach ($menuTerlaris as $idx => &$row) {
            $row['rank'] = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
        }
        unset($row);

        return view('laporan.penjualan', compact('tanggal', 'ringkasan', 'omzetPerJam', 'menuTerlaris'));
    }
}