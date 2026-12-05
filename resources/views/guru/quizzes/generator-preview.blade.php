@extends('layouts.app')

@section('title', 'Pratinjau Soal AI')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Pratinjau Soal</h3>
            <p class="text-muted mb-0">
                Periksa dan edit soal sebelum disimpan ke kuis.
            </p>
        </div>

        <span class="badge bg-success fs-6">
            {{ $preview['source'] ?? 'Generator' }}
        </span>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.quizzes.generator.save', $quiz) }}" method="POST">
        @csrf

        @foreach($preview['questions'] as $index => $question)
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <strong>Soal {{ $index + 1 }}</strong>

                    <span class="badge bg-secondary ms-2">
                        {{ strtoupper(str_replace('_', ' ', $preview['type'])) }}
                    </span>
                </div>

                <div class="card-body">

                    <input
                        type="hidden"
                        name="questions[{{ $index }}][type]"
                        value="{{ $preview['type'] }}"
                    >

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Pertanyaan
                        </label>

                        <textarea
                            class="form-control"
                            name="questions[{{ $index }}][question]"
                            rows="3"
                            required>{{ old("questions.$index.question", $question['question'] ?? '') }}</textarea>
                    </div>

                    @if($preview['type'] === 'multiple_choice')

                        <label class="form-label fw-semibold">
                            Pilihan Jawaban
                        </label>

                        @foreach(($question['options'] ?? []) as $optionIndex => $option)
                            <div class="input-group mb-2">
                                <span class="input-group-text">
                                    {{ chr(65 + $optionIndex) }}
                                </span>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="questions[{{ $index }}][options][{{ $optionIndex }}]"
                                    value="{{ old("questions.$index.options.$optionIndex", $option) }}"
                                    required
                                >
                            </div>
                        @endforeach

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jawaban Benar
                            </label>

                            <select
                                class="form-select"
                                name="questions[{{ $index }}][correct_index]"
                                required
                            >
                                @foreach(($question['options'] ?? []) as $optionIndex => $option)
                                    <option
                                        value="{{ $optionIndex }}"
                                        @selected(old("questions.$index.correct_index", $question['correct_index'] ?? 0) == $optionIndex)
                                    >
                                        {{ chr(65 + $optionIndex) }}. {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    @elseif($preview['type'] === 'true_false')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jawaban Benar
                            </label>

                            <select
                                class="form-select"
                                name="questions[{{ $index }}][answer]"
                                required
                            >
                                <option
                                    value="Benar"
                                    @selected(old("questions.$index.answer", $question['answer'] ?? '') === 'Benar')
                                >
                                    Benar
                                </option>

                                <option
                                    value="Salah"
                                    @selected(old("questions.$index.answer", $question['answer'] ?? '') === 'Salah')
                                >
                                    Salah
                                </option>
                            </select>
                        </div>

                    @elseif($preview['type'] === 'essay')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kunci Jawaban / Pedoman
                            </label>

                            <textarea
                                class="form-control"
                                name="questions[{{ $index }}][answer]"
                                rows="3"
                                required
                            >{{ old("questions.$index.answer", $question['answer'] ?? '') }}</textarea>
                        </div>

                    @elseif($preview['type'] === 'word_search')

                        <label class="form-label fw-semibold">
                            Daftar Kata
                        </label>

                        @foreach(($question['words'] ?? []) as $wordIndex => $word)
                            <input
                                type="text"
                                class="form-control mb-2"
                                name="questions[{{ $index }}][words][{{ $wordIndex }}]"
                                value="{{ old("questions.$index.words.$wordIndex", $word) }}"
                                minlength="3"
                                maxlength="12"
                                pattern="[a-zA-Z]+"
                                required
                            >
                        @endforeach

                        <small class="text-muted">
                            Masukkan 3–8 kata, tanpa spasi, dengan panjang 3–12 huruf.
                        </small>

                    @endif

                    <div class="mb-2 mt-3">
                        <label class="form-label fw-semibold">
                            Poin Soal
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            name="questions[{{ $index }}][points]"
                            value="{{ old("questions.$index.points", $question['points'] ?? $preview['points'] ?? 10) }}"
                            min="1"
                            max="100"
                            required
                        >
                    </div>

                </div>
            </div>
        @endforeach

        <div class="d-flex gap-2 flex-wrap mb-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle me-1"></i>
                Simpan Semua Soal
            </button>
        </div>

    </form>

    <form
        action="{{ route('guru.quizzes.generator.cancel', $quiz) }}"
        method="POST"
        class="mb-4"
    >
        @csrf

        <button
            type="submit"
            class="btn btn-outline-danger"
            onclick="return confirm('Batalkan pratinjau soal ini?')"
        >
            <i class="bi bi-x-circle me-1"></i>
            Batalkan Pratinjau
        </button>
    </form>

</div>
@endsection
