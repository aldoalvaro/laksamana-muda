<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = [
        'nama_menu',
        'harga',
        'deskripsi',
        'kategori',
        'is_available',
        'foto'
    ];

     public function promoAktif()
    {
        return $this->hasMany(PromoAktif::class);
    }

    /**
     * Relasi langsung ke Promo (melalui PromoAktif)
     */
    public function promos()
    {
        return $this->belongsToMany(Promo::class, 'promo_aktifs');
    }

}

