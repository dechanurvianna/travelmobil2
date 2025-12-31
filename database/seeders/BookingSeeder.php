<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        Booking::insert([
            [
                'customer_name' => 'Andi Wijaya',
                'car_name' => 'Toyota Avanza',
                'booking_date' => Carbon::now()->subDays(2),
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Siti Rahma',
                'car_name' => 'Honda Brio',
                'booking_date' => Carbon::now()->subDays(1),
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Budi Santoso',
                'car_name' => 'Daihatsu Xenia',
                'booking_date' => Carbon::now(),
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Rina Lestari',
                'car_name' => 'Suzuki Ertiga',
                'booking_date' => Carbon::now()->addDays(1),
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Tono Prasetyo',
                'car_name' => 'Mitsubishi Xpander',
                'booking_date' => Carbon::now()->addDays(2),
                'status' => 'cancelled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
