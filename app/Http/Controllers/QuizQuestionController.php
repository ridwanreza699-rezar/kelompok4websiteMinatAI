<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class QuizQuestionController extends Controller
{
    // Menampilkan halaman pengelolaan soal
    public function index(Quiz $quiz)
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);

        $questions = $quiz->questions()
            ->with('options')
            ->orderBy('question_order')
            ->get();

        return view('guru.quizzes.questions.index', compact(
            'quiz',
            'questions'
        ));
    }

    // Menambahkan soal manual sekaligus mengunggah PDF materi
    public function store(Request $request, Quiz $quiz)
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);

        $validated = $request->validate([
            'question' => ['required', 'string'],
            'question_type' => [
                'required',
                'in:multiple_choice,essay,true_false,word_search'
            ],
            'points' => ['required', 'integer', 'min:1'],

            // Upload PDF materi
            'material_pdf' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240'
            ],

            // Pilihan ganda
            'options' => ['nullable', 'array'],
            'options.*.label' => ['nullable', 'string', 'max:5'],
            'options.*.text' => ['nullable', 'string'],
            'correct_option' => ['nullable', 'integer', 'min:0'],

            // Benar atau salah
            'correct_answer' => [
                'required_if:question_type,true_false',
                'nullable',
                'in:Benar,Salah'
            ],

            // Cari kata
            'word_list' => [
                'required_if:question_type,word_search',
                'nullable',
                'string'
            ],
        ]);

        $type = $validated['question_type'];

        // Validasi pilihan ganda
        if ($type === 'multiple_choice') {
            $options = $validated['options'] ?? [];
            $correctOption = $validated['correct_option'] ?? null;

            if (count($options) < 2) {
                throw ValidationException::withMessages([
                    'options' => 'Pilihan ganda minimal memiliki 2 pilihan jawaban.'
                ]);
            }

            foreach ($options as $option) {
                if (
                    empty(trim($option['label'] ?? '')) ||
                    empty(trim($option['text'] ?? ''))
                ) {
                    throw ValidationException::withMessages([
                        'options' => 'Semua pilihan jawaban harus diisi.'
                    ]);
                }
            }

            if (
                $correctOption === null ||
                !array_key_exists((int) $correctOption, $options)
            ) {
                throw ValidationException::withMessages([
                    'correct_option' => 'Silakan pilih jawaban yang benar.'
                ]);
            }
        }

        // Membuat daftar kata untuk permainan cari kata
        $words = [];

        if ($type === 'word_search') {
            $rawWords = preg_split(
                '/[\r\n,;]+/',
                $validated['word_list']
            );

            foreach ($rawWords as $word) {
                $word = strtoupper(trim($word));
                $word = preg_replace('/[^A-Z0-9]/', '', $word);

                if ($word !== '' && !in_array($word, $words, true)) {
                    $words[] = $word;
                }
            }

            if (count($words) < 2) {
                throw ValidationException::withMessages([
                    'word_list' => 'Masukkan minimal 2 kata untuk permainan cari kata.'
                ]);
            }

            foreach ($words as $word) {
                if (strlen($word) > 12) {
                    throw ValidationException::withMessages([
                        'word_list' => "Kata {$word} terlalu panjang. Maksimal 12 karakter."
                    ]);
                }
            }
        }

        // Simpan PDF baru jika guru mengunggah file
        $newPdfPath = null;
        $oldPdfPath = $quiz->material_pdf;

        if ($request->hasFile('material_pdf')) {
            $newPdfPath = $request->file('material_pdf')
                ->store('quiz-materials', 'public');

            if (!$newPdfPath) {
                throw ValidationException::withMessages([
                    'material_pdf' => 'PDF gagal diunggah. Silakan coba lagi.'
                ]);
            }
        }

        try {
            DB::transaction(function () use (
                $validated,
                $quiz,
                $type,
                $words,
                $newPdfPath
            ) {
                // Simpan lokasi PDF ke data kuis
                if ($newPdfPath) {
                    $quiz->update([
                        'material_pdf' => $newPdfPath,
                    ]);
                }

                // Buat pertanyaan
                $question = QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question' => $validated['question'],
                    'question_type' => $type,
                    'points' => $validated['points'],
                    'question_order' => $quiz->questions()->count() + 1,
                ]);

                // Simpan pilihan ganda
                if ($type === 'multiple_choice') {
                    foreach ($validated['options'] as $index => $option) {
                        QuizOption::create([
                            'question_id' => $question->id,
                            'option_label' => $option['label'],
                            'option_text' => $option['text'],
                            'is_correct' => $index === (int) $validated['correct_option'],
                            'option_order' => $index + 1,
                        ]);
                    }
                }

                // Simpan pilihan Benar dan Salah
                if ($type === 'true_false') {
                    QuizOption::create([
                        'question_id' => $question->id,
                        'option_label' => 'A',
                        'option_text' => 'Benar',
                        'is_correct' => $validated['correct_answer'] === 'Benar',
                        'option_order' => 1,
                    ]);

                    QuizOption::create([
                        'question_id' => $question->id,
                        'option_label' => 'B',
                        'option_text' => 'Salah',
                        'is_correct' => $validated['correct_answer'] === 'Salah',
                        'option_order' => 2,
                    ]);
                }

                // Buat dan simpan kotak Cari Kata
                if ($type === 'word_search') {
                    $gameData = $this->createWordGrid($words);

                    $question->game_data = $gameData;
                    $question->save();
                }

                // Perbarui jumlah soal
                $quiz->update([
                    'total_questions' => $quiz->questions()->count(),
                ]);
            });
        } catch (\Throwable $e) {
            // Hapus PDF baru jika proses penyimpanan database gagal
            if ($newPdfPath) {
                Storage::disk('public')->delete($newPdfPath);
            }

            throw $e;
        }

        // Hapus PDF lama setelah PDF baru berhasil disimpan
        if ($newPdfPath && $oldPdfPath) {
            Storage::disk('public')->delete($oldPdfPath);
        }

        return back()->with(
            'success',
            'Pertanyaan berhasil ditambahkan.'
        );
    }

    // Membuat kotak permainan Cari Kata otomatis
    private function createWordGrid(array $words): array
    {
        $size = 12;

        $grid = array_fill(
            0,
            $size,
            array_fill(0, $size, '')
        );

        // Arah horizontal, vertikal, dan diagonal
        $directions = [
            [0, 1],
            [0, -1],
            [1, 0],
            [-1, 0],
            [1, 1],
            [1, -1],
            [-1, 1],
            [-1, -1],
        ];

        // Letakkan kata terpanjang terlebih dahulu
        usort($words, function ($a, $b) {
            return strlen($b) <=> strlen($a);
        });

        foreach ($words as $word) {
            $placed = false;

            for ($attempt = 0; $attempt < 500; $attempt++) {
                $direction = $directions[array_rand($directions)];

                $rowDirection = $direction[0];
                $colDirection = $direction[1];

                $startRow = rand(0, $size - 1);
                $startCol = rand(0, $size - 1);

                $endRow = $startRow +
                    (strlen($word) - 1) * $rowDirection;

                $endCol = $startCol +
                    (strlen($word) - 1) * $colDirection;

                if (
                    $endRow < 0 || $endRow >= $size ||
                    $endCol < 0 || $endCol >= $size
                ) {
                    continue;
                }

                $valid = true;

                for ($i = 0; $i < strlen($word); $i++) {
                    $row = $startRow + ($i * $rowDirection);
                    $col = $startCol + ($i * $colDirection);

                    $current = $grid[$row][$col];

                    if (
                        $current !== '' &&
                        $current !== $word[$i]
                    ) {
                        $valid = false;
                        break;
                    }
                }

                if (!$valid) {
                    continue;
                }

                // Masukkan huruf ke dalam kotak
                for ($i = 0; $i < strlen($word); $i++) {
                    $row = $startRow + ($i * $rowDirection);
                    $col = $startCol + ($i * $colDirection);

                    $grid[$row][$col] = $word[$i];
                }

                $placed = true;
                break;
            }

            if (!$placed) {
                throw ValidationException::withMessages([
                    'word_list' => "Kata {$word} tidak dapat ditempatkan. Coba kurangi jumlah kata."
                ]);
            }
        }

        // Isi kotak kosong dengan huruf acak
        $letters = range('A', 'Z');

        for ($row = 0; $row < $size; $row++) {
            for ($col = 0; $col < $size; $col++) {
                if ($grid[$row][$col] === '') {
                    $grid[$row][$col] = $letters[array_rand($letters)];
                }
            }
        }

        return [
            'grid' => $grid,
            'words' => array_values($words),
        ];
    }

    // Menghapus pertanyaan
    public function destroy(QuizQuestion $question)
    {
        abort_unless(
            $question->quiz->teacher_id === auth()->id(),
            403
        );

        DB::transaction(function () use ($question) {
            $quiz = $question->quiz;

            $question->delete();

            $remainingQuestions = $quiz->questions()
                ->orderBy('question_order')
                ->get();

            foreach ($remainingQuestions as $index => $item) {
                $item->update([
                    'question_order' => $index + 1,
                ]);
            }

            $quiz->update([
                'total_questions' => $remainingQuestions->count(),
            ]);
        });

        return back()->with(
            'success',
            'Pertanyaan berhasil dihapus.'
        );
    }
}
