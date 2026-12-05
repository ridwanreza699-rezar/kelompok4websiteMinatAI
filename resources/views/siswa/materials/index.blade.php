@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Materi Pembelajaran</h3>
        <p class="text-muted">
            Pelajari materi Informatika yang telah dibagikan oleh guru.
        </p>
    </div>

    @if($materials->count() > 0)
        <div class="row g-4">
            @foreach($materials as $material)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">

                            <span class="badge bg-success-subtle text-success mb-3">
                                {{ $material->subject }}
                            </span>

                            <h5 class="fw-bold">
                                {{ $material->title }}
                            </h5>

                            <p class="text-muted small mb-2">
                                Topik: {{ $material->topic ?? '-' }}
                            </p>

                            <p class="text-muted">
                                {{ Str::limit($material->description, 120) }}
                            </p>

                            <a href="{{ route('siswa.materials.show', $material->id) }}"
                               class="btn btn-success btn-sm">
                                <i class="bi bi-book me-1"></i>
                                Pelajari Materi
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $materials->links() }}
        </div>

    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-journal-text fs-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Materi</h5>
                <p class="text-muted mb-0">
                    Materi pembelajaran belum tersedia.
                </p>
            </div>
        </div>
    @endif

</div>
@endsection
