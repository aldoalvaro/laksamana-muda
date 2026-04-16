<?php

namespace App\Http\Controllers;

use App\Models\PromoAktif;
use App\Models\Promo;
use App\Models\Menu;
use Illuminate\Http\Request;

class PromoAktifController extends Controller
{
    /**
     * Tampilkan semua promo aktif
     */
    public function index()
    {
        $promoAktif = PromoAktif::with(['menu', 'promo'])->orderBy('id', 'DESC')->get();
        $menu = Menu::all();
        $promo = Promo::all();

        return view('admin.promoAktif.index', compact('promoAktif', 'menu', 'promo'));
    }

    /**
     * Simpan promo aktif baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'promo_id' => 'required|exists:promo,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // Cek agar 1 menu tidak bisa didaftarkan 2 promo aktif overlap
        $cekDuplikasi = PromoAktif::where('menu_id', $request->menu_id)
            ->where(function ($q) use ($request) {
                $q->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->orWhere(function ($q2) use ($request) {
                        $q2->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                           ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                    });
            })
            ->exists();

        if ($cekDuplikasi) {
            return back()->with('error', 'Menu tersebut sudah memiliki promo aktif dalam rentang waktu yang sama.');
        }

        PromoAktif::create($request->all());

        return back()->with('success', 'Promo aktif berhasil ditambahkan.');
    }

    /**
     * Update promo aktif
     */
    public function update(Request $request, $id)
    {
        $promoAktif = PromoAktif::findOrFail($id);

        $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'promo_id' => 'required|exists:promo,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // Cek duplikasi saat update (kecuali data sendiri)
        $cekDuplikasi = PromoAktif::where('menu_id', $request->menu_id)
            ->where('id', '!=', $id)
            ->where(function ($q) use ($request) {
                $q->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->orWhere(function ($q2) use ($request) {
                        $q2->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                           ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                    });
            })
            ->exists();

        if ($cekDuplikasi) {
            return back()->with('error', 'Menu tersebut sudah memiliki promo aktif dalam rentang waktu yang sama.');
        }

        $promoAktif->update($request->all());

        return back()->with('success', 'Promo aktif berhasil diperbarui.');
    }

    /**
     * Hapus promo aktif
     */
    public function destroy($id)
    {
        PromoAktif::destroy($id);

        return back()->with('success', 'Promo aktif berhasil dihapus.');
    }
}
