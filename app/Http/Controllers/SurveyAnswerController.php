<?php

namespace App\Http\Controllers;

use App\Models\InterestSurvey;
use App\Models\SurveyAnswer;
use App\Models\InterestResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SurveyAnswerController extends Controller
{
    /**
     * Menyimpan jawaban angket dan menghitung hasil minat siswa.
     */
    public function submit(Request $request, InterestSurvey $survey)
    {
        // Pastikan angket sudah diterbitkan.
        abort_unless($survey->is_active, 404);

        // Ambil hanya pertanyaan yang aktif.
        $questions = $survey->questions()
            ->where('is_active', true)
            ->orderBy('question_order')
            ->orderBy('id')
            ->get();

        abort_if(
            $questions->isEmpty(),
            422,
            'Angket belum memiliki pertanyaan aktif.'
        );

        // Validasi jawaban.
        $validated = $request->validate([
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => [
                'required',
                'integer',
                'between:1,5',
            ],
        ]);

        $answers = $validated['answers'];

        // Pastikan semua pertanyaan aktif sudah dijawab.
        foreach ($questions as $question) {
            if (!array_key_exists($question->id, $answers)) {
                return back()
                    ->withErrors([
                        'answers' => 'Semua pertanyaan wajib dijawab.',
                    ])
                    ->withInput();
            }
        }

        // Pastikan tidak ada jawaban dari pertanyaan lain.
        $questionIds = $questions
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        foreach (array_keys($answers) as $answerId) {
            if (!in_array((string) $answerId, $questionIds, true)) {
                return back()
                    ->withErrors([
                        'answers' => 'Terdapat jawaban yang tidak valid.',
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use (
            $questions,
            $answers,
            $survey
        ) {
            $totalScore = 0;

            // Simpan atau perbarui jawaban setiap pertanyaan.
            foreach ($questions as $question) {

                $value = (int) $answers[$question->id];

                SurveyAnswer::updateOrCreate(
                    [
                        'question_id' => $question->id,
                        'student_id' => Auth::id(),
                    ],
                    [
                        'survey_id' => $survey->id,
                        'answer_value' => $value,
                    ]
                );

                $totalScore += $value;
            }

            // Hitung persentase.
            $maxScore = $questions->count() * 5;

            $percentage = round(
                ($totalScore / $maxScore) * 100,
                2
            );

            // Tentukan kategori minat belajar.
            if ($percentage >= 81) {
                $category = 'Sangat Baik';
            } elseif ($percentage >= 61) {
                $category = 'Baik';
            } elseif ($percentage >= 41) {
                $category = 'Cukup';
            } elseif ($percentage >= 21) {
                $category = 'Kurang';
            } else {
                $category = 'Sangat Kurang';
            }

            // Simpan atau perbarui hasil analisis siswa.
            InterestResult::updateOrCreate(
                [
                    'student_id' => Auth::id(),
                    'survey_id' => $survey->id,
                ],
                [
                    'total_score' => $totalScore,
                    'percentage' => $percentage,
                    'category' => $category,
                    'analysis' => 'Hasil dihitung berdasarkan persentase jawaban angket minat belajar Informatika.',
                ]
            );
        });

        return redirect()
            ->route('siswa.interests')
            ->with(
                'success',
                'Angket berhasil dikirim dan hasil minat belajar sudah dihitung.'
            );
    }
}
