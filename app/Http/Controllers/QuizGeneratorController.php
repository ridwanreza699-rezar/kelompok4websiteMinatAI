<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Smalot\PdfParser\Parser;

class QuizGeneratorController extends Controller
{
    public function index(Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) auth()->id(), 403);

        return view('guru.quizzes.generator', compact('quiz'));
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATOR UNTUK KUIS YANG SUDAH ADA
    |--------------------------------------------------------------------------
    */

    public function generate(Request $request, Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) auth()->id(), 403);

        $validated = $request->validate([
            'material' => ['nullable', 'string', 'max:30000'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'question_type' => ['required', 'in:multiple_choice,essay,true_false,word_search'],
            'total_questions' => ['required', 'integer', 'min:1', 'max:20'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $material = $this->getMaterial($request);

        if (mb_strlen($material) < 30) {
            return back()->withErrors([
                'material' => 'Materi minimal 30 karakter. Masukkan materi atau unggah PDF yang dapat dibaca.',
            ])->withInput();
        }

        return $this->createPreview(
            $quiz,
            $material,
            $validated['question_type'],
            (int) $validated['total_questions'],
            (int) $validated['points']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATOR AI SEKALIGUS MEMBUAT KUIS BARU
    |--------------------------------------------------------------------------
    */

    public function generateNew(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'class_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration' => ['nullable', 'integer', 'min:1', 'max:300'],
            'material' => ['nullable', 'string', 'max:30000'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'question_type' => ['required', 'in:multiple_choice,essay,true_false,word_search'],
            'total_questions' => ['required', 'integer', 'min:1', 'max:20'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $material = $this->getMaterial($request);

        if (mb_strlen($material) < 30) {
            return back()->withErrors([
                'material' => 'Materi minimal 30 karakter. Masukkan materi atau unggah PDF yang dapat dibaca.',
            ])->withInput();
        }

        $quiz = null;

        try {
            $quiz = Quiz::create([
                'teacher_id' => auth()->id(),
                'class_id' => null,
                'class_name' => $validated['class_name'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'duration' => $validated['duration'] ?? null,
                'total_questions' => 0,
                'is_published' => false,
            ]);

            return $this->createPreview(
                $quiz,
                $material,
                $validated['question_type'],
                (int) $validated['total_questions'],
                (int) $validated['points'],
                true
            );
        } catch (\Throwable $e) {
            if ($quiz) {
                $quiz->delete();
            }

            Log::error('Gagal membuat kuis AI baru: ' . $e->getMessage());

            return back()->withErrors([
                'material' => 'Kuis gagal dibuat. Periksa kembali data dan coba lagi.',
            ])->withInput();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBACA MATERI TEKS DAN PDF
    |--------------------------------------------------------------------------
    */

    private function getMaterial(Request $request): string
    {
        $material = trim((string) $request->input('material', ''));

        if ($request->hasFile('pdf')) {
            try {
                $parser = new Parser();

                $pdf = $parser->parseFile(
                    $request->file('pdf')->getRealPath()
                );

                $pdfText = trim($pdf->getText());

                if ($pdfText === '') {
                    throw new \RuntimeException(
                        'PDF tidak memiliki teks yang dapat dibaca.'
                    );
                }

                $material .= "\n\nMateri dari PDF:\n" . $pdfText;
            } catch (\Throwable $e) {
                Log::error('Gagal membaca PDF: ' . $e->getMessage());

                throw ValidationException::withMessages([
                    'pdf' => 'PDF tidak dapat dibaca. Gunakan PDF yang memiliki teks, bukan hasil scan gambar.',
                ]);
            }
        }

        return mb_substr(trim($material), 0, 30000);
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT PRATINJAU SOAL
    |--------------------------------------------------------------------------
    */

    private function createPreview(
        Quiz $quiz,
        string $material,
        string $type,
        int $total,
        int $points,
        bool $deleteQuizOnFailure = false
    ) {
        $generated = $this->generateWithAI($material, $type, $total);
        $source = 'Gemini AI';

        if (count($generated) !== $total) {
            $generated = $this->generateLocally($material, $type, $total);
            $source = 'Generator lokal';
        }

        if (count($generated) !== $total) {
            if ($deleteQuizOnFailure) {
                $quiz->delete();

                return redirect()
                    ->route('guru.quizzes.index')
                    ->withErrors([
                        'material' => 'Soal gagal dibuat. Kuis belum disimpan. Periksa materi dan coba kembali.',
                    ]);
            }

            return back()->withErrors([
                'material' => 'Soal belum berhasil dibuat sesuai jumlah yang diminta. Periksa kembali materi.',
            ])->withInput();
        }

        foreach ($generated as &$item) {
            $item['type'] = $type;
            $item['points'] = $points;
        }

        unset($item);

        session()->put('quiz_generator_preview_' . $quiz->id, [
            'questions' => $generated,
            'type' => $type,
            'points' => $points,
            'source' => $source,
            'material' => $material,
        ]);

        return redirect()->route('guru.quizzes.generator.preview', $quiz);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN PRATINJAU
    |--------------------------------------------------------------------------
    */

    public function preview(Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) auth()->id(), 403);

        $preview = session()->get('quiz_generator_preview_' . $quiz->id);

        abort_if(!$preview, 404, 'Pratinjau soal tidak ditemukan.');

        return view('guru.quizzes.generator-preview', compact('quiz', 'preview'));
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN SOAL HASIL GENERATOR
    |--------------------------------------------------------------------------
    */

    public function savePreview(Request $request, Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) auth()->id(), 403);

        $sessionKey = 'quiz_generator_preview_' . $quiz->id;
        $preview = session()->get($sessionKey);

        abort_if(!$preview, 404, 'Pratinjau soal tidak ditemukan.');

        $type = $preview['type'];
        $total = count($preview['questions']);

        $rules = [
            'questions' => ['required', 'array', 'size:' . $total],
            'questions.*.question' => ['required', 'string', 'max:5000'],
            'questions.*.points' => ['required', 'integer', 'min:1', 'max:100'],
        ];

        if ($type === 'multiple_choice') {
            $rules['questions.*.options'] = ['required', 'array', 'size:4'];
            $rules['questions.*.options.*'] = ['required', 'string', 'max:1000'];
            $rules['questions.*.correct_index'] = ['required', 'integer', 'between:0,3'];
        }

        if (in_array($type, ['essay', 'true_false'], true)) {
            $rules['questions.*.answer'] = ['required', 'string', 'max:5000'];
        }

        if ($type === 'word_search') {
            $rules['questions.*.words'] = ['required', 'array', 'min:3', 'max:8'];
            $rules['questions.*.words.*'] = [
                'required',
                'string',
                'min:3',
                'max:12',
                'regex:/^[a-zA-Z]+$/',
            ];
        }

        $validated = $request->validate($rules);
        $questions = $validated['questions'];

        foreach ($questions as &$item) {
            $item['question'] = trim($item['question']);

            if ($type === 'multiple_choice') {
                $options = array_map(
                    fn ($option) => trim($option),
                    array_values($item['options'])
                );

                if (
                    count(array_unique(array_map('strtolower', $options))) !== 4 ||
                    count(array_filter($options)) !== 4
                ) {
                    return back()->withErrors([
                        'questions' => 'Pilihan jawaban harus terdiri dari 4 pilihan berbeda dan tidak kosong.',
                    ])->withInput();
                }

                $item['options'] = $options;
                $item['answer'] = $options[(int) $item['correct_index']];
            }

            if ($type === 'true_false') {
                $answer = ucfirst(strtolower(trim($item['answer'])));

                if (!in_array($answer, ['Benar', 'Salah'], true)) {
                    return back()->withErrors([
                        'questions' => 'Kunci jawaban harus Benar atau Salah.',
                    ])->withInput();
                }

                $item['answer'] = $answer;
            }

            if ($type === 'word_search') {
                $words = array_values(array_unique(array_map(
                    fn ($word) => strtoupper(trim($word)),
                    $item['words']
                )));

                if (count($words) < 3 || count($words) > 8) {
                    return back()->withErrors([
                        'questions' => 'Setiap permainan harus memiliki 3 sampai 8 kata unik.',
                    ])->withInput();
                }

                $item['words'] = $words;
            }
        }

        unset($item);

        DB::transaction(function () use ($quiz, $questions, $type) {
            $order = (int) ($quiz->questions()->max('question_order') ?? 0);

            foreach ($questions as $item) {
                $order++;

                $data = [
                    'quiz_id' => $quiz->id,
                    'question' => $item['question'],
                    'question_type' => $type,
                    'points' => (int) $item['points'],
                    'question_order' => $order,
                    'answer_key' => $item['answer'] ?? null,
                    'game_data' => null,
                ];

                if ($type === 'word_search') {
                    $words = $item['words'];

                    $data['answer_key'] = json_encode(
                        $words,
                        JSON_UNESCAPED_UNICODE
                    );

                    $data['game_data'] = [
                        'grid' => $this->createWordGrid($words),
                        'words' => $words,
                    ];
                }

                $question = QuizQuestion::create($data);

                if ($type === 'multiple_choice') {
                    foreach ($item['options'] as $index => $option) {
                        QuizOption::create([
                            'question_id' => $question->id,
                            'option_label' => chr(65 + $index),
                            'option_text' => $option,
                            'is_correct' => $index === (int) $item['correct_index'],
                            'option_order' => $index + 1,
                        ]);
                    }
                }
            }

            $quiz->update([
                'total_questions' => $quiz->questions()->count(),
            ]);
        });

        session()->forget($sessionKey);

        return redirect()
            ->route('guru.quizzes.questions.index', $quiz)
            ->with(
                'success',
                count($questions) . ' soal berhasil disimpan. Sumber: ' . $preview['source']
            );
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBATALKAN PRATINJAU
    |--------------------------------------------------------------------------
    */

    public function cancelPreview(Quiz $quiz)
    {
        abort_unless((int) $quiz->teacher_id === (int) auth()->id(), 403);

        session()->forget('quiz_generator_preview_' . $quiz->id);

        return redirect()
            ->route('guru.quizzes.generator', $quiz)
            ->with('success', 'Pratinjau soal dibatalkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATOR GEMINI AI
    |--------------------------------------------------------------------------
    */

    private function generateWithAI(
        string $material,
        string $type,
        int $total
    ): array {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-flash-lite-latest');

        if (!$apiKey) {
            Log::error('Gemini API Key tidak ditemukan.');
            return [];
        }

        $instructions = match ($type) {
            'multiple_choice' =>
                'Buat tepat 4 pilihan jawaban berbeda untuk setiap soal. correct_index harus angka 0 sampai 3 dan menunjukkan satu jawaban benar.',
            'essay' =>
                'Buat pertanyaan esai yang jelas. answer berisi pedoman jawaban.',
            'true_false' =>
                'Buat pernyataan benar dan salah secara bervariasi. answer hanya Benar atau Salah.',
            'word_search' =>
                'Buat permainan pencarian kata. Setiap soal memiliki 3 sampai 8 kata relevan, tanpa spasi, maksimal 12 huruf.',
        };

        $prompt = "
Kamu adalah guru Informatika profesional.

Buat tepat {$total} soal berdasarkan materi berikut.
Jenis soal: {$type}

Petunjuk:
{$instructions}

Gunakan bahasa Indonesia yang mudah dipahami siswa.
Jangan membuat soal berulang atau informasi di luar materi.

Materi:
{$material}

Keluarkan JSON valid saja dengan format:
{
    \"questions\": [
        {
            \"question\": \"Pertanyaan\",
            \"answer\": \"Jawaban\",
            \"options\": [\"Pilihan A\", \"Pilihan B\", \"Pilihan C\", \"Pilihan D\"],
            \"correct_index\": 0,
            \"words\": [\"KATA\", \"MATERI\", \"CONTOH\"]
        }
    ]
}
";

        try {
            $response = Http::connectTimeout(15)
                ->timeout(120)
                ->retry(2, 1500, throw: false)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ],
                ])
                ->post(
                    'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent',
                    [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'temperature' => 0.7,
                            'responseMimeType' => 'application/json',
                        ],
                    ]
                );

            if (!$response->successful()) {
                Log::warning('Gemini API gagal', [
                    'status' => $response->status(),
                    'message' => $response->json('error.message'),
                ]);

                return [];
            }

            $content = $response->json('candidates.0.content.parts.0.text');
            $decoded = json_decode($content ?? '', true);

            if (!is_array($decoded)) {
                return [];
            }

            return $this->validateGeneratedQuestions(
                $decoded['questions'] ?? [],
                $type,
                $total
            );
        } catch (\Throwable $e) {
            Log::error('Gemini API exception: ' . $e->getMessage());

            return [];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MEMVALIDASI HASIL AI
    |--------------------------------------------------------------------------
    */

    private function validateGeneratedQuestions(
        array $questions,
        string $type,
        int $total
    ): array {
        $result = [];

        foreach ($questions as $item) {
            if (
                !is_array($item) ||
                !is_string($item['question'] ?? null) ||
                trim($item['question']) === ''
            ) {
                continue;
            }

            $question = trim($item['question']);

            if ($type === 'multiple_choice') {
                $options = $item['options'] ?? [];

                $correctIndex = filter_var(
                    $item['correct_index'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (
                    !is_array($options) ||
                    count($options) !== 4 ||
                    $correctIndex === false ||
                    $correctIndex < 0 ||
                    $correctIndex > 3
                ) {
                    continue;
                }

                $options = array_map(
                    fn ($option) => trim((string) $option),
                    array_values($options)
                );

                if (
                    count(array_filter($options)) !== 4 ||
                    count(array_unique(array_map('strtolower', $options))) !== 4
                ) {
                    continue;
                }

                $result[] = [
                    'question' => $question,
                    'answer' => $options[$correctIndex],
                    'options' => $options,
                    'correct_index' => $correctIndex,
                ];
            } elseif ($type === 'word_search') {
                $words = $item['words'] ?? [];

                if (!is_array($words)) {
                    continue;
                }

                $words = array_values(array_unique(array_filter(
                    array_map(
                        fn ($word) => strtoupper(
                            preg_replace('/[^A-Z]/i', '', (string) $word)
                        ),
                        $words
                    ),
                    fn ($word) => strlen($word) >= 3 && strlen($word) <= 12
                )));

                if (count($words) < 3) {
                    continue;
                }

                $result[] = [
                    'question' => $question,
                    'words' => array_slice($words, 0, 8),
                ];
            } else {
                $answer = trim((string) ($item['answer'] ?? ''));

                if ($answer === '') {
                    continue;
                }

                if ($type === 'true_false') {
                    $answer = ucfirst(strtolower($answer));

                    if (!in_array($answer, ['Benar', 'Salah'], true)) {
                        continue;
                    }
                }

                $result[] = [
                    'question' => $question,
                    'answer' => $answer,
                ];
            }

            if (count($result) >= $total) {
                break;
            }
        }

        return $result;
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATOR LOKAL SEBAGAI CADANGAN
    |--------------------------------------------------------------------------
    */

    private function generateLocally(
        string $material,
        string $type,
        int $total
    ): array {
        $sentences = preg_split(
            '/(?<=[.!?])\s+/',
            trim($material),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $sentences = array_values(array_filter(
            $sentences,
            fn ($sentence) => str_word_count($sentence) >= 4
        ));

        if (empty($sentences)) {
            return [];
        }

        $generated = [];

        if ($type === 'word_search') {
            $allWords = $this->extractWords($material);

            if (count($allWords) < 3) {
                return [];
            }

            for ($i = 0; $i < $total; $i++) {
                $start = ($i * 3) % count($allWords);
                $words = [];

                for ($j = 0; $j < min(8, count($allWords)); $j++) {
                    $words[] = $allWords[($start + $j) % count($allWords)];
                }

                $generated[] = [
                    'question' => 'Temukan kata-kata berikut pada kotak huruf.',
                    'words' => array_values(array_unique($words)),
                ];
            }

            return count($generated) === $total ? $generated : [];
        }

        $allWords = $this->extractWords($material);

        for ($i = 0; $i < $total; $i++) {
            $sentence = $sentences[$i % count($sentences)];

            if ($type === 'essay') {
                $generated[] = [
                    'question' => 'Jelaskan isi pernyataan berikut dengan bahasamu sendiri: ' . $sentence,
                    'answer' => $sentence,
                ];

                continue;
            }

            if ($type === 'true_false') {
                $generated[] = [
                    'question' => 'Benar atau salah pernyataan berikut berdasarkan materi: ' . $sentence,
                    'answer' => 'Benar',
                ];

                continue;
            }

            $words = $this->extractWords($sentence);
            $keyword = $words[0] ?? null;

            if (!$keyword) {
                return [];
            }

            $questionText = preg_replace(
                '/\b' . preg_quote($keyword, '/') . '\b/i',
                '________',
                $sentence,
                1
            );

            $options = [$keyword];

            foreach ($allWords as $word) {
                if (count($options) >= 4) {
                    break;
                }

                if (!in_array($word, $options, true)) {
                    $options[] = $word;
                }
            }

            while (count($options) < 4) {
                $options[] = 'Pilihan ' . (count($options) + 1);
            }

            shuffle($options);

            $generated[] = [
                'question' => 'Lengkapi bagian kosong berdasarkan materi: ' . $questionText,
                'answer' => $keyword,
                'options' => $options,
                'correct_index' => array_search($keyword, $options, true),
            ];
        }

        return $generated;
    }

    /*
    |--------------------------------------------------------------------------
    | MENGAMBIL KATA DARI MATERI
    |--------------------------------------------------------------------------
    */

    private function extractWords(string $text): array
    {
        $stopWords = [
            'yang', 'dan', 'atau', 'dari', 'dengan', 'untuk',
            'pada', 'dalam', 'adalah', 'merupakan', 'sebagai',
            'ini', 'itu', 'dapat', 'akan', 'oleh', 'agar',
            'juga', 'karena', 'secara', 'terhadap', 'disebut',
            'sebuah', 'serta', 'tidak', 'lebih', 'suatu',
            'menjadi', 'saat', 'ketika',
        ];

        preg_match_all('/[a-zA-Z]{4,}/', strtolower($text), $matches);

        $words = array_values(array_unique(array_filter(
            $matches[0],
            fn ($word) => !in_array($word, $stopWords, true)
        )));

        usort($words, fn ($a, $b) => strlen($b) <=> strlen($a));

        return $words;
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT KOTAK CARI KATA
    |--------------------------------------------------------------------------
    */

    private function createWordGrid(array $words): array
    {
        $size = 12;

        $grid = array_fill(
            0,
            $size,
            array_fill(0, $size, '')
        );

        foreach ($words as $word) {
            $word = strtoupper($word);
            $length = strlen($word);

            if ($length > $size) {
                continue;
            }

            $placed = false;

            for ($attempt = 0; $attempt < 500 && !$placed; $attempt++) {
                $row = random_int(0, $size - 1);
                $col = random_int(0, $size - $length);

                $available = true;

                for ($i = 0; $i < $length; $i++) {
                    if ($grid[$row][$col + $i] !== '') {
                        $available = false;
                        break;
                    }
                }

                if ($available) {
                    for ($i = 0; $i < $length; $i++) {
                        $grid[$row][$col + $i] = $word[$i];
                    }

                    $placed = true;
                }
            }
        }

        $letters = range('A', 'Z');

        for ($row = 0; $row < $size; $row++) {
            for ($col = 0; $col < $size; $col++) {
                if ($grid[$row][$col] === '') {
                    $grid[$row][$col] = $letters[array_rand($letters)];
                }
            }
        }

        return $grid;
    }
}
