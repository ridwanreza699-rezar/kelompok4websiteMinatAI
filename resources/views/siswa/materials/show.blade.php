@extends('layouts.app')

@section('title', 'Detail Materi')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('siswa.materials.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Materi
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <span class="badge bg-success mb-3">
                {{ $material->subject }}
            </span>

            <h3 class="fw-bold mb-2">
                {{ $material->title }}
            </h3>

            <p class="text-muted">
                Topik: {{ $material->topic ?? '-' }}
            </p>

            <hr>

            <h5 class="fw-bold">Deskripsi Materi</h5>
            <p>{{ $material->description ?? 'Tidak ada deskripsi.' }}</p>

            {{-- GAMBAR MATERI --}}
            @if ($material->image_path)
                <hr>

                <h5 class="fw-bold mb-3">Gambar Materi</h5>

                <div class="text-center mb-4">
                    <img src="{{ asset('storage/' . $material->image_path) }}"
                        alt="Gambar {{ $material->title }}"
                        class="img-fluid rounded shadow-sm"
                        style="max-height: 450px; object-fit: contain;">
                </div>
            @endif

            <hr>

            <h5 class="fw-bold mb-3">Isi Pembelajaran</h5>

            <div class="mb-4" style="line-height: 1.8;">
                {!! nl2br(e($material->content ?? 'Isi materi belum tersedia.')) !!}
            </div>

            {{-- VIDEO YOUTUBE --}}
            @if ($material->youtube_url)
                @php
                    $youtubeUrl = $material->youtube_url;
                    $youtubeId = null;

                    $host = parse_url($youtubeUrl, PHP_URL_HOST);
                    $path = parse_url($youtubeUrl, PHP_URL_PATH);
                    $query = parse_url($youtubeUrl, PHP_URL_QUERY);

                    if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'])) {
                        if ($path === '/watch') {
                            parse_str($query ?? '', $params);
                            $youtubeId = $params['v'] ?? null;
                        } elseif (preg_match('~^/(embed|shorts)/([a-zA-Z0-9_-]+)~', $path ?? '', $matches)) {
                            $youtubeId = $matches[2];
                        }
                    } elseif (in_array($host, ['youtu.be', 'www.youtu.be'])) {
                        $youtubeId = ltrim($path ?? '', '/');
                    }
                @endphp

                @if ($youtubeId && preg_match('/^[a-zA-Z0-9_-]{11}$/', $youtubeId))
                    <hr>

                    <h5 class="fw-bold mb-3">Video Pembelajaran</h5>

                    <div class="ratio ratio-16x9 mb-4">
                        <iframe
                            src="https://www.youtube.com/embed/{{ $youtubeId }}"
                            title="Video Pembelajaran"
                            allowfullscreen
                            loading="lazy">
                        </iframe>
                    </div>
                @else
                    <div class="alert alert-warning">
                        Video tidak dapat ditampilkan. Silakan periksa tautan YouTube.
                        <a href="{{ $youtubeUrl }}" target="_blank">Buka video di YouTube</a>.
                    </div>
                @endif
            @endif

            {{-- LAMPIRAN --}}
            @if($material->attachments->count() > 0)
                <hr>

                <h5 class="fw-bold mb-3">Lampiran Materi</h5>

                @foreach($material->attachments as $attachment)
                    <div class="d-flex align-items-center justify-content-between border rounded p-3 mb-2">
                        <div>
                            <i class="bi bi-file-earmark-text text-success me-2"></i>
                            {{ $attachment->file_name }}
                        </div>

                        <a href="{{ asset('storage/' . $attachment->file_path) }}"
                           target="_blank"
                           class="btn btn-outline-success btn-sm">
                            Lihat File
                        </a>
                    </div>
                @endforeach
            @endif

        </div>
    </div>

</div>
@endsection
