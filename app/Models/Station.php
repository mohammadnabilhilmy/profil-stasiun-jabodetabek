<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    // Tambahkan baris ini
    protected $fillable = [
        'name',
        'slug',
        'station_class',
        'description',
        'history',
        'latitude',
        'longitude',
        'thumbnail_image',
    ];

    // Pastikan ini juga ada agar data JSON (Multibahasa) tersimpan dengan benar
    protected $casts = [
        'description' => 'array',
        'history' => 'array',
    ];
}