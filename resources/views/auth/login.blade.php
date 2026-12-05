@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-page">
    <div class="login-card">
        <div class="login-art">
            <div>
                <div class="login-art-icon mb-4">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h2 class="fw-bold mb-3">Temukan Minat Belajarmu!</h2>
                <p class="art-description opacity-75">
                    Platform pembelajaran Informatika untuk membantu siswa
                    mengenali minat belajar melalui teknologi dan Artificial Intelligence.
                </p>
            </div>
            <div class="art-description small opacity-75">
                <i class="bi bi-shield-check me-2"></i>
                Sistem pembelajaran digital yang aman dan terintegrasi.
            </div>
        </div>

        <div class="login-form">
            <div class="mb-4">
                <span class="badge rounded-pill px-3 py-2 mb-3"
                      style="background:#eef0ff;color:#4f46e5">
                    SELAMAT DATANG
                </span>
                <h3 class="fw-bold">Masuk ke Akun</h3>
                <p class="muted">Silakan masuk untuk melanjutkan pembelajaran.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Login gagal!</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-envelope text-secondary"></i>
                        </span>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com"
                               value="{{ old('email') }}"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-lock text-secondary"></i>
                        </span>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               required>

                        <button class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="remember"
                               id="remember"
                               value="1">
                        <label class="form-check-label small" for="remember">
                            Ingat saya
                        </label>
                    </div>

                    <span class="small text-muted">
                        Lupa password? Hubungi admin.
                    </span>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3">
                    Masuk Sekarang
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="text-center mt-4">
                <span class="muted">Belum mempunyai akun siswa?</span>
                <a href="{{ route('register') }}"
                   class="fw-bold small"
                   style="color:#4f46e5">
                    Daftar sekarang
                </a>
            </div>

            <div class="text-center mt-4">
                <small class="text-muted">
                    © {{ date('Y') }} Sistem Informasi Minat Belajar Informatika
                </small>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
@endsection
