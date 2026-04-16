<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoAktif extends Model
{
    use HasFactory;

    protected $table = 'promo_aktifs';

    protected $fillable = [
        'menu_id',
        'promo_id',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    /**
     * Relasi ke Menu
     * PromoAktif dimiliki oleh satu menu
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Relasi ke Promo
     * PromoAktif dimiliki oleh satu promo
     */
    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }
}
