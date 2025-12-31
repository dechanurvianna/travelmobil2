<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeFrontendController extends Controller
{
    public function index()
    {
        $heroes = \App\Models\Hero::all(); // ambil semua hero
    return view('pages.frontend.home', compact('heroes'));
    }
}
