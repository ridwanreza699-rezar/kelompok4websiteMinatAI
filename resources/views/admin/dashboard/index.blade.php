@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-heading">Dashboard Admin</div>
            <p class="muted mb-0">
                Selamat datang, {{ auth()->user()->name }}.
                Kelola sistem informasi minat belajar Informatika dari sini.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2"
                  style="background:#e8eaff;color:#4f46e5">
                <i class="bi bi-shield-check me-1"></i>
                Administrator
            </span>
        </div>
    </div>

    {{-- WELCOME BANNER --}}
    <div class="welcome-banner mb-4">
        <div class="position-relative" style="z-index:1;max-width:700px">
            <div class="small opacity-75 mb-2">
                <i class="bi bi-stars me-1"></i>
                ADMINISTRATOR PANEL
            </div>

            <h3 class="fw-bold mb-2">
                Selamat Datang di Sistem Minat Informatika
            </h3>

            <p class="mb-3 opacity-75">
                Pantau dan kelola pengguna, kelas, konfigurasi, serta
                aktivitas sistem melalui satu dashboard terpadu.
            </p>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-light btn-sm px-3 fw-semibold"
               style="color:#4f46e5">
                <i class="bi bi-people me-1"></i>
                Kelola Pengguna
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Ringkasan Sistem</h5>
            <p class="muted mb-0">Informasi jumlah data yang terdaftar.</p>
        </div>
        <i class="bi bi-bar-chart-line fs-4" style="color:#7c3aed"></i>
    </div>

    <div class="row g-3 mb-4">

        {{-- TOTAL PENGGUNA --}}
        <div class="col-6 col-xl-3">
            <div class="surface-card stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">TOTAL PENGGUNA</div>
                        <div class="stat-number">
                            {{ number_format($totalUsers ?? 0) }}
                        </div>
                        <div class="muted">Seluruh akun terdaftar</div>
                    </div>

                    <div class="stat-icon"
                         style="background:#eef0ff;color:#4f46e5">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL GURU --}}
        <div class="col-6 col-xl-3">
            <div class="surface-card stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">TOTAL GURU</div>
                        <div class="stat-number">
                            {{ number_format($totalTeachers ?? 0) }}
                        </div>
                        <div class="muted">Akun tenaga pengajar</div>
                    </div>

                    <div class="stat-icon"
                         style="background:#e8f8f1;color:#15945f">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL SISWA --}}
        <div class="col-6 col-xl-3">
            <div class="surface-card stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">TOTAL SISWA</div>
                        <div class="stat-number">
                            {{ number_format($totalStudents ?? 0) }}
                        </div>
                        <div class="muted">Akun peserta didik</div>
                    </div>

                    <div class="stat-icon"
                         style="background:#f3eaff;color:#8b5cf6">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL KELAS --}}
        <div class="col-6 col-xl-3">
            <div class="surface-card stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">TOTAL KELAS</div>
                        <div class="stat-number">
                            {{ number_format($totalClasses ?? 0) }}
                        </div>
                        <div class="muted">Kelas terdaftar</div>
                    </div>

                    <div class="stat-icon"
                         style="background:#fff4e5;color:#e69a21">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI DAN MENU --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-7">
            <div class="surface-card">

                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="stat-icon"
                         style="background:#eef0ff;color:#4f46e5">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-0">Informasi Sistem</h6>
                        <small class="muted">Tentang platform pembelajaran</small>
                    </div>
                </div>

                <p class="muted" style="line-height:1.9">
                    Sistem Informasi Analisis Minat Belajar Informatika
                    Berbasis Artificial Intelligence (AI) merupakan platform
                    pendidikan yang membantu proses pembelajaran, pengelolaan
                    materi, pelaksanaan kuis, serta analisis minat belajar siswa.
                </p>

                <div class="p-3 rounded-3 mb-3"
                     style="background:#f5f6ff">

                    <div class="d-flex gap-3 align-items-start">
                        <div class="stat-icon flex-shrink-0"
                             style="background:#e7e9ff;color:#4f46e5">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>

                        <div>
                            <div class="fw-bold small mb-1">
                                Keamanan dan Privasi Data
                            </div>

                            <div class="muted">
                                Hak akses pengguna dibedakan berdasarkan
                                peran Admin, Guru, dan Siswa. Data pribadi,
                                jawaban angket, dan nilai siswa tidak
                                ditampilkan pada dashboard Admin.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">

                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 h-100"
                             style="background:#f8f9fc">
                            <i class="bi bi-robot fs-4"
                               style="color:#7c3aed"></i>
                            <div class="fw-bold small mt-2">
                                Teknologi AI
                            </div>
                            <div class="muted">
                                Mendukung pengembangan pembelajaran
                                berbasis kecerdasan buatan.
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 h-100"
                             style="background:#f8f9fc">
                            <i class="bi bi-graph-up-arrow fs-4"
                               style="color:#15945f"></i>
                            <div class="fw-bold small mt-2">
                                Analisis Minat
                            </div>
                            <div class="muted">
                                Mendukung pengolahan hasil survei
                                minat belajar Informatika.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- MENU PENGELOLAAN --}}
        <div class="col-lg-5">
            <div class="surface-card">

                <h6 class="fw-bold mb-1">Menu Pengelolaan</h6>
                <p class="muted mb-3">
                    Akses fitur administrasi sistem.
                </p>

                <a href="{{ route('admin.users.index') }}"
                   class="side-link">
                    <i class="bi bi-people-fill"></i>
                    <span>Pengelolaan Pengguna</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

                <a href="{{ route('admin.classes.index') }}"
                   class="side-link">
                    <i class="bi bi-building"></i>
                    <span>Data Kelas</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

                <a href="{{ route('admin.developers.index') }}"
                   class="side-link">
                    <i class="bi bi-person-badge"></i>
                    <span>Profil Pengembang</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   class="side-link">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan Sistem</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

                <a href="{{ route('admin.activities.index') }}"
                   class="side-link">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Aktivitas</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

            </div>
        </div>

    </div>

    {{-- INFORMASI AKUN --}}
    <div class="surface-card">
        <div class="d-flex align-items-center gap-3">

            <div class="stat-icon"
                 style="background:#eef0ff;color:#4f46e5;width:50px;height:50px">
                <i class="bi bi-person-circle"></i>
            </div>

            <div class="flex-grow-1">
                <div class="fw-bold">Akun Administrator</div>
                <div class="muted">
                    {{ auth()->user()->name }} ·
                    {{ auth()->user()->email }}
                </div>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background:#e8f8f1;color:#15945f">
                Aktif
            </span>

        </div>
    </div>

</div>

@endsection
