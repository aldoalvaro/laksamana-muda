<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data['username']        = 'Yoskar Gusfan Community';
        // $data['last_login']      = date('Y-m-d H:i:s');
        // $data['list_pendidikan'] = ['SD', 'SMP', 'SMA', 'S1', 'S2', 'S3'];
        return view('login-form');

    }

    public function showLoginForm()
    {
        return view('login-form');
    }

    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3',
        ]);

        // Coba login menggunakan Auth bawaan Laravel
        if (Auth::attempt($credentials)) {

            // Regenerasi session (keamanan)
            $request->session()->regenerate();

            // Ambil user yang login
            $user = Auth::user();

            // Arahkan berdasarkan role
            if ($user->role == 'admin') {
                return redirect()->route('dashboard');
            }

            if ($user->role == 'owner') {
                return redirect()->route('dashboard');
            }

            return redirect()->route('beranda');
        }

        // Jika gagal
        return back()->withErrors([
            'login_error' => 'Email atau password salah!',
        ])->withInput();
    }



    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login-form');
    }

    public function showRegisterForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Buat user baru (role otomatis user)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // Login otomatis setelah daftar
        Auth::login($user);

        return redirect()->route('beranda')
            ->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
