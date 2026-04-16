<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PromoAktif;
use Carbon\Carbon;

class PromoAktifSeeder extends Seeder
{
    public function run(): void
    {
        $promoAktifs = [
            // Promo Kopi
            [
                'menu_id' => 1, // Espresso
                'promo_id' => 1, // Weekend 20%
                'tanggal_mulai' => Carbon::now()->startOfWeek(),
                'tanggal_selesai' => Carbon::now()->addWeek(),
            ],
            [
                'menu_id' => 2, // Cappuccino
                'promo_id' => 4, // Pagi 25%
                'tanggal_mulai' => Carbon::now(),
                'tanggal_selesai' => Carbon::now()->addDays(14),
            ],
            [
                'menu_id' => 5, // Caramel Macchiato
                'promo_id' => 2, // Student 15%
                'tanggal_mulai' => Carbon::now(),
                'tanggal_selesai' => Carbon::now()->addMonth(),
            ]
        ];

        foreach ($promoAktifs as $promoAktif) {
            PromoAktif::create($promoAktif);
        }
    }
}
