@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Materi Pembelajaran</h3>
        <p class="text-muted">Kelola materi pembelajaran untuk siswa.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- FORM TAMBAH MATERI --}}
    <div class="card border-0 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-3">Tambah Materi Baru</h5>

        <form action="{{ route('guru.materials.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Materi</label>
                <input type="text" name="title" class="form-control"
                    value="{{ old('title') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <input type="text" name="subject" class="form-control"
                        value="{{ old('subject') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Topik</label>
                    <input type="text" name="topic" class="form-control"
                        value="{{ old('topic') }}">
                </div>
            </div>

            {{-- TARGET KELAS --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Materi Ditujukan Untuk</label>
                <select name="class_scope" class="form-select" required>
                    <option value="all" {{ old('class_scope', 'all') == 'all' ? 'selected' : '' }}>
                        Semua Kelas
                    </option>

                    @foreach (['VII', 'VIII', 'IX'] as $grade)
                        <optgroup label="KELAS {{ $grade }}">
                            @foreach ($classes->where('grade_level', $grade) as $class)
                                <option value="class:{{ $class->id }}"
                                    {{ old('class_scope') == 'class:' . $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach

                            <option value="grade:{{ $grade }}"
                                {{ old('class_scope') == 'grade:' . $grade ? 'selected' : '' }}>
                                Seluruh Kelas {{ $grade }}
                            </option>
                        </optgroup>
                    @endforeach
                </select>
                <small class="text-muted">
                    Pilih satu kelas, seluruh tingkat kelas, atau semua kelas.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Materi</label>
                <textarea name="content" class="form-control" rows="6">{{ old('content') }}</textarea>
            </div>

            <hr>
            <h6 class="fw-bold mb-3">Media Pembelajaran Tambahan</h6>

            <div class="mb-3">
                <label class="form-label">Link Video YouTube</label>
                <input type="url" name="youtube_url" class="form-control"
                    value="{{ old('youtube_url') }}"
                    placeholder="https://www.youtube.com/watch?v=...">
                <small class="text-muted">
                    Masukkan link video YouTube untuk membantu siswa memahami materi.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Materi</label>
                <input type="file" name="image" class="form-control"
                    accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Lampiran File (PDF, DOC, DOCX, PPT, PPTX)</label>
                <input type="file" name="files[]" class="form-control" multiple
                    accept=".pdf,.doc,.docx,.ppt,.pptx">
                <small class="text-muted">Maksimal 10 MB untuk setiap file.</small>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_published" value="1"
                    class="form-check-input" id="is_published"
                    {{ old('is_published') ? 'checked' : '' }}>
                <label class="form-check-label" for="is_published">
                    Publikasikan materi agar dapat dilihat siswa
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Materi
            </button>
        </form>
    </div>

    {{-- DAFTAR MATERI --}}
    <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-3">Daftar Materi Saya</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Judul Materi</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Media dan Lampiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($materials as $material)
                        <tr>
                            <td>{{ $materials->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $material->title }}</strong>
                                <div class="small text-muted">{{ $material->topic }}</div>
                            </td>
                            <td>{{ $material->subject }}</td>
                            <td>
                                @if ($material->target_grade)
                                    Seluruh Kelas {{ $material->target_grade }}
                                @elseif ($material->schoolClass)
                                    {{ $material->schoolClass->name }}
                                @else
                                    Semua Kelas
                                @endif
                            </td>
                            <td>
                                @if ($material->is_published)
                                    <span class="badge bg-success">Dipublikasikan</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>
                                @if ($material->youtube_url)
                                    <a href="{{ $material->youtube_url }}" target="_blank"
                                        class="d-block small mb-1">
                                        <i class="bi bi-youtube"></i> Video YouTube
                                    </a>
                                @endif

                                @if ($material->image_path)
                                    <a href="{{ asset('storage/' . $material->image_path) }}"
                                        target="_blank" class="d-block small mb-1">
                                        <i class="bi bi-image"></i> Lihat Gambar
                                    </a>
                                @endif

                                @foreach ($material->attachments as $attachment)
                                    <a href="{{ asset('storage/' . $attachment->file_path) }}"
                                        target="_blank" class="d-block small">
                                        {{ $attachment->file_name }}
                                    </a>
                                @endforeach

                                @if (!$material->youtube_url && !$material->image_path && $material->attachments->isEmpty())
                                    <span class="text-muted small">Tidak ada media</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning mb-1"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#editMaterial{{ $material->id }}">
                                    Edit
                                </button>

                                <form action="{{ route('guru.materials.destroy', $material->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- FORM EDIT MATERI --}}
                        <tr class="collapse" id="editMaterial{{ $material->id }}">
                            <td colspan="7">
                                <div class="p-3 bg-light rounded">
                                    <h6 class="fw-bold">Edit Materi</h6>

                                    <form action="{{ route('guru.materials.update', $material->id) }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-2">
                                            <label class="form-label">Judul</label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $material->title }}" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label">Mata Pelajaran</label>
                                                <input type="text" name="subject" class="form-control"
                                                    value="{{ $material->subject }}" required>
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <label class="form-label">Topik</label>
                                                <input type="text" name="topic" class="form-control"
                                                    value="{{ $material->topic }}">
                                            </div>
                                        </div>

                                        {{-- TARGET KELAS EDIT --}}
                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">Materi Ditujukan Untuk</label>
                                            <select name="class_scope" class="form-select" required>
                                                <option value="all"
                                                    {{ !$material->class_id && !$material->target_grade ? 'selected' : '' }}>
                                                    Semua Kelas
                                                </option>

                                                @foreach (['VII', 'VIII', 'IX'] as $grade)
                                                    <optgroup label="KELAS {{ $grade }}">
                                                        @foreach ($classes->where('grade_level', $grade) as $class)
                                                            <option value="class:{{ $class->id }}"
                                                                {{ $material->class_id == $class->id ? 'selected' : '' }}>
                                                                {{ $class->name }}
                                                            </option>
                                                        @endforeach

                                                        <option value="grade:{{ $grade }}"
                                                            {{ $material->target_grade == $grade ? 'selected' : '' }}>
                                                            Seluruh Kelas {{ $grade }}
                                                        </option>
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label">Deskripsi</label>
                                            <textarea name="description" class="form-control" rows="2">{{ $material->description }}</textarea>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label">Isi Materi</label>
                                            <textarea name="content" class="form-control" rows="4">{{ $material->content }}</textarea>
                                        </div>

                                        <hr>
                                        <h6 class="fw-bold">Media Pembelajaran</h6>

                                        <div class="mb-2">
                                            <label class="form-label">Link Video YouTube</label>
                                            <input type="url" name="youtube_url" class="form-control"
                                                value="{{ $material->youtube_url }}"
                                                placeholder="https://www.youtube.com/watch?v=...">
                                        </div>

                                        @if ($material->image_path)
                                            <div class="mb-2">
                                                <label class="form-label d-block">Gambar Saat Ini</label>
                                                <img src="{{ asset('storage/' . $material->image_path) }}"
                                                    alt="Gambar materi"
                                                    style="max-width: 180px; max-height: 120px; object-fit: cover;"
                                                    class="rounded mb-2">
                                            </div>
                                        @endif

                                        <div class="mb-2">
                                            <label class="form-label">Ganti / Upload Gambar</label>
                                            <input type="file" name="image" class="form-control"
                                                accept=".jpg,.jpeg,.png,.webp">
                                            <small class="text-muted">Maksimal 5 MB. Kosongkan jika tidak ingin mengganti gambar.</small>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label">Tambah Lampiran</label>
                                            <input type="file" name="files[]" class="form-control" multiple
                                                accept=".pdf,.doc,.docx,.ppt,.pptx">
                                            <small class="text-muted">Maksimal 10 MB untuk setiap file.</small>
                                        </div>

                                        <div class="form-check mb-3">
                                            <input type="checkbox" name="is_published" value="1"
                                                class="form-check-input"
                                                id="published{{ $material->id }}"
                                                {{ $material->is_published ? 'checked' : '' }}>
                                            <label class="form-check-label"
                                                for="published{{ $material->id }}">
                                                Publikasikan materi
                                            </label>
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
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada materi pembelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $materials->links() }}
    </div>
</div>
@endsection
