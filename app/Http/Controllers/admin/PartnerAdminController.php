<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Storage;

class PartnerAdminController extends Controller
{
    // INDEX
    public function index()
    {
        $partners = Partner::all();
        return view('pages.backend.partner.index', compact('partners'));
    }

    // CREATE
    public function create()
    {
        return view('pages.backend.partner.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'required|image|max:2048',
        ]);

        $photo = $request->file('photo')->store('partners', 'public');

        Partner::create([
            'name' => $request->name,
            'photo' => $photo,
        ]);

        return redirect()->route('admin.partner.index')->with('success','Partner berhasil ditambahkan!');
    }

    // EDIT
    public function edit($id)
    {
        $partner = Partner::findOrFail($id);
        return view('pages.backend.partner.edit', compact('partner'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $partner = Partner::findOrFail($id);
        $partner->name = $request->name;
        $partner->is_active = $request->is_active;

        if ($request->hasFile('photo')) {
            if ($partner->photo && Storage::disk('public')->exists($partner->photo)) {
                Storage::disk('public')->delete($partner->photo);
            }
            $partner->photo = $request->file('photo')->store('partners', 'public');
        }

        $partner->save();

        return redirect()->route('admin.partner.index')->with('success','Partner berhasil diupdate!');
    }

    // DELETE
    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);
        if ($partner->photo && Storage::disk('public')->exists($partner->photo)) {
            Storage::disk('public')->delete($partner->photo);
        }
        $partner->delete();

        return redirect()->route('admin.partner.index')->with('success','Partner berhasil dihapus!');
    }
}
