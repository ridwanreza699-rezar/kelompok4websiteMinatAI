@extends('layouts.app')

@section('title', 'Angket Minat Belajar')

@section('content')

<style>
    .survey-page { padding-bottom: 35px; }
    .survey-heading { margin-bottom: 25px; }
    .survey-heading h3 { color: #163b2d; font-weight: 800; }
    .survey-heading p { color: #718096; margin-bottom: 0; }

    .survey-card {
        background: #fff;
        border: 1px solid #e5eee8;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .survey-card h5 { color: #164b35; font-weight: 750; margin-bottom: 18px; }
    .survey-card label { font-weight: 600; color: #344b40; margin-bottom: 7px; }

    .survey-card .form-control {
        border-radius: 9px;
        padding: 11px 13px;
        border: 1px solid #dce7df;
    }

    .survey-card .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25,135,84,.10);
    }

    .btn-survey {
        background: #087f5b;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 10px 18px;
        font-weight: 650;
    }

    .btn-survey:hover { background: #066b4c; color: #fff; }

    .btn-ai {
        background: #164b35;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        font-weight: 700;
    }

    .btn-ai:hover { background: #0d3827; color: #fff; }

    .survey-table th {
        background: #f0f7f2;
        color: #28533c;
        font-size: 13px;
        white-space: nowrap;
    }

    .survey-table td { vertical-align: middle; }

    .status-active {
        background: #d1fae5;
        color: #065f46;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-inactive {
        background: #f1f5f9;
        color: #475569;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .section-number {
        display: inline-flex;
        width: 27px;
        height: 27px;
        justify-content: center;
        align-items: center;
        background: #d1fae5;
        color: #087f5b;
        border-radius: 8px;
        margin-right: 7px;
        font-weight: 800;
    }

    .form-text { color: #718096; }

    .question-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px;
        border: 1px solid #e5eee8;
        border-radius: 11px;
        margin-bottom: 12px;
        background: #fbfdfb;
    }

    .question-number {
        min-width: 32px;
        height: 32px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 9px;
        background: #d1fae5;
        color: #087f5b;
        font-weight: 800;
    }

    .question-item .form-control { flex: 1; }

    .question-item .btn-remove {
        flex-shrink: 0;
        border-radius: 8px;
        height: 42px;
    }

    .question-counter {
        background: #f0f7f2;
        color: #087f5b;
        padding: 9px 13px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
    }
</style>

<div class="container-fluid survey-page">

    <div class="survey-heading">
        <h3>Angket Minat Belajar</h3>
        <p>Buat, kelola, dan analisis angket minat belajar siswa.</p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 1. ANGKET MANUAL --}}
    <div class="survey-card">
        <h5>
            <span class="section-number">1</span>
            Buat Angket Manual
        </h5>

        <p class="text-muted">
            Isi judul, deskripsi, dan seluruh pernyataan angket secara langsung.
            Nomor pernyataan akan dibuat otomatis oleh sistem.
        </p>

        <form action="{{ route('guru.surveys.store') }}" method="POST" id="manualSurveyForm">
            @csrf

            <div class="mb-3">
                <label>Judul Angket</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Angket Minat Belajar Informatika"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="3"
                    placeholder="Tuliskan tujuan angket..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Jumlah Nomor Angket</label>
                <input
                    type="number"
                    id="questionCount"
                    class="form-control"
                    min="1"
                    max="30"
                    value="{{ old('question_count', is_array(old('questions')) ? count(old('questions')) : 20) }}"
                    required
                >
                <div class="form-text">
                    Tentukan jumlah pernyataan yang ingin dibuat (1–30 nomor).
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <label class="mb-0">Daftar Pernyataan Angket</label>
                <span class="question-counter" id="questionCounter">
                    20 dari 30 pernyataan
                </span>
            </div>

            <div id="questionContainer">
                @php
                    $oldQuestions = old('questions', array_fill(0, 20, ''));
                @endphp

                @foreach($oldQuestions as $index => $question)
                    <div class="question-item">
                        <div class="question-number">{{ $index + 1 }}</div>

                        <input
                            type="text"
                            name="questions[]"
                            class="form-control"
                            value="{{ $question }}"
                            placeholder="Tuliskan pernyataan nomor {{ $index + 1 }}..."
                            maxlength="2000"
                            required
                        >

                        <button
                            type="button"
                            class="btn btn-outline-danger btn-remove"
                            title="Hapus pernyataan"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <button type="button" class="btn btn-outline-success" id="addQuestion">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Pernyataan
                </button>

                <button type="button" class="btn btn-outline-secondary" id="applyCount">
                    Terapkan Jumlah
                </button>
            </div>

            <div class="alert alert-info small">
                <i class="bi bi-info-circle me-1"></i>
                Isi setiap pernyataan sebelum menyimpan. Sistem akan memberikan nomor
                secara otomatis sesuai urutannya.
            </div>

            <button type="submit" class="btn btn-survey">
                <i class="bi bi-check-circle me-1"></i>
                Buat Angket Manual
            </button>
        </form>
    </div>

    {{-- 2. GENERATOR AI --}}
    <div class="survey-card">
        <h5>
            <span class="section-number">2</span>
            Generator Angket AI
        </h5>

        <p class="text-muted">
            Buat pernyataan angket secara otomatis menggunakan Gemini AI berdasarkan materi pembelajaran.
        </p>

        <form
            action="{{ route('guru.surveys.generator') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="mb-3">
                <label>Judul Angket</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Angket Minat Belajar Informatika"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="2"
                    placeholder="Jelaskan tujuan pembuatan angket..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Materi Angket</label>
                <textarea
                    name="material_text"
                    class="form-control"
                    rows="6"
                    placeholder="Ketik atau tempel materi pembelajaran yang akan dijadikan dasar pembuatan pernyataan angket..."
                >{{ old('material_text') }}</textarea>

                <div class="form-text">
                    Masukkan materi minimal 30 karakter jika tidak mengunggah PDF.
                </div>
            </div>

            <div class="mb-3">
                <label>Atau Unggah Materi PDF</label>
                <input
                    type="file"
                    name="material_pdf"
                    class="form-control"
                    accept=".pdf,application/pdf"
                >

                <div class="form-text">
                    Format PDF, maksimal 10 MB. PDF hasil scan tanpa teks belum didukung.
                </div>
            </div>

            <div class="mb-4">
                <label>Jumlah Nomor Angket</label>
                <input
                    type="number"
                    name="question_count"
                    class="form-control"
                    min="1"
                    max="30"
                    value="{{ old('question_count', 10) }}"
                    required
                >

                <div class="form-text">
                    Tentukan jumlah pernyataan yang akan dibuat AI (1–30 nomor).
                </div>
            </div>

            <button type="submit" class="btn btn-ai">
                <i class="bi bi-stars me-1"></i>
                Buat Angket dengan Gemini AI
            </button>
        </form>
    </div>

    {{-- 3. DAFTAR ANGKET --}}
    <div class="survey-card">
        <h5>
            <span class="section-number">3</span>
            Daftar Angket Saya
        </h5>

        <div class="table-responsive">
            <table class="table survey-table table-hover">
                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Judul Angket</th>
                        <th>Jumlah Pertanyaan</th>
                        <th>Status</th>
                        <th width="280">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($surveys as $index => $survey)
                        <tr>
                            <td>{{ $surveys->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $survey->title }}</strong>
                                <div class="small text-muted">
                                    {{ $survey->description ?: 'Tidak ada deskripsi' }}
                                </div>
                            </td>

                            <td>{{ $survey->questions_count }} pertanyaan</td>

                            <td>
                                @if($survey->is_active)
                                    <span class="status-active">Diterbitkan</span>
                                @else
                                    <span class="status-inactive">Draft</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a
                                        href="{{ route('guru.surveys.questions.index', $survey->id) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        Kelola
                                    </a>

                                    <form action="{{ route('guru.surveys.status', $survey->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-sm {{ $survey->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            onclick="return confirm('Yakin ingin mengubah status angket ini?')"
                                        >
                                            {{ $survey->is_active ? 'Nonaktifkan' : 'Terbitkan' }}
                                        </button>
                                    </form>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editSurvey{{ $survey->id }}"
                                    >
                                        <i class="bi bi-gear"></i>
                                    </button>

                                    <form
                                        action="{{ route('guru.surveys.destroy', $survey->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus angket ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada angket. Silakan buat angket manual atau gunakan Generator AI.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $surveys->links() }}
        </div>
    </div>

    {{-- MODAL EDIT --}}
    @foreach($surveys as $survey)
        <div class="modal fade" id="editSurvey{{ $survey->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('guru.surveys.update', $survey->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Angket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Judul Angket</label>
                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    value="{{ $survey->title }}"
                                    maxlength="255"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label>Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3">{{ $survey->description }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-survey">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('questionContainer');
    const countInput = document.getElementById('questionCount');
    const counter = document.getElementById('questionCounter');
    const addButton = document.getElementById('addQuestion');
    const applyButton = document.getElementById('applyCount');
    const form = document.getElementById('manualSurveyForm');
    const maxQuestions = 30;

    function updateNumbers() {
        const items = container.querySelectorAll('.question-item');

        items.forEach((item, index) => {
            item.querySelector('.question-number').textContent = index + 1;

            const input = item.querySelector('input[name="questions[]"]');
            input.placeholder = 'Tuliskan pernyataan nomor ' + (index + 1) + '...';
        });

        countInput.value = items.length;
        counter.textContent = items.length + ' dari ' + maxQuestions + ' pernyataan';

        addButton.disabled = items.length >= maxQuestions;
    }

    function createQuestion(value = '') {
        const item = document.createElement('div');
        item.className = 'question-item';

        const number = document.createElement('div');
        number.className = 'question-number';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'questions[]';
        input.className = 'form-control';
        input.maxLength = 2000;
        input.required = true;
        input.value = value;

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'btn btn-outline-danger btn-remove';
        removeButton.title = 'Hapus pernyataan';
        removeButton.innerHTML = '<i class="bi bi-trash"></i>';

        removeButton.addEventListener('click', function () {
            item.remove();
            updateNumbers();
        });

        item.appendChild(number);
        item.appendChild(input);
        item.appendChild(removeButton);

        container.appendChild(item);
        updateNumbers();
    }

    function applyQuestionCount() {
        let count = parseInt(countInput.value, 10);

        if (isNaN(count) || count < 1) count = 1;
        if (count > maxQuestions) count = maxQuestions;

        const currentItems = Array.from(container.querySelectorAll('.question-item'));

        while (currentItems.length > count) {
            currentItems.pop().remove();
        }

        while (container.querySelectorAll('.question-item').length < count) {
            createQuestion();
        }

        updateNumbers();
    }

    addButton.addEventListener('click', function () {
        const currentCount = container.querySelectorAll('.question-item').length;

        if (currentCount >= maxQuestions) {
            alert('Maksimal 30 pernyataan.');
            return;
        }

        createQuestion();
    });

    applyButton.addEventListener('click', applyQuestionCount);

    countInput.addEventListener('change', applyQuestionCount);

    form.addEventListener('submit', function (event) {
        const inputs = container.querySelectorAll('input[name="questions[]"]');

        if (inputs.length < 1 || inputs.length > maxQuestions) {
            event.preventDefault();
            alert('Jumlah pernyataan harus antara 1 sampai 30.');
            return;
        }

        let emptyFound = false;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                emptyFound = true;
            }
        });

        if (emptyFound) {
            event.preventDefault();
            alert('Semua kolom pernyataan harus diisi terlebih dahulu.');
        }
    });

    // Tombol hapus untuk pernyataan bawaan dari old input
    container.querySelectorAll('.btn-remove').forEach(button => {
        button.addEventListener('click', function () {
            button.closest('.question-item').remove();
            updateNumbers();
        });
    });

    updateNumbers();
});
</script>

@endsection
