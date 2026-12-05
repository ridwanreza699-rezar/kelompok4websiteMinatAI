@extends('layouts.app')

@section('title', 'Manajemen Kelas')

@section('content')

<style>
    .class-page {
        padding-bottom: 35px;
    }

    .class-header h3 {
        font-weight: 800;
        color: var(--bs-emphasis-color);
    }

    .class-card {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 5px 22px rgba(0,0,0,.055);
        overflow: hidden;
    }

    .class-card .card-header {
        background: var(--bs-body-bg);
        border-bottom: 1px solid var(--bs-border-color);
    }

    .class-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eef0ff;
        color: #4f46e5;
        font-size: 19px;
    }

    .teacher-item {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        border: 1px solid var(--bs-border-color);
        border-radius: 12px;
        padding: 9px 12px;
        margin: 0 6px 8px 0;
        background: var(--bs-body-bg);
    }

    .student-table th {
        white-space: nowrap;
        font-size: 12px;
        text-transform: uppercase;
        color: var(--bs-secondary-color);
    }

    .student-table td {
        font-size: 13px;
    }

    .section-title {
        font-weight: 750;
        margin-bottom: 14px;
    }

    .form-section {
        background: var(--bs-tertiary-bg);
        border-radius: 13px;
        padding: 17px;
    }

    .class-card {
        animation: classFade .45s ease both;
    }

    @keyframes classFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="container-fluid class-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 class-header">
        <div>
            <h3 class="mb-1">Manajemen Kelas</h3>
            <p class="text-muted mb-0">
                Kelola data kelas, guru pengajar, dan siswa dalam satu halaman.
            </p>
        </div>

        <div class="class-icon">
            <i class="bi bi-building"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER JENJANG --}}
    <div class="card class-card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-funnel text-primary fs-5"></i>
                <h6 class="fw-bold mb-0">Filter Jenjang Kelas</h6>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.classes.index', ['grade' => 'all']) }}"
                   class="btn {{ $selectedGrade === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Semua Kelas
                </a>

                @foreach($gradeLevels as $grade)
                    <a href="{{ route('admin.classes.index', ['grade' => $grade]) }}"
                       class="btn {{ $selectedGrade === $grade ? 'btn-primary' : 'btn-outline-primary' }}">
                        Kelas {{ $grade }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- TAMBAH KELAS --}}
    <div class="card class-card mb-4">
        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="class-icon">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Tambah Kelas Baru</h5>
                    <p class="text-muted small mb-0">
                        Masukkan informasi kelas yang akan dibuat.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.classes.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nama Kelas</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="Contoh: VII-A"
                               value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenjang</label>
                        <select name="grade_level" class="form-select" required>
                            <option value="">Pilih Jenjang</option>
                            @foreach($gradeLevels as $grade)
                                <option value="{{ $grade }}"
                                    {{ old('grade_level') === $grade ? 'selected' : '' }}>
                                    Kelas {{ $grade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tahun Ajaran</label>
                        <input type="text" name="academic_year" class="form-control"
                               placeholder="2026/2027"
                               value="{{ old('academic_year') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg me-1"></i> Tambah
                        </button>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2"
                                  placeholder="Keterangan kelas (opsional)">{{ old('description') }}</textarea>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR KELAS --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Daftar Kelas</h5>
            <p class="text-muted small mb-0">
                Kelola guru dan siswa pada masing-masing kelas.
            </p>
        </div>

        <span class="badge bg-primary rounded-pill px-3 py-2">
            {{ $classes->total() }} Kelas
        </span>
    </div>

    @forelse($classes as $class)

        <div class="card class-card mb-4">

            {{-- HEADER KELAS --}}
            <div class="card-header p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <div class="class-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">{{ $class->name }}</h5>

                            <span class="badge bg-primary">
                                Kelas {{ $class->grade_level }}
                            </span>

                            <small class="text-muted ms-2">
                                Tahun Ajaran: {{ $class->academic_year ?? '-' }}
                            </small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">

                        <span class="badge bg-info text-dark">
                            <i class="bi bi-people-fill me-1"></i>
                            {{ $class->students->count() }} Siswa
                        </span>

                        <span class="badge bg-success">
                            <i class="bi bi-person-workspace me-1"></i>
                            {{ $class->teachers->count() }} Guru
                        </span>

                        <button class="btn btn-warning btn-sm"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#editClass{{ $class->id }}">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>

                        <form action="{{ route('admin.classes.destroy', $class->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin menghapus kelas {{ $class->name }}? Relasi guru dan siswa pada kelas ini juga akan dihapus, tetapi akun mereka tetap aman.')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" type="submit">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            <div class="card-body p-4">

                {{-- FORM EDIT KELAS --}}
                <div class="collapse mb-4" id="editClass{{ $class->id }}">
                    <div class="form-section">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit Informasi Kelas
                        </h6>

                        <form action="{{ route('admin.classes.update', $class->id) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Nama Kelas</label>
                                    <input type="text" name="name" class="form-control"
                                           value="{{ $class->name }}" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Jenjang</label>
                                    <select name="grade_level" class="form-select" required>
                                        @foreach($gradeLevels as $grade)
                                            <option value="{{ $grade }}"
                                                {{ $class->grade_level === $grade ? 'selected' : '' }}>
                                                Kelas {{ $grade }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Tahun Ajaran</label>
                                    <input type="text" name="academic_year"
                                           class="form-control"
                                           value="{{ $class->academic_year }}">
                                </div>

                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-save me-1"></i> Simpan
                                    </button>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="description" class="form-control"
                                              rows="2">{{ $class->description }}</textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- DAFTAR SISWA --}}
                <div class="mb-4">

                    <h6 class="section-title">
                        <i class="bi bi-people-fill text-primary me-2"></i>
                        Daftar Siswa
                    </h6>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle student-table">
                            <thead class="table-light">
                                <tr>
                                    <th width="55">No.</th>
                                    <th>Nama Siswa</th>
                                    <th>Email</th>
                                    <th width="90">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($class->students as $index => $student)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $student->name }}
                                            </div>
                                        </td>

                                        <td>{{ $student->email }}</td>

                                        <td>
                                            <form action="{{ route('admin.classes.students.remove', [$class->id, $student->id]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Keluarkan {{ $student->name }} dari kelas ini? Akun siswa tidak akan dihapus.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm"
                                                        title="Keluarkan siswa">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4"
                                            class="text-center text-muted py-4">
                                            <i class="bi bi-person-x fs-3 d-block mb-2"></i>
                                            Belum ada siswa di kelas ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                <hr>

                {{-- DAFTAR GURU --}}
                <div class="mb-4">

                    <h6 class="section-title">
                        <i class="bi bi-person-workspace text-success me-2"></i>
                        Guru Pengajar
                    </h6>

                    <div class="d-flex flex-wrap">

                        @forelse($class->teachers as $teacher)

                            <div class="teacher-item">
                                <i class="bi bi-person-check-fill text-success"></i>

                                <div>
                                    <div class="fw-semibold small">
                                        {{ $teacher->name }}
                                    </div>
                                    <div class="text-muted" style="font-size:11px">
                                        {{ $teacher->email }}
                                    </div>
                                </div>

                                <form action="{{ route('admin.classes.teachers.remove', [$class->id, $teacher->id]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus {{ $teacher->name }} dari kelas ini? Akun guru tidak akan dihapus.')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm text-danger p-1"
                                            title="Hapus guru dari kelas">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </button>
                                </form>
                            </div>

                        @empty
                            <p class="text-muted small">
                                Belum ada guru yang ditugaskan pada kelas ini.
                            </p>
                        @endforelse

                    </div>
                </div>

                <hr>

                {{-- PENGATURAN GURU DAN SISWA --}}
                <div class="row g-4">

                    {{-- FORM GURU --}}
                    <div class="col-lg-6">

                        <div class="form-section h-100">

                            <h6 class="fw-bold mb-1">
                                <i class="bi bi-person-plus-fill text-success me-2"></i>
                                Atur Guru Pengajar
                            </h6>

                            <p class="text-muted small mb-3">
                                Pilih satu atau beberapa guru untuk mengajar kelas ini.
                            </p>

                            <form action="{{ route('admin.classes.teachers', $class->id) }}"
                                  method="POST">
                                @csrf

                                <label class="form-label fw-semibold">
                                    Pilih Guru
                                </label>

                                <select name="teacher_ids[]"
                                        class="form-select mb-3"
                                        multiple
                                        size="6">

                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}"
                                            {{ $class->teachers->contains('id', $teacher->id) ? 'selected' : '' }}>
                                            {{ $teacher->name }} - {{ $teacher->email }}
                                        </option>
                                    @endforeach

                                </select>

                                <small class="text-muted d-block mb-3">
                                    Gunakan Ctrl untuk memilih beberapa guru.
                                    Penyimpanan akan menggantikan penugasan sebelumnya.
                                </small>

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-save me-1"></i>
                                    Simpan Penugasan Guru
                                </button>
                            </form>

                        </div>
                    </div>

                    {{-- FORM SISWA --}}
                    <div class="col-lg-6">

                        <div class="form-section h-100">

                            <h6 class="fw-bold mb-1">
                                <i class="bi bi-person-add text-primary me-2"></i>
                                Tambahkan Siswa ke Kelas
                            </h6>

                            <p class="text-muted small mb-3">
                                Pilih siswa yang akan dimasukkan ke kelas ini.
                            </p>

                            <form action="{{ route('admin.classes.students', $class->id) }}"
                                  method="POST">
                                @csrf

                                <label class="form-label fw-semibold">
                                    Pilih Siswa
                                </label>

                                <select name="student_ids[]"
                                        class="form-select mb-3"
                                        multiple
                                        size="6">

                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}"
                                            {{ $class->students->contains('id', $student->id) ? 'selected' : '' }}>
                                            {{ $student->name }} - {{ $student->email }}
                                        </option>
                                    @endforeach

                                </select>

                                <small class="text-muted d-block mb-3">
                                    Gunakan Ctrl untuk memilih beberapa siswa.
                                    Siswa yang sudah terdaftar tetap dipertahankan.
                                </small>

                                <label class="form-label fw-semibold">
                                    Tahun Ajaran
                                </label>

                                <input type="text"
                                       name="academic_year"
                                       class="form-control mb-3"
                                       value="{{ $class->academic_year }}"
                                       placeholder="Contoh: 2026/2027">

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-person-plus me-1"></i>
                                    Tambahkan Siswa
                                </button>
                            </form>

                        </div>
                    </div>

                </div>

            </div>
        </div>

    @empty

        <div class="card class-card">
            <div class="card-body text-center py-5">
                <i class="bi bi-building fs-1 text-muted"></i>
                <h5 class="fw-bold mt-3">Belum Ada Kelas</h5>
                <p class="text-muted">
                    Silakan tambahkan kelas terlebih dahulu.
                </p>
            </div>
        </div>

    @endforelse

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $classes->links() }}
    </div>

</div>

@endsection
