<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promo;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'nama_promo' => 'Diskon Weekend 20%',
                'kode_promo' => 'WEEKEND20',
                'jenis_promo' => 'percentage',
                'jumlah_promo' => 20,
                'deskripsi' => 'Dapatkan diskon 20% untuk semua menu di hari Sabtu dan Minggu',
            ],
            [
                'nama_promo' => 'Diskon Student 15%',
                'kode_promo' => 'STUDENT15',
                'jenis_promo' => 'percentage',
                'jumlah_promo' => 15,
                'deskripsi' => 'Khusus pelajar dan mahasiswa, tunjukkan kartu pelajar untuk diskon 15%',
            ],
            [
                'nama_promo' => 'Potongan 5K Setiap Pembelian',
                'kode_promo' => 'POTONG5K',
                'jenis_promo' => 'fixed',
                'jumlah_promo' => 5000,
                'deskripsi' => 'Potongan langsung Rp 5.000 untuk pembelian minimal Rp 50.000',
            ],
            [
                'nama_promo' => 'Diskon Pagi 25%',
                'kode_promo' => 'PAGI25',
                'jenis_promo' => 'percentage',
                'jumlah_promo' => 25,
                'deskripsi' => 'Diskon 25% untuk pembelian sebelum jam 11.00 WIB',
            ],
            [
                'nama_promo' => 'Promo Combo Hemat',
                'kode_promo' => 'COMBO10K',
                'jenis_promo' => 'fixed',
                'jumlah_promo' => 10000,
                'deskripsi' => 'Hemat Rp 10.000 untuk paket combo makanan dan minuman',
            ],
            [
                'nama_promo' => 'Birthday Special 30%',
                'kode_promo' => 'BDAY30',
                'jenis_promo' => 'percentage',
                'jumlah_promo' => 30,
                'deskripsi' => 'Rayakan ulang tahun Anda dengan diskon spesial 30%',
            ],
        ];

        foreach ($promos as $promo) {
            Promo::create($promo);
        }
    }
}
