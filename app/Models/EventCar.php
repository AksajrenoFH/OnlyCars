<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCar extends Model
{
    protected $fillable = [
        'namaEvent',
        'waktuMulai',
        'waktuSelesai',
        'tanggalEvent',
        'tempatEvent',
        'gambarEvent'
    ];
}
