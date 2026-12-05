@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Pengaturan Sistem</h4>
    <p class="text-muted">
        Kelola konfigurasi dan informasi umum aplikasi Analisis Minat Belajar Informatika.
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan saat menyimpan pengaturan.</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">

    {{-- INFORMASI --}}
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mb-3"
                     style="width:55px;height:55px;">
                    <i class="bi bi-gear fs-3"></i>
                </div>

                <h5 class="fw-bold">Konfigurasi Aplikasi</h5>

                <p class="text-muted">
                    Halaman ini digunakan untuk mengelola informasi dan konfigurasi umum sistem.
                </p>

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total pengaturan</span>
                    <strong>{{ $settings->count() }}</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Status sistem</span>
                    <span class="badge bg-success">Aktif</span>
                </div>

            </div>
        </div>

    </div>

    {{-- FORM PENGATURAN --}}
    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <div class="d-flex align-items-center mb-4">
                    <i class="bi bi-sliders fs-4 text-success me-2"></i>
                    <div>
                        <h5 class="fw-bold mb-0">Konfigurasi Umum</h5>
                        <small class="text-muted">
                            Ubah nilai pengaturan yang tersedia.
                        </small>
                    </div>
                </div>

                @if($settings->count() > 0)

                    <form action="{{ route('admin.settings.update') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        @php
                            $groupedSettings = $settings->groupBy('setting_group');
                        @endphp

                        @foreach($groupedSettings as $group => $items)

                            <div class="mb-4">

                                <h6 class="fw-bold text-success mb-3">
                                    <i class="bi bi-folder2-open me-2"></i>
                                    {{ ucfirst($group ?: 'Umum') }}
                                </h6>

                                @foreach($items as $setting)

                                    <div class="mb-3">

                                        <label class="form-label fw-semibold">
                                            {{ ucwords(str_replace('_', ' ', $setting->setting_key)) }}
                                        </label>

                                        <input
                                            type="text"
                                            name="settings[{{ $setting->setting_key }}]"
                                            class="form-control"
                                            value="{{ old('settings.' . $setting->setting_key, $setting->setting_value) }}"
                                        >

                                        @error('settings.' . $setting->setting_key)
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                @endforeach

                            </div>

                            @if(!$loop->last)
                                <hr class="my-4">
                            @endif

                        @endforeach

                        <div class="d-flex justify-content-end mt-4">

                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save me-2"></i>
                                Simpan Pengaturan
                            </button>

                        </div>

                    </form>

                @else

                    <div class="text-center py-5">
                        <i class="bi bi-gear fs-1 text-muted"></i>

                        <h5 class="mt-3 fw-bold">
                            Belum Ada Pengaturan
                        </h5>

                        <p class="text-muted mb-0">
                            Belum ada konfigurasi sistem yang tersedia di database.
                        </p>
                    </div>

                @endif

            </div>
        </div>

    </div>

</div>

@endsection
