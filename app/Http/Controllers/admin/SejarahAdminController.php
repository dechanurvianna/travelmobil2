<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sejarah;
use Illuminate\Support\Facades\Storage;

class SejarahAdminController extends Controller
{
    // ======================
    // INDEX
    // ======================
    public function index()
    {
        $sejarahs = Sejarah::all();
        return view('pages.backend.sejarah.index', compact('sejarahs'));
    }

    // ======================
    // CREATE
    // ======================
    public function create()
    {
        return view('pages.backend.sejarah.create');
    }

    // ======================
    // STORE
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'required|image|max:2048',
        ]);

        $photo = $request->file('photo')->store('sejarah', 'public');

        Sejarah::create([
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photo,
        ]);

        return redirect()->route('admin.sejarah.index')->with('success','Sejarah berhasil ditambahkan!');
    }

    // ======================
    // EDIT
    // ======================
    public function edit($id)
    {
        $sejarah = Sejarah::findOrFail($id);
        return view('pages.backend.sejarah.edit', compact('sejarah'));
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $sejarah = Sejarah::findOrFail($id);
        $sejarah->title = $request->title;
        $sejarah->description = $request->description;
        $sejarah->is_active = $request->is_active;

        if ($request->hasFile('photo')) {
            if ($sejarah->photo && Storage::disk('public')->exists($sejarah->photo)) {
                Storage::disk('public')->delete($sejarah->photo);
            }
            $sejarah->photo = $request->file('photo')->store('sejarah', 'public');
        }

        $sejarah->save();

        return redirect()->route('admin.sejarah.index')->with('success','Sejarah berhasil diupdate!');
    }

    // ======================
    // DELETE
    // ======================
    public function destroy($id)
    {
        $sejarah = Sejarah::findOrFail($id);

        if ($sejarah->photo && Storage::disk('public')->exists($sejarah->photo)) {
            Storage::disk('public')->delete($sejarah->photo);
        }

        $sejarah->delete();

        return redirect()->route('admin.sejarah.index')->with('success','Sejarah berhasil dihapus!');
    }
}
