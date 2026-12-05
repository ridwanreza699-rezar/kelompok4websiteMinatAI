@extends('layouts.app')

@section('title', 'Kelola Kuis')

@section('content')

<style>
    .quiz-page { padding-bottom: 35px; }
    .quiz-heading { margin-bottom: 25px; }
    .quiz-heading h3 { font-weight: 800; color: #163b2d; letter-spacing: -.5px; }
    .quiz-heading p { color: #718096; margin-bottom: 0; }

    .method-card {
        background: #fff; border: 1px solid #e8eee9;
        border-radius: 20px; padding: 25px; height: 100%;
        transition: all .25s ease; box-shadow: 0 5px 20px rgba(20,60,40,.04);
    }
    .method-card:hover { transform: translateY(-5px); box-shadow: 0 12px 28px rgba(20,60,40,.09); }
    .manual-card { border-top: 4px solid #16a36a; }
    .ai-card { border-top: 4px solid #3978e8; }

    .method-illustration {
        width: 100%; height: 190px; object-fit: contain;
        display: block; margin: 0 auto 18px; border-radius: 14px;
    }
    .method-card h5 { font-weight: 800; color: #263b32; margin-bottom: 9px; }
    .method-description { color: #718096; font-size: 14px; line-height: 1.7; min-height: 48px; }

    .method-tag {
        display: inline-block; border-radius: 30px; padding: 7px 13px;
        font-size: 12px; font-weight: 700; margin-bottom: 18px;
    }
    .manual-tag { background: #e5f7ed; color: #138451; }
    .ai-tag { background: #e8f0ff; color: #2865d9; }

    .type-title { font-size: 12px; font-weight: 800; color: #53665b; margin-bottom: 10px; }
    .type-list { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
    .type-item { background: #f3f7f4; color: #496052; border-radius: 8px; padding: 7px 10px; font-size: 11px; font-weight: 600; }

    .btn-manual {
        background: #168653; color: white; border-radius: 10px;
        padding: 11px 18px; font-weight: 700; border: none;
    }
    .btn-manual:hover { background: #106b41; color: white; }
    .btn-ai {
        background: #2869dc; color: white; border-radius: 10px;
        padding: 11px 18px; font-weight: 700; border: none;
    }
    .btn-ai:hover { background: #1e52b2; color: white; }

    .section-card {
        background: #fff; border: 1px solid #e8eee9;
        border-radius: 18px; padding: 24px; margin-top: 25px;
        box-shadow: 0 5px 20px rgba(20,60,40,.035);
        scroll-margin-top: 25px;
    }
    .section-title { font-weight: 800; color: #263b32; margin-bottom: 5px; }
    .section-subtitle { color: #87948b; font-size: 13px; }
    .form-label { font-weight: 700; font-size: 13px; color: #405348; }

    .form-control, .form-select {
        border: 1px solid #dfe8e1; border-radius: 10px; padding: 11px 13px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #168653; box-shadow: 0 0 0 3px rgba(22,134,83,.10);
    }

    .quiz-table th { background: #f4f8f5; color: #52655a; font-size: 12px; white-space: nowrap; padding: 14px; }
    .quiz-table td { vertical-align: middle; padding: 14px; font-size: 13px; }
    .empty-state { text-align: center; padding: 35px 15px; color: #87948b; }
    .empty-state i { font-size: 35px; color: #a9c7b4; margin-bottom: 12px; }
    .ai-info { background: #f5f8ff; border: 1px solid #dce7ff; border-radius: 13px; padding: 15px; }
    .pdf-info { background: #f0faf4; border: 1px solid #d6efdf; border-radius: 12px; padding: 13px; }
    .btn-action { border-radius: 8px; font-size: 12px; font-weight: 700; padding: 7px 10px; }

    .manual-question {
        border: 1px solid #dce9df;
        border-radius: 13px;
        overflow: hidden;
    }
    .manual-question .card-header { padding: 13px 16px; }
    .manual-question .card-body { padding: 18px; }
    .question-type-label { color: #168653; font-size: 12px; font-weight: 700; }

    @media (max-width: 767px) {
        .method-card { padding: 19px; }
        .section-card { padding: 17px; }
        .method-illustration { height: 155px; }
    }
</style>

<div class="container-fluid quiz-page">

    {{-- HEADER --}}
    <div class="quiz-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3><i class="fas fa-clipboard-list me-2 text-success"></i>Kelola Kuis</h3>
            <p>Buat, kelola, dan publikasikan kuis pembelajaran untuk siswa.</p>
        </div>
        <span class="badge rounded-pill bg-light text-success border px-3 py-2">
            <i class="fas fa-graduation-cap me-1"></i> Area Guru
        </span>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PILIHAN MEMBUAT KUIS --}}
    <div class="row g-4">

        {{-- KUIS MANUAL --}}
        <div class="col-lg-6">
            <div class="method-card manual-card">
                <img src="{{ asset('images/quiz-manual.png') }}"
                     alt="Ilustrasi membuat kuis manual" class="method-illustration">

                <h5>Buat Kuis Manual</h5>
                <p class="method-description">
                    Guru menulis pertanyaan, pilihan jawaban, dan kunci jawaban sendiri.
                </p>

                <span class="method-tag manual-tag">
                    <i class="fas fa-user-edit me-1"></i> Input sendiri
                </span>

                <div class="type-title">JENIS SOAL TERSEDIA</div>
                <div class="type-list">
                    <span class="type-item">Pilihan Ganda</span>
                    <span class="type-item">Esai</span>
                    <span class="type-item">Benar atau Salah</span>
                </div>

                <a href="#formBuatKuis" class="btn btn-manual w-100">
                    <i class="fas fa-plus me-2"></i> Buat Kuis Manual
                </a>
            </div>
        </div>

        {{-- KUIS AI --}}
        <div class="col-lg-6">
            <div class="method-card ai-card">
                <img src="{{ asset('images/quiz-ai-gemini.png') }}"
                     alt="Ilustrasi Gemini AI" class="method-illustration">

                <h5>Buat Kuis dengan AI</h5>
                <p class="method-description">
                    Buat kuis dan soal secara otomatis menggunakan Gemini AI berdasarkan materi atau PDF.
                </p>

                <span class="method-tag ai-tag">
                    <i class="fas fa-robot me-1"></i> Otomatis dengan AI
                </span>

                <div class="type-title">JENIS SOAL TERSEDIA</div>
                <div class="type-list">
                    <span class="type-item">Pilihan Ganda</span>
                    <span class="type-item">Esai</span>
                    <span class="type-item">Benar atau Salah</span>
                    <span class="type-item">Cari Kata</span>
                </div>

                <a href="#formBuatKuisAI" class="btn btn-ai w-100">
                    <i class="fas fa-sparkles me-2"></i> Buat Kuis dengan AI
                </a>
            </div>
        </div>
    </div>

    {{-- FORM KUIS MANUAL --}}
    <div class="section-card" id="formBuatKuis">

        <div class="d-flex align-items-center mb-4">
            <div class="method-tag manual-tag mb-0 me-3"><i class="fas fa-plus"></i></div>
            <div>
                <h5 class="section-title">Buat Kuis Manual</h5>
                <p class="section-subtitle mb-0">Isi informasi kuis, unggah PDF, dan tambahkan soal.</p>
            </div>
        </div>

        <form action="{{ route('guru.quizzes.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Judul Kuis</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Kuis Dasar Informatika" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="class_name" class="form-control"
                           value="{{ old('class_name') }}"
                           placeholder="Contoh: Kelas VII" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Tuliskan deskripsi atau tujuan kuis...">{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Durasi (menit)</label>
                    <input type="number" name="duration" class="form-control"
                           min="1" max="300" value="{{ old('duration', 30) }}">
                </div>

                <div class="col-12">
                    <hr>
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-file-pdf me-2 text-danger"></i>Materi Pembelajaran
                    </h6>

                    <div class="pdf-info mb-3">
                        <div class="fw-bold text-success mb-1">Upload Materi PDF</div>
                        <small class="text-muted">
                            Unggah modul atau materi pendukung kuis manual. Maksimal 10 MB.
                        </small>
                    </div>

                    <label class="form-label">Pilih File PDF (Opsional)</label>
                    <input type="file" name="material_pdf" id="manualMaterialPdf"
                           class="form-control" accept=".pdf,application/pdf">
                    <div id="manualPdfInfo" class="small mt-2 text-success"></div>
                </div>
            </div>

            <hr class="my-4">

            {{-- TAMBAH SOAL MANUAL --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="section-title">
                        <i class="fas fa-list-check text-success me-2"></i>Daftar Soal
                    </h5>
                    <p class="section-subtitle mb-0">
                        Tambahkan soal pilihan ganda, esai, atau benar/salah.
                    </p>
                </div>

                <button type="button" class="btn btn-outline-success" id="addQuestion">
                    <i class="fas fa-plus me-1"></i> Tambah Soal
                </button>
            </div>

            <div id="manualQuestions"></div>

            {{-- TEMPLATE SOAL --}}
            <template id="manualQuestionTemplate">
                <div class="card manual-question mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <strong class="question-number">Soal</strong>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-question">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Pertanyaan</label>
                                <textarea class="form-control" data-field="question"
                                          rows="3" required
                                          placeholder="Tuliskan pertanyaan..."></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Jenis Soal</label>
                                <select class="form-select question-type" data-field="question_type">
                                    <option value="multiple_choice">Pilihan Ganda</option>
                                    <option value="essay">Esai</option>
                                    <option value="true_false">Benar atau Salah</option>
                                </select>

                                <label class="form-label mt-3">Poin</label>
                                <input type="number" class="form-control"
                                       data-field="points" value="20"
                                       min="1" max="100" required>
                            </div>
                        </div>

                        {{-- PILIHAN GANDA --}}
                        <div class="field-multiple_choice mt-3">
                            <hr>
                            <label class="form-label">Pilihan Jawaban</label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input class="form-control option-input" data-field="option_a"
                                           placeholder="A. Pilihan jawaban A">
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control option-input" data-field="option_b"
                                           placeholder="B. Pilihan jawaban B">
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control option-input" data-field="option_c"
                                           placeholder="C. Pilihan jawaban C">
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control option-input" data-field="option_d"
                                           placeholder="D. Pilihan jawaban D">
                                </div>
                            </div>

                            <label class="form-label mt-3">Kunci Jawaban</label>
                            <select class="form-select answer-input" data-field="answer_key">
                                <option value="">Pilih jawaban benar</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                        {{-- ESAI --}}
                        <div class="field-essay mt-3 d-none">
                            <hr>
                            <label class="form-label">Pedoman/Kunci Jawaban (Opsional)</label>
                            <textarea class="form-control answer-input"
                                      data-field="answer_key" rows="3"
                                      placeholder="Tuliskan pedoman jawaban esai..."></textarea>
                        </div>

                        {{-- BENAR SALAH --}}
                        <div class="field-true_false mt-3 d-none">
                            <hr>
                            <label class="form-label">Kunci Jawaban</label>
                            <select class="form-select answer-input" data-field="answer_key">
                                <option value="">Pilih jawaban</option>
                                <option value="Benar">Benar</option>
                                <option value="Salah">Salah</option>
                            </select>
                        </div>
                    </div>
                </div>
            </template>

            <div class="mt-4">
                <button type="submit" class="btn btn-manual px-4">
                    <i class="fas fa-save me-2"></i>Simpan Kuis dan Soal
                </button>
            </div>
        </form>
    </div>

    {{-- FORM KUIS AI - CARI KATA TETAP ADA --}}
    <div class="section-card" id="formBuatKuisAI">

        <div class="d-flex align-items-center mb-4">
            <div class="method-tag ai-tag mb-0 me-3">
                <i class="fas fa-wand-magic-sparkles"></i>
            </div>
            <div>
                <h5 class="section-title">Buat Kuis dengan AI</h5>
                <p class="section-subtitle mb-0">
                    Gemini AI membuat soal berdasarkan materi atau PDF yang diunggah.
                </p>
            </div>
        </div>

        <div class="ai-info mb-4">
            <i class="fas fa-info-circle text-primary me-2"></i>
            <small class="text-muted">
                Tempel materi atau unggah modul PDF. Sistem akan membaca isi PDF
                secara otomatis dan mengirimkan materinya ke Gemini AI.
                Maksimal ukuran PDF 10 MB.
            </small>
        </div>

        <form action="{{ route('guru.quizzes.generator.new') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Judul Kuis</label>
                    <input type="text" name="title" class="form-control"
                           placeholder="Contoh: Kuis Jaringan Komputer"
                           value="{{ old('title') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="class_name" class="form-control"
                           placeholder="Contoh: Kelas VIII"
                           value="{{ old('class_name') }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Tuliskan deskripsi atau tujuan kuis...">{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Durasi (menit)</label>
                    <input type="number" name="duration" class="form-control"
                           min="1" max="300" value="{{ old('duration', 30) }}">
                </div>

                <div class="col-12">
                    <hr>
                    <h6 class="fw-bold text-dark">
                        <i class="fas fa-book-open me-2 text-primary"></i>Materi Pembelajaran
                    </h6>
                </div>

                <div class="col-12">
                    <label class="form-label">Tulis atau Tempel Materi</label>
                    <textarea name="material" class="form-control" rows="6"
                              placeholder="Tempelkan materi pembelajaran di sini...">{{ old('material') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Upload PDF Materi atau Modul (Opsional)</label>
                    <input type="file" name="pdf" class="form-control"
                           accept=".pdf,application/pdf">
                    <small class="text-muted">
                        PDF maksimal 10 MB. Sistem membaca teks di dalam PDF secara otomatis.
                        PDF hasil scan gambar tanpa teks belum didukung.
                    </small>
                </div>

                <div class="col-12">
                    <hr>
                    <h6 class="fw-bold text-dark">
                        <i class="fas fa-list-check me-2 text-primary"></i>Pengaturan Soal
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Soal</label>
                    <select name="question_type" class="form-select" required>
                        <option value="multiple_choice" {{ old('question_type') == 'multiple_choice' ? 'selected' : '' }}>Pilihan Ganda</option>
                        <option value="essay" {{ old('question_type') == 'essay' ? 'selected' : '' }}>Esai</option>
                        <option value="true_false" {{ old('question_type') == 'true_false' ? 'selected' : '' }}>Benar atau Salah</option>
                        <option value="word_search" {{ old('question_type') == 'word_search' ? 'selected' : '' }}>Cari Kata</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah Soal</label>
                    <input type="number" name="total_questions" class="form-control"
                           min="1" max="20" value="{{ old('total_questions', 5) }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Poin per Soal</label>
                    <input type="number" name="points" class="form-control"
                           min="1" max="100" value="{{ old('points', 20) }}" required>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-ai w-100">
                        <i class="fas fa-wand-magic-sparkles me-2"></i>
                        Buat Kuis dengan Gemini AI
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- DAFTAR KUIS --}}
    <div class="section-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="section-title">
                    <i class="fas fa-folder-open text-success me-2"></i>Daftar Kuis Saya
                </h5>
                <p class="section-subtitle mb-0">
                    Semua kuis manual dan kuis dari AI tersimpan di sini.
                </p>
            </div>
            <span class="badge bg-success rounded-pill px-3 py-2">
                {{ $quizzes->total() }} Kuis
            </span>
        </div>

        <div class="table-responsive">
            <table class="table quiz-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Kuis</th>
                        <th>Kelas</th>
                        <th>Durasi</th>
                        <th>Jumlah Soal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quizzes as $index => $quiz)
                        <tr>
                            <td>{{ ($quizzes->firstItem() ?? 1) + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $quiz->title }}</div>
                                <small class="text-muted">
                                    {{ $quiz->description ?? 'Tidak ada deskripsi' }}
                                </small>

                                @if($quiz->material_pdf)
                                    <div class="mt-1">
                                        <a href="{{ asset('storage/' . $quiz->material_pdf) }}"
                                           target="_blank" class="text-danger small">
                                            <i class="fas fa-file-pdf me-1"></i>Lihat Materi PDF
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $quiz->schoolClass?->name ?? $quiz->class_name ?? '-' }}</td>
                            <td>{{ $quiz->duration ?? '-' }} menit</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $quiz->questions_count ?? $quiz->questions()->count() }} soal
                                </span>
                            </td>
                            <td>
                                @if($quiz->is_published)
                                    <span class="badge bg-success">Dipublikasikan</span>
                                @else
                                    <span class="badge bg-warning text-dark">Draft</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('guru.quizzes.questions.index', $quiz->id) }}"
                                       class="btn btn-sm btn-outline-success btn-action">
                                        <i class="fas fa-list-check"></i> Manual
                                    </a>

                                    <a href="{{ route('guru.quizzes.generator', $quiz->id) }}"
                                       class="btn btn-sm btn-outline-primary btn-action">
                                        <i class="fas fa-wand-magic-sparkles"></i> AI
                                    </a>

                                    <form action="{{ route('guru.quizzes.publish', $quiz->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary btn-action">
                                            <i class="fas fa-globe"></i>
                                            {{ $quiz->is_published ? 'Tarik' : 'Terbitkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('guru.quizzes.destroy', $quiz->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kuis ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-clipboard-list d-block"></i>
                                    <h6 class="fw-bold text-dark">Belum Ada Kuis</h6>
                                    <p class="small mb-0">
                                        Silakan buat kuis manual atau buat kuis pertama menggunakan AI.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($quizzes, 'links'))
            <div class="mt-3">{{ $quizzes->links() }}</div>
        @endif
    </div>
</div>

{{-- VALIDASI PDF MANUAL --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('manualMaterialPdf');
    const info = document.getElementById('manualPdfInfo');

    if (input && info) {
        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                info.textContent = '';
                return;
            }

            if (!file.name.toLowerCase().endsWith('.pdf')) {
                alert('File harus berformat PDF.');
                this.value = '';
                info.textContent = '';
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran PDF maksimal 10 MB.');
                this.value = '';
                info.textContent = '';
                return;
            }

            info.textContent = 'PDF dipilih: ' + file.name;
        });
    }
});
</script>

{{-- JAVASCRIPT TAMBAH SOAL MANUAL --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('manualQuestions');
    const template = document.getElementById('manualQuestionTemplate');
    const addButton = document.getElementById('addQuestion');

    if (!container || !template || !addButton) return;

    function updateNames() {
        container.querySelectorAll('.manual-question').forEach((card, index) => {
            card.querySelector('.question-number').textContent = 'Soal ' + (index + 1);

            card.querySelectorAll('[data-field]').forEach(field => {
                field.name = `questions[${index}][${field.dataset.field}]`;
            });
        });
    }

    function updateFields(card) {
        const type = card.querySelector('.question-type').value;

        card.querySelectorAll(
            '.field-multiple_choice, .field-essay, .field-true_false'
        ).forEach(group => {
            group.classList.add('d-none');

            group.querySelectorAll('input, textarea, select').forEach(field => {
                field.disabled = true;
                field.required = false;
            });
        });

        const activeGroup = card.querySelector('.field-' + type);

        if (activeGroup) {
            activeGroup.classList.remove('d-none');

            activeGroup.querySelectorAll('input, textarea, select').forEach(field => {
                field.disabled = false;

                if (field.classList.contains('option-input') ||
                    field.classList.contains('answer-input')) {
                    field.required = true;
                }
            });

            if (type === 'essay') {
                const answer = activeGroup.querySelector('[data-field="answer_key"]');
                if (answer) answer.required = false;
            }
        }

        updateNames();
    }

    function addQuestion() {
        const fragment = template.content.cloneNode(true);
        const card = fragment.querySelector('.manual-question');

        card.querySelector('.remove-question').addEventListener('click', function () {
            card.remove();
            updateNames();
        });

        card.querySelector('.question-type').addEventListener('change', function () {
            updateFields(card);
        });

        container.appendChild(fragment);
        updateFields(container.lastElementChild);
    }

    addButton.addEventListener('click', addQuestion);
    addQuestion();
});
</script>

@endsection
