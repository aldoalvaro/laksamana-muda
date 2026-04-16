<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // ================== MINUMAN ==================
            [
                'nama_menu' => 'Espresso',
                'harga' => 15000,
                'deskripsi' => 'Kopi hitam pekat dengan rasa kuat dan aroma khas',
                'kategori' => 'Minuman',
                'foto' => 'menu/espresso.jpg',
                'is_available' => true,
            ],
            [
                'nama_menu' => 'Cappuccino',
                'harga' => 22000,
                'deskripsi' => 'Kopi susu dengan foam lembut di atasnya',
                'kategori' => 'Minuman',
                'foto' => 'menu/cappuccino.jpg',
                'is_available' => true,
            ],
            [
                'nama_menu' => 'Es Teh Manis',
                'harga' => 8000,
                'deskripsi' => 'Teh hitam dingin dengan rasa manis menyegarkan',
                'kategori' => 'Minuman',
                'foto' => 'menu/es-teh.jpg',
                'is_available' => true,
            ],

            // ================== MAKANAN ==================
            [
                'nama_menu' => 'Nasi Goreng',
                'harga' => 25000,
                'deskripsi' => 'Nasi goreng spesial dengan telur dan ayam',
                'kategori' => 'Makanan',
                'foto' => 'menu/nasi-goreng.jpg',
                'is_available' => true,
            ],
            [
                'nama_menu' => 'Mie Goreng',
                'harga' => 23000,
                'deskripsi' => 'Mie goreng dengan bumbu khas dan topping telur',
                'kategori' => 'Makanan',
                'foto' => 'menu/mie-goreng.jpg',
                'is_available' => true,
            ],

            // ================== SNACK ==================
            [
                'nama_menu' => 'Kentang Goreng',
                'harga' => 18000,
                'deskripsi' => 'Kentang goreng renyah dengan saus pilihan',
                'kategori' => 'Snack',
                'foto' => 'menu/kentang-goreng.jpg',
                'is_available' => true,
            ],
            [
                'nama_menu' => 'Onion Ring',
                'harga' => 17000,
                'deskripsi' => 'Irisan bawang goreng tepung yang renyah',
                'kategori' => 'Snack',
                'foto' => 'menu/onion-ring.jpg',
                'is_available' => true,
            ],

            // ================== DESSERT ==================
            [
                'nama_menu' => 'Brownies Coklat',
                'harga' => 20000,
                'deskripsi' => 'Brownies coklat lembut dengan rasa manis legit',
                'kategori' => 'Dessert',
                'foto' => 'menu/brownies.jpg',
                'is_available' => true,
            ],
            [
                'nama_menu' => 'Cheesecake',
                'harga' => 28000,
                'deskripsi' => 'Cheesecake lembut dengan rasa keju yang creamy',
                'kategori' => 'Dessert',
                'foto' => 'menu/cheesecake.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

    }
}
