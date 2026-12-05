@extends('layouts.app')

@section('title', 'Hasil Analisis Minat')

@section('content')
<style>
    .interest-page {
        padding-bottom: 40px;
        color: #1e293b;
    }

    .interest-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .interest-heading h3 {
        font-weight: 800;
        color: #123d2c;
        letter-spacing: -.5px;
    }

    .interest-heading p {
        color: #718096;
        margin-bottom: 0;
    }

    .summary-card, .chart-card, .table-card {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 18px;
        box-shadow: 0 5px 22px rgba(15, 50, 30, .045);
    }

    .summary-card {
        padding: 22px;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: .25s ease;
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 28px rgba(15, 50, 30, .09);
    }

    .summary-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 21px;
        margin-bottom: 18px;
    }

    .icon-green { background: #dcfce7; color: #15803d; }
    .icon-blue { background: #dbeafe; color: #2563eb; }
    .icon-orange { background: #ffedd5; color: #c2410c; }
    .icon-red { background: #fee2e2; color: #dc2626; }

    .summary-label {
        color: #718096;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #123d2c;
        font-size: 29px;
        font-weight: 850;
        margin-bottom: 5px;
    }

    .summary-caption {
        font-size: 12px;
        color: #94a3b8;
    }

    .chart-card {
        padding: 24px;
        height: 100%;
    }

    .chart-title {
        color: #164b35;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .chart-subtitle {
        color: #94a3b8;
        font-size: 13px;
    }

    .grade-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin: 22px 0;
    }

    .grade-filter a {
        padding: 9px 17px;
        border-radius: 10px;
        border: 1px solid #dce9df;
        color: #28533c;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        background: white;
        transition: .2s;
    }

    .grade-filter a:hover,
    .grade-filter a.active {
        background: #087f5b;
        color: white;
        border-color: #087f5b;
    }

    .table-card {
        padding: 24px;
        overflow: hidden;
    }

    .table thead th {
        background: #f0f7f2;
        color: #28533c;
        font-size: 12px;
        font-weight: 800;
        padding: 14px 12px;
        white-space: nowrap;
        border-bottom: 0;
    }

    .table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 13px;
        border-color: #edf2ee;
    }

    .student-name {
        color: #1e293b;
        font-weight: 750;
    }

    .student-email {
        color: #94a3b8;
        font-size: 11px;
    }

    .percentage-text {
        color: #087f5b;
        font-size: 15px;
        font-weight: 850;
        white-space: nowrap;
    }

    .progress {
        height: 7px;
        width: 95px;
        background: #e9f1ec;
        border-radius: 20px;
        margin-top: 6px;
    }

    .progress-bar {
        border-radius: 20px;
    }

    .category-badge, .recommendation-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-sangat-baik { background: #d1fae5; color: #065f46; }
    .badge-baik { background: #dbeafe; color: #1e40af; }
    .badge-cukup { background: #fef3c7; color: #92400e; }
    .badge-kurang { background: #fee2e2; color: #991b1b; }
    .badge-sangat-kurang { background: #e2e8f0; color: #475569; }

    .recommendation {
        min-width: 210px;
        max-width: 280px;
        white-space: normal;
        line-height: 1.5;
        color: #64748b;
        font-size: 12px;
    }

    .recommendation-badge {
        margin-bottom: 5px;
    }

    .rec-danger { background: #fee2e2; color: #991b1b; }
    .rec-warning { background: #ffedd5; color: #9a3412; }
    .rec-medium { background: #fef3c7; color: #92400e; }
    .rec-good { background: #dbeafe; color: #1e40af; }
    .rec-excellent { background: #d1fae5; color: #065f46; }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 85px;
    }

    .action-buttons .btn {
        font-size: 11px;
        font-weight: 700;
        padding: 6px 9px;
        border-radius: 7px;
        white-space: nowrap;
    }

    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 42px;
        display: block;
        margin-bottom: 12px;
        color: #a7c8b3;
    }

    @media(max-width: 768px) {
        .summary-value { font-size: 25px; }
        .chart-card, .table-card { padding: 17px; }
        .interest-heading h3 { font-size: 22px; }
    }
</style>

<div class="container-fluid interest-page">

    <div class="interest-heading mb-3">
        <div>
            <h3>Hasil Analisis Minat Belajar</h3>
            <p>Pantau hasil angket, persentase minat, dan rekomendasi pembelajaran siswa.</p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-clipboard-check me-1"></i>
            Data hasil angket tersimpan
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="grade-filter">
        <a href="{{ route('guru.interests.index', ['grade' => 'all']) }}"
           class="{{ $selectedGrade === 'all' ? 'active' : '' }}">
            <i class="bi bi-grid me-1"></i> Semua Kelas
        </a>

        @foreach($gradeLevels as $grade)
            <a href="{{ route('guru.interests.index', ['grade' => $grade]) }}"
               class="{{ $selectedGrade === $grade ? 'active' : '' }}">
                Kelas {{ $grade }}
            </a>
        @endforeach
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div class="summary-label">Total Hasil Angket</div>
                <div class="summary-value">{{ $summary->total_results ?? 0 }}</div>
                <div class="summary-caption">Hasil angket yang sudah tersimpan</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon icon-blue">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="summary-label">Rata-rata Minat</div>
                <div class="summary-value">
                    {{ number_format((float) ($summary->average_percentage ?? 0), 2) }}%
                </div>
                <div class="summary-caption">Rata-rata persentase minat siswa</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon icon-orange">
                    <i class="bi bi-trophy"></i>
                </div>
                <div class="summary-label">Persentase Tertinggi</div>
                <div class="summary-value">
                    {{ number_format((float) ($summary->highest_percentage ?? 0), 2) }}%
                </div>
                <div class="summary-caption">Hasil minat tertinggi</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="summary-icon icon-red">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>
                <div class="summary-label">Persentase Terendah</div>
                <div class="summary-value">
                    {{ number_format((float) ($summary->lowest_percentage ?? 0), 2) }}%
                </div>
                <div class="summary-caption">Hasil minat terendah</div>
            </div>
        </div>

    </div>

    {{-- GRAFIK --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-7">
            <div class="chart-card">
                <h5 class="chart-title">Grafik Kategori Minat Siswa</h5>
                <p class="chart-subtitle">Jumlah hasil angket berdasarkan kategori.</p>
                <div style="height:290px">
                    <canvas id="interestCategoryChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="chart-card">
                <h5 class="chart-title">Distribusi Kategori</h5>
                <p class="chart-subtitle">Perbandingan kategori minat siswa.</p>
                <div style="height:290px">
                    <canvas id="interestPieChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL HASIL --}}
    <div class="table-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="chart-title mb-1">Daftar Hasil Analisis Siswa</h5>
                <p class="chart-subtitle mb-0">
                    {{ $selectedGrade === 'all' ? 'Semua kelas yang diampu' : 'Kelas '.$selectedGrade }}
                    · {{ $results->total() }} hasil ditemukan
                </p>
            </div>
            <span class="badge rounded-pill text-bg-success px-3 py-2">
                <i class="bi bi-check-circle me-1"></i> Hasil Angket
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Nama Angket</th>
                        <th>Total Skor</th>
                        <th>Persentase</th>
                        <th>Kategori</th>
                        <th>Rekomendasi Guru</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($results as $result)

                        @php
                            $percentage = (float) $result->percentage;

                            $categoryClasses = [
                                'Sangat Baik' => 'badge-sangat-baik',
                                'Baik' => 'badge-baik',
                                'Cukup' => 'badge-cukup',
                                'Kurang' => 'badge-kurang',
                                'Sangat Kurang' => 'badge-sangat-kurang',
                            ];

                            $categoryClass = $categoryClasses[$result->category]
                                ?? 'badge-sangat-kurang';

                            $studentClass = $result->student?->enrolledClasses
                                ->firstWhere('grade_level', $selectedGrade);

                            if (!$studentClass) {
                                $studentClass = $result->student?->enrolledClasses->first();
                            }

                            if ($percentage <= 20) {
                                $recommendationTitle = 'Perlu Perhatian Khusus';
                                $recommendationText = 'Minat belajar masih sangat rendah. Guru disarankan melakukan pendekatan personal, mencari tahu kendala siswa, dan menggunakan kegiatan Informatika yang lebih menarik.';
                                $recommendationClass = 'rec-danger';
                                $progressColor = '#dc2626';
                            } elseif ($percentage <= 40) {
                                $recommendationTitle = 'Perlu Ditingkatkan';
                                $recommendationText = 'Minat belajar masih perlu ditingkatkan. Berikan motivasi, contoh penerapan Informatika dalam kehidupan sehari-hari, dan aktivitas pembelajaran interaktif.';
                                $recommendationClass = 'rec-warning';
                                $progressColor = '#ea580c';
                            } elseif ($percentage <= 60) {
                                $recommendationTitle = 'Cukup Berminat';
                                $recommendationText = 'Minat belajar cukup baik. Pertahankan dengan diskusi, kuis, praktik sederhana, dan kegiatan yang melibatkan siswa secara aktif.';
                                $recommendationClass = 'rec-medium';
                                $progressColor = '#d97706';
                            } elseif ($percentage <= 80) {
                                $recommendationTitle = 'Berminat';
                                $recommendationText = 'Siswa menunjukkan minat belajar yang baik. Kembangkan melalui tugas proyek, tantangan, dan praktik Informatika yang lebih bervariasi.';
                                $recommendationClass = 'rec-good';
                                $progressColor = '#2563eb';
                            } else {
                                $recommendationTitle = 'Sangat Berminat';
                                $recommendationText = 'Siswa memiliki minat belajar sangat tinggi. Berikan proyek lanjutan, kesempatan eksplorasi mandiri, dan tantangan untuk mengembangkan kemampuannya.';
                                $recommendationClass = 'rec-excellent';
                                $progressColor = '#059669';
                            }
                        @endphp

                        <tr>
                            <td>{{ $results->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="student-name">
                                    {{ $result->student?->name ?? 'Siswa tidak ditemukan' }}
                                </div>
                                <div class="student-email">
                                    {{ $result->student?->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $studentClass?->name ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $result->survey?->title ?? '-' }}</td>

                            <td>
                                <div class="fw-bold mb-2">
                                    {{ $result->total_score }}
                                </div>

                                <a href="{{ route('guru.interests.show', $result->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>

                            <td>
                                <div class="percentage-text">
                                    {{ number_format($percentage, 2) }}%
                                </div>
                                <div class="progress">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width: {{ max(0, min(100, $percentage)) }}%; background: {{ $progressColor }};">
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="category-badge {{ $categoryClass }}">
                                    {{ $result->category ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="recommendation">
                                    <span class="recommendation-badge {{ $recommendationClass }}">
                                        {{ $recommendationTitle }}
                                    </span>
                                    <div>{{ $recommendationText }}</div>
                                </div>

                                <form action="{{ route('guru.interests.destroy', $result->id) }}"
                                      method="POST"
                                      class="mt-2"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus hasil analisis siswa ini? Jawaban angket terkait juga akan dihapus. Akun siswa dan angket tidak akan dihapus.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </td>

                            <td class="text-nowrap">
                                {{ $result->created_at?->format('d/m/Y') ?? '-' }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="empty-state">
                                <i class="bi bi-clipboard-x"></i>
                                <strong class="d-block text-secondary mb-1">
                                    Belum ada hasil analisis
                                </strong>
                                Belum ada siswa yang menyelesaikan angket pada kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $results->links() }}
        </div>
    </div>

    <div class="text-muted small mt-3">
        <i class="bi bi-info-circle me-1"></i>
        Rekomendasi dibuat otomatis berdasarkan persentase hasil angket. Gunakan sebagai bahan pertimbangan guru, bukan sebagai satu-satunya dasar penilaian siswa.
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryLabels = @json($categoryCounts->keys()->values());
    const categoryValues = @json($categoryCounts->values()->values());

    const chartColors = [
        '#087f5b',
        '#3b82f6',
        '#f59e0b',
        '#ef4444',
        '#94a3b8'
    ];

    if (typeof Chart === 'undefined') return;

    const barCanvas = document.getElementById('interestCategoryChart');
    const pieCanvas = document.getElementById('interestPieChart');

    if (barCanvas) {
        new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: categoryValues,
                    backgroundColor: chartColors,
                    borderRadius: 8,
                    maxBarThickness: 55
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    if (pieCanvas) {
        new Chart(pieCanvas, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: chartColors,
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 18
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
