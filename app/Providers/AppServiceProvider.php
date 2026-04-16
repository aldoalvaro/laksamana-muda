<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */



    public function boot(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        $site_logo = null; // ✅ WAJIB

        try {
            if (Schema::hasTable('settings')) {
                $site_logo = DB::table('settings')
                    ->where('setting_key', 'site_logo')
                    ->value('setting_value');
            }
        } catch (\Throwable $e) {
            // abaikan jika DB belum siap
        }

        View::share('site_logo', $site_logo);
    }
}
