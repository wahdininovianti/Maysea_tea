<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    private function defaultMenus(): array
    {
        return [
            ['id' => 1, 'kode' => 'MK01', 'nama' => 'Es Teh Manis', 'harga' => 5000, 'status' => 'Tersedia'],
            ['id' => 2, 'kode' => 'KP01', 'nama' => 'Kopi Susu Gula Aren', 'harga' => 12000, 'status' => 'Tersedia'],
        ];
    }

    private function getMenusFromSession(): array
    {
        if (! session()->has('maysie_menus')) {
            session(['maysie_menus' => $this->defaultMenus()]);
        }

        return session('maysie_menus', []);
    }

    private function saveMenusToSession(array $menus): void
    {
        session(['maysie_menus' => array_values($menus)]);
    }

    public function index()
    {
        return redirect()->to(route('dashboard') . '#tab-daftar-menu');
    }

    public function create()
    {
        return redirect()->to(route('dashboard') . '#tab-tambah-menu');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['nullable', 'string', 'max:20'],
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);

        $menus = $this->getMenusFromSession();
        $nextId = empty($menus) ? 1 : (max(array_column($menus, 'id')) + 1);

        $menus[] = [
            'id' => $nextId,
            'kode' => $data['kode'] ?: ('MN' . str_pad((string) $nextId, 2, '0', STR_PAD_LEFT)),
            'nama' => $data['nama'],
            'harga' => (int) $data['harga'],
            'status' => 'Tersedia',
        ];

        $this->saveMenusToSession($menus);

        return redirect()
            ->to(route('dashboard') . '#tab-daftar-menu')
            ->with('active_tab', 'daftar-menu')
            ->with('success', 'Menu "' . $data['nama'] . '" berhasil ditambahkan.');
    }

    public function manage()
    {
        return redirect()->to(route('dashboard') . '#tab-kelola-menu');
    }

    public function update(Request $request, $menu)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);

        $menus = $this->getMenusFromSession();
        $ditemukan = false;

        foreach ($menus as &$item) {
            if ((string) $item['id'] === (string) $menu) {
                $item['nama'] = $data['nama'];
                $item['harga'] = (int) $data['harga'];
                $ditemukan = true;
                break;
            }
        }
        unset($item);

        if (! $ditemukan) {
            return redirect()
                ->to(route('dashboard') . '#tab-kelola-menu')
                ->with('active_tab', 'kelola-menu')
                ->with('error', 'Menu tidak ditemukan.');
        }

        $this->saveMenusToSession($menus);

        return redirect()
            ->to(route('dashboard') . '#tab-kelola-menu')
            ->with('active_tab', 'kelola-menu')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function availability()
    {
        return redirect()->to(route('dashboard') . '#tab-status-menu');
    }

    public function toggle($menu)
    {
        $menus = $this->getMenusFromSession();
        $ditemukan = false;

        foreach ($menus as &$item) {
            if ((string) $item['id'] === (string) $menu) {
                $item['status'] = ($item['status'] ?? 'Tersedia') === 'Tersedia'
                    ? 'Nonaktif'
                    : 'Tersedia';
                $ditemukan = true;
                break;
            }
        }
        unset($item);

        $tab = request('redirect_tab', 'status-menu');

        if (! $ditemukan) {
            return redirect()
                ->to(route('dashboard') . '#tab-' . $tab)
                ->with('active_tab', $tab)
                ->with('error', 'Menu tidak ditemukan.');
        }

        $this->saveMenusToSession($menus);

        return redirect()
            ->to(route('dashboard') . '#tab-' . $tab)
            ->with('active_tab', $tab)
            ->with('success', 'Status ketersediaan menu berhasil diubah.');
    }

    public function destroy($menu)
    {
        $menus = $this->getMenusFromSession();
        $awal = count($menus);

        $menus = array_filter($menus, function ($item) use ($menu) {
            return (string) ($item['id'] ?? '') !== (string) $menu;
        });

        $tab = request('redirect_tab', 'status-menu');

        if (count($menus) === $awal) {
            return redirect()
                ->to(route('dashboard') . '#tab-' . $tab)
                ->with('active_tab', $tab)
                ->with('error', 'Menu tidak ditemukan atau sudah dihapus.');
        }

        $this->saveMenusToSession($menus);

        return redirect()
            ->to(route('dashboard') . '#tab-' . $tab)
            ->with('active_tab', $tab)
            ->with('success', 'Menu berhasil dihapus.');
    }
}
