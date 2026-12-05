<?php

namespace App\Http\Controllers;

use App\Models\DeveloperProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeveloperProfileController extends Controller
{
    public function index()
    {
        $developers = DeveloperProfile::orderBy('display_order')->get();

        return view('admin.developers.index', compact('developers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['nullable', 'string', 'max:50'],
            'study_program' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('developers', 'public');
        }

        $validated['display_order'] = (DeveloperProfile::max('display_order') ?? 0) + 1;
        $validated['is_active'] = true;

        DeveloperProfile::create($validated);

        return back()->with('success', 'Profil pengembang berhasil ditambahkan.');
    }

    public function update(Request $request, DeveloperProfile $developer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['nullable', 'string', 'max:50'],
            'study_program' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('photo')) {
            if ($developer->photo) {
                Storage::disk('public')->delete($developer->photo);
            }

            $validated['photo'] = $request->file('photo')->store('developers', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $developer->update($validated);

        return back()->with('success', 'Profil pengembang berhasil diperbarui.');
    }

    public function destroy(DeveloperProfile $developer)
    {
        if ($developer->photo) {
            Storage::disk('public')->delete($developer->photo);
        }

        $developer->delete();

        return back()->with('success', 'Profil pengembang berhasil dihapus.');
    }
}
