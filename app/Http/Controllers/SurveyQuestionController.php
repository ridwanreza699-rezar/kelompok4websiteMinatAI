<?php

namespace App\Http\Controllers;

use App\Models\InterestSurvey;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveyQuestionController extends Controller
{
    // Menampilkan seluruh pertanyaan dalam angket
    public function index(InterestSurvey $survey)
    {
        abort_unless(
            (int) $survey->teacher_id === (int) auth()->id(),
            403
        );

        $questions = $survey->questions()
            ->orderBy('question_order')
            ->orderBy('id')
            ->get();

        return view('guru.surveys.questions', compact(
            'survey',
            'questions'
        ));
    }

    // Menambahkan pertanyaan secara manual
    public function store(Request $request, InterestSurvey $survey)
    {
        abort_unless(
            (int) $survey->teacher_id === (int) auth()->id(),
            403
        );

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $nextOrder = ((int) $survey->questions()->max('question_order')) + 1;

        SurveyQuestion::create([
            'survey_id' => $survey->id,
            'question' => trim($validated['question']),
            'category' => $validated['category'] ?? 'Umum',
            'question_order' => $nextOrder,
            'is_active' => true,
        ]);

        return back()->with(
            'success',
            'Pertanyaan berhasil ditambahkan.'
        );
    }

    // Mengedit pertanyaan
    public function update(Request $request, SurveyQuestion $question)
    {
        abort_unless(
            (int) $question->survey->teacher_id === (int) auth()->id(),
            403
        );

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $question->update([
            'question' => trim($validated['question']),
            'category' => $validated['category'] ?? 'Umum',
        ]);

        return back()->with(
            'success',
            'Pertanyaan berhasil diperbarui.'
        );
    }

    // Mengaktifkan atau menonaktifkan pertanyaan
    public function toggleStatus(SurveyQuestion $question)
    {
        abort_unless(
            (int) $question->survey->teacher_id === (int) auth()->id(),
            403
        );

        $question->update([
            'is_active' => !$question->is_active,
        ]);

        return back()->with(
            'success',
            $question->is_active
                ? 'Pertanyaan berhasil diaktifkan.'
                : 'Pertanyaan berhasil dinonaktifkan.'
        );
    }

    // Menghapus pertanyaan
    public function destroy(SurveyQuestion $question)
    {
        abort_unless(
            (int) $question->survey->teacher_id === (int) auth()->id(),
            403
        );

        $survey = $question->survey;

        DB::transaction(function () use ($question, $survey) {
            $question->delete();

            // Merapikan nomor urut pertanyaan
            $remainingQuestions = $survey->questions()
                ->orderBy('question_order')
                ->orderBy('id')
                ->get();

            foreach ($remainingQuestions as $index => $item) {
                $item->update([
                    'question_order' => $index + 1,
                ]);
            }
        });

        return back()->with(
            'success',
            'Pertanyaan berhasil dihapus.'
        );
    }
}
