@extends('layouts.app')

@section('title', 'Kelola Pertanyaan Angket')

@section('content')

<style>
    .question-page {
        padding-bottom: 35px;
    }

    .question-header h3 {
        font-weight: 800;
        color: #164b35;
    }

    .question-header p {
        color: #718096;
    }

    .question-card {
        border: 1px solid #e5eee8;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .question-card .card-body {
        padding: 24px;
    }

    .question-card h5 {
        color: #164b35;
        font-weight: 750;
    }

    .question-page .form-control,
    .question-page .form-select {
        border-radius: 9px;
        padding: 10px 12px;
        border-color: #dce7df;
    }

    .question-item {
        border: 1px solid #e5eee8;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 15px;
        background: #fff;
    }

    .question-number {
        color: #087f5b;
        font-weight: 800;
        font-size: 13px;
    }

    .question-text {
        color: #263b30;
        font-weight: 600;
        margin: 8px 0 12px;
    }

    .question-category {
        background: #e0f2fe;
        color: #075985;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .question-active {
        background: #d1fae5;
        color: #065f46;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .question-inactive {
        background: #f1f5f9;
        color: #475569;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .likert-item {
        height: 100%;
        border: 1px solid #e5eee8;
        border-radius: 11px;
        padding: 15px 8px;
        text-align: center;
    }

    .likert-item h4 {
        color: #087f5b;
        font-weight: 800;
    }

    .btn-green {
        background: #087f5b;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 10px 17px;
        font-weight: 650;
    }

    .btn-green:hover {
        background: #066b4c;
        color: white;
    }
</style>

