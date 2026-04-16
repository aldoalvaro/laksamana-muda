<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Promo;

class BerandaController extends Controller
{
    public function index()
    {
        // Ambil 3 menu yang tersedia (is_available = 1)
        $menu = Menu::where('is_available', 1)
            ->orderBy('id', 'desc')
            ->take(3)
            ->get();

        // Ambil 3 promo aktif terbaru
        $promo = Promo::all();

        return view('guest.index', compact('menu', 'promo'));
    }

    public function tentang()
    {
        return view('guest.tentang');

    }
}
