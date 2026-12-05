@extends('layouts.app')

@section('title', 'Manajemen Akun Guru')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Manajemen Akun Guru</h3>
        <p class="text-muted">Buat akun guru dan lihat kelas yang menjadi tanggung jawabnya.</p>
    </div>

    {{-- FORM TAMBAH GURU --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Tambah Akun Guru</h5>

            <form action="{{ route('admin.teachers.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Guru</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" placeholder="Masukkan nama guru" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" placeholder="guru@email.com" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-person-plus"></i> Buat Akun Guru
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR GURU --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar Akun Guru</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama Guru</th>
                            <th>Email</th>
                            <th>Kelas yang Diampu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($teachers as $index => $teacher)
                            <tr>
                                <td>{{ $teachers->firstItem() + $index }}</td>
                                <td>{{ $teacher->name }}</td>
                                <td>{{ $teacher->email }}</td>
                                <td>
                                    @forelse($teacher->teachingClasses as $class)
                                        <span class="badge bg-success mb-1">
                                            {{ $class->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted">Belum ditugaskan</span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada akun guru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $teachers->links() }}
        </div>
    </div>

</div>
@endsection
