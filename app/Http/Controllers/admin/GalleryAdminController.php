<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryAdminController extends Controller
{
     // ======================
    // INDEX
    // ======================
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('pages.backend.gallery.index', compact('galleries'));
    }

    // ======================
    // CREATE
    // ======================
    public function create()
    {
        return view('pages.backend.gallery.create');
    }

    // ======================
    // STORE
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:2048',
            'title' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        Gallery::create([
            'title' => $request->title,
            'photo' => $request->file('photo')->store('gallery', 'public'),
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto gallery berhasil ditambahkan');
    }

    // ======================
    // EDIT
    // ======================
    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('pages.backend.gallery.edit', compact('gallery'));
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'photo' => 'nullable|image|max:2048',
            'title' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('photo')) {
            if ($gallery->photo && Storage::disk('public')->exists($gallery->photo)) {
                Storage::disk('public')->delete($gallery->photo);
            }

            $gallery->photo = $request->file('photo')->store('gallery', 'public');
        }

        $gallery->title = $request->title;
        $gallery->is_active = $request->is_active;
        $gallery->save();

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Gallery berhasil diupdate');
    }

    // ======================
    // DELETE
    // ======================
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->photo && Storage::disk('public')->exists($gallery->photo)) {
            Storage::disk('public')->delete($gallery->photo);
        }

        $gallery->delete();

        return back()->with('success', 'Gallery berhasil dihapus');
    }
}
