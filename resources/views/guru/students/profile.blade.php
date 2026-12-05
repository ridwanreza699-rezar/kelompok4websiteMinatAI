@extends('layouts.app')

@section('title', 'Profil Siswa')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('guru.students.index') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h3 class="fw-bold">Detail Profil Siswa</h3>
        <p class="text-muted">Informasi lengkap akun siswa.</p>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:18px;">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                @if($student->profile_photo)
                    <img src="{{ asset('storage/' . $student->profile_photo) }}"
                         alt="Foto {{ $student->name }}"
                         class="rounded-circle shadow-sm"
                         style="width:130px;height:130px;object-fit:cover;">
                @else
                    <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center mx-auto fw-bold"
                         style="width:130px;height:130px;font-size:48px;">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>
                @endif

                <h4 class="fw-bold mt-3 mb-1">{{ $student->name }}</h4>
                <span class="badge bg-primary">Siswa</span>
            </div>

            <hr>

            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted">Nama Lengkap</small>
                    <div class="fw-semibold">{{ $student->name }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Email</small>
                    <div class="fw-semibold">{{ $student->email ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Kelas</small>
                    <div class="fw-semibold">
                        @forelse($student->enrolledClasses as $class)
                            <span class="badge bg-light text-dark border">
                                {{ $class->name }}
                            </span>
                        @empty
                            Belum ada kelas
                        @endforelse
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Bergabung</small>
                    <div class="fw-semibold">
                        {{ $student->created_at?->format('d F Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Status Akun</small>
                    <div class="fw-semibold text-success">Terdaftar</div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
