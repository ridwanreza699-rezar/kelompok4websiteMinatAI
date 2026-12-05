@extends('layouts.app')

@section('title', 'Kelola Pengembang')
@section('page-title', 'Kelola Profil Pengembang')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Profil Pengembang</h4>
    <p class="text-muted">
        Kelola informasi anggota tim pengembang website.
    </p>
</div>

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

{{-- FORM TAMBAH PENGEMBANG --}}
<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-person-plus me-2"></i>
        Tambah Pengembang
    </h5>

    <form action="{{ route('admin.developers.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control"
                       value="{{ old('nim') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Program Studi</label>
                <input type="text" name="study_program" class="form-control"
                       value="{{ old('study_program') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Jabatan / Peran</label>
                <input type="text" name="role" class="form-control"
                       placeholder="Contoh: Web Developer"
                       value="{{ old('role') }}">
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Deskripsi (Opsional)</label>
                <textarea name="description" class="form-control"
                          rows="3"
                          placeholder="Ceritakan sedikit tentang pengembang...">{{ old('description') }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Foto Profil</label>
                <input type="file" name="photo" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">
                    JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Instagram (Opsional)</label>
                <input type="url" name="instagram_url" class="form-control"
                       placeholder="https://www.instagram.com/username"
                       value="{{ old('instagram_url') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">GitHub (Opsional)</label>
                <input type="url" name="github_url" class="form-control"
                       placeholder="https://github.com/username"
                       value="{{ old('github_url') }}">
            </div>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Simpan Pengembang
        </button>

    </form>
</div>

{{-- DAFTAR PENGEMBANG --}}
<div class="content-card">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-people me-2"></i>
        Daftar Pengembang
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($developers as $index => $developer)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            @if($developer->photo)
                                <img src="{{ asset('storage/' . $developer->photo) }}"
                                     width="45" height="45"
                                     class="rounded-circle"
                                     style="object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                     style="width:45px;height:45px;">
                                    <i class="bi bi-person fs-4 text-muted"></i>
                                </div>
                            @endif
                        </td>

                        <td>{{ $developer->name }}</td>
                        <td>{{ $developer->nim ?? '-' }}</td>
                        <td>{{ $developer->study_program ?? '-' }}</td>
                        <td>{{ $developer->role ?? '-' }}</td>

                        <td>
                            @if($developer->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>

                        <td>
                            <button class="btn btn-sm btn-warning"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#editDeveloper{{ $developer->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <form action="{{ route('admin.developers.destroy', $developer) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- FORM EDIT --}}
                    <tr class="collapse" id="editDeveloper{{ $developer->id }}">
                        <td colspan="8">

                            <div class="p-3 bg-light rounded">

                                <h6 class="fw-bold mb-3">
                                    Edit Profil: {{ $developer->name }}
                                </h6>

                                <form action="{{ route('admin.developers.update', $developer) }}"
                                      method="POST"
                                      enctype="multipart/form-data">

                                    @csrf
                                    @method('PUT')

                                    <div class="row">

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nama *</label>
                                            <input type="text" name="name"
                                                   class="form-control"
                                                   value="{{ $developer->name }}"
                                                   required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">NIM</label>
                                            <input type="text" name="nim"
                                                   class="form-control"
                                                   value="{{ $developer->nim }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Program Studi</label>
                                            <input type="text" name="study_program"
                                                   class="form-control"
                                                   value="{{ $developer->study_program }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Peran</label>
                                            <input type="text" name="role"
                                                   class="form-control"
                                                   value="{{ $developer->role }}">
                                        </div>

                                        <div class="col-12 mb-3">
                                            <label class="form-label">Deskripsi (Opsional)</label>
                                            <textarea name="description"
                                                      class="form-control"
                                                      rows="2">{{ $developer->description }}</textarea>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Ganti Foto</label>
                                            <input type="file" name="photo"
                                                   class="form-control"
                                                   accept=".jpg,.jpeg,.png,.webp">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Urutan Tampilan</label>
                                            <input type="number" name="display_order"
                                                   class="form-control" min="1"
                                                   value="{{ $developer->display_order }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Instagram (Opsional)</label>
                                            <input type="url" name="instagram_url"
                                                   class="form-control"
                                                   placeholder="https://www.instagram.com/username"
                                                   value="{{ $developer->instagram_url }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">GitHub (Opsional)</label>
                                            <input type="url" name="github_url"
                                                   class="form-control"
                                                   placeholder="https://github.com/username"
                                                   value="{{ $developer->github_url }}">
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="form-check">
                                                <input type="checkbox"
                                                       name="is_active"
                                                       value="1"
                                                       class="form-check-input"
                                                       id="active{{ $developer->id }}"
                                                       {{ $developer->is_active ? 'checked' : '' }}>

                                                <label class="form-check-label"
                                                       for="active{{ $developer->id }}">
                                                    Tampilkan profil ini
                                                </label>
                                            </div>
                                        </div>

                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Simpan Perubahan
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada profil pengembang.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection
