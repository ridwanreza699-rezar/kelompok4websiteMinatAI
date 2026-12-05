@extends('layouts.app')

@section('title', 'Detail Hasil Analisis Minat')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Hasil Analisis Minat</h3>
            <p class="text-muted mb-0">Rincian jawaban dan perhitungan skor angket siswa.</p>
        </div>

        <a href="{{ route('guru.interests.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- INFORMASI SISWA --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Informasi Siswa</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Nama Siswa</small>
                    <div class="fw-semibold">
                        {{ $result->student->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Kelas</small>
                    <div class="fw-semibold">
                        @if($result->student && $result->student->enrolledClasses)
                            {{ $result->student->enrolledClasses->pluck('name')->join(', ') ?: '-' }}
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nama Angket</small>
                    <div class="fw-semibold">
                        {{ $result->survey->title ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Pengisian</small>
                    <div class="fw-semibold">
                        {{ $result->created_at?->format('d M Y, H:i') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RINCIAN JAWABAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Rincian Jawaban Angket</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Pertanyaan</th>
                            <th width="150" class="text-center">Skor Jawaban</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($answers as $index => $answer)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $answer->question->question ?? 'Pertanyaan tidak ditemukan' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary fs-6">
                                        {{ $answer->answer_value }} / 5
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Belum ada rincian jawaban.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- HASIL PERHITUNGAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Hasil Perhitungan</h5>

            <div class="row g-3">
                <div class="col-md-3">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted">Total Skor</small>
                        <h3 class="fw-bold mb-0">{{ $totalScore }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted">Jumlah Pertanyaan Terjawab</small>
                        <h3 class="fw-bold mb-0">{{ $answers->count() }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted">Skor Maksimal</small>
                        <h3 class="fw-bold mb-0">{{ $maxScore }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted">Persentase</small>
                        <h3 class="fw-bold text-success mb-0">
                            {{ number_format((float) $result->percentage, 2) }}%
                        </h3>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h6 class="fw-bold">Rumus Perhitungan</h6>
            <p class="mb-2">
                Persentase = (Total Skor / Skor Maksimal) × 100%
            </p>

            <div class="bg-light rounded-3 p-3">
                <strong>
                    ({{ $totalScore }} / {{ $maxScore }}) × 100%
                    = {{ $maxScore > 0 ? number_format(($totalScore / $maxScore) * 100, 2) : '0.00' }}%
                </strong>
            </div>

            <div class="mt-4">
                <small class="text-muted">Kategori Hasil</small>
                <h4 class="fw-bold text-primary">
                    {{ $result->category }}
                </h4>
            </div>

            @if($result->analysis)
                <p class="text-muted mb-0">{{ $result->analysis }}</p>
            @endif
        </div>
    </div>

</div>
@endsection
