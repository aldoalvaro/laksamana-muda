<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // ===============================
    // TAMPILKAN LIST MENU
    // ===============================
    public function index()
    {
        if (!auth()->check()) {
            $menu = Menu::orderBy('id', 'DESC')->get();

        }

        $menu = Menu::orderBy('id', 'DESC')->get();
        return view('admin.menu.index', compact('menu'));
    }

    public function guestMenu()
    {


        $menu = Menu::orderBy('id', 'DESC')->get();
        return view('guest.menu', compact('menu'));



    }


    // ===============================
    // SIMPAN MENU BARU
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string',
            'is_available' => 'required|boolean',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoName = null;

        // Simpan foto ke public/images/menu
        if ($request->hasFile('foto')) {
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('images/menu'), $fotoName);
        }

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'is_available' => $request->is_available,
            'foto' => $fotoName
        ]);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan');
    }

    // ===============================
    // UPDATE DATA MENU
    // ===============================
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'nama_menu' => 'required|string',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string',
            'is_available' => 'required|boolean',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoName = $menu->foto;

        if ($request->hasFile('foto')) {

            // Hapus foto lama
            $oldPath = public_path('images/menu/' . $menu->foto);
            if ($menu->foto && file_exists($oldPath)) {
                unlink($oldPath);
            }

            // Upload foto baru
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('images/menu'), $fotoName);
        }

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'is_available' => $request->is_available,
            'foto' => $fotoName
        ]);

        return redirect()->back()->with('success', 'Menu berhasil diperbarui');
    }

    // ===============================
    // HAPUS MENU
    // ===============================
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // Hapus foto dari public/images/menu
        $oldPath = public_path('images/menu/' . $menu->foto);
        if ($menu->foto && file_exists($oldPath)) {
            unlink($oldPath);
        }

        $menu->delete();

        return redirect()->back()->with('success', 'Menu berhasil dihapus');
    }
}
