@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="container-fluid user-management">

    <style>
        .user-management .page-title {
            font-weight: 800;
            color: #163b2d;
        }

        .user-management .user-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .user-management .filter-box {
            background: #f8faf9;
            border: 1px solid #e8eeea;
            border-radius: 12px;
            padding: 16px;
        }

        .user-management .form-control,
        .user-management .form-select {
            min-height: 42px;
            border-radius: 9px;
        }

        .user-management .table th {
            white-space: nowrap;
            font-size: 13px;
            color: #52645a;
        }

        .user-management .table td {
            font-size: 14px;
        }

        .user-management .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e3f2e9;
            color: #237347;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin-right: 9px;
        }

        .user-management .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
    </style>

    <div class="mb-4">
        <h3 class="page-title">Manajemen Pengguna</h3>
        <p class="text-muted mb-0">
            Kelola dan pantau akun Admin, Guru, dan Siswa yang terdaftar dalam sistem.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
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

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card user-card">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Pengguna</h5>
                    <small class="text-muted">
                        Cari dan filter akun berdasarkan nama, email, atau hak akses.
                    </small>
                </div>

                <span class="badge bg-success rounded-pill px-3 py-2">
                    Total hasil: {{ $users->total() }} Pengguna
                </span>
            </div>

            {{-- PENCARIAN DAN FILTER --}}
            <form action="{{ route('admin.users.index') }}" method="GET"
                  class="filter-box mb-4">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-6">
                        <label class="form-label fw-semibold">
                            Cari Pengguna
                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Masukkan nama atau email..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">
                            Filter Hak Akses
                        </label>

                        <select name="role" class="form-select">
                            <option value="">Semua Role</option>
                            <option value="Admin" @selected(request('role') === 'Admin')>Admin</option>
                            <option value="Guru" @selected(request('role') === 'Guru')>Guru</option>
                            <option value="Siswa" @selected(request('role') === 'Siswa')>Siswa</option>
                        </select>
                    </div>

                    <div class="col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-fill">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="{{ route('admin.users.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>

            {{-- TABEL PENGGUNA --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Hak Akses</th>
                            <th>Tanggal Terdaftar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)

                            @php
                                $roleName = $user->role?->name ?? 'Belum ada role';

                                $roleColor = match ($roleName) {
                                    'Admin' => 'danger',
                                    'Guru' => 'primary',
                                    'Siswa' => 'success',
                                    default => 'secondary',
                                };
                            @endphp

                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="user-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>

                                        <span class="fw-semibold">
                                            {{ $user->name }}
                                        </span>
                                    </div>
                                </td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    <span class="badge bg-{{ $roleColor }} rounded-pill px-3 py-2">
                                        {{ $roleName }}
                                    </span>
                                </td>

                                <td>
                                    {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        {{-- TOMBOL EDIT --}}
                                        @if($roleName !== 'Admin' || $user->id === auth()->id())
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </a>
                                        @endif

                                        {{-- TOMBOL HAPUS --}}
                                        @if(in_array($roleName, ['Guru', 'Siswa']))
                                            <form
                                                action="{{ route('admin.users.destroy', $user->id) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}? Penghapusan akun bersifat permanen.')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">
                                                <i class="bi bi-shield-lock"></i>
                                                Dilindungi
                                            </span>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    Pengguna tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">
                    Menampilkan {{ $users->count() }} dari {{ $users->total() }} pengguna.
                </small>

                {{ $users->appends(request()->query())->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
