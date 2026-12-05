<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\DeveloperProfile;
use App\Models\SystemSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();

        $totalTeachers = User::whereHas('role', function ($query) {
            $query->where('name', 'Guru');
        })->count();

        $totalStudents = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })->count();

        $totalClasses = SchoolClass::count();

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalTeachers',
            'totalStudents',
            'totalClasses'
        ));
    }

    // ======================================
    // MANAJEMEN PENGGUNA
    // ======================================

    public function users(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if (in_array($request->role, ['Admin', 'Guru', 'Siswa'])) {
            $role = $request->role;

            $query->whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        $users = $query->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.users.index', compact('users'));
    }

    /**
     * Memastikan akun Admin lain tidak diubah oleh Admin yang sedang login.
     */
    private function checkManageableUser(User $user)
    {
        if ($user->role?->name === 'Admin' && $user->id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan mengubah akun Admin lain.');
        }
    }

    /**
     * Menampilkan halaman edit pengguna.
     */
    public function editUser($id)
    {
        $user = User::with('role')->findOrFail($id);

        $this->checkManageableUser($user);

        $roles = Role::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::with('role')->findOrFail($id);

        $this->checkManageableUser($user);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ];

        // Akun sendiri tidak boleh mengganti role Admin.
        if ($user->id !== Auth::id()) {
            $rules['role_id'] = ['required', 'integer', 'exists:roles,id'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan pengguna lain.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role yang dipilih tidak tersedia.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($user->id !== Auth::id()) {
            $user->role_id = $validated['role_id'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Reset password pengguna.
     */
    public function resetUserPassword(Request $request, $id)
    {
        $user = User::with('role')->findOrFail($id);

        $this->checkManageableUser($user);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return back()->with('success', 'Password pengguna berhasil direset.');
    }

    /**
     * Menghapus akun Guru atau Siswa.
     */
    public function destroyUser($id)
    {
        $user = User::with('role')->findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $role = $user->role?->name;

        if (!in_array($role, ['Guru', 'Siswa'])) {
            abort(403, 'Akun Admin tidak boleh dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun ' . $role . ' berhasil dihapus.');
    }

    // ======================================
    // MANAJEMEN KELAS
    // ======================================

    public function classes()
    {
        $gradeLevels = ['VII', 'VIII', 'IX'];

        $selectedGrade = request('grade', 'all');

        if (!in_array($selectedGrade, array_merge(['all'], $gradeLevels))) {
            $selectedGrade = 'all';
        }

        $classQuery = SchoolClass::with([
            'students.role',
            'teachers'
        ]);

        if ($selectedGrade !== 'all') {
            $classQuery->where('grade_level', $selectedGrade);
        }

        $classes = $classQuery
            ->orderBy('grade_level')
            ->orderBy('name')
            ->paginate(10)
            ->appends(['grade' => $selectedGrade]);

        $teachers = User::whereHas('role', function ($query) {
            $query->where('name', 'Guru');
        })->orderBy('name')->get();

        $students = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })->orderBy('name')->get();

        return view('admin.classes.index', compact(
            'classes',
            'gradeLevels',
            'selectedGrade',
            'teachers',
            'students'
        ));
    }

    public function storeClass(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'grade_level' => ['required', Rule::in(['VII', 'VIII', 'IX'])],
            'academic_year' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        SchoolClass::create($validated);

        return redirect()
            ->route('admin.classes.index', [
                'grade' => $validated['grade_level']
            ])
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function updateClass(Request $request, $classId)
    {
        $schoolClass = SchoolClass::findOrFail($classId);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'grade_level' => ['required', Rule::in(['VII', 'VIII', 'IX'])],
            'academic_year' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $schoolClass->update($validated);

        return back()->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroyClass($classId)
    {
        $schoolClass = SchoolClass::findOrFail($classId);

        $schoolClass->teachers()->detach();
        $schoolClass->students()->detach();
        $schoolClass->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

    // ======================================
    // MANAJEMEN AKUN GURU
    // ======================================

    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama guru wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $teacherRole = Role::where('name', 'Guru')->firstOrFail();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $teacherRole->id,
        ]);

        return back()->with('success', 'Akun guru berhasil dibuat.');
    }

    public function teachers()
    {
        $teachers = User::with('teachingClasses')
            ->whereHas('role', function ($query) {
                $query->where('name', 'Guru');
            })
            ->orderBy('name')
            ->paginate(10);

        $classes = SchoolClass::orderBy('grade_level')
            ->orderBy('name')
            ->get();

        return view('admin.teachers.index', compact(
            'teachers',
            'classes'
        ));
    }

    // ======================================
    // PENUGASAN GURU DAN SISWA
    // ======================================

    public function assignTeachers(Request $request, $classId)
    {
        $validated = $request->validate([
            'teacher_ids' => ['nullable', 'array'],
            'teacher_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $schoolClass = SchoolClass::findOrFail($classId);
        $teacherIds = $validated['teacher_ids'] ?? [];

        $validTeacherIds = User::whereIn('id', $teacherIds)
            ->whereHas('role', function ($query) {
                $query->where('name', 'Guru');
            })
            ->pluck('id')
            ->toArray();

        if (count($validTeacherIds) !== count($teacherIds)) {
            return back()->with('error', 'Terdapat akun yang bukan guru.');
        }

        $schoolClass->teachers()->sync($validTeacherIds);

        return back()->with('success', 'Penugasan guru berhasil diperbarui.');
    }

    public function removeTeacher($classId, $teacherId)
    {
        $schoolClass = SchoolClass::findOrFail($classId);

        $teacher = User::whereHas('role', function ($query) {
            $query->where('name', 'Guru');
        })->findOrFail($teacherId);

        $schoolClass->teachers()->detach($teacher->id);

        return back()->with('success', 'Guru berhasil dihapus dari kelas.');
    }

    public function assignStudents(Request $request, $classId)
    {
        $validated = $request->validate([
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:users,id'],
            'academic_year' => ['nullable', 'string', 'max:255'],
        ]);

        $schoolClass = SchoolClass::findOrFail($classId);
        $studentIds = $validated['student_ids'] ?? [];

        $validStudentIds = User::whereIn('id', $studentIds)
            ->whereHas('role', function ($query) {
                $query->where('name', 'Siswa');
            })
            ->pluck('id')
            ->toArray();

        if (count($validStudentIds) !== count($studentIds)) {
            return back()->with('error', 'Terdapat akun yang bukan siswa.');
        }

        foreach ($validStudentIds as $studentId) {
            $schoolClass->students()->syncWithoutDetaching([
                $studentId => [
                    'academic_year' => $validated['academic_year'] ?? null,
                ],
            ]);
        }

        return back()->with('success', 'Siswa berhasil dimasukkan ke kelas.');
    }

    public function removeStudent($classId, $studentId)
    {
        $schoolClass = SchoolClass::findOrFail($classId);

        $student = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })->findOrFail($studentId);

        $schoolClass->students()->detach($student->id);

        return back()->with('success', 'Siswa berhasil dikeluarkan dari kelas.');
    }

    // ======================================
    // PENGEMBANG, PENGATURAN, AKTIVITAS
    // ======================================

    public function developers()
    {
        $developers = DeveloperProfile::orderBy('display_order')->get();

        return view('admin.developers.index', compact('developers'));
    }

    public function settings()
    {
        $settings = SystemSetting::all();

        return view('admin.settings.index', compact('settings'));
    }

    public function activities()
    {
        $activities = ActivityLog::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.activities.index', compact('activities'));
    }
}