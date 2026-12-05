<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizQuestionController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\InterestSurveyController;
use App\Http\Controllers\SurveyQuestionController;
use App\Http\Controllers\SurveyAnswerController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\DeveloperProfileController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\QuizGeneratorController;

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = auth()->user()->role?->name;

    if ($role === 'Admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'Guru') {
        return redirect()->route('guru.dashboard');
    }

    if ($role === 'Siswa') {
        return redirect()->route('siswa.dashboard');
    }

    auth()->logout();

    return redirect()->route('login');
});

// ==========================================
// LOGIN DAN REGISTRASI
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// HALAMAN ADMIN
// ==========================================

Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // MANAJEMEN PENGGUNA
        Route::get('/users', [AdminController::class, 'users'])
            ->name('users.index');

        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])
            ->name('users.edit');

        Route::put('/users/{id}', [AdminController::class, 'updateUser'])
            ->name('users.update');

        Route::patch('/users/{id}/password', [AdminController::class, 'resetUserPassword'])
            ->name('users.password');

        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])
            ->name('users.destroy');

        // MANAJEMEN KELAS
        Route::get('/classes', [AdminController::class, 'classes'])
            ->name('classes.index');

        Route::post('/classes', [AdminController::class, 'storeClass'])
            ->name('classes.store');

        Route::put('/classes/{classId}', [AdminController::class, 'updateClass'])
            ->name('classes.update');

        Route::delete('/classes/{classId}', [AdminController::class, 'destroyClass'])
            ->name('classes.destroy');

        Route::post('/classes/{classId}/teachers', [AdminController::class, 'assignTeachers'])
            ->name('classes.teachers');

        Route::delete('/classes/{classId}/teachers/{teacherId}', [AdminController::class, 'removeTeacher'])
            ->name('classes.teachers.remove');

        Route::post('/classes/{classId}/students', [AdminController::class, 'assignStudents'])
            ->name('classes.students');

        Route::delete('/classes/{classId}/students/{studentId}', [AdminController::class, 'removeStudent'])
            ->name('classes.students.remove');

        // MANAJEMEN AKUN GURU
        Route::get('/teachers', [AdminController::class, 'teachers'])
            ->name('teachers.index');

        Route::post('/teachers', [AdminController::class, 'storeTeacher'])
            ->name('teachers.store');

        // PROFIL PENGEMBANG
        Route::get('/developers', [DeveloperProfileController::class, 'index'])
            ->name('developers.index');

        Route::post('/developers', [DeveloperProfileController::class, 'store'])
            ->name('developers.store');

        Route::put('/developers/{developer}', [DeveloperProfileController::class, 'update'])
            ->name('developers.update');

        Route::delete('/developers/{developer}', [DeveloperProfileController::class, 'destroy'])
            ->name('developers.destroy');

        // PENGATURAN
        Route::get('/settings', [SystemSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SystemSettingController::class, 'update'])
            ->name('settings.update');

        // RIWAYAT AKTIVITAS
        Route::get('/activities', [ActivityLogController::class, 'index'])
            ->name('activities.index');

        Route::delete('/activities/{activity}', [ActivityLogController::class, 'destroy'])
            ->name('activities.destroy');

        Route::delete('/activities', [ActivityLogController::class, 'destroyAll'])
            ->name('activities.destroyAll');
    });

// ==========================================
// HALAMAN GURU
// ==========================================

