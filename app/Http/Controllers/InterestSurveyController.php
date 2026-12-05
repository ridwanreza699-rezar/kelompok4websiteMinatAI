<?php

namespace App\Http\Controllers;

use App\Models\InterestSurvey;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;
use Smalot\PdfParser\Parser;

class InterestSurveyController extends Controller
{
    // Membuat angket manual beserta seluruh pernyataannya
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'questions' => ['required', 'array', 'min:1', 'max:30'],
            'questions.*' => ['required', 'string', 'max:2000'],
        ], [
            'title.required' => 'Judul angket wajib diisi.',
            'questions.required' => 'Daftar pernyataan angket wajib diisi.',
            'questions.min' => 'Masukkan minimal 1 pernyataan.',
            'questions.max' => 'Maksimal 30 pernyataan.',
            'questions.*.required' => 'Setiap pernyataan harus diisi.',
            'questions.*.max' => 'Panjang pernyataan maksimal 2.000 karakter.',
        ]);

        $survey = DB::transaction(function () use ($validated) {
            $survey = InterestSurvey::create([
                'teacher_id' => Auth::id(),
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'is_active' => false,
            ]);

            foreach ($validated['questions'] as $index => $questionText) {
                SurveyQuestion::create([
                    'survey_id' => $survey->id,
                    'question' => trim($questionText),
                    'category' => 'Umum',
                    'question_order' => $index + 1,
                    'is_active' => true,
                ]);
            }

            return $survey;
        });

        $total = count($validated['questions']);

        return redirect()
            ->route('guru.surveys.questions.index', $survey->id)
            ->with(
                'success',
                "Angket manual berhasil dibuat dengan {$total} pernyataan. Silakan periksa sebelum diterbitkan."
            );
    }

    // Membuat angket otomatis menggunakan Gemini AI
    public function generateAI(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'material_text' => ['nullable', 'string', 'required_without:material_pdf'],
            'material_pdf' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
                'required_without:material_text',
            ],
            'question_count' => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'material_text.required_without' => 'Masukkan materi atau unggah file PDF.',
            'material_pdf.required_without' => 'Masukkan materi atau unggah file PDF.',
            'material_pdf.mimes' => 'File yang diunggah harus berformat PDF.',
            'material_pdf.max' => 'Ukuran PDF maksimal 10 MB.',
            'question_count.required' => 'Jumlah pertanyaan wajib diisi.',
            'question_count.min' => 'Minimal 1 pertanyaan.',
            'question_count.max' => 'Maksimal 30 pertanyaan.',
        ]);

        // Mengambil materi yang diketik
        $material = trim($validated['material_text'] ?? '');

        // Membaca materi PDF jika diunggah
        if ($request->hasFile('material_pdf')) {
            try {
                $parser = new Parser();

                $pdf = $parser->parseFile(
                    $request->file('material_pdf')->getRealPath()
                );

                $pdfText = trim($pdf->getText());

                if ($pdfText === '') {
                    return back()
                        ->withErrors([
                            'material_pdf' => 'PDF tidak memiliki teks yang dapat dibaca. Gunakan PDF berbasis teks, bukan hasil scan.',
                        ])
                        ->withInput();
                }

                $material .= "\n\n" . $pdfText;

            } catch (\Throwable $e) {
                Log::error('Gagal membaca PDF angket: ' . $e->getMessage());

                return back()
                    ->withErrors([
                        'material_pdf' => 'Gagal membaca PDF. Silakan periksa file yang diunggah.',
                    ])
                    ->withInput();
            }
        }

        if (mb_strlen($material) < 30) {
            return back()
                ->withErrors([
                    'material_text' => 'Materi minimal 30 karakter agar Gemini AI dapat membuat angket.',
                ])
                ->withInput();
        }

        // Memeriksa konfigurasi Gemini
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        if (empty($apiKey)) {
            return back()
                ->withErrors([
                    'material_text' => 'GEMINI_API_KEY belum diatur pada file .env.',
                ])
                ->withInput();
        }

        $count = (int) $validated['question_count'];

        // Instruksi pembuatan angket
        $prompt = "
Kamu adalah ahli penyusunan instrumen angket minat belajar siswa.

Buat tepat {$count} butir pernyataan angket berdasarkan materi berikut.

Judul angket: {$validated['title']}

Deskripsi: " . ($validated['description'] ?? '-') . "

Materi:
{$material}

ATURAN:
1. Buat pernyataan angket, bukan soal pilihan ganda.
2. Gunakan bahasa Indonesia sederhana yang mudah dipahami siswa.
3. Setiap pernyataan hanya mengukur satu hal.
4. Pernyataan harus relevan dengan materi dan minat belajar Informatika.
5. Variasikan kategori: Ketertarikan, Motivasi, Perhatian, Keaktifan, dan Kreativitas.
6. Jangan membuat jawaban atau skor.
7. Hindari pernyataan yang berulang.
8. Buat tepat {$count} pernyataan.
9. Setiap pernyataan dapat dijawab menggunakan skala Likert 1 sampai 5.
10. Jangan menambahkan nomor pada teks pernyataan.

