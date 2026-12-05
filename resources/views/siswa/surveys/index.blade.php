@extends('layouts.app')

@section('title', 'Survei Minat Belajar')

@section('content')

<style>
    .survey-page {
        padding-bottom: 35px;
    }

    .survey-heading {
        margin-bottom: 25px;
    }

    .survey-heading h3 {
        color: #163b2d;
        font-weight: 800;
    }

    .survey-heading p {
        color: #718096;
    }

    .survey-card {
        background: #fff;
        border: 1px solid #e5eee8;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
    }

    .survey-title {
        color: #164b35;
        font-weight: 750;
    }

    .survey-description {
        color: #718096;
    }

    .question-item {
        padding: 18px;
        border: 1px solid #e5eee8;
        border-radius: 12px;
        margin-bottom: 18px;
        background: #fbfdfb;
    }

    .question-text {
        color: #263f32;
        font-weight: 650;
        margin-bottom: 14px;
    }

    .form-check {
        margin-bottom: 9px;
    }

    .form-check-label {
        color: #46594d;
    }

    .btn-submit-survey {
        background: #087f5b;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 10px 20px;
        font-weight: 650;
    }

    .btn-submit-survey:hover {
        background: #066b4c;
        color: #fff;
    }

    .status-done {
        display: inline-block;
        background: #d1fae5;
        color: #065f46;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-pending {
        display: inline-block;
        background: #fef3c7;
        color: #92400e;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .survey-info {
        color: #718096;
        font-size: 13px;
    }
</style>

<div class="container-fluid survey-page">

    <div class="survey-heading">
        <h3>Survei Minat Belajar</h3>
        <p>
            Jawab setiap pernyataan sesuai dengan minat dan kebiasaan belajarmu.
        </p>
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

    @forelse($surveys as $survey)

        @php
            $activeQuestions = $survey->questions
                ->where('is_active', true)
                ->sortBy('question_order');
        @endphp

        <div class="survey-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                <div>
                    <h5 class="survey-title mb-2">
                        {{ $survey->title }}
                    </h5>

                    <p class="survey-description mb-2">
                        {{ $survey->description ?: 'Tidak ada deskripsi angket.' }}
                    </p>

                    <div class="survey-info">
                        <i class="bi bi-list-check me-1"></i>
                        {{ $activeQuestions->count() }} pernyataan
                    </div>
                </div>

                <div>
                    @if($survey->has_answered)
                        <span class="status-done">
                            <i class="bi bi-check-circle me-1"></i>
                            Sudah Diisi
                        </span>
                    @else
                        <span class="status-pending">
                            <i class="bi bi-clock me-1"></i>
                            Belum Diisi
                        </span>
                    @endif
                </div>

            </div>

            <hr>

            @if($activeQuestions->isNotEmpty())

                <form
                    action="{{ route('siswa.surveys.submit', $survey->id) }}"
                    method="POST"
                >
                    @csrf

                    @php
                        $options = [
                            1 => 'Sangat Tidak Setuju',
                            2 => 'Tidak Setuju',
                            3 => 'Netral',
                            4 => 'Setuju',
                            5 => 'Sangat Setuju',
                        ];
                    @endphp

                    @foreach($activeQuestions as $question)

                        <div class="question-item">

                            <p class="question-text">
                                {{ $loop->iteration }}.
                                {{ $question->question }}
                            </p>

                            @if($question->category)
                                <div class="small text-muted mb-3">
                                    Kategori: {{ $question->category }}
                                </div>
                            @endif

                            @foreach($options as $value => $label)

                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="answers[{{ $question->id }}]"
                                        id="question{{ $question->id }}_{{ $value }}"
                                        value="{{ $value }}"
                                        required
                                    >

                                    <label
                                        class="form-check-label"
                                        for="question{{ $question->id }}_{{ $value }}"
                                    >
                                        {{ $value }}. {{ $label }}
                                    </label>
                                </div>

                            @endforeach

                        </div>

                    @endforeach

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Pilih satu jawaban untuk setiap pernyataan.
                        </small>

                        <button
                            type="submit"
                            class="btn btn-submit-survey"
                            onclick="return confirm('Apakah kamu yakin ingin mengirim jawaban angket ini?')"
                        >
                            <i class="bi bi-send me-1"></i>
                            {{ $survey->has_answered ? 'Kirim Ulang Jawaban' : 'Kirim Jawaban' }}
                        </button>

                    </div>

                </form>

            @else

                <div class="alert alert-warning mb-0">
                    Belum ada pernyataan aktif pada angket ini.
                </div>

            @endif

        </div>

    @empty

        <div class="survey-card text-center py-5">

            <i class="bi bi-clipboard-check fs-1 text-muted"></i>

            <h5 class="mt-3 fw-bold">Belum Ada Survei</h5>

            <p class="text-muted mb-0">
                Belum ada angket minat belajar yang diterbitkan oleh guru.
            </p>

        </div>

    @endforelse

    {{-- PAGINATION --}}
    @if($surveys->hasPages())
        <div class="mt-3">
            {{ $surveys->links() }}
        </div>
    @endif

</div>

@endsection