<div class="container-fluid question-page">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div class="question-header">
            <h3>Kelola Pertanyaan Angket</h3>
            <p class="mb-0">{{ $survey->title }}</p>
        </div>

        <a href="{{ route('guru.surveys.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Informasi Angket --}}
    <div class="question-card card border-0 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="mb-2">{{ $survey->title }}</h5>
                    <p class="text-muted mb-0">
                        {{ $survey->description ?: 'Tidak ada deskripsi angket.' }}
                    </p>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-primary p-2">
                        {{ $questions->count() }} Total Pertanyaan
                    </span>

                    <span class="badge bg-success p-2">
                        {{ $questions->where('is_active', true)->count() }} Pertanyaan Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tambah Pertanyaan Manual --}}
    <div class="question-card card border-0 mb-4">
        <div class="card-body">

            <h5 class="mb-3">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Pertanyaan Manual
            </h5>

            <form
                action="{{ route('guru.surveys.questions.store', $survey->id) }}"
                method="POST"
            >
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pernyataan Angket
                    </label>

                    <textarea
                        name="question"
                        class="form-control"
                        rows="3"
                        maxlength="2000"
                        placeholder="Contoh: Saya tertarik mempelajari mata pelajaran Informatika."
                        required
                    >{{ old('question') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Aspek Minat
                    </label>

                    <select name="category" class="form-select">
                        <option value="">Pilih aspek minat</option>

                        @foreach([
                            'Ketertarikan',
                            'Motivasi',
                            'Perhatian',
                            'Keaktifan',
                            'Kreativitas'
                        ] as $category)
                            <option
                                value="{{ $category }}"
                                @selected(old('category') === $category)
                            >
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-green">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambahkan Pertanyaan
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Pertanyaan --}}
    <div class="question-card card border-0 mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h5 class="mb-0">
                    <i class="bi bi-list-check me-2"></i>
                    Daftar Pertanyaan
                </h5>

                <span class="text-muted small">
                    {{ $questions->count() }} pertanyaan
                </span>
            </div>

            @forelse($questions as $question)

                <div class="question-item">

                    <div class="d-flex justify-content-between flex-wrap gap-3">

                        <div class="flex-grow-1">

                            <div class="question-number">
                                PERTANYAAN {{ $loop->iteration }}
                            </div>

                            <p class="question-text">
                                {{ $question->question }}
                            </p>

                            <div class="d-flex flex-wrap gap-2">
                                <span class="question-category">
                                    {{ $question->category ?: 'Umum' }}
                                </span>

                                @if($question->is_active)
                                    <span class="question-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="question-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                        </div>

                        <div class="d-flex flex-wrap gap-2 align-items-start">

                            {{-- Edit --}}
                            <button
                                class="btn btn-sm btn-outline-primary"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#editQuestion{{ $question->id }}"
                                aria-expanded="false"
                            >
                                <i class="bi bi-pencil-square"></i>
                                Edit
                            </button>

                            {{-- Aktif / Nonaktif --}}
                            <form
                                action="{{ route('guru.survey-questions.status', $question->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="btn btn-sm {{ $question->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                    onclick="return confirm('Yakin ingin mengubah status pertanyaan ini?')"
                                >
                                    {{ $question->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            {{-- Hapus --}}
                            <form
                                action="{{ route('guru.survey-questions.destroy', $question->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </div>

                    {{-- Form Edit --}}
                    <div class="collapse mt-3" id="editQuestion{{ $question->id }}">
                        <div class="border-top pt-3">

                            <form
                                action="{{ route('guru.survey-questions.update', $question->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Pernyataan Angket
                                    </label>

                                    <textarea
                                        name="question"
                                        class="form-control"
                                        rows="3"
                                        maxlength="2000"
                                        required
                                    >{{ $question->question }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Aspek Minat
                                    </label>

                                    <select name="category" class="form-select">
                                        <option value="">Umum</option>

                                        @foreach([
                                            'Ketertarikan',
                                            'Motivasi',
                                            'Perhatian',
                                            'Keaktifan',
                                            'Kreativitas'
                                        ] as $category)
                                            <option
                                                value="{{ $category }}"
                                                @selected($question->category === $category)
                                            >
                                                {{ $category }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-save me-1"></i>
                                    Simpan Perubahan
                                </button>
                            </form>

                        </div>
                    </div>

                </div>

            @empty

                <div class="text-center text-muted py-5">
                    <i class="bi bi-clipboard-plus fs-1"></i>
                    <h6 class="mt-3 fw-bold">Belum Ada Pertanyaan</h6>
                    <p class="mb-0">
                        Tambahkan pertanyaan manual atau buat menggunakan Gemini AI.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- Status Publikasi --}}
    <div class="question-card card border-0 mb-4">
        <div class="card-body">

            <h5 class="mb-3">
                <i class="bi bi-send me-2"></i>
                Publikasi Angket
            </h5>

            <p class="text-muted">
                Angket dapat diterbitkan setelah memiliki minimal satu pertanyaan aktif.
                Siswa dapat mengisi angket yang sudah diterbitkan.
            </p>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    @if($survey->is_active)
                        <span class="badge bg-success p-2">
                            Angket Sudah Diterbitkan
                        </span>
                    @else
                        <span class="badge bg-secondary p-2">
                            Angket Masih Draft
                        </span>
                    @endif
                </div>

                <form
                    action="{{ route('guru.surveys.status', $survey->id) }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="btn {{ $survey->is_active ? 'btn-outline-warning' : 'btn-success' }}"
                        @disabled(!$survey->is_active && $questions->where('is_active', true)->isEmpty())
                        onclick="return confirm('Yakin ingin mengubah status publikasi angket?')"
                    >
                        <i class="bi bi-send me-1"></i>

                        {{ $survey->is_active ? 'Nonaktifkan Angket' : 'Terbitkan Angket' }}
                    </button>
                </form>

            </div>
        </div>
    </div>

    {{-- Skala Likert --}}
    <div class="question-card card border-0">
        <div class="card-body">

            <h5 class="mb-2">
                <i class="bi bi-bar-chart me-2"></i>
                Skala Jawaban Siswa
            </h5>

            <p class="text-muted">
                Setiap pernyataan menggunakan skala Likert 1 sampai 5.
            </p>

            <div class="row g-2">

                @foreach([
                    1 => 'Sangat Tidak Setuju',
                    2 => 'Tidak Setuju',
                    3 => 'Netral',
                    4 => 'Setuju',
                    5 => 'Sangat Setuju'
                ] as $score => $label)

                    <div class="col-6 col-md">
                        <div class="likert-item">
                            <h4>{{ $score }}</h4>
                            <small>{{ $label }}</small>
                        </div>
                    </div>

                @endforeach

            </div>

        </div>
    </div>

</div>

@endsection
