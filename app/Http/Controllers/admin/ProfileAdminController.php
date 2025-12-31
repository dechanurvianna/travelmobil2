<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Hero;
use Illuminate\Support\Facades\Storage;

class ProfileAdminController extends Controller
{
    public function index()
    {
        $profiles = Profile::all();
        return view('pages.backend.profile.index', compact('profiles'));
    }

    public function create()
    {
        return view('pages.backend.profile.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('profile', 'public');
        }

        Profile::create([
            'description' => $request->description,
            'photo' => $photo,
        ]);

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profile berhasil ditambahkan!');
    }

    // ======================
    // 👉 EDIT
    // ======================
    public function edit($id)
    {
        $profile = Profile::findOrFail($id);
        return view('pages.backend.profile.edit', compact('profile'));
    }

    // ======================
    // 👉 UPDATE
    // ======================
    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $profile = Profile::findOrFail($id);
        $profile->description = $request->description;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('profile', 'public');
            $profile->photo = $photo;
        }

        $profile->save();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profile berhasil diupdate!');


    }

      // ======================
    // 👉 DELETE
    // ======================
    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);

        if ($profile->photo && Storage::disk('public')->exists($profile->photo)) {
            Storage::disk('public')->delete($profile->photo);
        }

        $profile->delete();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profile berhasil dihapus!');
    }
    public function deactivate($id)
{
    $hero = Hero::findOrFail($id);
    $hero->is_active = 0;
    $hero->save();

    return redirect()->back()->with('success','Hero berhasil dinonaktifkan!');
}
}
