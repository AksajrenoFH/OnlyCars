<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GalleryCar extends Model
{
    use HasFactory;

    protected $fillable = [
        'namaGaleri',
        'deskripsiGaleri',
        'tempatGaleri',
        'tanggalGaleri',
        'gambarGaleri'
    ];

    protected static function booted(){
        static::creating(function($gallery){
            if(!$gallery->tanggalGaleri){
                $gallery->tanggalGaleri = Carbon::today()->toDateString();
            }
        });
    }
}
