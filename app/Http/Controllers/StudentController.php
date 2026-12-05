<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Quiz;
use App\Models\StudentGrade;
use App\Models\InterestSurvey;
use App\Models\InterestResult;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    // ==========================================
    // FILTER MATERI BERDASARKAN KELAS SISWA
    // ==========================================

    private function studentMaterialQuery()
    {
        $student = Auth::user();

        $enrolledClasses = $student->enrolledClasses();

        $classIds = (clone $enrolledClasses)->pluck('classes.id');

        $grades = (clone $enrolledClasses)
            ->pluck('grade_level')
            ->unique()
            ->values()
            ->all();

        return Material::where('is_published', true)
            ->where(function ($query) use ($classIds, $grades) {

                // Materi untuk semua kelas
                $query->where(function ($q) {
                    $q->whereNull('class_id')
                      ->whereNull('target_grade');
                })

                // Materi untuk kelas tertentu
                ->orWhereIn('class_id', $classIds)

                // Materi untuk seluruh tingkat VII, VIII, atau IX
                ->orWhere(function ($q) use ($grades) {
                    $q->whereNull('class_id')
                      ->whereIn('target_grade', $grades);
                });
            });
    }

    // ==========================================
    // DASHBOARD SISWA
    // ==========================================

    public function dashboard()
    {
        $student = Auth::user();

        $totalMaterials = $this->studentMaterialQuery()->count();

        $totalQuizzes = Quiz::where('is_published', true)
            ->count();

        $totalGrades = StudentGrade::where('student_id', $student->id)
            ->count();

        $totalSurveys = InterestSurvey::where('is_active', true)
            ->count();

        return view('siswa.dashboard.index', compact(
            'totalMaterials',
            'totalQuizzes',
            'totalGrades',
            'totalSurveys'
        ));
    }

    // ==========================================
    // MATERI SISWA
    // ==========================================

    public function materials()
    {
        $materials = $this->studentMaterialQuery()
            ->with(['teacher', 'schoolClass', 'attachments'])
            ->latest()
            ->paginate(10);

        return view('siswa.materials.index', compact('materials'));
    }

    // Menampilkan detail materi
    public function showMaterial(Material $material)
    {
        abort_unless(
            $this->studentMaterialQuery()
                ->whereKey($material->id)
                ->exists(),
            404
        );

        $material->load([
            'attachments',
            'teacher',
            'schoolClass'
        ]);

        return view('siswa.materials.show', compact('material'));
    }

    // ==========================================
    // KUIS SISWA
    // ==========================================

    public function quizzes()
    {
        $quizzes = Quiz::where('is_published', true)
            ->latest()
            ->paginate(10);

        return view('siswa.quizzes.index', compact('quizzes'));
    }

    // ==========================================
    // NILAI SISWA
    // ==========================================

    public function grades()
    {
        $grades = StudentGrade::where('student_id', Auth::id())
            ->with('quiz')
            ->latest()
            ->paginate(10);

        return view('siswa.grades.index', compact('grades'));
    }

    // ==========================================
    // ANGKET MINAT BELAJAR
    // ==========================================

    public function surveys()
    {
        $studentId = Auth::id();

        $surveys = InterestSurvey::where('is_active', true)

            ->withCount([
                'questions as questions_count' => function ($query) {
                    $query->where('is_active', true);
                }
            ])

            ->withExists([
                'results as has_answered' => function ($query) use ($studentId) {
                    $query->where('student_id', $studentId);
                }
            ])

            ->latest()
            ->paginate(10);

        return view('siswa.surveys.index', compact('surveys'));
    }

    // ==========================================
    // HASIL ANALISIS MINAT BELAJAR
    // ==========================================

    public function interestResults()
    {
        $results = InterestResult::where('student_id', Auth::id())
            ->with('survey')
            ->latest()
            ->get();

        return view('siswa.interests.index', compact('results'));
    }
}
