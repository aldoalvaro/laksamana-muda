<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_event',
        'deskripsi',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'tipe_event',
        'nama_artis',
    ];

    protected $casts = [
        'nama_artis' => 'array', // otomatis decode/encode JSON

    'tanggal_mulai' => 'datetime',
    'tanggal_selesai' => 'datetime',
    ];



    public function fotoEvents()
    {
        return $this->hasMany(FotoEvent::class);
    }
}