Keluarkan hanya JSON valid dengan format:
{
    \"questions\": [
        {
            \"question\": \"Pernyataan angket\",
            \"category\": \"Ketertarikan\"
        }
    ]
}
";

        // URL Gemini tanpa API Key di URL
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $payload = [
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
        ];

        $response = null;
        $connectionError = false;

        // Mencoba maksimal 3 kali jika terjadi gangguan sementara
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                $response = Http::timeout(120)
                    ->withHeaders([
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($url, $payload);

                $connectionError = false;

                if ($response->successful()) {
                    break;
                }

                $status = $response->status();

                Log::warning('Percobaan Gemini angket gagal.', [
                    'attempt' => $attempt,
                    'status' => $status,
                    'body' => $response->body(),
                ]);

                if (
                    !in_array($status, [408, 429, 500, 502, 503, 504]) ||
                    $attempt === 3
                ) {
                    break;
                }

            } catch (ConnectionException $e) {
                $connectionError = true;

                Log::warning('Koneksi Gemini gagal.', [
                    'attempt' => $attempt,
                    'message' => $e->getMessage(),
                ]);

                if ($attempt === 3) {
                    break;
                }

            } catch (\Throwable $e) {
                Log::error('Kesalahan permintaan Gemini: ' . $e->getMessage());

                return back()
                    ->withErrors([
                        'material_text' => 'Terjadi kesalahan saat menghubungi Gemini AI.',
                    ])
                    ->withInput();
            }

            // Jeda bertahap: 2 detik, kemudian 4 detik
            sleep($attempt * 2);
        }

        // Memeriksa koneksi
        if ($connectionError || !$response) {
            return back()
                ->withErrors([
                    'material_text' => 'Tidak dapat terhubung ke server Gemini setelah 3 percobaan. Periksa koneksi internet.',
                ])
                ->withInput();
        }

        // Memeriksa respons Gemini
        if (!$response->successful()) {
            $status = $response->status();

            $errorMessage = match ($status) {
                400 => 'Permintaan Gemini tidak valid. Periksa materi angket.',
                401 => 'API Key Gemini tidak valid.',
                403 => 'Akses Gemini ditolak. Periksa izin API Key.',
                404 => 'Model Gemini tidak ditemukan. Periksa nama model pada file .env.',
                429 => 'Batas permintaan Gemini tercapai. Coba kembali nanti.',
                500, 502, 503 => 'Server Gemini sedang sibuk. Silakan coba kembali beberapa saat lagi.',
                504 => 'Server Gemini mengalami batas waktu. Silakan coba kembali.',
                default => 'Gemini gagal membuat angket. Kode kesalahan: ' . $status,
            };

            Log::error('Gemini angket gagal setelah percobaan ulang.', [
                'status' => $status,
                'body' => $response->body(),
            ]);

            return back()
                ->withErrors([
                    'material_text' => $errorMessage,
                ])
                ->withInput();
        }

        try {
            // Mengambil hasil JSON dari Gemini
            $aiText = $response->json('candidates.0.content.parts.0.text');

            if (!is_string($aiText) || trim($aiText) === '') {
                throw new \RuntimeException('Respons Gemini kosong.');
            }

            $result = json_decode($aiText, true);

            if (
                !is_array($result) ||
                !isset($result['questions']) ||
                !is_array($result['questions']) ||
                count($result['questions']) !== $count
            ) {
                throw new \RuntimeException(
                    'Jumlah atau format pertanyaan Gemini tidak sesuai.'
                );
            }

            // Memeriksa setiap pernyataan
            foreach ($result['questions'] as $item) {
                if (
                    !is_array($item) ||
                    !isset($item['question']) ||
                    !is_string($item['question']) ||
                    trim($item['question']) === ''
                ) {
                    throw new \RuntimeException(
                        'Terdapat pernyataan angket yang tidak valid.'
                    );
                }
            }

            // Menyimpan angket dan pertanyaan dalam satu transaksi
            $survey = DB::transaction(function () use ($validated, $result) {
                $survey = InterestSurvey::create([
                    'teacher_id' => Auth::id(),
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'is_active' => false,
                ]);

                foreach ($result['questions'] as $index => $item) {
                    SurveyQuestion::create([
                        'survey_id' => $survey->id,
                        'question' => trim($item['question']),
                        'category' => trim($item['category'] ?? 'Umum'),
                        'question_order' => $index + 1,
                        'is_active' => true,
                    ]);
                }

                return $survey;
            });

            return redirect()
                ->route('guru.surveys.questions.index', $survey->id)
                ->with(
                    'success',
                    "Berhasil membuat {$count} pernyataan angket menggunakan Gemini AI. Silakan periksa sebelum diterbitkan."
                );

        } catch (\Throwable $e) {
            Log::error('Pemrosesan hasil angket AI gagal: ' . $e->getMessage());

            return back()
                ->withErrors([
                    'material_text' => 'Gemini memberikan hasil yang tidak sesuai format. Silakan coba buat angket kembali.',
                ])
                ->withInput();
        }
    }

    // Mengedit informasi angket
    public function update(Request $request, InterestSurvey $survey)
    {
        abort_unless(
            (int) $survey->teacher_id === (int) Auth::id(),
            403
        );

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $survey->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Angket berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan angket
    public function toggleStatus(InterestSurvey $survey)
    {
        abort_unless(
            (int) $survey->teacher_id === (int) Auth::id(),
            403
        );

        if (
            !$survey->is_active &&
            !$survey->questions()->where('is_active', true)->exists()
        ) {
            return back()->withErrors([
                'survey' => 'Tambahkan minimal satu pertanyaan sebelum menerbitkan angket.',
            ]);
        }

        $survey->update([
            'is_active' => !$survey->is_active,
        ]);

        return back()->with(
            'success',
            $survey->is_active
                ? 'Angket berhasil diterbitkan untuk siswa.'
                : 'Angket berhasil dinonaktifkan.'
        );
    }

    // Menghapus angket
    public function destroy(InterestSurvey $survey)
    {
        abort_unless(
            (int) $survey->teacher_id === (int) Auth::id(),
            403
        );

        $survey->delete();

        return back()->with('success', 'Angket berhasil dihapus.');
    }
}
