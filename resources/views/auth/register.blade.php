<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Minat Informatika AI</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff, #f5f3ff);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            width: 100%;
            max-width: 470px;
            background: white;
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(49, 46, 129, 0.12);
        }

        .logo {
            width: 60px;
            height: 60px;
            margin: auto;
            border-radius: 17px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 700;
        }

        .btn-register {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-register:hover {
            color: white;
            opacity: 0.9;
        }

        .form-control, .form-select {
            padding: 11px;
            border-radius: 10px;
        }

        .input-group .form-control {
            border-radius: 10px 0 0 10px;
        }

        .input-group .btn {
            border-radius: 0 10px 10px 0;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

<div class="register-card">

    <div class="text-center mb-4">
        <div class="logo">AI</div>

        <h4 class="fw-bold mt-3 mb-1">Buat Akun Baru</h4>

        <p class="text-muted small">
            Daftar sebagai guru atau siswa untuk menggunakan sistem.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Pendaftaran gagal!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <!-- PILIH JENIS AKUN -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Daftar Sebagai</label>

            <select name="role" id="role"
                    class="form-select @error('role') is-invalid @enderror" required>
                <option value="">Pilih jenis akun</option>
                <option value="Siswa" {{ old('role') === 'Siswa' ? 'selected' : '' }}>
                    Siswa
                </option>
                <option value="Guru" {{ old('role') === 'Guru' ? 'selected' : '' }}>
                    Guru
                </option>
            </select>

            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- PILIH KELAS KHUSUS SISWA -->
        <div class="mb-3" id="kelasField" style="display:none;">
            <label class="form-label fw-semibold">Kelas</label>

            <select
                name="kelas"
                id="kelas"
                class="form-select @error('kelas') is-invalid @enderror"
            >
                <option value="">Pilih kelas</option>

                <optgroup label="Kelas VII">
                    @foreach(['A', 'B', 'C', 'D', 'E'] as $huruf)
                        <option value="VII-{{ $huruf }}"
                            {{ old('kelas') === 'VII-'.$huruf ? 'selected' : '' }}>
                            VII-{{ $huruf }}
                        </option>
                    @endforeach
                </optgroup>

                <optgroup label="Kelas VIII">
                    @foreach(['A', 'B', 'C', 'D', 'E'] as $huruf)
                        <option value="VIII-{{ $huruf }}"
                            {{ old('kelas') === 'VIII-'.$huruf ? 'selected' : '' }}>
                            VIII-{{ $huruf }}
                        </option>
                    @endforeach
                </optgroup>

                <optgroup label="Kelas IX">
                    @foreach(['A', 'B', 'C', 'D', 'E'] as $huruf)
                        <option value="IX-{{ $huruf }}"
                            {{ old('kelas') === 'IX-'.$huruf ? 'selected' : '' }}>
                            IX-{{ $huruf }}
                        </option>
                    @endforeach
                </optgroup>
            </select>

            @error('kelas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- NOMOR ABSEN KHUSUS SISWA -->
        <div class="mb-3" id="absenField" style="display:none;">
            <label class="form-label fw-semibold">Nomor Absen</label>

            <input
                type="number"
                name="nomor_absen"
                id="nomor_absen"
                class="form-control @error('nomor_absen') is-invalid @enderror"
                placeholder="Masukkan nomor absen"
                value="{{ old('nomor_absen') }}"
                min="1"
                max="99"
            >

            @error('nomor_absen')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Masukkan nomor absen sesuai daftar siswa di kelas.
            </small>
        </div>

        <!-- NAMA LENGKAP -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>

            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                maxlength="255"
                required
            >
        </div>

        <!-- EMAIL -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>

            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Masukkan email aktif"
                value="{{ old('email') }}"
                maxlength="255"
                required
            >
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>

            <div class="input-group">
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >

                <button class="btn btn-outline-secondary"
                        type="button"
                        onclick="togglePassword('password', 'eyePassword')">
                    <i class="bi bi-eye" id="eyePassword"></i>
                </button>
            </div>
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div class="mb-4">
            <label class="form-label fw-semibold">Konfirmasi Password</label>

            <div class="input-group">
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    minlength="8"
                    required
                >

                <button class="btn btn-outline-secondary"
                        type="button"
                        onclick="togglePassword('password_confirmation', 'eyeConfirmation')">
                    <i class="bi bi-eye" id="eyeConfirmation"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-register w-100">
            Daftar Sekarang
            <i class="bi bi-arrow-right ms-2"></i>
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted mb-1">
            Sudah memiliki akun?
        </p>

        <a href="{{ route('login') }}"
           class="text-decoration-none fw-semibold"
           style="color:#4f46e5">
            Login di sini
        </a>
    </div>

    <div class="text-center mt-3">
        <small class="text-muted">
            &copy; {{ date('Y') }} Sistem Informasi Minat Belajar Informatika
        </small>
    </div>

</div>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

// Tampilkan kelas dan nomor absen hanya untuk siswa
const roleSelect = document.getElementById('role');
const kelasField = document.getElementById('kelasField');
const absenField = document.getElementById('absenField');

const kelasSelect = document.getElementById('kelas');
const nomorAbsen = document.getElementById('nomor_absen');

function toggleStudentFields() {
    if (roleSelect.value === 'Siswa') {
        kelasField.style.display = 'block';
        absenField.style.display = 'block';

        kelasSelect.required = true;
        nomorAbsen.required = true;
    } else {
        kelasField.style.display = 'none';
        absenField.style.display = 'none';

        kelasSelect.required = false;
        nomorAbsen.required = false;

        kelasSelect.value = '';
        nomorAbsen.value = '';
    }
}

roleSelect.addEventListener('change', toggleStudentFields);
toggleStudentFields();
</script>

</body>
</html>
