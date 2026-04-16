<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;
    protected $table = 'promo';
    protected $fillable = [
        'nama_promo',
        'kode_promo',
        'jenis_promo',
        'jumlah_promo',
        'deskripsi',
    ];

    public function promoAktif()
    {
        return $this->hasMany(PromoAktif::class);
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'promo_aktifs');
    }

}
