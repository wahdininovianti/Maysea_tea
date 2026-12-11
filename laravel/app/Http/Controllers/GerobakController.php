<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GerobakController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $operasional = session('maysie_operasional');
        if (! is_array($operasional)) {
            $operasional = [
                'status' => 'Buka / Aktif',
                'lokasi' => 'Kedai pusat',
                'catatan' => '',
            ];
            session(['maysie_operasional' => $operasional]);
        }

        $menus = session('maysie_menus');
        if (! is_array($menus)) {
            $menus = [
                ['id' => 1, 'kode' => 'MK01', 'nama' => 'Es Teh Manis', 'harga' => 5000, 'status' => 'Tersedia'],
                ['id' => 2, 'kode' => 'KP01', 'nama' => 'Kopi Susu Gula Aren', 'harga' => 12000, 'status' => 'Tersedia'],
            ];
            session(['maysie_menus' => $menus]);
        }

        $users = User::orderBy('id')->get();

        return view('dashboard', compact('operasional', 'menus', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'status_gerobak' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        session([
            'maysie_operasional' => [
                'status' => $data['status_gerobak'],
                'lokasi' => 'Kedai pusat',
                'catatan' => $data['catatan'] ?? '',
            ],
        ]);

        return redirect()
            ->to(route('dashboard') . '#tab-gerobak')
            ->with('active_tab', 'gerobak')
            ->with('success', 'Status operasional gerobak berhasil disimpan.');
    }
}
