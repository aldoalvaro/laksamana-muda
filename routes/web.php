<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\PromoAktifController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\GoogleController;

/*
|--------------------------------------------------------------------------
| Public Routes (Tanpa Login)
|--------------------------------------------------------------------------
*/

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');


/*
|--------------------------------------------------------------------------
| Menu & Promo untuk pengunjung (GUEST)
|--------------------------------------------------------------------------
*/

// ✅ HALAMAN MENU GUEST
Route::get('/menus', [MenuController::class, 'guestMenu'])->name('guest.menu');

// ✅ HALAMAN PROMO GUEST
Route::get('/promos', [PromoController::class, 'guestPromo'])->name('promos.index');

Route::get('/events', [EventController::class, 'guestEvent'])
    ->name('guest.event');



/*
|--------------------------------------------------------------------------
| Dashboard & Admin Routes (Harus Login)
|--------------------------------------------------------------------------
*/

Route::middleware([])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::resource('menu', MenuController::class);
    Route::resource('promo', PromoController::class);
    Route::resource('promoAktif', PromoAktifController::class);
    Route::resource('event', EventController::class);
    Route::resource('user', UserController::class);
    Route::resource('setting', SettingController::class);
});


/*
|--------------------------------------------------------------------------
| Logout (redirect ke beranda)
|--------------------------------------------------------------------------
*/

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');


Route::post('/admin/settings/logo', [SettingController::class, 'updateLogo'])->name('settings.logo.update');


Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
