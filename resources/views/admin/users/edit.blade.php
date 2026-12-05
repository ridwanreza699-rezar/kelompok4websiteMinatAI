@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<style>
    .user-edit-wrapper {
        max-width: 850px;
        margin: 0 auto;
        padding-bottom: 35px;
    }

    .user-edit-heading {
        margin-bottom: 25px;
    }

    .user-edit-heading h3 {
        font-weight: 800;
        color: #163b2d;
    }

    .user-edit-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(0,0,0,.04);
    }

    .user-edit-card h5 {
        font-weight: 800;
        margin-bottom: 20px;
        color: #163b2d;
    }

    .user-edit-card label {
        font-weight: 600;
        margin-bottom: 7px;
    }

    .user-edit-card .form-control,
    .user-edit-card .form-select {
        border-radius: 9px;
        padding: 11px 13px;
    }

    .user-edit-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }
</style>

<div class="user-edit-wrapper">

    <div class="user-edit-heading">
        <h3>Edit Pengguna</h3>
        <p class="text-muted mb-0">
            Ubah informasi akun dan atur ulang password pengguna.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT DATA --}}
    <div class="user-edit-card">

        <h5>Informasi Pengguna</h5>

        <form action="{{ route('admin.users.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $user->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $user->email) }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Role Pengguna</label>

                @if($user->id === auth()->id())
                    <input type="text"
                           class="form-control"
                           value="{{ $user->role?->name }} (akun sendiri)"
                           disabled>
                    <small class="text-muted">
                        Role akun sendiri tidak dapat diubah.
                    </small>
                @else
                    <select name="role_id" class="form-select" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}"
                                {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="user-edit-actions">
                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>

    {{-- FORM RESET PASSWORD --}}
    <div class="user-edit-card">

        <h5>Reset Password</h5>

        <p class="text-muted">
            Masukkan password baru untuk akun
            <strong>{{ $user->name }}</strong>.
        </p>

        <form action="{{ route('admin.users.password', $user->id) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       minlength="8"
                       placeholder="Minimal 8 karakter"
                       required>
            </div>

            <div class="mb-3">
                <label>Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       minlength="8"
                       placeholder="Ulangi password baru"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-warning"
                    onclick="return confirm('Yakin ingin mereset password pengguna ini?')">
                Reset Password
            </button>

        </form>
    </div>

</div>

@endsection