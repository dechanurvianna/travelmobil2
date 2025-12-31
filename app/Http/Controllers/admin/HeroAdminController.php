<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hero;
use Illuminate\Support\Facades\Storage;

class HeroAdminController extends Controller
{
    // ======================
    // INDEX
    // ======================
    public function index()
    {
        $heroes = Hero::all();
        return view('pages.backend.hero.index', compact('heroes'));
    }

    // ======================
    // CREATE
    // ======================
    public function create()
    {
        return view('pages.backend.hero.create');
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

        // simpan foto
        $photo = $request->file('photo')->store('hero', 'public');

        Hero::create([
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photo,
        ]);

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Hero berhasil ditambahkan!');
    }

    // ======================
    // EDIT
    // ======================
    public function edit($id)
    {
        $hero = Hero::findOrFail($id);
        return view('pages.backend.hero.edit', compact('hero'));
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

        $hero = Hero::findOrFail($id);
        $hero->title = $request->title;
        $hero->description = $request->description;

        if ($request->hasFile('photo')) {
            // hapus foto lama
            if ($hero->photo && Storage::disk('public')->exists($hero->photo)) {
                Storage::disk('public')->delete($hero->photo);
            }

            $hero->photo = $request->file('photo')->store('hero', 'public');
        }

        $hero->save();

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Hero berhasil diupdate!');
    }

    // ======================
    // DELETE
    // ======================
    public function destroy($id)
    {
        $hero = Hero::findOrFail($id);

        if ($hero->photo && Storage::disk('public')->exists($hero->photo)) {
            Storage::disk('public')->delete($hero->photo);
        }

        $hero->delete();

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Hero berhasil dihapus!');
    }
}
