<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\StudentGrade;
use App\Models\InterestSurvey;
use App\Models\InterestResult;
use App\Models\SurveyAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    // ==========================================
    // DASHBOARD GURU
    // ==========================================

    public function dashboard()
    {
        $teacher = Auth::user();
        $teacherId = $teacher->id;

        $totalMaterials = Material::where('teacher_id', $teacherId)->count();
        $totalQuizzes = Quiz::where('teacher_id', $teacherId)->count();
        $totalSurveys = InterestSurvey::where('teacher_id', $teacherId)->count();
        $totalGrades = StudentGrade::where('teacher_id', $teacherId)->count();

        $totalStudents = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })->count();

        $totalClasses = $teacher->teachingClasses()->count();

        // ANALISIS MINAT SISWA DI DASHBOARD
        $interestQuery = InterestResult::query()
            ->whereHas('survey', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            });

        $totalInterestResults = (clone $interestQuery)->count();

        $averageInterest = (clone $interestQuery)
            ->avg('percentage') ?? 0;

        $latestInterestResults = (clone $interestQuery)
            ->with(['student.enrolledClasses', 'survey'])
            ->latest()
            ->take(5)
            ->get();

        return view('guru.dashboard.index', compact(
            'totalMaterials',
            'totalQuizzes',
            'totalSurveys',
            'totalGrades',
            'totalStudents',
            'totalClasses',
            'totalInterestResults',
            'averageInterest',
            'latestInterestResults'
        ));
    }

    // ==========================================
    // MATERI GURU
    // ==========================================

    public function materials()
    {
        $teacher = Auth::user();

        $materials = Material::where('teacher_id', $teacher->id)
            ->with(['attachments', 'schoolClass'])
            ->latest()
            ->paginate(10);

        $classes = $teacher->teachingClasses()
            ->orderBy('name')
            ->get();

        return view('guru.materials.index', compact('materials', 'classes'));
    }

    // ==========================================
    // KUIS GURU
    // ==========================================

    public function quizzes()
    {
        $teacher = Auth::user();

        $quizzes = Quiz::where('teacher_id', $teacher->id)
            ->with(['schoolClass'])
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        $classes = $teacher->teachingClasses()
            ->orderBy('name')
            ->get();

        return view('guru.quizzes.index', compact('quizzes', 'classes'));
    }

    // ==========================================
    // NILAI SISWA
    // ==========================================

    public function grades()
    {
        $grades = StudentGrade::where('teacher_id', Auth::id())
            ->with(['student', 'quiz'])
            ->latest()
            ->paginate(10);

        return view('guru.grades.index', compact('grades'));
    }

    // MENGEDIT NILAI SISWA
    public function updateGrade(Request $request, StudentGrade $grade)
    {
        abort_unless(
            (int) $grade->teacher_id === (int) Auth::id(),
            403,
            'Anda tidak memiliki akses untuk mengubah nilai ini.'
        );

        $validated = $request->validate([
            'score' => [
                'required',
                'numeric',
                'min:0',
                'max:' . $grade->max_score,
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'score.required' => 'Nilai harus diisi.',
            'score.numeric' => 'Nilai harus berupa angka.',
            'score.min' => 'Nilai tidak boleh kurang dari 0.',
            'score.max' => 'Nilai tidak boleh melebihi nilai maksimal.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $grade->update([
            'score' => $validated['score'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('guru.grades.index')
            ->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    // ==========================================
    // ANGKET MINAT BELAJAR
    // ==========================================

    public function surveys()
    {
        $surveys = InterestSurvey::where('teacher_id', Auth::id())
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        return view('guru.surveys.index', compact('surveys'));
    }

    // ==========================================
    // HASIL ANALISIS MINAT SISWA
    // ==========================================

    public function interestResults()
    {
        $teacher = Auth::user();

        $gradeLevels = ['VII', 'VIII', 'IX'];
        $selectedGrade = request('grade', 'all');

        // Validasi filter kelas
        if (!in_array($selectedGrade, array_merge(['all'], $gradeLevels))) {
            $selectedGrade = 'all';
        }

        // Daftar kelas yang diampu guru
        $assignedClasses = $teacher->teachingClasses()
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        // Ambil hasil angket dari survei milik guru
        $baseQuery = InterestResult::query()
            ->with(['student.enrolledClasses', 'survey'])
            ->whereHas('survey', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            });

        // Filter berdasarkan jenjang kelas siswa
        if ($selectedGrade !== 'all') {
            $baseQuery->whereHas('student.enrolledClasses', function ($query) use ($selectedGrade) {
                $query->where('grade_level', $selectedGrade);
            });
        }

        // Daftar hasil analisis
        $results = (clone $baseQuery)
            ->latest()
            ->paginate(10)
            ->appends(['grade' => $selectedGrade]);

        // Ringkasan statistik
        $summary = (clone $baseQuery)
            ->selectRaw('
                COUNT(*) as total_results,
                AVG(percentage) as average_percentage,
                MAX(percentage) as highest_percentage,
                MIN(percentage) as lowest_percentage
            ')
            ->first();

        // Jumlah setiap kategori minat
        $categoryCounts = (clone $baseQuery)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('guru.interests.index', compact(
            'results',
            'summary',
            'categoryCounts',
            'gradeLevels',
            'selectedGrade',
            'assignedClasses'
        ));
    }

    // ==========================================
    // DETAIL HASIL ANALISIS MINAT
    // ==========================================

    public function showInterestResult(InterestResult $result)
    {
        // Pastikan hasil angket milik guru yang login
        abort_unless(
            $result->survey()
                ->where('teacher_id', Auth::id())
                ->exists(),
            403,
            'Anda tidak memiliki akses ke hasil analisis ini.'
        );

        // Ambil data siswa dan angket
        $result->load(['student.enrolledClasses', 'survey']);

        // Ambil jawaban siswa berdasarkan angket
        $answers = SurveyAnswer::with('question')
            ->where('survey_id', $result->survey_id)
            ->where('student_id', $result->student_id)
            ->get()
            ->sortBy(function ($answer) {
                return $answer->question?->question_order ?? PHP_INT_MAX;
            })
            ->values();

        $totalScore = (int) $result->total_score;
        $questionCount = $answers->count();
        $maxScore = $questionCount * 5;

        return view('guru.interests.show', compact(
            'result',
            'answers',
            'totalScore',
            'questionCount',
            'maxScore'
        ));
    }

    // ==========================================
    // HAPUS HASIL ANALISIS MINAT
    // ==========================================

    public function destroyInterestResult(InterestResult $result)
    {
        // Pastikan hasil angket milik guru yang login
        abort_unless(
            $result->survey()
                ->where('teacher_id', Auth::id())
                ->exists(),
            403,
            'Anda tidak memiliki akses untuk menghapus hasil ini.'
        );

        DB::transaction(function () use ($result) {

            // Hapus jawaban siswa pada angket tersebut
            SurveyAnswer::where('survey_id', $result->survey_id)
                ->where('student_id', $result->student_id)
                ->delete();

            // Hapus hasil analisis saja
            $result->delete();
        });

        return redirect()
            ->route('guru.interests.index')
            ->with('success', 'Hasil analisis dan jawaban terkait berhasil dihapus.');
    }

    // ==========================================
    // DAFTAR AKUN SISWA
    // ==========================================

    public function students()
    {
        $students = User::with(['role', 'enrolledClasses'])
            ->whereHas('role', function ($query) {
                $query->where('name', 'Siswa');
            })
            ->latest()
            ->paginate(10);

        $totalStudents = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })->count();

        return view('guru.students.index', compact(
            'students',
            'totalStudents'
        ));
    }

    // ==========================================
    // PROFIL SISWA
    // ==========================================

    public function studentProfile($id)
    {
        $student = User::with(['role', 'enrolledClasses'])
            ->whereHas('role', function ($query) {
                $query->where('name', 'Siswa');
            })
            ->findOrFail($id);

        return view('guru.students.profile', compact('student'));
    }

    // ==========================================
    // HAPUS AKUN SISWA
    // ==========================================

    public function destroyStudent($id)
    {
        $student = User::with('role')->findOrFail($id);

        if ($student->role?->name !== 'Siswa') {
            abort(403, 'Guru hanya dapat menghapus akun Siswa.');
        }

        $student->delete();

        return redirect()
            ->route('guru.students.index')
            ->with('success', 'Akun Siswa berhasil dihapus.');
    }
}
