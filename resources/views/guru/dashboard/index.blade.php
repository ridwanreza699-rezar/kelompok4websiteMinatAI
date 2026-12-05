@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')

<style>
    .dashboard-guru {
        padding-bottom: 35px;
    }

    .dashboard-guru .surface-card {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 17px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 20px rgba(15, 50, 30, .04);
        transition: .25s ease;
    }

    .dashboard-guru .surface-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 50, 30, .08);
    }

    .dashboard-guru .page-heading {
        color: #163b2d;
        font-size: 25px;
        font-weight: 850;
    }

    .dashboard-guru .muted {
        color: #8995a5;
        font-size: 13px;
    }

    .dashboard-guru .welcome-banner {
        padding: 28px;
        border-radius: 20px;
        color: white;
        background: linear-gradient(120deg, #075c43, #10966b, #20b486);
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(8, 127, 91, .15);
    }

    .dashboard-guru .welcome-banner:after {
        content: '';
        position: absolute;
        width: 210px;
        height: 210px;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        right: 8%;
        top: -110px;
    }

    .dashboard-guru .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 16px;
    }

    .dashboard-guru .stat-number {
        font-size: 29px;
        font-weight: 850;
        color: #173d2d;
    }

    .dashboard-guru .stat-label {
        font-size: 13px;
        color: #8793a1;
        font-weight: 600;
    }

    .dashboard-guru .side-link {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #334155;
        border-radius: 12px;
        transition: .2s;
    }

    .dashboard-guru .side-link:hover {
        background: #f0f8f3;
        border-color: #b9dfc7 !important;
        color: #087f5b;
    }

    .dashboard-guru .interest-highlight {
        background: linear-gradient(135deg, #effcf5, #f7fffb);
        border: 1px solid #d7f0df;
        border-radius: 15px;
        padding: 18px;
    }

    .dashboard-guru .interest-number {
        font-size: 30px;
        font-weight: 850;
        color: #087f5b;
    }

    .dashboard-guru .result-table th {
        background: #f0f7f2;
        color: #28533c;
        font-size: 12px;
        padding: 13px;
        white-space: nowrap;
    }

    .dashboard-guru .result-table td {
        padding: 13px;
        vertical-align: middle;
        font-size: 13px;
        border-color: #edf2ee;
    }

    .dashboard-guru .recommendation-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .dashboard-guru .rec-danger { background: #fee2e2; color: #991b1b; }
    .dashboard-guru .rec-warning { background: #ffedd5; color: #9a3412; }
    .dashboard-guru .rec-medium { background: #fef3c7; color: #92400e; }
    .dashboard-guru .rec-good { background: #dbeafe; color: #1e40af; }
    .dashboard-guru .rec-excellent { background: #d1fae5; color: #065f46; }

    .dashboard-guru .percentage {
        color: #087f5b;
        font-weight: 850;
        white-space: nowrap;
    }

    @media(max-width: 576px) {
        .dashboard-guru .welcome-banner {
            padding: 22px;
        }

        .dashboard-guru .stat-number {
            font-size: 24px;
        }
    }
</style>

<div class="container-fluid dashboard-guru">

    {{-- JUDUL --}}
    <div class="mb-4">
        <div class="page-heading">Dashboard Guru</div>
        <p class="muted">
            Selamat datang, {{ auth()->user()->name }}.
            Pantau kegiatan pembelajaran kelasmu.
        </p>
    </div>

    {{-- BANNER --}}
    <div class="welcome-banner mb-4">
        <div class="position-relative" style="z-index:1">
            <div class="small opacity-75 mb-2">TEACHER WORKSPACE</div>
            <h3 class="fw-bold">Halo, {{ auth()->user()->name }}! 👋</h3>
            <p class="mb-0 opacity-75">
                Kelola materi, kuis, nilai, dan pantau perkembangan minat belajar siswa.
            </p>
        </div>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="surface-card">
                <div class="stat-icon" style="background:#eef0ff;color:#4f46e5">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-number">{{ $totalStudents ?? 0 }}</div>
                <div class="stat-label">Total Siswa</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="surface-card">
                <div class="stat-icon" style="background:#e8f8f1;color:#15945f">
                    <i class="bi bi-building"></i>
                </div>
                <div class="stat-number">{{ $totalClasses ?? 0 }}</div>
                <div class="stat-label">Kelas Diampu</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="surface-card">
                <div class="stat-icon" style="background:#f3eaff;color:#8b5cf6">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
                <div class="stat-number">{{ $totalMaterials ?? 0 }}</div>
                <div class="stat-label">Materi</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="surface-card">
                <div class="stat-icon" style="background:#fff4e5;color:#e69a21">
                    <i class="bi bi-patch-question"></i>
                </div>
                <div class="stat-number">{{ $totalQuizzes ?? 0 }}</div>
                <div class="stat-label">Kuis</div>
            </div>
        </div>

    </div>

    {{-- MONITORING MINAT --}}
    <div class="surface-card mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1" style="color:#164b35">
                    <i class="bi bi-graph-up-arrow me-2"></i>
                    Monitoring Minat Belajar Siswa
                </h5>
                <p class="muted mb-0">
                    Ringkasan hasil angket yang telah diselesaikan siswa.
                </p>
            </div>

            <a href="{{ url('/guru/interests') }}"
               class="btn btn-success btn-sm px-3">
                Lihat Semua Hasil
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="interest-highlight h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon mb-0"
                             style="background:#d1fae5;color:#047857">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <div>
                            <div class="muted">Total Angket Selesai</div>
                            <div class="interest-number">
                                {{ $totalInterestResults ?? 0 }}
                            </div>
                            <small class="text-muted">
                                Hasil angket yang sudah tersimpan
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="interest-highlight h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon mb-0"
                             style="background:#dbeafe;color:#2563eb">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>
                        <div>
                            <div class="muted">Rata-rata Persentase Minat</div>
                            <div class="interest-number">
                                {{ number_format((float) ($averageInterest ?? 0), 2) }}%
                            </div>
                            <small class="text-muted">
                                Rata-rata dari hasil angket siswa
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- HASIL TERBARU --}}
    <div class="surface-card mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1" style="color:#164b35">
                    <i class="bi bi-clock-history me-2"></i>
                    Hasil Angket Terbaru
                </h5>
                <p class="muted mb-0">
                    Lima hasil terbaru dari siswa yang telah mengisi angket.
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table result-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Angket</th>
                        <th>Persentase</th>
                        <th>Rekomendasi</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($latestInterestResults ?? collect()) as $result)

                        @php
                            $percentage = (float) $result->percentage;

                            $studentClass = $result->student?->enrolledClasses?->first();

                            if ($percentage <= 20) {
                                $recommendationTitle = 'Perlu Perhatian Khusus';
                                $recommendationClass = 'rec-danger';
                                $recommendationText = 'Lakukan pendekatan personal dan cari tahu kendala belajar siswa.';
                            } elseif ($percentage <= 40) {
                                $recommendationTitle = 'Perlu Ditingkatkan';
                                $recommendationClass = 'rec-warning';
                                $recommendationText = 'Tingkatkan motivasi dan gunakan kegiatan Informatika interaktif.';
                            } elseif ($percentage <= 60) {
                                $recommendationTitle = 'Cukup Berminat';
                                $recommendationClass = 'rec-medium';
                                $recommendationText = 'Pertahankan minat melalui diskusi, kuis, dan praktik sederhana.';
                            } elseif ($percentage <= 80) {
                                $recommendationTitle = 'Berminat';
                                $recommendationClass = 'rec-good';
                                $recommendationText = 'Berikan proyek dan tantangan pembelajaran Informatika.';
                            } else {
                                $recommendationTitle = 'Sangat Berminat';
                                $recommendationClass = 'rec-excellent';
                                $recommendationText = 'Berikan proyek lanjutan dan kesempatan eksplorasi mandiri.';
                            }
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="fw-bold">
                                    {{ $result->student?->name ?? 'Siswa tidak ditemukan' }}
                                </div>
                                <small class="text-muted">
                                    {{ $result->student?->email ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $studentClass?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $result->survey?->title ?? '-' }}
                            </td>

                            <td>
                                <span class="percentage">
                                    {{ number_format($percentage, 2) }}%
                                </span>
                            </td>

                            <td style="min-width:210px">
                                <span class="recommendation-badge {{ $recommendationClass }}">
                                    {{ $recommendationTitle }}
                                </span>
                                <div class="small text-muted mt-1">
                                    {{ $recommendationText }}
                                </div>
                            </td>

                            <td class="text-nowrap">
                                {{ $result->created_at?->format('d/m/Y') ?? '-' }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-clipboard-data d-block mb-2"
                                   style="font-size:40px;color:#a7c8b3"></i>
                                <div class="fw-bold text-secondary">
                                    Belum ada hasil angket siswa
                                </div>
                                <small class="text-muted">
                                    Hasil akan muncul di sini setelah siswa menyelesaikan angket.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- AKTIVITAS DAN INFORMASI GURU --}}
    <div class="row g-3">

        <div class="col-lg-7">
            <div class="surface-card">
                <h6 class="fw-bold mb-1">Aktivitas Pembelajaran</h6>
                <p class="muted">Ringkasan fitur yang dapat digunakan.</p>

                <div class="row g-3 mt-1">

                    <div class="col-sm-6">
                        <a href="{{ url('/guru/materials') }}"
                           class="side-link p-3 border">
                            <i class="bi bi-journal-text text-primary"></i>
                            <span>Kelola Materi</span>
                            <i class="bi bi-arrow-up-right ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-sm-6">
                        <a href="{{ url('/guru/quizzes') }}"
                           class="side-link p-3 border">
                            <i class="bi bi-patch-question text-primary"></i>
                            <span>Kelola Kuis</span>
                            <i class="bi bi-arrow-up-right ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-sm-6">
                        <a href="{{ url('/guru/grades') }}"
                           class="side-link p-3 border">
                            <i class="bi bi-clipboard-data text-primary"></i>
                            <span>Nilai Siswa</span>
                            <i class="bi bi-arrow-up-right ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-sm-6">
                        <a href="{{ url('/guru/interests') }}"
                           class="side-link p-3 border">
                            <i class="bi bi-graph-up-arrow text-primary"></i>
                            <span>Analisis Minat</span>
                            <i class="bi bi-arrow-up-right ms-auto"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="surface-card">
                <h6 class="fw-bold mb-2">Informasi Guru</h6>

                <div class="d-flex align-items-center gap-3 py-3">
                    <div class="top-user"
                         style="width:55px;height:55px;font-size:21px">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="fw-bold">{{ auth()->user()->name }}</div>
                        <div class="muted">{{ auth()->user()->email }}</div>
                        <span class="badge mt-1"
                              style="background:#eef0ff;color:#4f46e5">
                            Guru
                        </span>
                    </div>
                </div>

                <hr>

                <p class="muted mb-0">
                    Data yang ditampilkan mengikuti hasil angket dari survei
                    yang dibuat oleh guru yang sedang login.
                </p>
            </div>
        </div>

    </div>

</div>
@endsection
