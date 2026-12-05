@extends('layouts.app')

@section('title', 'Kelola Soal Kuis')

@section('content')
<div class="container-fluid py-3">

    <style>
        .quiz-heading h3 { color:#163b2d; font-weight:800; }
        .quiz-heading p { color:#718096; }
        .quiz-card {
            border:0; border-radius:15px;
            box-shadow:0 4px 18px rgba(0,0,0,.055);
            margin-bottom:24px; overflow:hidden;
        }
        .quiz-card .card-header {
            background:#fff; border-bottom:1px solid #edf0ed;
            padding:18px 22px;
        }
        .quiz-card .card-body { padding:24px; }
        .quiz-info {
            background:#f2f8f4; border:1px solid #e0eee4;
            border-radius:12px; padding:22px;
        }
        .quiz-info h5,.section-title {
            color:#163b2d; font-weight:800;
        }
        .question-item {
            border:1px solid #e8ece9; border-radius:12px;
            padding:20px; margin-bottom:16px;
        }
        .question-number { color:#087f5b; font-weight:800; }
        .option-row {
            background:#f8faf9; border:1px solid #edf0ed;
            border-radius:9px; padding:12px 14px; margin-bottom:10px;
        }
        .form-label { color:#263b30; }
        .btn-success { background:#087f5b; border-color:#087f5b; }
        .btn-success:hover { background:#066b4c; border-color:#066b4c; }
        .type-panel {
            background:#f8faf9; border:1px solid #e8ece9;
            border-radius:12px; padding:20px;
        }
        .word-help { font-size:13px; color:#718096; }
        .word-list-display {
            display:flex; flex-wrap:wrap; gap:8px;
        }
        .word-chip {
            background:#e8f5ed; color:#087f5b;
            border-radius:20px; padding:6px 12px;
            font-size:13px; font-weight:700;
        }
        .pdf-upload {
            border:2px dashed #b8d9c5;
            background:#f5faf6;
            border-radius:12px;
            padding:20px;
        }
        @media(max-width:768px) {
            .quiz-actions { margin-top:15px; width:100%; }
            .quiz-actions a { flex:1; }
            .quiz-card .card-body { padding:17px; }
        }
    </style>

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div class="quiz-heading">
            <h3 class="mb-1">Kelola Soal Kuis</h3>
            <p class="mb-0">Tambahkan dan kelola pertanyaan untuk kuis.</p>
        </div>

        <div class="d-flex gap-2 quiz-actions">
            <a href="{{ route('guru.quizzes.generator', $quiz->id) }}" class="btn btn-success">
                <i class="bi bi-magic"></i> Generator Kuis AI
            </a>
            <a href="{{ route('guru.quizzes.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong><i class="bi bi-exclamation-circle me-2"></i>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI KUIS --}}
    <div class="quiz-card card">
        <div class="card-body">
            <div class="quiz-info">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <h5 class="mb-2">{{ $quiz->title }}</h5>
                        <p class="text-muted mb-2">
                            {{ $quiz->description ?: 'Tidak ada deskripsi kuis.' }}
                        </p>
                        <span class="badge bg-primary rounded-pill">
                            <i class="bi bi-list-check me-1"></i>
                            {{ $questions->count() }} Soal
                        </span>
                    </div>
                    <i class="bi bi-journal-check fs-1 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM TAMBAH SOAL --}}
    <div class="quiz-card card">
        <div class="card-header">
            <h5 class="section-title mb-0">
                <i class="bi bi-plus-circle me-2"></i>Tambah Pertanyaan Manual
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('guru.quizzes.questions.store', $quiz->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- PENGATURAN SOAL --}}
                <div class="type-panel mb-4">
                    <h6 class="fw-bold text-success mb-3">
                        <i class="bi bi-gear me-2"></i>Pengaturan Soal
                    </h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Soal</label>
                            <select name="question_type" id="question_type" class="form-select" required>
                                <option value="multiple_choice" {{ old('question_type', 'multiple_choice') == 'multiple_choice' ? 'selected' : '' }}>Pilihan Ganda</option>
                                <option value="essay" {{ old('question_type') == 'essay' ? 'selected' : '' }}>Esai</option>
                                <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>Benar atau Salah</option>
                                <option value="word_search" {{ old('question_type') == 'word_search' ? 'selected' : '' }}>Cari Kata</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Poin Pertanyaan</label>
                            <input type="number"
                                   name="points"
                                   class="form-control"
                                   min="1"
                                   value="{{ old('points', 20) }}"
                                   required>
                        </div>
                    </div>

                    <hr>

                    {{-- UPLOAD PDF --}}
                    <div class="pdf-upload">
                        <h6 class="fw-bold text-success mb-2">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Unggah Materi atau Modul PDF
                        </h6>

                        <p class="text-muted small mb-3">
                            Guru dapat mengunggah PDF sebagai bahan materi pendukung kuis.
                        </p>

                        <input type="file"
                               name="material_pdf"
                               id="material_pdf"
                               class="form-control"
                               accept=".pdf,application/pdf">

                        <small class="text-muted d-block mt-2">
                            Format PDF, maksimal 10 MB. Opsional.
                        </small>
                    </div>
                </div>

                {{-- PERTANYAAN --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Pertanyaan / Instruksi</label>
                    <textarea name="question"
                              class="form-control"
                              rows="3"
                              placeholder="Tuliskan pertanyaan atau instruksi di sini..."
                              required>{{ old('question') }}</textarea>
                </div>

                {{-- PILIHAN GANDA --}}
                <div id="multipleChoiceFields" class="type-panel mt-3">
                    <h6 class="fw-bold text-success mb-2">
                        <i class="bi bi-ui-checks me-2"></i>Pilihan Jawaban
                    </h6>
                    <p class="text-muted small">
                        Isi pilihan jawaban dan tentukan satu jawaban yang benar.
                    </p>

                    @foreach(['A','B','C','D'] as $index => $label)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilihan {{ $label }}</label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold">{{ $label }}</span>
                                <input type="hidden" name="options[{{ $index }}][label]" value="{{ $label }}">
                                <input type="text"
                                       name="options[{{ $index }}][text]"
                                       class="form-control option-text"
                                       value="{{ old('options.'.$index.'.text') }}"
                                       placeholder="Masukkan jawaban pilihan {{ $label }}">
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input correct-option"
                                       type="radio"
                                       name="correct_option"
                                       value="{{ $index }}"
                                       {{ old('correct_option', '0') == (string)$index ? 'checked' : '' }}>
                                <label class="form-check-label text-muted small">
                                    Jadikan jawaban benar
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ESAI --}}
                <div id="essayFields" class="type-panel mt-3">
                    <h6 class="fw-bold text-success mb-2">
                        <i class="bi bi-pencil-square me-2"></i>Pertanyaan Esai
                    </h6>
                    <p class="text-muted mb-0">
                        Siswa akan menjawab pertanyaan menggunakan teks. Jawaban esai dinilai oleh guru.
                    </p>
                </div>

                {{-- BENAR ATAU SALAH --}}
                <div id="trueFalseFields" class="type-panel mt-3">
                    <h6 class="fw-bold text-success mb-3">
                        <i class="bi bi-check2-circle me-2"></i>Kunci Jawaban Benar atau Salah
                    </h6>

                    <label class="form-label fw-semibold">Pilih jawaban yang benar:</label>

                    <div class="d-flex gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input true-false-input"
                                   type="radio"
                                   name="correct_answer"
                                   id="answerTrue"
                                   value="Benar"
                                   {{ old('correct_answer', 'Benar') == 'Benar' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="answerTrue">Benar</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input true-false-input"
                                   type="radio"
                                   name="correct_answer"
                                   id="answerFalse"
                                   value="Salah"
                                   {{ old('correct_answer') == 'Salah' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="answerFalse">Salah</label>
                        </div>
                    </div>
                </div>

                {{-- CARI KATA --}}
                <div id="wordSearchFields" class="type-panel mt-3">
                    <h6 class="fw-bold text-success mb-2">
                        <i class="bi bi-grid-3x3-gap me-2"></i>Pengaturan Permainan Cari Kata
                    </h6>

                    <p class="text-muted small">
                        Masukkan kata-kata yang harus ditemukan siswa. Sistem akan membuat kotak huruf secara otomatis.
                    </p>

                    <label class="form-label fw-semibold">Daftar Kata</label>

                    <textarea name="word_list"
                              id="word_list"
                              class="form-control"
                              rows="6"
                              placeholder="Contoh:&#10;KOMPUTER&#10;INTERNET&#10;KEYBOARD&#10;MOUSE">{{ old('word_list') }}</textarea>

                    <div class="word-help mt-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Masukkan minimal 2 kata, satu kata per baris. Bisa juga dipisahkan dengan koma. Maksimal 12 karakter per kata.
                    </div>

                    <div class="mt-3">
                        <strong class="small text-muted">Pratinjau daftar kata:</strong>
                        <div id="wordPreview" class="word-list-display mt-2"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan Pertanyaan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR SOAL --}}
    <div class="quiz-card card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="section-title mb-0">
                <i class="bi bi-card-list me-2"></i>Daftar Pertanyaan
            </h5>
            <span class="badge bg-primary rounded-pill">{{ $questions->count() }} Soal</span>
        </div>

        <div class="card-body">
            @forelse($questions as $index => $question)
                <div class="question-item">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div class="flex-grow-1">
                            <div class="question-number mb-2">SOAL {{ $index + 1 }}</div>
                            <p class="fw-semibold mb-3">{{ $question->question }}</p>

                            @php
                                $typeLabels = [
                                    'multiple_choice' => 'Pilihan Ganda',
                                    'essay' => 'Esai',
                                    'true_false' => 'Benar atau Salah',
                                    'word_search' => 'Cari Kata',
                                ];
                            @endphp

                            <span class="badge bg-info text-dark rounded-pill">
                                {{ $typeLabels[$question->question_type] ?? $question->question_type }}
                            </span>
                            <span class="badge bg-secondary rounded-pill">
                                {{ $question->points }} Poin
                            </span>
                        </div>

                        <form action="{{ route('guru.questions.destroy', $question->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>

                    {{-- DETAIL PILIHAN GANDA DAN BENAR SALAH --}}
                    @if(in_array($question->question_type, ['multiple_choice', 'true_false']))
                        <hr>
                        <h6 class="fw-bold small text-muted mb-3">PILIHAN JAWABAN</h6>

                        @foreach($question->options as $option)
                            <div class="option-row d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <strong>{{ $option->option_label }}.</strong>
                                    {{ $option->option_text }}
                                </div>

                                @if($option->is_correct)
                                    <span class="badge bg-success rounded-pill">
                                        <i class="bi bi-check-circle me-1"></i>Benar
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    {{-- DETAIL CARI KATA --}}
                    @if($question->question_type === 'word_search')
                        @php
                            $gameData = $question->game_data ?? [];
                            $words = $gameData['words'] ?? [];
                        @endphp

                        <hr>
                        <h6 class="fw-bold small text-muted mb-3">KATA YANG HARUS DICARI</h6>

                        <div class="word-list-display">
                            @foreach($words as $word)
                                <span class="word-chip">{{ $word }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-clipboard-x fs-1 text-muted"></i>
                    <h6 class="fw-bold mt-3">Belum Ada Pertanyaan</h6>
                    <p class="text-muted mb-0">
                        Tambahkan pertanyaan melalui formulir di atas.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const questionType = document.getElementById('question_type');

    const panels = {
        multiple_choice: document.getElementById('multipleChoiceFields'),
        essay: document.getElementById('essayFields'),
        true_false: document.getElementById('trueFalseFields'),
        word_search: document.getElementById('wordSearchFields')
    };

    function togglePanel(panel, visible) {
        panel.style.display = visible ? 'block' : 'none';

        panel.querySelectorAll('input, textarea, select').forEach(function (field) {
            field.disabled = !visible;

            if (field.classList.contains('option-text')) {
                field.required = visible;
            }

            if (field.classList.contains('true-false-input')) {
                field.required = visible;
            }

            if (field.id === 'word_list') {
                field.required = visible;
            }
        });
    }

    function updateFields() {
        Object.keys(panels).forEach(function (type) {
            togglePanel(panels[type], questionType.value === type);
        });
    }

    questionType.addEventListener('change', updateFields);
    updateFields();

    // Pratinjau kata Cari Kata
    const wordList = document.getElementById('word_list');
    const wordPreview = document.getElementById('wordPreview');

    function updateWordPreview() {
        const words = wordList.value
            .split(/[\n,;]+/)
            .map(word => word.trim().toUpperCase().replace(/[^A-Z0-9]/g, ''))
            .filter((word, index, array) => word.length > 0 && array.indexOf(word) === index);

        wordPreview.innerHTML = '';

        if (words.length === 0) {
            wordPreview.innerHTML = '<span class="text-muted small">Belum ada kata.</span>';
            return;
        }

        words.forEach(function (word) {
            const chip = document.createElement('span');
            chip.className = 'word-chip';
            chip.textContent = word;
            wordPreview.appendChild(chip);
        });
    }

    wordList.addEventListener('input', updateWordPreview);
    updateWordPreview();

    // Validasi ukuran PDF di browser
    const pdfInput = document.getElementById('material_pdf');

    pdfInput.addEventListener('change', function () {
        if (this.files.length && this.files[0].size > 10 * 1024 * 1024) {
            alert('Ukuran PDF maksimal 10 MB.');
            this.value = '';
        }
    });
});
</script>
@endsection
