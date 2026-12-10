<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view('menus.index');
    }

    public function create()
    {
        return view('menus.create');
    }

    public function store(Request $request)
    {
        //
    }

    public function manage()
    {
        return view('menus.manage');
    }

    public function update(Request $request, $menu)
    {
        //
    }

    public function availability()
    {
        return view('menus.availability');
    }

    public function toggle($menu)
    {
        //
    }

    public function destroy($menu)
    {
        //
    }
}
