<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Event;
use App\Models\Promo;
use App\Models\PromoAktif;
use App\Models\User;

class DashboardController extends Controller
{


    public function index()
    {
        // Menu
        $totalMenu = Menu::count();
        $menuTersedia = Menu::where('is_available', 1)->count();
        $kategoriMakanan = Menu::where('kategori', 'makanan')->count();
        $kategoriMinuman = Menu::where('kategori', 'minuman')->count();
        $kategoriSnack = Menu::where('kategori', 'snack')->count();

        // Event
        $totalEvent = Event::count();
        $eventAktif = Event::where('tanggal_mulai', '>=', now())->count();
        $eventMendatang = Event::where('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai', 'asc')
            ->take(3)
            ->get();

        // Promo
        $totalPromo = Promo::count();
        $promoAktif = PromoAktif::where('tanggal_selesai', '>=', now())->count();
        $promoList = PromoAktif::where('tanggal_selesai', '>=', now())
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // User
        $totalUser = User::count();

        return view('admin.dashboard', compact(
            'totalMenu',
            'menuTersedia',
            'kategoriMakanan',
            'kategoriMinuman',
            'kategoriSnack',
            'totalEvent',
            'eventAktif',
            'eventMendatang',
            'totalPromo',
            'promoAktif',
            'promoList',
            'totalUser',
        ));
    }
}
