<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role?->name === 'Admin') {
                ActivityLogger::log('Login', 'Admin berhasil login ke sistem.');
                return redirect()->route('admin.dashboard');
            }

            if ($user->role?->name === 'Guru') {
                ActivityLogger::log('Login', 'Guru berhasil login ke sistem.');
                return redirect()->route('guru.dashboard');
            }

            if ($user->role?->name === 'Siswa') {
                ActivityLogger::log('Login', 'Siswa berhasil login ke sistem.');
                return redirect()->route('siswa.dashboard');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'role' => ['required', Rule::in(['Guru', 'Siswa'])],
            'kelas' => ['required_if:role,Siswa', 'nullable', 'string', 'max:255'],
        ]);

        $selectedRole = Role::where('name', $validated['role'])->firstOrFail();

        $schoolClass = null;

        if ($validated['role'] === 'Siswa') {
            // Cocokkan IX-A dengan IX A di database
            $selectedClass = str_replace('-', ' ', $validated['kelas']);

            $schoolClass = SchoolClass::whereRaw(
                'LOWER(name) = ?',
                [strtolower($selectedClass)]
            )->first();

            if (!$schoolClass) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'kelas' => 'Kelas ' . $validated['kelas'] . ' belum tersedia di database. Silakan hubungi admin.',
                    ]);
            }
        }

        // Simpan akun dan kelas secara bersamaan
        $user = DB::transaction(function () use ($validated, $selectedRole, $schoolClass) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $selectedRole->id,
            ]);

            if ($schoolClass) {
                $user->enrolledClasses()->attach($schoolClass->id, [
                    'academic_year' => $schoolClass->academic_year,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        if ($validated['role'] === 'Guru') {
            ActivityLogger::log(
                'Registrasi',
                'Guru baru berhasil membuat akun.'
            );

            return redirect()->route('guru.dashboard')
                ->with('success', 'Akun guru berhasil dibuat. Selamat datang!');
        }

        ActivityLogger::log(
            'Registrasi',
            'Siswa baru berhasil membuat akun.'
        );

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Akun siswa berhasil dibuat dan terdaftar di kelas ' . $schoolClass->name . '!');
    }

    public function logout(Request $request)
    {
        ActivityLogger::log(
            'Logout',
            'Pengguna berhasil keluar dari sistem.'
        );

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
