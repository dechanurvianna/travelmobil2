<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class booking extends Model
{
    use HasFactory;

    // Jika nama tabel berbeda dari "bookings", tulis manual:
    // protected $table = 'nama_tabel';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'customer_name',
        'car_name',
        'booking_date',
        'status',
    ];

    // Jika kolom timestamp ada, bisa pakai default Laravel (created_at & updated_at)
    // Jika tidak ada, tambahkan:
    // public $timestamps = false;
    
}
