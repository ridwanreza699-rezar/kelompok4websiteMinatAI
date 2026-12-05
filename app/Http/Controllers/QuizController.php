<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    // Menampilkan halaman Kelola Kuis
    public function index()
    {
        $quizzes = Quiz::where('teacher_id', Auth::id())
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        return view('guru.quizzes.index', compact('quizzes'));
    }

    // Menambahkan kuis manual beserta soal
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'class_name' => ['required', 'string', 'max:255'],
            'duration' => ['nullable', 'integer', 'min:1', 'max:300'],
            'material_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],

            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question' => ['required', 'string'],
            'questions.*.question_type' => [
                'required',
                'in:multiple_choice,essay,true_false,word_search'
            ],
            'questions.*.points' => ['required', 'integer', 'min:1', 'max:100'],
            'questions.*.answer_key' => ['nullable', 'string'],
            'questions.*.option_a' => ['nullable', 'string'],
            'questions.*.option_b' => ['nullable', 'string'],
            'questions.*.option_c' => ['nullable', 'string'],
            'questions.*.option_d' => ['nullable', 'string'],
            'questions.*.words' => ['nullable', 'string'],
        ]);

        // Validasi tambahan berdasarkan jenis soal
        foreach ($validated['questions'] as $index => $question) {
            if ($question['question_type'] === 'multiple_choice') {
                $request->validate([
                    "questions.$index.option_a" => ['required', 'string'],
                    "questions.$index.option_b" => ['required', 'string'],
                    "questions.$index.option_c" => ['required', 'string'],
                    "questions.$index.option_d" => ['required', 'string'],
                    "questions.$index.answer_key" => ['required', 'in:A,B,C,D'],
                ]);
            }

            if ($question['question_type'] === 'true_false') {
                $request->validate([
                    "questions.$index.answer_key" => ['required', 'in:Benar,Salah'],
                ]);
            }

            if ($question['question_type'] === 'word_search') {
                $request->validate([
                    "questions.$index.words" => ['required', 'string'],
                ]);
            }
        }

        $pdfPath = null;

        if ($request->hasFile('material_pdf')) {
            $pdfPath = $request->file('material_pdf')
                ->store('quiz-materials', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $pdfPath) {
                $quiz = Quiz::create([
                    'teacher_id' => Auth::id(),
                    'class_id' => null,
                    'class_name' => $validated['class_name'],
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'duration' => $validated['duration'] ?? 30,
                    'material_pdf' => $pdfPath,
                    'total_questions' => count($validated['questions']),
                    'is_published' => false,
                ]);

                foreach ($validated['questions'] as $index => $item) {
                    $gameData = [];

                    if ($item['question_type'] === 'multiple_choice') {
                        $gameData['options'] = [
                            'A' => $item['option_a'],
                            'B' => $item['option_b'],
                            'C' => $item['option_c'],
                            'D' => $item['option_d'],
                        ];
                    }

                    if ($item['question_type'] === 'word_search') {
                        $words = array_filter(
                            array_map('trim', explode(',', $item['words']))
                        );

                        $gameData['words'] = array_values($words);
                    }

                    QuizQuestion::create([
                        'quiz_id' => $quiz->id,
                        'question' => $item['question'],
                        'question_type' => $item['question_type'],
                        'points' => $item['points'],
                        'question_order' => $index + 1,
                        'answer_key' => $item['answer_key'] ?? null,
                        'game_data' => $gameData,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            if ($pdfPath && Storage::disk('public')->exists($pdfPath)) {
                Storage::disk('public')->delete($pdfPath);
            }

            throw $e;
        }

        return redirect()
            ->route('guru.quizzes.index')
            ->with('success', 'Kuis manual beserta soal berhasil dibuat.');
    }

    // Memperbarui kuis
    public function update(Request $request, Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) Auth::id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'class_name' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'material_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $oldPdf = $quiz->material_pdf;

        $data = [
            'class_id' => null,
            'class_name' => $validated['class_name'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration' => $validated['duration'] ?? null,
        ];

        if ($request->hasFile('material_pdf')) {
            $data['material_pdf'] = $request->file('material_pdf')
                ->store('quiz-materials', 'public');
        }

        $quiz->update($data);

        if (
            isset($data['material_pdf']) &&
            $oldPdf &&
            Storage::disk('public')->exists($oldPdf)
        ) {
            Storage::disk('public')->delete($oldPdf);
        }

        return back()->with('success', 'Kuis berhasil diperbarui.');
    }

    // Mempublikasikan atau menyembunyikan kuis
    public function togglePublish(Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) Auth::id(), 403);

        $quiz->update([
            'is_published' => !$quiz->is_published,
        ]);

        return back()->with('success', 'Status publikasi kuis berhasil diubah.');
    }

    // Menghapus kuis
    public function destroy(Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) Auth::id(), 403);

        $pdfPath = $quiz->material_pdf;

        $quiz->delete();

        if ($pdfPath && Storage::disk('public')->exists($pdfPath)) {
            Storage::disk('public')->delete($pdfPath);
        }

        return back()->with('success', 'Kuis berhasil dihapus.');
    }
}
