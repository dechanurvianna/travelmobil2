<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class SewaFrontendController extends Controller
{
    // TAMPILKAN HALAMAN SEWA
    public function index()
{
    return view('pages.frontend.sewa.index');
}

    // SIMPAN PEMESANAN
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|min:3',
            'wa'                => 'required|string',
            'tanggal_berangkat' => 'required|date',
            'rute'              => 'required|string',
            'penumpang'         => 'required|string',
            'durasi'            => 'required|string',
            'supir'             => 'required|string',
        ]);

        return redirect()->route('sewa.success');
    }

    // HALAMAN SUKSES
    public function success()
    {
        return view('pages.frontend.berhasil.success');
    }
}
