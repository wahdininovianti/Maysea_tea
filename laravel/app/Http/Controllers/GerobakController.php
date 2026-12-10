<?php

namespace App\Http\Controllers;

use App\Models\Gerobak;
use Illuminate\Http\Request;

class GerobakController extends Controller
{
    public function index()
    {
        $gerobak = Gerobak::all();

        return view('dashboard', compact('gerobak'));
    }
}
