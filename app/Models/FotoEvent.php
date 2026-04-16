<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'foto_path'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
