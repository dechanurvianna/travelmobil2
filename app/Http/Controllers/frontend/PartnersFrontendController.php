<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartnersFrontendController extends Controller
{
    public function index()
    {
        $partners = [
            [
                'name' => 'Auto Prima',
                'logo' => 'partners/auto-prima.png',
            ],
            [
                'name' => 'Raja Sewa',
                'logo' => 'partners/raja-sewa.png',
            ],
            [
                'name' => 'Nusantara',
                'logo' => 'partners/nusantara.png',
            ],
            [
                'name' => 'Express',
                'logo' => 'partners/express.png',
            ],
        ];

        return view('pages.frontend.partners.index', compact('partners'));
    }
}
