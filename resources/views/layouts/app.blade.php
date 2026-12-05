<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Minat Informatika') | Sistem Informasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        try {
            const savedTheme = localStorage.getItem('minatInformatikaTheme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        } catch (e) {}
    </script>

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --purple: #7c3aed;
            --ink: #172033;
            --muted: #7b8498;
            --background: #f5f7fc;
            --sidebar-width: 260px;
            --surface: #ffffff;
            --border: #edf0f7;
            --table-hover: #f8f9fc;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--background);
            color: var(--ink);
            margin: 0;
            transition: background .25s ease, color .25s ease;
        }

        a { text-decoration: none; }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 24px 17px;
            z-index: 1040;
            overflow-y: auto;
            transition: transform .25s ease, background .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            color: var(--ink);
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(135deg, #4f46e5, #8b5cf6);
            font-size: 21px;
            box-shadow: 0 6px 15px rgba(79,70,229,.25);
        }

        .brand strong { display: block; font-size: 14px; }
        .brand small { color: var(--muted); font-size: 11px; }

        .nav-label {
            color: #a0a7b7;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
            padding: 17px 12px 9px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin: 4px 0;
            border-radius: 11px;
            color: #667085;
            font-size: 13px;
            font-weight: 600;
            transition: .25s ease;
        }

        .side-link i { font-size: 17px; }

        .side-link:hover,
        .side-link.active {
            color: var(--primary);
            background: #eef0ff;
            transform: translateX(4px);
        }

        .side-link.active { font-weight: 700; }

        .logout-link { color: #dc3545; cursor: pointer; }
        .logout-link:hover { color: #b02a37; background: #fff0f1; }

        /* MAIN */
        .main-area {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            min-height: 76px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 32px;
            position: sticky;
            top: 0;
            z-index: 1020;
            transition: background .25s ease;
        }

        .page-content {
            padding: 30px 32px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .muted { color: var(--muted); font-size: 13px; }

        /* KARTU */
        .surface-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 5px 20px rgba(25,35,70,.035);
            height: 100%;
            transition: transform .3s ease, box-shadow .3s ease, background .25s ease;
        }

        .surface-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(25,35,70,.09);
        }

        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(99,102,241,.045);
            right: -35px;
            bottom: -55px;
            pointer-events: none;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            margin: 14px 0 3px;
            font-variant-numeric: tabular-nums;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        /* JAM DIGITAL */
        .global-clock {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5px 14px;
            margin-right: 8px;
            border-left: 1px solid var(--border);
            min-width: 185px;
        }

        .global-clock-time {
            font-size: 19px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: 1px;
            font-variant-numeric: tabular-nums;
        }

        .global-clock-date {
            font-size: 11px;
            color: var(--muted);
            font-weight: 600;
        }

        .clock-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #22c55e;
            border-radius: 50%;
            margin-right: 5px;
            animation: clockPulse 1.5s infinite;
        }

        @keyframes clockPulse {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(34,197,94,.4); }
            50% { opacity: .6; box-shadow: 0 0 0 5px rgba(34,197,94,0); }
        }

        /* PROFIL */
        .top-user {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(135deg, #4f46e5, #8b5cf6);
            font-weight: 700;
            overflow: hidden;
            flex-shrink: 0;
        }

        .top-user img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* BUTTON */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .theme-toggle {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 17px;
            transition: .2s;
        }

        .theme-toggle:hover { transform: rotate(15deg); }

        /* BANNER */
        .welcome-banner {
            color: white;
            border-radius: 20px;
            padding: 28px;
            background: linear-gradient(115deg, #3730a3, #5b50e6 60%, #8b5cf6);
            position: relative;
            overflow: hidden;
        }

        .welcome-banner:after {
            content: '';
            position: absolute;
            width: 190px;
            height: 190px;
            border: 35px solid rgba(255,255,255,.09);
            border-radius: 50%;
            right: 8%;
            top: -85px;
            pointer-events: none;
            animation: floatCircle 7s ease-in-out infinite;
        }

        @keyframes floatCircle {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(18px) rotate(15deg); }
        }

        /* ANIMASI MASUK DASHBOARD */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes zoomIn {
            from { opacity: 0; transform: scale(.92); }
            to { opacity: 1; transform: scale(1); }
        }

        .page-content > * {
            animation: fadeUp .65s ease both;
        }

        .page-content > *:nth-child(1) { animation-delay: .05s; }
        .page-content > *:nth-child(2) { animation-delay: .12s; }
        .page-content > *:nth-child(3) { animation-delay: .19s; }
        .page-content > *:nth-child(4) { animation-delay: .26s; }
        .page-content > *:nth-child(5) { animation-delay: .33s; }
        .page-content > *:nth-child(6) { animation-delay: .40s; }

        .page-content .stat-card {
            animation: zoomIn .65s ease both;
        }

        .page-content .stat-card:nth-child(1) { animation-delay: .12s; }
        .page-content .stat-card:nth-child(2) { animation-delay: .20s; }
        .page-content .stat-card:nth-child(3) { animation-delay: .28s; }
        .page-content .stat-card:nth-child(4) { animation-delay: .36s; }

        .sidebar { animation: fadeDown .45s ease both; }
        .topbar { animation: fadeDown .4s ease both; }

        /* LOGIN */
        .login-page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 25px;
            background:
                radial-gradient(circle at 15% 20%, #e7e9ff 0, transparent 30%),
                radial-gradient(circle at 90% 85%, #eee5ff 0, transparent 28%),
                #f7f8ff;
        }

        .login-card {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(50,50,100,.12);
            animation: zoomIn .7s ease both;
        }

        .login-art {
            padding: 48px;
            color: white;
            min-height: 570px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(145deg, #3730a3, #5b50e6 60%, #8b5cf6);
        }

        .login-form {
            padding: 55px 48px;
            align-self: center;
        }

        .form-control,
        .form-select {
            background-color: var(--surface);
            color: var(--ink);
            border: 1px solid #e3e7f0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px #eef0ff;
        }

        .login-art-icon {
            width: 74px;
            height: 74px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            font-size: 35px;
            background: rgba(255,255,255,.16);
        }

        /* MOBILE */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,.45);
            z-index: 1030;
        }

        .sidebar-overlay.show { display: block; }

        /* MODE GELAP */
        html[data-theme="dark"] {
            color-scheme: dark;
            --ink: #e5e7eb;
            --muted: #9ca3af;
            --background: #111827;
            --surface: #1f2937;
            --border: #374151;
            --table-hover: #374151;
        }

        html[data-theme="dark"] body {
            background: var(--background);
            color: var(--ink);
        }

        html[data-theme="dark"] .sidebar,
        html[data-theme="dark"] .topbar,
        html[data-theme="dark"] .surface-card,
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .login-card {
            background: var(--surface);
            color: var(--ink);
            border-color: var(--border);
        }

        html[data-theme="dark"] .brand,
        html[data-theme="dark"] .side-link,
        html[data-theme="dark"] .fw-bold,
        html[data-theme="dark"] .fw-semibold,
        html[data-theme="dark"] .page-heading,
        html[data-theme="dark"] h1,
        html[data-theme="dark"] h2,
        html[data-theme="dark"] h3,
        html[data-theme="dark"] h4,
        html[data-theme="dark"] h5,
        html[data-theme="dark"] h6 {
            color: var(--ink);
        }

        html[data-theme="dark"] .side-link:hover,
        html[data-theme="dark"] .side-link.active {
            color: #a5b4fc;
            background: #374151;
        }

        html[data-theme="dark"] .muted,
        html[data-theme="dark"] .text-muted,
        html[data-theme="dark"] .stat-label,
        html[data-theme="dark"] .brand small {
            color: var(--muted) !important;
        }

        html[data-theme="dark"] .table {
            --bs-table-color: #e5e7eb;
            --bs-table-bg: #1f2937;
            --bs-table-hover-color: #ffffff;
            --bs-table-hover-bg: #374151;
            --bs-table-border-color: #374151;
            color: #e5e7eb;
        }

        html[data-theme="dark"] .table thead,
        html[data-theme="dark"] .table-light {
            --bs-table-color: #e5e7eb;
            --bs-table-bg: #374151;
            color: #e5e7eb;
        }

        html[data-theme="dark"] .form-control,
        html[data-theme="dark"] .form-select {
            background-color: #111827;
            color: #e5e7eb;
            border-color: #4b5563;
        }

        html[data-theme="dark"] .form-control::placeholder { color: #9ca3af; }

        html[data-theme="dark"] .btn-light,
        html[data-theme="dark"] .page-link {
            background: #374151;
            color: #e5e7eb;
            border-color: #4b5563;
        }

        html[data-theme="dark"] .theme-toggle {
            color: #fbbf24;
            border-color: #4b5563;
        }

        html[data-theme="dark"] .login-page { background: #111827; }

        html[data-theme="dark"] .border,
        html[data-theme="dark"] .border-bottom,
        html[data-theme="dark"] .border-top {
            border-color: #374151 !important;
        }

        html[data-theme="dark"] .dropdown-menu,
        html[data-theme="dark"] .modal-content {
            background: #1f2937;
            color: #e5e7eb;
            border-color: #374151;
        }

        html[data-theme="dark"] .dropdown-item { color: #e5e7eb; }
        html[data-theme="dark"] .dropdown-item:hover { background: #374151; color: white; }
        html[data-theme="dark"] .text-dark { color: #e5e7eb !important; }
        html[data-theme="dark"] .bg-white { background-color: #1f2937 !important; }
        html[data-theme="dark"] .bg-light { background-color: #374151 !important; }

        /* RESPONSIVE */
        @media(max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-area { margin-left: 0; }
            .topbar { padding: 10px 18px; }
            .page-content { padding: 22px 17px; }
        }

        @media(max-width: 650px) {
            .login-card { grid-template-columns: 1fr; max-width: 460px; }
            .login-art { min-height: 190px; padding: 25px; }
            .login-art .art-description { display: none; }
            .login-form { padding: 32px 25px; }
            .page-heading { font-size: 20px; }
            .global-clock { min-width: auto; padding: 4px 7px; margin-right: 2px; }
            .global-clock-time { font-size: 13px; }
            .global-clock-date { font-size: 9px; max-width: 125px; }
            .topbar { gap: 5px; }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@if(auth()->check())

    @php
        $role = auth()->user()->role?->name;

        $menus = [
            'Admin' => [
                ['Dashboard', 'admin.dashboard', 'bi-grid-1x2'],
                ['Pengguna', 'admin.users.index', 'bi-people'],
                ['Data Kelas', 'admin.classes.index', 'bi-building'],
                ['Profil Pengembang', 'admin.developers.index', 'bi-person-badge'],
                ['Pengaturan', 'admin.settings.index', 'bi-gear'],
                ['Riwayat Aktivitas', 'admin.activities.index', 'bi-clock-history'],
            ],

            'Guru' => [
                ['Dashboard', 'guru.dashboard', 'bi-grid-1x2'],
                ['Kelola Siswa', 'guru.students.index', 'bi-people'],
                ['Materi', 'guru.materials.index', 'bi-journal-bookmark'],
                ['Kuis', 'guru.quizzes.index', 'bi-patch-question'],
                ['Nilai Siswa', 'guru.grades.index', 'bi-clipboard-data'],
                ['Survei', 'guru.surveys.index', 'bi-ui-checks'],
                ['Analisis Minat', 'guru.interests.index', 'bi-graph-up-arrow'],
                ['Profil', 'guru.profile', 'bi-person-circle'],
            ],

            'Siswa' => [
                ['Dashboard', 'siswa.dashboard', 'bi-grid-1x2'],
                ['Materi', 'siswa.materials.index', 'bi-journal-bookmark'],
                ['Kuis', 'siswa.quizzes.index', 'bi-patch-question'],
                ['Nilai Saya', 'siswa.grades', 'bi-award'],
                ['Survei Minat', 'siswa.surveys.index', 'bi-ui-checks'],
                ['Analisis Minat', 'siswa.interests', 'bi-graph-up-arrow'],
                ['Profil', 'siswa.profile', 'bi-person-circle'],
            ],
        ];
    @endphp

    <aside class="sidebar" id="sidebar">

        <a href="{{ url('/') }}" class="brand">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div>
                <strong>MINAT INFORMATIKA</strong>
                <small>Learning Interest System</small>
            </div>
        </a>

        <div class="nav-label">
            MENU {{ strtoupper($role ?? 'PENGGUNA') }}
        </div>

        @foreach(($menus[$role] ?? []) as $menu)
            <a href="{{ Route::has($menu[1]) ? route($menu[1]) : '#' }}"
               class="side-link {{ request()->routeIs($menu[1]) ? 'active' : '' }}">
                <i class="bi {{ $menu[2] }}"></i>
                <span>{{ $menu[0] }}</span>
            </a>
        @endforeach

        <div class="nav-label">AKUN</div>

        <form action="{{ route('logout') }}" method="POST" id="logoutForm">
            @csrf
            <button type="submit"
                    class="side-link logout-link border-0 bg-transparent w-100 text-start"
                    style="cursor:pointer;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>
        </form>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

@endif

<div class="{{ auth()->check() ? 'main-area' : '' }}">

    @if(auth()->check())

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button type="button"
                        class="btn btn-light d-lg-none"
                        onclick="toggleSidebar()"
                        aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div>
                    <div class="fw-bold small">Sistem Informasi Minat Belajar</div>
                    <div class="muted">{{ ucfirst($role ?? 'Pengguna') }} Panel</div>
                </div>

            </div>

            <div class="d-flex align-items-center gap-2">

                <div class="global-clock">
                    <div class="global-clock-time">
                        <span class="clock-dot"></span>
                        <span id="globalClockTime">00:00:00</span>
                        <small style="font-size:10px;">WITA</small>
                    </div>
                    <div class="global-clock-date" id="globalClockDate">
                        Memuat tanggal...
                    </div>
                </div>

                <div class="text-end d-none d-sm-block">
                    <div class="fw-bold small">{{ auth()->user()->name }}</div>
                    <div class="muted">{{ $role }}</div>
                </div>

                <button type="button"
                        class="btn btn-outline-secondary theme-toggle"
                        id="themeToggle"
                        onclick="toggleTheme()"
                        title="Ganti mode tampilan"
                        aria-label="Ganti mode tampilan">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                </button>

                <a href="{{ $role === 'Guru' ? route('guru.profile') : ($role === 'Siswa' ? route('siswa.profile') : '#') }}"
                   class="top-user"
                   title="Profil {{ auth()->user()->name }}">

                    @if(auth()->user()->profile_photo)
                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                             alt="Foto Profil">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif

                </a>

            </div>

        </header>

    @endif

    <main class="{{ auth()->check() ? 'page-content' : '' }}">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ $error }}
                    </div>
                @endforeach
            </div>
        @endif

        @yield('content')

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // SIDEBAR
    function toggleSidebar() {
        document.getElementById('sidebar')?.classList.toggle('show');
        document.getElementById('sidebarOverlay')?.classList.toggle('show');
    }

    function closeSidebar() {
        document.getElementById('sidebar')?.classList.remove('show');
        document.getElementById('sidebarOverlay')?.classList.remove('show');
    }

    // JAM DAN TANGGAL WITA
    function updateGlobalClock() {
        const now = new Date();

        const timeElement = document.getElementById('globalClockTime');
        const dateElement = document.getElementById('globalClockDate');

        if (!timeElement || !dateElement) return;

        timeElement.textContent = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(now);

        dateElement.textContent = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(now);
    }

    updateGlobalClock();
    setInterval(updateGlobalClock, 1000);

    // MODE GELAP DAN TERANG
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);

        const icon = document.getElementById('themeIcon');
        const button = document.getElementById('themeToggle');

        if (icon) {
            icon.className = theme === 'dark'
                ? 'bi bi-sun-fill'
                : 'bi bi-moon-stars-fill';
        }

        if (button) {
            button.title = theme === 'dark'
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap';
        }
    }

    function toggleTheme() {
        const currentTheme =
            document.documentElement.getAttribute('data-theme') || 'light';

        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        try {
            localStorage.setItem('minatInformatikaTheme', newTheme);
        } catch (e) {}

        applyTheme(newTheme);
    }

    // ANIMASI ANGKA STATISTIK
    function animateDashboardNumbers() {
        document.querySelectorAll('.stat-number').forEach(function(element) {
            if (element.dataset.animated === 'true') return;

            const originalText = element.textContent.trim();
            const match = originalText.match(/^([\s\S]*?)([\d.,]+)([\s\S]*)$/);

            if (!match) return;

            const prefix = match[1];
            const numberText = match[2];
            const suffix = match[3];

            const target = Number(numberText.replace(/\./g, '').replace(',', '.'));

            if (!Number.isFinite(target)) return;

            element.dataset.animated = 'true';

            const duration = 1300;
            const startTime = performance.now();
            const decimals = numberText.includes(',')
                ? numberText.split(',')[1].length
                : 0;

            function updateNumber(currentTime) {
                const progress = Math.min((currentTime - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = target * eased;

                let formatted = decimals > 0
                    ? current.toFixed(decimals).replace('.', ',')
                    : Math.floor(current).toLocaleString('id-ID');

                element.textContent = prefix + formatted + suffix;

                if (progress < 1) {
                    requestAnimationFrame(updateNumber);
                } else {
                    element.textContent = originalText;
                }
            }

            requestAnimationFrame(updateNumber);
        });
    }

    // JALANKAN SETELAH HALAMAN SIAP
    document.addEventListener('DOMContentLoaded', function() {
        let savedTheme = 'light';

        try {
            savedTheme = localStorage.getItem('minatInformatikaTheme') || 'light';
        } catch (e) {}

        applyTheme(savedTheme);

        document.querySelectorAll('.sidebar .side-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth < 992) {
                    closeSidebar();
                }
            });
        });

        animateDashboardNumbers();
    });
</script>

@stack('scripts')

</body>
</html>
