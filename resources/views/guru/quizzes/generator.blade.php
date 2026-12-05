@extends('layouts.app')

@section('title', 'Generator Kuis AI')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('guru.quizzes.questions.index', $quiz) }}"
           class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Kelola Soal
        </a>

        <h2 class="fw-bold">Generator Kuis Otomatis</h2>
        <p class="text-muted mb-0">
            Buat soal secara otomatis menggunakan Gemini AI berdasarkan materi pembelajaran.
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">{{ $quiz->title }}</h5>
                    <small class="text-muted">Kuis tujuan penyimpanan soal</small>
                </div>

                <span class="badge bg-success">
                    <i class="bi bi-stars me-1"></i>
                    Gemini AI
                </span>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('guru.quizzes.generator.generate', $quiz) }}"
                  method="POST"
                  id="generatorForm">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-journal-text me-1"></i>
                        Materi Pembelajaran
                    </label>

                    <textarea
                        name="material"
                        class="form-control"
                        rows="9"
                        minlength="30"
                        maxlength="30000"
                        placeholder="Masukkan materi pembelajaran di sini. Contoh: Pencemaran udara adalah kondisi ketika udara tercampur dengan zat berbahaya..."
                        required>{{ old('material') }}</textarea>

                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-muted">
                            Masukkan materi yang lengkap agar soal lebih relevan.
                        </small>
                        <small class="text-muted">
                            Maksimal 30.000 karakter
                        </small>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-list-check me-1"></i>
                            Jenis Soal
                        </label>

                        <select name="question_type" class="form-select" required>
                            <option value="multiple_choice"
                                @selected(old('question_type', 'multiple_choice') === 'multiple_choice')>
                                Pilihan Ganda
                            </option>

                            <option value="essay"
                                @selected(old('question_type') === 'essay')>
                                Esai
                            </option>

                            <option value="true_false"
                                @selected(old('question_type') === 'true_false')>
                                Benar atau Salah
                            </option>

                            <option value="word_search"
                                @selected(old('question_type') === 'word_search')>
                                Pencarian Kata (Word Search)
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah Soal
                        </label>

                        <input
                            type="number"
                            name="total_questions"
                            class="form-control"
                            min="1"
                            max="20"
                            value="{{ old('total_questions', 5) }}"
                            required>
                        <small class="text-muted">1–20 soal</small>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <label class="form-label fw-semibold">
                            Poin per Soal
                        </label>

                        <input
                            type="number"
                            name="points"
                            class="form-control"
                            min="1"
                            max="100"
                            value="{{ old('points', 20) }}"
                            required>
                        <small class="text-muted">1–100 poin</small>
                    </div>

                </div>

                <div class="alert alert-info mt-3">
                    <div class="d-flex gap-2">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                        <div>
                            <strong>Informasi Generator</strong>
                            <p class="mb-0 mt-1">
                                Soal dibuat menggunakan Gemini AI. Jika layanan AI sedang
                                tidak tersedia, aplikasi akan mencoba generator lokal.
                                Semua soal dapat diperiksa dan diedit sebelum disimpan.
                            </p>
                        </div>
                    </div>
                </div>

                <button type="submit"
                        class="btn btn-success btn-lg w-100"
                        id="generateButton">
                    <i class="bi bi-stars me-2"></i>
                    Hasilkan Soal
                </button>

            </form>
        </div>
    </div>

</div>

<script>
document.getElementById('generatorForm').addEventListener('submit', function () {
    const button = document.getElementById('generateButton');

    button.disabled = true;
    button.innerHTML =
        '<span class="spinner-border spinner-border-sm me-2"></span> Sedang Membuat Soal...';
});
</script>
@endsection
