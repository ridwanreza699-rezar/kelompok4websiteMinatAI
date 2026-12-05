@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="mb-4">
    <div class="page-heading">Dashboard Siswa</div>
    <p class="muted">Selamat datang, {{ auth()->user()->name }}. Selamat belajar Informatika!</p>
</div>

<div class="welcome-banner mb-4">
    <div class="position-relative" style="z-index:1">
        <div class="small opacity-75 mb-2">STUDENT LEARNING SPACE</div>
        <h3 class="fw-bold">Hai, {{ auth()->user()->name }}! 👋</h3>
        <p class="mb-0 opacity-75">Ayo belajar, kerjakan kuis, dan kenali minatmu dalam Informatika.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="surface-card">
            <div class="stat-icon" style="background:#eef0ff;color:#4f46e5"><i class="bi bi-journal-bookmark"></i></div>
            <div class="stat-number">{{ $totalMaterials ?? 0 }}</div>
            <div class="stat-label">Materi Tersedia</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="surface-card">
            <div class="stat-icon" style="background:#f3eaff;color:#8b5cf6"><i class="bi bi-patch-question"></i></div>
            <div class="stat-number">{{ $totalQuizzes ?? 0 }}</div>
            <div class="stat-label">Kuis Tersedia</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="surface-card">
            <div class="stat-icon" style="background:#e8f8f1;color:#15945f"><i class="bi bi-check2-circle"></i></div>
            <div class="stat-number">{{ $completedQuizzes ?? 0 }}</div>
            <div class="stat-label">Kuis Dikerjakan</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="surface-card">
            <div class="stat-icon" style="background:#fff4e5;color:#e69a21"><i class="bi bi-award"></i></div>
            <div class="stat-number">{{ $latestGrade ?? '-' }}</div>
            <div class="stat-label">Nilai Terbaru</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="surface-card">
            <h6 class="fw-bold mb-2">Mulai Aktivitas Belajarmu</h6>
            <p class="muted mb-3">Pilih aktivitas yang ingin kamu lakukan hari ini.</p>

            <a href="{{ url('/siswa/materials') }}" class="side-link p-3 border mb-2">
                <div class="stat-icon" style="background:#eef0ff;color:#4f46e5">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <div class="fw-bold">Pelajari Materi</div>
                    <div class="muted">Baca materi Informatika dari guru.</div>
                </div>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>

            <a href="{{ url('/siswa/quizzes') }}" class="side-link p-3 border mb-2">
                <div class="stat-icon" style="background:#f3eaff;color:#8b5cf6">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <div class="fw-bold">Kerjakan Kuis</div>
                    <div class="muted">Uji pemahamanmu melalui kuis.</div>
                </div>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>

            <a href="{{ url('/siswa/interests') }}" class="side-link p-3 border">
                <div class="stat-icon" style="background:#e8f8f1;color:#15945f">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <div class="fw-bold">Analisis Minat Belajar</div>
                    <div class="muted">Isi angket untuk mengetahui minat belajarmu.</div>
                </div>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="surface-card">
            <h6 class="fw-bold mb-3">Profil Saya</h6>
            <div class="text-center py-3">
                <div class="top-user mx-auto mb-3" style="width:70px;height:70px;font-size:27px">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h6 class="fw-bold mb-1">{{ auth()->user()->name }}</h6>
                <div class="muted">{{ auth()->user()->email }}</div>
                <span class="badge mt-2" style="background:#eef0ff;color:#4f46e5">Siswa</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Status angket</span>
                <strong>{{ $surveyStatus ?? 'Belum diperiksa' }}</strong>
            </div>
            <p class="muted mt-3 mb-0">
                Kerjakan angket minat belajar untuk melihat hasil analisis berdasarkan jawabanmu.
            </p>
        </div>
    </div>
</div>
@endsection
