<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentProfileController extends Controller
{
    // Menampilkan profil siswa
    public function show()
    {
        $student = Auth::user();
        $student->load('role');

        return view('siswa.profile.index', compact('student'));
    }

    // Memperbarui informasi profil dan foto siswa
    public function update(Request $request)
    {
        $student = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student->id),
            ],
            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        // Jika siswa mengunggah foto baru
        if ($request->hasFile('profile_photo')) {
            $newPhoto = $request->file('profile_photo')
                ->store('profile-photos', 'public');

            // Hapus foto lama jika berada di folder foto profil
            if (
                $student->profile_photo &&
                str_starts_with($student->profile_photo, 'profile-photos/')
            ) {
                Storage::disk('public')->delete($student->profile_photo);
            }

            $validated['profile_photo'] = $newPhoto;
        }
        // Jika siswa memilih hapus foto
        elseif ($request->boolean('remove_photo')) {
            if (
                $student->profile_photo &&
                str_starts_with($student->profile_photo, 'profile-photos/')
            ) {
                Storage::disk('public')->delete($student->profile_photo);
            }

            $validated['profile_photo'] = null;
        }

        unset($validated['remove_photo']);

        $student->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // Memperbarui password siswa
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
