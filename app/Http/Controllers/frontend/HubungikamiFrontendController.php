<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HubungikamiFrontendController extends Controller
{
    public function index()
    {
        return view('pages.frontend.hubungikami'); // resources/views/contact.blade.php
    }
}
