<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TeacherProfileController extends Controller
{
    // Menampilkan halaman profil guru
    public function show()
    {
        $teacher = Auth::user();

        return view('guru.profile.index', compact('teacher'));
    }

    // Memperbarui nama, email, dan foto profil
    public function update(Request $request)
    {
        $teacher = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($teacher->id),
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $teacher->name = $validated['name'];
        $teacher->email = $validated['email'];

        // Upload atau ganti foto profil
        if ($request->hasFile('profile_photo')) {

            if (
                $teacher->profile_photo &&
                str_starts_with($teacher->profile_photo, 'profile-photos/')
            ) {
                Storage::disk('public')->delete($teacher->profile_photo);
            }

            $teacher->profile_photo = $request
                ->file('profile_photo')
                ->store('profile-photos', 'public');

        } elseif ($request->boolean('remove_photo')) {

            // Hapus foto profil tanpa menghapus akun
            if (
                $teacher->profile_photo &&
                str_starts_with($teacher->profile_photo, 'profile-photos/')
            ) {
                Storage::disk('public')->delete($teacher->profile_photo);
            }

            $teacher->profile_photo = null;
        }

        $teacher->save();

        if ($request->boolean('remove_photo')) {
            return back()->with('success', 'Foto profil berhasil dihapus.');
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // Memperbarui password guru
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $teacher = Auth::user();

        $teacher->password = $validated['password'];
        $teacher->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
