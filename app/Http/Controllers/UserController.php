<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return view('admin.user.index', [
            'users' => User::all()
        ]);
    }

    public function store(Request $req)
    {
        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'role' => $req->role,
            'password' => Hash::make($req->password),
        ]);

        return back()->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $req, $id)
    {
        $user = User::findOrFail($id);

        $user->name = $req->name;
        $user->email = $req->email;
        $user->role = $req->role;

        if ($req->password) {
            $user->password = Hash::make($req->password);
        }

        $user->save();

        return back()->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User berhasil dihapus');
    }
}
