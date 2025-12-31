<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileFrontendController extends Controller
{
    public function index()
    {
        return view('pages.frontend.profile');
    }
}
