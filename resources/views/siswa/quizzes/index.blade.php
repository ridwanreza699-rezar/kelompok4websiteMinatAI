@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Kuis Informatika</h3>
        <p class="text-muted">
            Pilih kuis untuk menguji pemahamanmu terhadap materi Informatika.
        </p>
    </div>

    @if($quizzes->count() > 0)
        <div class="row g-4">
            @foreach($quizzes as $quiz)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">

                            <div class="mb-3">
                                <span class="badge bg-primary-subtle text-primary">
                                    Kuis Informatika
                                </span>
                            </div>

                            <h5 class="fw-bold">
                                {{ $quiz->title }}
                            </h5>

                            <p class="text-muted">
                                {{ Str::limit($quiz->description, 120) }}
                            </p>

                            <p class="small text-muted mb-2">
                                <i class="bi bi-clock me-1"></i>
                                Durasi: {{ $quiz->duration ?? 0 }} menit
                            </p>

                            <p class="small text-muted mb-3">
                                <i class="bi bi-people me-1"></i>
                                Kelas:
                                {{ $quiz->schoolClass->name ?? 'Semua Kelas' }}
                            </p>

                            <form action="{{ route('siswa.quizzes.start', $quiz->id) }}"
                                  method="POST">
                                @csrf

                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-play-circle me-1"></i>
                                    Mulai Kuis
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $quizzes->links() }}
        </div>

    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-patch-question fs-1 text-muted"></i>

                <h5 class="mt-3">Belum Ada Kuis</h5>

                <p class="text-muted mb-0">
                    Belum ada kuis yang diterbitkan oleh guru.
                </p>
            </div>
        </div>
    @endif

</div>
@endsection
