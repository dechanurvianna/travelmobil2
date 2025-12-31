<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananFrontendController extends Controller
{
public function create()
{
    return view('pages.frontend.pemesanan.create');
}

    // Simpan data pemesanan
   public function store(Request $request)
{
    $validated = $request->validate([
        'nama'              => 'required|string|min:3',
        'wa'                => 'required|string|min:10|max:15',
        'tanggal_berangkat' => 'required|date',
        'tujuan'            => 'required|string',
        'rute'              => 'required|string',
        'jumlah_penumpang'  => 'required|integer|min:1',
        'mobil'             => 'required|string',
    ]);

    Pemesanan::create([
        'nama'              => $validated['nama'],
        'wa'                =>  $validated['wa'],
        'tanggal_berangkat' => $validated['tanggal_berangkat'],
        'tujuan'            => $validated['tujuan'],
        'rute'              => $validated['rute'],
        'jumlah_penumpang'  => $validated['jumlah_penumpang'],
        'mobil'             => $validated['mobil'],
    ]);

    return redirect()->route('pemesanan.success');
    }

    public function success()
    {
    return view('pages.frontend.pemesanan.success');
    }

}
