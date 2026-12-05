@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Informasi Profil</h3>
        <p class="text-muted">
            Perbarui foto, nama, dan alamat email Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Informasi Profil --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person-circle text-success me-2"></i>
                        Informasi Profil
                    </h5>

                    <form action="{{ route('siswa.profile.update') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        {{-- Foto Profil --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Foto Profil
                            </label>

                            <div class="d-flex align-items-center gap-3 mb-3">

                                @if($student->profile_photo)
                                    <img
                                        src="{{ asset('storage/' . $student->profile_photo) }}"
                                        alt="Foto Profil"
                                        class="rounded-circle border"
                                        style="width:100px;height:100px;object-fit:cover;">
                                @else
                                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold"
                                         style="width:100px;height:100px;font-size:36px;">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div>
                                    <div class="fw-semibold">
                                        {{ $student->name }}
                                    </div>
                                    <small class="text-muted">
                                        JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                    </small>
                                </div>
                            </div>

                            <input
                                type="file"
                                name="profile_photo"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                            @error('profile_photo')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            @if($student->profile_photo)
                                <div class="form-check mt-2">
                                    <input
                                        type="checkbox"
                                        name="remove_photo"
                                        value="1"
                                        class="form-check-input"
                                        id="removePhoto">

                                    <label class="form-check-label text-danger"
                                           for="removePhoto">
                                        Hapus foto profil
                                    </label>
                                </div>
                            @endif
                        </div>

                        <hr>

                        {{-- Role Akun --}}
                        <div class="mb-3">
                            <label class="form-label">Role Akun</label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $student->role->name ?? 'Siswa' }}"
                                disabled>
                        </div>

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $student->name) }}"
                                maxlength="255"
                                required>
                            @error('name')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label">Alamat Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', $student->email) }}"
                                maxlength="255"
                                required>
                            @error('email')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </form>
                </div>
            </div>
        </div>

        {{-- Ganti Password --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-shield-lock text-success me-2"></i>
                        Ganti Password
                    </h5>

                    <form action="{{ route('siswa.profile.password') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                autocomplete="current-password"
                                required>
                            @error('current_password')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required>
                            @error('password')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Konfirmasi Password Baru
                            </label>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-key me-1"></i>
                            Perbarui Password
                        </button>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
