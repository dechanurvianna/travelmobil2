<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryFrontendController extends Controller
{
    public function index()
    {
         $galleries = Gallery::where('is_active', 1)
            ->latest()
            ->get();
        return view('pages.frontend.gallery');
    }
}
