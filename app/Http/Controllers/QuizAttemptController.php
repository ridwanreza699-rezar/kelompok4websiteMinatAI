<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizAttemptController extends Controller
{
    private function authorizeStudentQuiz(Quiz $quiz): void
    {
        $student = Auth::user();

        $classIds = $student->enrolledClasses()
            ->pluck('classes.id');

        abort_unless(
            $quiz->is_published &&
            (
                $quiz->class_id === null ||
                $classIds->contains($quiz->class_id)
            ),
            404
        );
    }

    // ==========================================
    // MULAI KUIS
    // ==========================================

    public function start(Quiz $quiz)
    {
        $this->authorizeStudentQuiz($quiz);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => Auth::id(),
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('siswa.quiz.attempt', [
            'quiz' => $quiz->id,
            'attempt' => $attempt->id,
        ]);
    }

    // ==========================================
    // TAMPILKAN HALAMAN KUIS
    // ==========================================

    public function show(Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorizeStudentQuiz($quiz);

        abort_unless($attempt->student_id === Auth::id(), 403);
        abort_unless($attempt->quiz_id === $quiz->id, 404);
        abort_unless($attempt->status === 'in_progress', 403);

        if ($this->timeExpired($quiz, $attempt)) {
            return $this->submitExpiredAttempt($quiz, $attempt);
        }

        $questions = $quiz->questions()
            ->with('options')
            ->orderBy('question_order')
            ->get();

        // Ambil jawaban yang sudah tersimpan
        $savedAnswers = $attempt->answers()
            ->get()
            ->keyBy('question_id');

        return view('siswa.quizzes.attempt', compact(
            'quiz',
            'attempt',
            'questions',
            'savedAnswers'
        ));
    }

    // ==========================================
    // AUTOSAVE JAWABAN KUIS
    // ==========================================

    public function saveAnswer(
        Request $request,
        Quiz $quiz,
        QuizAttempt $attempt
    ) {
        $this->authorizeStudentQuiz($quiz);

        abort_unless($attempt->student_id === Auth::id(), 403);
        abort_unless($attempt->quiz_id === $quiz->id, 404);
        abort_unless($attempt->status === 'in_progress', 403);

        if ($this->timeExpired($quiz, $attempt)) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu pengerjaan kuis telah habis.',
            ], 423);
        }

        $validated = $request->validate([
            'question_id' => [
                'required',
                'integer',
                'exists:quiz_questions,id',
            ],
            'option_id' => [
                'nullable',
                'integer',
            ],
            'text' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ]);

        // Pastikan soal berasal dari kuis yang sedang dikerjakan
        $question = $quiz->questions()
            ->with('options')
            ->where('id', $validated['question_id'])
            ->firstOrFail();

        $selectedOptionId = null;
        $answerText = null;

        if ($question->question_type === 'multiple_choice') {

            $selectedOptionId = $validated['option_id'] ?? null;

            if ($selectedOptionId !== null) {

                $optionExists = $question->options->contains(
                    fn ($option) =>
                        (string) $option->id === (string) $selectedOptionId
                );

                if (!$optionExists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pilihan jawaban tidak valid.',
                    ], 422);
                }
            }

        } else {

            $answerText = $validated['text'] ?? null;
        }

        QuizAnswer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ],
            [
                'selected_option_id' => $selectedOptionId,
                'answer_text' => $answerText,
                'is_correct' => false,
                'grading_status' => 'pending',
                'earned_points' => 0,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Jawaban berhasil disimpan.',
        ]);
    }

    // ==========================================
    // KUMPULKAN JAWABAN KUIS
    // ==========================================

    public function submit(
        Request $request,
        Quiz $quiz,
        QuizAttempt $attempt
    ) {
        $this->authorizeStudentQuiz($quiz);

        abort_unless($attempt->student_id === Auth::id(), 403);
        abort_unless($attempt->quiz_id === $quiz->id, 404);
        abort_unless($attempt->status === 'in_progress', 403);

        if ($this->timeExpired($quiz, $attempt)) {
            return $this->submitExpiredAttempt($quiz, $attempt);
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*.option_id' => ['nullable', 'integer'],
            'answers.*.text' => ['nullable', 'string', 'max:10000'],
        ]);

        $result = $this->gradeAttempt(
            $quiz,
            $attempt,
            $validated['answers'] ?? []
        );

        return redirect()
            ->route('siswa.grades')
            ->with(
                'success',
                'Kuis selesai. Nilai sementara kamu: ' . $result['score']
            );
    }

    // ==========================================
    // PROSES PENILAIAN JAWABAN
    // ==========================================

    private function gradeAttempt(
        Quiz $quiz,
        QuizAttempt $attempt,
        array $answers
    ): array {

        $correctAnswers = 0;
        $wrongAnswers = 0;
        $totalScore = 0;
        $pendingEssays = 0;

        DB::transaction(function () use (
            $quiz,
            $attempt,
            $answers,
            &$correctAnswers,
            &$wrongAnswers,
            &$totalScore,
            &$pendingEssays
        ) {

            // Kunci attempt agar tidak diproses dua kali secara bersamaan
            $lockedAttempt = QuizAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAttempt->status !== 'in_progress') {
                abort(409, 'Kuis sudah dikumpulkan sebelumnya.');
            }

            $questions = $quiz->questions()
                ->with('options')
                ->orderBy('question_order')
                ->get();

            foreach ($questions as $question) {

                $answer = $answers[$question->id] ?? [];

                // Jika data tidak dikirim dari formulir,
                // gunakan jawaban yang tersimpan melalui autosave.
                if (!array_key_exists($question->id, $answers)) {

                    $savedAnswer = QuizAnswer::where(
                        'attempt_id',
                        $attempt->id
                    )
                        ->where('question_id', $question->id)
                        ->first();

                    if ($savedAnswer) {
                        $answer = [
                            'option_id' => $savedAnswer->selected_option_id,
                            'text' => $savedAnswer->answer_text,
                        ];
                    }
                }

                $selectedOptionId = null;
                $answerText = null;
                $isCorrect = false;
                $earnedPoints = 0;
                $gradingStatus = 'graded';

                // PILIHAN GANDA
                if ($question->question_type === 'multiple_choice') {

                    $selectedOptionId = $answer['option_id'] ?? null;

                    $option = $question->options->first(
                        fn ($item) =>
                            (string) $item->id === (string) $selectedOptionId
                    );

                    $isCorrect = $option
                        ? (bool) $option->is_correct
                        : false;
                }

                // BENAR SALAH
                elseif ($question->question_type === 'true_false') {

                    $answerText = trim(
                        (string) ($answer['text'] ?? '')
                    );

                    $correctAnswer = strtolower(
                        trim((string) $question->answer_key)
                    );

                    $studentAnswer = strtolower($answerText);

                    $isCorrect = in_array(
                        $correctAnswer,
                        ['benar', 'true'],
                        true
                    )
                        ? in_array(
                            $studentAnswer,
                            ['benar', 'true'],
                            true
                        )
                        : in_array(
                            $studentAnswer,
                            ['salah', 'false'],
                            true
                        );
                }

                // ESAI
                elseif ($question->question_type === 'essay') {

                    $answerText = trim(
                        (string) ($answer['text'] ?? '')
                    );

                    $gradingStatus = 'pending';

                    $pendingEssays++;
                }

                // CARI KATA
                elseif ($question->question_type === 'word_search') {

                    $answerText = $answer['text'] ?? '{}';

                    $submittedWords = json_decode(
                        $answerText,
                        true
                    );

                    if (!is_array($submittedWords)) {
                        $submittedWords = [];
                    }

                    $gameData = $question->game_data ?? [];

                    $requiredWords = $gameData['words'] ?? [];

                    $requiredWords = array_map(
                        fn ($word) => strtoupper(trim($word)),
                        $requiredWords
                    );

                    $foundWords = array_map(
                        fn ($word) => strtoupper(trim((string) $word)),
                        array_keys(array_filter($submittedWords))
                    );

                    $foundWords = array_unique($foundWords);

                    $foundCount = count(
                        array_intersect($requiredWords, $foundWords)
                    );

                    $earnedPoints = count($requiredWords) > 0
                        ? round(
                            ($foundCount / count($requiredWords))
                            * $question->points
                        )
                        : 0;

                    $isCorrect = $foundCount === count($requiredWords)
                        && count($requiredWords) > 0;

                    $gradingStatus = 'graded';
                }

                // HITUNG POIN PILIHAN GANDA DAN BENAR SALAH
                if (
                    $question->question_type !== 'word_search' &&
                    $question->question_type !== 'essay'
                ) {
                    $earnedPoints = $isCorrect
                        ? $question->points
                        : 0;
                }

                // HITUNG JUMLAH BENAR DAN SALAH
                if ($gradingStatus === 'graded') {

                    if ($isCorrect) {
                        $correctAnswers++;
                    } else {
                        $wrongAnswers++;
                    }
                }

                $totalScore += $earnedPoints;

                // PERBARUI JAWABAN AUTOSAVE ATAU BUAT JIKA BELUM ADA
                QuizAnswer::updateOrCreate(
                    [
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'selected_option_id' => $selectedOptionId,
                        'answer_text' => $answerText,
                        'is_correct' => $isCorrect,
                        'grading_status' => $gradingStatus,
                        'earned_points' => $earnedPoints,
                    ]
                );
            }

            // HITUNG NILAI AKHIR
            $maxScore = $questions->sum('points');

            $finalScore = $maxScore > 0
                ? round(($totalScore / $maxScore) * 100, 2)
                : 0;

            // SELESAIKAN ATTEMPT
            $lockedAttempt->update([
                'finished_at' => now(),
                'score' => $finalScore,
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $wrongAnswers,
                'status' => 'completed',
            ]);

            // SIMPAN NILAI OTOMATIS JIKA TIDAK ADA ESAI
            if ($pendingEssays === 0) {

                StudentGrade::updateOrCreate(
                    [
                        'student_id' => $attempt->student_id,
                        'quiz_id' => $quiz->id,
                    ],
                    [
                        'teacher_id' => $quiz->teacher_id,
                        'assessment_name' => $quiz->title,
                        'score' => $finalScore,
                        'max_score' => 100,
                        'notes' => 'Nilai otomatis dari pengerjaan kuis.',
                    ]
                );
            }
        });

        return [
            'score' => $attempt->fresh()->score,
            'pending_essays' => $pendingEssays,
        ];
    }

    // ==========================================
    // CEK WAKTU KUIS
    // ==========================================

    private function timeExpired(
        Quiz $quiz,
        QuizAttempt $attempt
    ): bool {

        if (!$quiz->duration || !$attempt->started_at) {
            return false;
        }

        return now()->greaterThanOrEqualTo(
            $attempt->started_at->copy()->addMinutes($quiz->duration)
        );
    }

    // ==========================================
    // OTOMATIS KUMPULKAN JIKA WAKTU HABIS
    // ==========================================

    private function submitExpiredAttempt(
        Quiz $quiz,
        QuizAttempt $attempt
    ) {

        $this->gradeAttempt($quiz, $attempt, []);

        return redirect()
            ->route('siswa.grades')
            ->with(
                'success',
                'Waktu kuis habis. Jawaban yang tersimpan telah dikumpulkan.'
            );
    }
}
