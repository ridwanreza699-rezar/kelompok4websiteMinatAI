@extends('layouts.app')

@section('title', 'Penilaian Siswa')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Penilaian Siswa</h3>
        <p class="text-muted">Lihat dan pantau hasil penilaian siswa.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4">

        <h5 class="fw-bold mb-3">Daftar Nilai Siswa</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Nama Penilaian</th>
                        <th>Kuis</th>
                        <th>Nilai</th>
                        <th>Nilai Maksimal</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($grades as $grade)
                        <tr>
                            <td>{{ $grades->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $grade->student?->name ?? 'Siswa tidak ditemukan' }}
                            </td>

                            <td>
                                {{ $grade->assessment_name ?? '-' }}
                            </td>

                            <td>
                                {{ $grade->quiz?->title ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ $grade->score }}</strong>
                            </td>

                            <td>{{ $grade->max_score }}</td>

                            <td>{{ $grade->notes ?? '-' }}</td>

                            <td>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editGrade{{ $grade->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data penilaian siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $grades->links() }}

    </div>
</div>

{{-- MODAL EDIT NILAI --}}
@foreach ($grades as $grade)
<div
    class="modal fade"
    id="editGrade{{ $grade->id }}"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form
                action="{{ route('guru.grades.update', $grade->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        Edit Nilai Siswa
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Siswa
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $grade->student?->name ?? 'Siswa tidak ditemukan' }}"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Penilaian
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $grade->assessment_name ?? '-' }}"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Kuis
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $grade->quiz?->title ?? '-' }}"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nilai Siswa
                        </label>

                        <input
                            type="number"
                            name="score"
                            class="form-control"
                            value="{{ $grade->score }}"
                            min="0"
                            max="{{ $grade->max_score }}"
                            step="0.01"
                            required>

                        <small class="text-muted">
                            Nilai maksimal: {{ $grade->max_score }}
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Catatan
                        </label>

                        <textarea
                            name="notes"
                            class="form-control"
                            rows="3"
                            maxlength="1000"
                            placeholder="Masukkan catatan penilaian">{{ $grade->notes }}</textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
@endforeach

@endsection
