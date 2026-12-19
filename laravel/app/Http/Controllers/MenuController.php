<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Produk::orderBy('nama_produk')->get();

        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        return view('menus.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => ['nullable', 'string', 'max:100'],
            'nama' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0'],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        $namaProduk = $data['nama_produk'] ?? $data['nama'] ?? null;

        if (! $namaProduk) {
            return back()
                ->withInput()
                ->withErrors(['nama_produk' => 'Nama produk wajib diisi.']);
        }

        $produk = Produk::create([
            'nama_produk' => $namaProduk,
            'kategori' => $data['kategori'] ?? 'Minuman',
            'harga' => (int) $data['harga'],
            'tersedia' => array_key_exists('tersedia', $data) ? (bool) $data['tersedia'] : true,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu "' . $produk->nama_produk . '" berhasil ditambahkan.');
    }

    public function manage()
    {
        $menus = Produk::orderBy('nama_produk')->get();

        return view('menus.manage', compact('menus'));
    }

    public function update(Request $request, $menu)
    {
        $data = $request->validate([
            'nama_produk' => ['nullable', 'string', 'max:100'],
            'nama' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0'],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        $produk = Produk::find($menu);
        $tab = $request->input('redirect_tab');

        if (! $produk) {
            if ($tab) {
                return redirect()
                    ->to(route('dashboard') . '#tab-' . $tab)
                    ->with('active_tab', $tab)
                    ->with('error', 'Menu tidak ditemukan.');
            }

            return redirect()
                ->route('menus.manage')
                ->with('error', 'Menu tidak ditemukan.');
        }

        $namaProduk = $data['nama_produk'] ?? $data['nama'] ?? $produk->nama_produk;

        $updateData = [
            'nama_produk' => $namaProduk,
            'harga' => (int) $data['harga'],
        ];

        if (! empty($data['kategori'])) {
            $updateData['kategori'] = $data['kategori'];
        }

        if (array_key_exists('tersedia', $data)) {
            $updateData['tersedia'] = (bool) $data['tersedia'];
        }

        $produk->update($updateData);

        if ($tab) {
            return redirect()
                ->to(route('dashboard') . '#tab-' . $tab)
                ->with('active_tab', $tab)
                ->with('success', 'Menu berhasil diperbarui.');
        }

        return redirect()
            ->route('menus.manage')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function availability()
    {
        $menus = Produk::orderBy('nama_produk')->get();

        return view('menus.index', compact('menus'));
    }

    public function toggle(Request $request, $menu)
    {
        $produk = Produk::find($menu);

        if (! $produk) {
            return redirect()
                ->route('menus.index')
                ->with('error', 'Menu tidak ditemukan.');
        }

        $produk->update([
            'tersedia' => ! (bool) $produk->tersedia,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Status ketersediaan menu berhasil diubah.');
    }

    public function destroy(Request $request, $menu)
    {
        $produk = Produk::find($menu);

        if (! $produk) {
            return redirect()
                ->route('menus.index')
                ->with('error', 'Menu tidak ditemukan atau sudah dihapus.');
        }

        $produk->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}