@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Data Nilai Siswa</h3>
        <p class="text-muted">
            Lihat hasil pengerjaan kuis dan nilai pembelajaran siswa.
        </p>
    </div>

    @if($grades->count() > 0)

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Siswa</th>
                                <th>Nama Penilaian</th>
                                <th>Kuis</th>
                                <th>Nilai</th>
                                <th>Nilai Maksimal</th>
                                <th>Catatan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($grades as $grade)
                                <tr>
                                    <td>
                                        {{ $grades->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        {{ $grade->student->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $grade->assessment_name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $grade->quiz->title ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-success">
                                            {{ $grade->score }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $grade->max_score }}
                                    </td>

                                    <td>
                                        {{ $grade->notes ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $grade->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $grades->links() }}
                </div>

            </div>
        </div>

    @else

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">

                <i class="bi bi-award fs-1 text-muted"></i>

                <h5 class="mt-3">Belum Ada Nilai Siswa</h5>

                <p class="text-muted mb-0">
                    Nilai siswa akan muncul setelah mereka menyelesaikan kuis.
                </p>

            </div>
        </div>

    @endif

</div>
@endsection
