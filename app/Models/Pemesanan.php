<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
   use HasFactory;

    protected $table = 'pemesanan';

    protected $fillable = [
        'nama',
        'wa',
        'tanggal_berangkat',
        'tujuan',
        'rute',
        'jumlah_penumpang',
        'mobil',
    ];
}
