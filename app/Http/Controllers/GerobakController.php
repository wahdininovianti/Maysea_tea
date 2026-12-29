<?php

namespace App\Http\Controllers;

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

        return view('dashboard', compact('operasional'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'status_gerobak' => ['required', 'string', 'in:Buka / Aktif,Istirahat,Tutup'],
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