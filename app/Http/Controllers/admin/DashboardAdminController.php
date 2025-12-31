<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\booking;

class DashboardAdminController extends Controller
{
    public function index()
    {
         // Ambil 5 booking terbaru
        $latestBookings = Booking::latest()->take(5)->get();

       return view('pages.backend.dashboard.index',  compact('latestBookings'));
    }
}