Route::middleware(['auth', 'role:Guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [TeacherController::class, 'dashboard'])
            ->name('dashboard');

        // DAFTAR SISWA DAN PROFIL SISWA
        Route::get('/students', [TeacherController::class, 'students'])
            ->name('students.index');

        Route::get('/students/{id}/profile', [TeacherController::class, 'studentProfile'])
            ->name('students.profile');

        Route::delete('/students/{id}', [TeacherController::class, 'destroyStudent'])
            ->name('students.destroy');

        // PROFIL GURU
        Route::get('/profile', [TeacherProfileController::class, 'show'])
            ->name('profile');

        Route::put('/profile', [TeacherProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [TeacherProfileController::class, 'updatePassword'])
            ->name('profile.password');

        // MATERI
        Route::get('/materials', [TeacherController::class, 'materials'])
            ->name('materials.index');

        Route::post('/materials', [MaterialController::class, 'store'])
            ->name('materials.store');

        Route::put('/materials/{material}', [MaterialController::class, 'update'])
            ->name('materials.update');

        Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])
            ->name('materials.destroy');

        // KUIS
        Route::get('/quizzes', [QuizController::class, 'index'])
            ->name('quizzes.index');

        Route::post('/quizzes', [QuizController::class, 'store'])
            ->name('quizzes.store');

        Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])
            ->name('quizzes.update');

        Route::patch('/quizzes/{quiz}/publish', [QuizController::class, 'togglePublish'])
            ->name('quizzes.publish');

        Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])
            ->name('quizzes.destroy');

        // PENGELOLAAN SOAL KUIS
        Route::get('/quizzes/{quiz}/questions', [QuizQuestionController::class, 'index'])
            ->name('quizzes.questions.index');

        Route::post('/quizzes/{quiz}/questions', [QuizQuestionController::class, 'store'])
            ->name('quizzes.questions.store');

        Route::delete('/questions/{question}', [QuizQuestionController::class, 'destroy'])
            ->name('questions.destroy');

        // GENERATOR KUIS AI
        Route::post('/quizzes/generator', [QuizGeneratorController::class, 'generateNew'])
            ->name('quizzes.generator.new');

        Route::get('/quizzes/{quiz}/generator', [QuizGeneratorController::class, 'index'])
            ->name('quizzes.generator');

        Route::post('/quizzes/{quiz}/generator', [QuizGeneratorController::class, 'generate'])
            ->name('quizzes.generator.generate');

        Route::get('/quizzes/{quiz}/generator/preview', [QuizGeneratorController::class, 'preview'])
            ->name('quizzes.generator.preview');

        Route::post('/quizzes/{quiz}/generator/save', [QuizGeneratorController::class, 'savePreview'])
            ->name('quizzes.generator.save');

        Route::post('/quizzes/{quiz}/generator/cancel', [QuizGeneratorController::class, 'cancelPreview'])
            ->name('quizzes.generator.cancel');

        // NILAI
        Route::get('/grades', [TeacherController::class, 'grades'])
            ->name('grades.index');

        Route::put('/grades/{grade}', [TeacherController::class, 'updateGrade'])
            ->name('grades.update');

        // ANGKET MINAT BELAJAR
        Route::get('/surveys', [TeacherController::class, 'surveys'])
            ->name('surveys.index');

        Route::post('/surveys', [InterestSurveyController::class, 'store'])
            ->name('surveys.store');

        Route::post('/surveys/generate-ai', [InterestSurveyController::class, 'generateAI'])
            ->name('surveys.generator');

        Route::put('/surveys/{survey}', [InterestSurveyController::class, 'update'])
            ->name('surveys.update');

        Route::patch('/surveys/{survey}/status', [InterestSurveyController::class, 'toggleStatus'])
            ->name('surveys.status');

        Route::delete('/surveys/{survey}', [InterestSurveyController::class, 'destroy'])
            ->name('surveys.destroy');

        // PENGELOLAAN PERTANYAAN ANGKET
        Route::get('/surveys/{survey}/questions', [SurveyQuestionController::class, 'index'])
            ->name('surveys.questions.index');

        Route::post('/surveys/{survey}/questions', [SurveyQuestionController::class, 'store'])
            ->name('surveys.questions.store');

        Route::put('/survey-questions/{question}', [SurveyQuestionController::class, 'update'])
            ->name('survey-questions.update');

        Route::delete('/survey-questions/{question}', [SurveyQuestionController::class, 'destroy'])
            ->name('survey-questions.destroy');

        Route::patch('/survey-questions/{question}/status', [SurveyQuestionController::class, 'toggleStatus'])
            ->name('survey-questions.status');

        // HASIL ANALISIS MINAT
        Route::get('/interests', [TeacherController::class, 'interestResults'])
            ->name('interests.index');

        // DETAIL HASIL ANALISIS
        Route::get('/interests/{result}', [TeacherController::class, 'showInterestResult'])
            ->name('interests.show');

        // HAPUS HASIL ANALISIS
        Route::delete('/interests/{result}', [TeacherController::class, 'destroyInterestResult'])
            ->name('interests.destroy');
    });

// ==========================================
// HALAMAN SISWA
// ==========================================

Route::middleware(['auth', 'role:Siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [StudentController::class, 'dashboard'])
            ->name('dashboard');

        // MATERI
        Route::get('/materials', [StudentController::class, 'materials'])
            ->name('materials.index');

        Route::get('/materials/{material}', [StudentController::class, 'showMaterial'])
            ->name('materials.show');

        // KUIS
        Route::get('/quizzes', [StudentController::class, 'quizzes'])
            ->name('quizzes.index');

        Route::post('/quizzes/{quiz}/start', [QuizAttemptController::class, 'start'])
            ->name('quizzes.start');

        Route::get('/quizzes/{quiz}/attempts/{attempt}', [QuizAttemptController::class, 'show'])
            ->name('quiz.attempt');

        // AUTOSAVE JAWABAN KUIS
        Route::post('/quizzes/{quiz}/attempts/{attempt}/save', [QuizAttemptController::class, 'saveAnswer'])
            ->name('quiz.save');

        // KUMPULKAN JAWABAN KUIS
        Route::post('/quizzes/{quiz}/attempts/{attempt}/submit', [QuizAttemptController::class, 'submit'])
            ->name('quiz.submit');

        // NILAI
        Route::get('/grades', [StudentController::class, 'grades'])
            ->name('grades');

        // ANGKET
        Route::get('/surveys', [StudentController::class, 'surveys'])
            ->name('surveys.index');

        Route::post('/surveys/{survey}/submit', [SurveyAnswerController::class, 'submit'])
            ->name('surveys.submit');

        // HASIL MINAT
        Route::get('/interests', [StudentController::class, 'interestResults'])
            ->name('interests');

        // PROFIL SISWA
        Route::get('/profile', [StudentProfileController::class, 'show'])
            ->name('profile');

        Route::put('/profile', [StudentProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [StudentProfileController::class, 'updatePassword'])
            ->name('profile.password');
    });
