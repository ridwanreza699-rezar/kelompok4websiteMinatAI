@extends('layouts.app')

@section('title', 'Hasil Analisis Minat Belajar')

@section('content')

<style>
    .interest-page {
        padding-bottom: 35px;
    }

    .interest-heading h3 {
        color: #163b2d;
        font-weight: 800;
    }

    .interest-heading p {
        color: #718096;
    }

    .summary-card,
    .result-card {
        background: #fff;
        border: 1px solid #e5eee8;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
    }

    .summary-card {
        padding: 22px;
        height: 100%;
    }

    .summary-label {
        color: #718096;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .summary-value {
        color: #087f5b;
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 0;
    }

    .result-card {
        padding: 24px;
        height: 100%;
    }

    .result-title {
        color: #164b35;
        font-weight: 750;
    }

    .result-percentage {
        color: #087f5b;
        font-size: 34px;
        font-weight: 800;
    }

    .progress {
        height: 11px;
        border-radius: 20px;
        background: #e8f1eb;
    }

    .progress-bar {
        border-radius: 20px;
        background: #087f5b;
    }

    .category-badge {
        display: inline-block;
        background: #d1fae5;
        color: #065f46;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .result-info {
        color: #718096;
        font-size: 13px;
    }

    .empty-card {
        background: #fff;
        border: 1px solid #e5eee8;
        border-radius: 16px;
        padding: 50px 20px;
        text-align: center;
    }
</style>

<div class="container-fluid interest-page">

    <div class="interest-heading mb-4">
        <h3>Hasil Analisis Minat Belajar</h3>
        <p>
            Berikut hasil analisis berdasarkan jawaban angket minat belajar yang telah kamu kirim.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($results->count() > 0)

        @php
            $totalResults = $results->count();

            $averagePercentage = $results->avg('percentage') ?? 0;

            $highestResult = $results->sortByDesc('percentage')->first();
        @endphp

        {{-- RINGKASAN --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="summary-card">
                    <p class="summary-label">
                        <i class="bi bi-clipboard-check me-1"></i>
                        Angket Selesai
                    </p>
                    <h3 class="summary-value">
                        {{ $totalResults }}
                    </h3>
                    <small class="text-muted">Jumlah angket yang telah diisi</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <p class="summary-label">
                        <i class="bi bi-graph-up-arrow me-1"></i>
                        Rata-rata Minat
                    </p>
                    <h3 class="summary-value">
                        {{ number_format($averagePercentage, 2) }}%
                    </h3>
                    <small class="text-muted">Rata-rata persentase seluruh angket</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <p class="summary-label">
                        <i class="bi bi-trophy me-1"></i>
                        Persentase Tertinggi
                    </p>
                    <h3 class="summary-value">
                        {{ number_format($highestResult->percentage, 2) }}%
                    </h3>
                    <small class="text-muted">
                        {{ $highestResult->survey->title ?? 'Hasil angket' }}
                    </small>
                </div>
            </div>

        </div>

        {{-- DAFTAR HASIL --}}
        <h5 class="fw-bold mb-3" style="color: #164b35;">
            Rincian Hasil Angket
        </h5>

        <div class="row g-4">

            @foreach($results as $result)

                <div class="col-md-6 col-xl-4">

                    <div class="result-card">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="category-badge">
                                {{ $result->category }}
                            </span>

                            <span class="result-info">
                                <i class="bi bi-check-circle-fill text-success me-1"></i>
                                Selesai
                            </span>
                        </div>

                        <h5 class="result-title">
                            {{ $result->survey->title ?? 'Survei Minat Belajar' }}
                        </h5>

                        <hr>

                        <p class="result-info mb-1">
                            Persentase Minat Belajar
                        </p>

                        <h2 class="result-percentage mb-3">
                            {{ number_format($result->percentage, 2) }}%
                        </h2>

                        <div class="progress mb-3">
                            <div
                                class="progress-bar"
                                role="progressbar"
                                style="width: {{ min(100, max(0, (float) $result->percentage)) }}%"
                                aria-valuenow="{{ $result->percentage }}"
                                aria-valuemin="0"
                                aria-valuemax="100">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="result-info">Total Skor</span>
                            <strong>{{ $result->total_score }}</strong>
                        </div>

                        <div class="p-3 rounded-3" style="background: #f4f9f5;">
                            <p class="small fw-bold mb-1" style="color: #28533c;">
                                Analisis Hasil
                            </p>

                            <p class="small text-muted mb-0">
                                {{ $result->analysis ?: 'Hasil analisis berdasarkan jawaban angket minat belajar.' }}
                            </p>
                        </div>

                        <hr>

                        <p class="result-info mb-0">
                            <i class="bi bi-calendar3 me-1"></i>
                            Tanggal pengisian:
                            {{ $result->created_at?->format('d/m/Y') ?? '-' }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-card">

            <i class="bi bi-graph-up-arrow fs-1 text-muted"></i>

            <h5 class="mt-3 fw-bold">
                Belum Ada Hasil Analisis
            </h5>

            <p class="text-muted mb-3">
                Silakan isi angket minat belajar terlebih dahulu untuk melihat hasil analisis.
            </p>

            <a href="{{ route('siswa.surveys.index') }}"
               class="btn btn-success">
                <i class="bi bi-clipboard-check me-1"></i>
                Isi Angket Sekarang
            </a>

        </div>

    @endif

</div>

@endsection
