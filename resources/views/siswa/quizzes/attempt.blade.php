@extends('layouts.app')

@section('title', 'Kerjakan Kuis')

@section('content')
<div class="container-fluid py-3">

    <style>
        .quiz-heading h3 {
            color: #163b2d;
            font-weight: 800;
        }

        .quiz-info-card,
        .question-card {
            border: 0;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,.055);
        }

        .question-card .card-body {
            padding: 24px;
        }

        .question-title {
            color: #163b2d;
            font-weight: 800;
        }

        .word-game {
            background: #f7f9ff;
            border: 1px solid #e0e8ff;
            border-radius: 16px;
            padding: 20px;
            margin-top: 18px;
        }

        .word-instruction {
            background: #e8f0ff;
            color: #183b70;
            border-radius: 10px;
            padding: 13px 15px;
            margin-bottom: 18px;
        }

        .word-grid {
            display: grid;
            grid-template-columns: repeat(var(--grid-columns), minmax(0, 1fr));
            gap: 5px;
            width: 100%;
            max-width: 650px;
            margin: 0 auto;
        }

        .word-cell {
            aspect-ratio: 1 / 1;
            min-width: 0;
            padding: 0;
            border: 1px solid #d7deeb;
            border-radius: 7px;
            background: #fff;
            color: #172b4d;
            font-size: clamp(12px, 2.3vw, 19px);
            font-weight: 800;
            cursor: pointer;
            transition: .15s;
        }

        .word-cell:hover {
            background: #e5edff;
            border-color: #6b91ed;
        }

        .word-cell.selected {
            background: #2878e8;
            color: #fff;
            border-color: #2878e8;
        }

        .word-cell.found {
            background: #baf2ca;
            color: #116b36;
            border-color: #75d995;
            cursor: default;
        }

        .word-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .word-label {
            background: #e3eafa;
            color: #24416d;
            border-radius: 20px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .word-label.found {
            background: #d4f6df;
            color: #14733b;
            text-decoration: line-through;
        }

        .word-label .check-icon {
            display: none;
        }

        .word-label.found .check-icon {
            display: inline;
        }

        .word-progress {
            background: #e9edf5;
            height: 9px;
            border-radius: 20px;
            overflow: hidden;
        }

        .word-progress-bar {
            height: 100%;
            width: 0;
            background: #20a45a;
            transition: width .2s;
        }

        .word-feedback {
            min-height: 25px;
            font-size: 13px;
            font-weight: 600;
        }

        @media(max-width: 576px) {
            .word-game {
                padding: 12px;
            }

            .word-grid {
                gap: 3px;
            }

            .word-cell {
                border-radius: 4px;
            }

            .question-card .card-body {
                padding: 17px;
            }
        }
    </style>

    {{-- HEADER KUIS --}}
    <div class="quiz-heading mb-4">
        <h3 class="mb-1">{{ $quiz->title }}</h3>
        <p class="text-muted mb-0">
            {{ $quiz->description }}
        </p>
    </div>

    {{-- INFORMASI KUIS --}}
    <div class="card quiz-info-card mb-4">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="text-muted small mb-1">Jumlah Soal</p>
                    <h5 class="fw-bold mb-0">
                        {{ $questions->count() }} Soal
                    </h5>
                </div>

                <div class="col-md-6">
                    <p class="text-muted small mb-1">Waktu Tersisa</p>
                    <h5 class="fw-bold text-danger mb-0" id="quizTimer">
                        {{ $quiz->duration ? 'Memuat timer...' : 'Tidak dibatasi' }}
                    </h5>
                </div>
            </div>
        </div>
    </div>

    @if($questions->count() > 0)

        <form id="quizForm"
              action="{{ route('siswa.quiz.submit', [$quiz->id, $attempt->id]) }}"
              method="POST">
            @csrf

            @foreach($questions as $index => $question)

                <div class="card question-card mb-4">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="question-title mb-0">
                                Soal {{ $index + 1 }}
                            </h5>

                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                {{ $question->points }} Poin
                            </span>
                        </div>

                        <p class="mb-3">
                            {{ $question->question }}
                        </p>

                        {{-- PILIHAN GANDA --}}
                        @if($question->question_type === 'multiple_choice')

                            @foreach($question->options as $option)
                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="answers[{{ $question->id }}][option_id]"
                                        id="option_{{ $option->id }}"
                                        value="{{ $option->id }}"
                                    >

                                    <label class="form-check-label"
                                           for="option_{{ $option->id }}">
                                        {{ $option->option_text }}
                                    </label>
                                </div>
                            @endforeach

                        {{-- BENAR SALAH --}}
                        @elseif($question->question_type === 'true_false')

                            <div class="d-flex gap-3 flex-wrap">
                                <label class="btn btn-outline-success">
                                    <input
                                        type="radio"
                                        name="answers[{{ $question->id }}][text]"
                                        value="Benar"
                                    >
                                    Benar
                                </label>

                                <label class="btn btn-outline-danger">
                                    <input
                                        type="radio"
                                        name="answers[{{ $question->id }}][text]"
                                        value="Salah"
                                    >
                                    Salah
                                </label>
                            </div>

                        {{-- ESAI --}}
                        @elseif($question->question_type === 'essay')

                            <textarea
                                name="answers[{{ $question->id }}][text]"
                                class="form-control"
                                rows="5"
                                placeholder="Tuliskan jawabanmu..."
                            ></textarea>

                        {{-- CARI KATA --}}
                        @elseif($question->question_type === 'word_search')

                            @php
                                $gameData = $question->game_data ?? [];
                                $grid = $gameData['grid'] ?? [];
                                $words = $gameData['words'] ?? [];
                                $columnCount = count($grid[0] ?? []);
                            @endphp

                            <div class="word-game"
                                 data-question="{{ $question->id }}">

                                <div class="word-instruction">
                                    <div class="fw-bold mb-1">
                                        <i class="bi bi-lightbulb-fill me-1"></i>
                                        Petunjuk Permainan
                                    </div>

                                    Klik huruf pertama, kemudian klik huruf terakhir
                                    dari kata yang ingin kamu temukan.
                                    Kata dapat tersusun mendatar, menurun, atau diagonal.
                                </div>

                                {{-- DAFTAR KATA --}}
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong>Kata yang harus ditemukan:</strong>

                                        <span class="badge bg-primary">
                                            <span class="found-count">0</span>
                                            / {{ count($words) }} ditemukan
                                        </span>
                                    </div>

                                    <div class="word-list">
                                        @foreach($words as $word)
                                            <span class="word-label"
                                                  data-word="{{ strtoupper($word) }}">
                                                <i class="bi bi-circle check-icon"></i>
                                                {{ strtoupper($word) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- PROGRESS --}}
                                <div class="word-progress mb-3">
                                    <div class="word-progress-bar"></div>
                                </div>

                                {{-- KOTAK HURUF --}}
                                @if(count($grid) > 0 && $columnCount > 0)

                                    <div class="word-grid"
                                         style="--grid-columns: {{ $columnCount }}">

                                        @foreach($grid as $rowIndex => $row)
                                            @foreach($row as $colIndex => $letter)
                                                <button
                                                    type="button"
                                                    class="word-cell"
                                                    data-row="{{ $rowIndex }}"
                                                    data-col="{{ $colIndex }}"
                                                    data-letter="{{ strtoupper($letter) }}"
                                                >
                                                    {{ strtoupper($letter) }}
                                                </button>
                                            @endforeach
                                        @endforeach

                                    </div>

                                @else
                                    <div class="alert alert-warning">
                                        Kotak huruf belum tersedia untuk soal ini.
                                    </div>
                                @endif

                                {{-- STATUS --}}
                                <div class="word-feedback text-primary mt-3">
                                    Pilih huruf pertama dari kata yang kamu cari.
                                </div>

                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary reset-selection mt-2">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Reset pilihan
                                </button>

                                {{-- JAWABAN UNTUK DIKIRIM --}}
                                <input
                                    type="hidden"
                                    name="answers[{{ $question->id }}][text]"
                                    class="found-words"
                                    value="{}"
                                >

                            </div>

                        @endif

                    </div>
                </div>

            @endforeach

            {{-- TOMBOL KUMPULKAN --}}
            <div class="card question-card">
                <div class="card-body text-end">
                    <button type="submit"
                            class="btn btn-success btn-lg px-4"
                            onclick="return confirm('Yakin ingin mengumpulkan jawaban?')">
                        <i class="bi bi-send me-1"></i>
                        Kumpulkan Jawaban
                    </button>
                </div>
            </div>

        </form>

    @else

        <div class="alert alert-warning">
            Belum ada soal pada kuis ini.
        </div>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // PERMAINAN CARI KATA
    document.querySelectorAll('.word-game').forEach(container => {

        const cells = Array.from(container.querySelectorAll('.word-cell'));
        const labels = Array.from(container.querySelectorAll('.word-label'));
        const input = container.querySelector('.found-words');
        const feedback = container.querySelector('.word-feedback');
        const countElement = container.querySelector('.found-count');
        const progressBar = container.querySelector('.word-progress-bar');
        const resetButton = container.querySelector('.reset-selection');

        let firstCell = null;
        let foundWords = {};

        const targets = labels.map(label => label.dataset.word.toUpperCase());

        function updateAnswer() {
            input.value = JSON.stringify(foundWords);
        }

        function updateProgress() {
            const foundCount = Object.keys(foundWords).length;
            const total = targets.length;

            countElement.textContent = foundCount;

            const percentage = total > 0
                ? (foundCount / total) * 100
                : 0;

            progressBar.style.width = percentage + '%';

            if (foundCount === total && total > 0) {
                feedback.textContent = 'Hebat! Semua kata berhasil ditemukan!';
                feedback.className = 'word-feedback text-success mt-3';
            }
        }

        function clearSelection() {
            cells.forEach(cell => {
                cell.classList.remove('selected');
            });

            firstCell = null;
        }

        function setFirstCell(cell) {
            clearSelection();

            firstCell = cell;
            cell.classList.add('selected');

            feedback.textContent = 'Sekarang klik huruf terakhir dari kata tersebut.';
            feedback.className = 'word-feedback text-primary mt-3';
        }

        function getLineCells(start, end) {
            const startRow = Number(start.dataset.row);
            const startCol = Number(start.dataset.col);
            const endRow = Number(end.dataset.row);
            const endCol = Number(end.dataset.col);

            const rowDifference = endRow - startRow;
            const colDifference = endCol - startCol;

            const isHorizontal = rowDifference === 0;
            const isVertical = colDifference === 0;
            const isDiagonal = Math.abs(rowDifference) === Math.abs(colDifference);

            if (!isHorizontal && !isVertical && !isDiagonal) {
                return null;
            }

            const steps = Math.max(
                Math.abs(rowDifference),
                Math.abs(colDifference)
            );

            if (steps === 0) {
                return null;
            }

            const rowStep = Math.sign(rowDifference);
            const colStep = Math.sign(colDifference);

            const result = [];

            for (let i = 0; i <= steps; i++) {
                const row = startRow + (rowStep * i);
                const col = startCol + (colStep * i);

                const cell = cells.find(item =>
                    Number(item.dataset.row) === row &&
                    Number(item.dataset.col) === col
                );

                if (!cell) return null;

                result.push(cell);
            }

            return result;
        }

        function checkWord(lineCells) {
            const selectedWord = lineCells
                .map(cell => cell.dataset.letter.toUpperCase())
                .join('');

            const reversedWord = selectedWord.split('').reverse().join('');

            const matchedWord = targets.find(word =>
                !foundWords[word] &&
                (word === selectedWord || word === reversedWord)
            );

            if (!matchedWord) {
                feedback.textContent = 'Belum cocok. Coba cari kata lainnya.';
                feedback.className = 'word-feedback text-danger mt-3';

                return false;
            }

            foundWords[matchedWord] = true;

            // Tandai huruf yang berhasil ditemukan
            lineCells.forEach(cell => {
                cell.classList.remove('selected');
                cell.classList.add('found');
                cell.disabled = true;
            });

            // Tandai kata pada daftar
            const matchedLabel = labels.find(label =>
                label.dataset.word.toUpperCase() === matchedWord
            );

            if (matchedLabel) {
                matchedLabel.classList.add('found');

                const icon = matchedLabel.querySelector('.check-icon');

                if (icon) {
                    icon.className = 'bi bi-check-circle-fill check-icon';
                }
            }

            feedback.textContent = 'Benar! Kata ' + matchedWord + ' ditemukan!';
            feedback.className = 'word-feedback text-success mt-3';

            updateAnswer();
            updateProgress();

            return true;
        }

        cells.forEach(cell => {

            cell.addEventListener('click', function () {

                if (cell.disabled) return;

                // Klik pertama untuk menentukan awal kata
                if (!firstCell) {
                    setFirstCell(cell);
                    return;
                }

                // Klik kedua untuk menentukan akhir kata
                const lineCells = getLineCells(firstCell, cell);

                if (!lineCells) {
                    setFirstCell(cell);

                    feedback.textContent =
                        'Pilih huruf yang berada dalam satu garis lurus.';

                    feedback.className = 'word-feedback text-warning mt-3';

                    return;
                }

                // Periksa apakah kata ditemukan
                const isFound = checkWord(lineCells);

                if (!isFound) {
                    // Jadikan huruf kedua sebagai awal pencarian berikutnya
                    setFirstCell(cell);
                } else {
                    clearSelection();
                }
            });

        });

        resetButton.addEventListener('click', function () {
            clearSelection();

            feedback.textContent = 'Pilihan direset. Klik huruf pertama kata.';
            feedback.className = 'word-feedback text-primary mt-3';
        });

        updateAnswer();
        updateProgress();

    });


    // TIMER KUIS
    const duration = {{ (int) ($quiz->duration ?? 0) }};
    const timerElement = document.getElementById('quizTimer');
    const form = document.getElementById('quizForm');

    if (duration > 0 && timerElement && form) {

        const startedAt = new Date(
            @json($attempt->started_at->toIso8601String())
        ).getTime();

        const deadline = startedAt + duration * 60 * 1000;
        let submitted = false;

        function updateTimer() {

            const remaining = Math.max(
                0,
                Math.floor((deadline - Date.now()) / 1000)
            );

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;

            timerElement.textContent =
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            if (remaining <= 0 && !submitted) {
                submitted = true;
                timerElement.textContent = 'Waktu habis';
                form.requestSubmit();
                return;
            }

            if (!submitted) {
                setTimeout(updateTimer, 1000);
            }
        }

        updateTimer();
    }

});
</script>
@endsection
