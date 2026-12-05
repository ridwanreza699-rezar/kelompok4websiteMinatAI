@extends('layouts.app')

@section('title', 'Kelola Siswa')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold">Kelola Siswa</h3>
        <p class="text-muted">Lihat akun, foto profil, dan informasi siswa yang terdaftar.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius:16px;">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Daftar Akun Siswa</h5>
                <span class="badge bg-primary">
                    Total: {{ $totalStudents }} Siswa
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama Siswa</th>
                            <th>Email</th>
                            <th>Kelas</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $students->firstItem() + $loop->index }}</td>

                            <td>
                                @if($student->profile_photo)
                                    <img
                                        src="{{ asset('storage/' . $student->profile_photo) }}"
                                        alt="Foto {{ $student->name }}"
                                        width="48"
                                        height="48"
                                        style="object-fit:cover;border-radius:50%;"
                                    >
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light text-secondary fw-bold"
                                         style="width:48px;height:48px;border-radius:50%;">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>

                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>

                            <td>
                                @forelse($student->enrolledClasses as $class)
                                    <span class="badge bg-light text-dark border mb-1">
                                        {{ $class->name }}
                                    </span>
                                @empty
                                    <span class="text-muted">Belum ada kelas</span>
                                @endforelse
                            </td>

                            <td>
                                {{ $student->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('guru.students.profile', $student->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Profil
                                    </a>

                                    <form
                                        action="{{ route('guru.students.destroy', $student->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun siswa ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada akun siswa.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $students->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
