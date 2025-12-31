<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobils';

   protected $fillable = [
        'nama_mobil',
        'slug',
        'kapasitas',
        'foto',
        'harga_lepas',
        'harga_supir',
        'harga_trip',
        'transmisi',
        'bahan_bakar',
        'deskripsi',
    ];
}
