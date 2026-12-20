<?php

namespace App\Http\Controllers;

use App\Models\User;

class PengaturanPenggunaController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role')->get();

        return view('pengaturan.pengguna', compact('users'));
    }
}
