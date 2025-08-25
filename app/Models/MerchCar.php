<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchCar extends Model
{
    protected $fillable = [
        'namaMerch',
        'tipeMerch',
        'stokMerch',
        'hargaMerch',
        'gambarMerch'
    ];
}
