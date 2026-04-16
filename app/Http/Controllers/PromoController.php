<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promo;

class PromoController extends Controller
{
    /**
     * =========================
     * ADMIN - LIST PROMO
     * =========================
     */
    public function index()
    {
        $promo = Promo::orderBy('id', 'DESC')->get();
        return view('admin.promo.index', compact('promo'));
    }

    /**
     * =========================
     * GUEST - HALAMAN PROMO
     * =========================
     */
    public function guestPromo()
    {
        $promo = Promo::with(['promoAktif.menu'])
                      ->orderBy('id', 'DESC')
                      ->get();

        return view('guest.promo', compact('promo'));
    }

    /**
     * =========================
     * SIMPAN PROMO
     * =========================
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_promo'   => 'required|string',
            'kode_promo'   => 'required|string|unique:promo,kode_promo',
            'jenis_promo'  => 'required|in:Diskon,Cashback',
            'jumlah_promo' => 'required|numeric',
            'deskripsi'    => 'nullable|string',
        ]);

        Promo::create([
            'nama_promo'   => $request->nama_promo,
            'kode_promo'   => strtoupper($request->kode_promo),
            'jenis_promo'  => $request->jenis_promo,
            'jumlah_promo' => $request->jumlah_promo,
            'deskripsi'    => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Promo berhasil ditambahkan');
    }

    /**
     * =========================
     * UPDATE PROMO
     * =========================
     */
    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);

        $request->validate([
            'nama_promo'   => 'required|string',
            'kode_promo'   => 'required|string|unique:promo,kode_promo,' . $promo->id,
            'jenis_promo'  => 'required|in:Diskon,Cashback',
            'jumlah_promo' => 'required|numeric',
            'deskripsi'    => 'nullable|string',
        ]);

        $promo->update([
            'nama_promo'   => $request->nama_promo,
            'kode_promo'   => strtoupper($request->kode_promo),
            'jenis_promo'  => $request->jenis_promo,
            'jumlah_promo' => $request->jumlah_promo,
            'deskripsi'    => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Promo berhasil diperbarui');
    }

    /**
     * =========================
     * HAPUS PROMO
     * =========================
     */
    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return redirect()->back()->with('success', 'Promo berhasil dihapus');
    }
}
