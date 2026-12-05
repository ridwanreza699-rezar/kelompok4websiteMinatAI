@extends('layouts.app')

@section('title', 'Profil Guru')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Profil Guru</h3>
        <p class="text-muted">Kelola informasi akun dan keamanan profil Anda.</p>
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

    <div class="row g-4">

        {{-- INFORMASI PROFIL --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-1">Informasi Profil</h5>
                    <p class="text-muted small mb-0">
                        Perbarui foto, nama, dan alamat email Anda.
                    </p>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('guru.profile.update') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        {{-- FOTO PROFIL --}}
                        <div class="text-center mb-4">

                            @if($teacher->profile_photo)
                                <img
                                    src="{{ asset('storage/' . $teacher->profile_photo) }}"
                                    alt="Foto Profil"
                                    class="rounded-circle shadow-sm mb-3"
                                    width="120"
                                    height="120"
                                    style="object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center mx-auto mb-3"
                                     style="width:120px;height:120px;">
                                    <i class="bi bi-person-fill text-secondary"
                                       style="font-size:60px;"></i>
                                </div>
                            @endif

                            <div class="mt-2">
                                <label for="profile_photo"
                                       class="form-label fw-semibold">
                                    Foto Profil
                                </label>

                                <input
                                    type="file"
                                    name="profile_photo"
                                    id="profile_photo"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                </small>

                                {{-- TOMBOL HAPUS FOTO --}}
                                @if($teacher->profile_photo)
                                    <div class="mt-3">
                                        <button
                                            type="submit"
                                            name="remove_photo"
                                            value="1"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')">

                                            <i class="bi bi-trash me-1"></i>
                                            Hapus Foto Profil
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <hr>

                        {{-- NAMA --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name', $teacher->name) }}"
                                placeholder="Masukkan nama lengkap"
                                required>
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                Alamat Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email', $teacher->email) }}"
                                placeholder="Masukkan alamat email"
                                required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </form>
                </div>
            </div>
        </div>

        {{-- UBAH PASSWORD --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-1">Keamanan Akun</h5>
                    <p class="text-muted small mb-0">
                        Ubah password untuk menjaga keamanan akun.
                    </p>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('guru.profile.password') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- PASSWORD LAMA --}}
                        <div class="mb-3">
                            <label for="current_password"
                                   class="form-label fw-semibold">
                                Password Lama
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                class="form-control"
                                placeholder="Masukkan password lama"
                                autocomplete="current-password"
                                required>
                        </div>

                        {{-- PASSWORD BARU --}}
                        <div class="mb-3">
                            <label for="password"
                                   class="form-label fw-semibold">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required>
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="mb-4">
                            <label for="password_confirmation"
                                   class="form-label fw-semibold">
                                Konfirmasi Password Baru
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-shield-lock me-1"></i>
                            Ubah Password
                        </button>

                    </form>

                </div>
            </div>

            {{-- INFORMASI AKUN --}}
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Informasi Akun
                    </h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Role</span>
                        <span class="fw-semibold">Guru</span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">ID Pengguna</span>
                        <span class="fw-semibold">{{ $teacher->id }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
