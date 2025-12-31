<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Mobil;

class MobilFrontendController extends Controller
{
    public function index()
    {
        $mobils = Mobil::all();
        return view('pages.frontend.mobil.index', compact('mobils'));
    }
}
