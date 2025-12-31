<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactFrontendController extends Controller
{
    public function index()
    {
        return view('pages.frontend.contact.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'number'  => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // nanti bisa diganti kirim email / simpan database
        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
