<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiLokasi-Cabang') | GDSS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #142b4a;
            --navy-dark: #0d2039;
            --blue: #3478f6;
            --bg: #f4f7fb;
            --muted: #8290a5;
            --border: #e9eef5;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: #26364b;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
        }

        .sidebar {
            width: 255px;
            position: fixed;
            inset: 0 auto 0 0;
            background: var(--navy-dark);
            color: white;
            padding: 25px 17px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 2px 10px 30px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: #3478f6;
            font-size: 21px;
        }

        .brand-name { font-size: 17px; font-weight: 800; letter-spacing: .3px; }
        .brand-sub { color: #9eacc1; font-size: 10px; margin-top: 2px; }

        .nav-caption {
            color: #8295b0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 15px 12px 9px;
        }

        .side-link {
            color: #b8c6d9;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            margin: 3px 0;
            border-radius: 9px;
            font-weight: 500;
            transition: .2s;
        }

        .side-link i { font-size: 17px; }
        .side-link:hover, .side-link.active {
            color: white;
            background: #24446b;
        }
        .side-link.active { box-shadow: inset 3px 0 #5b9aff; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #29405d;
            padding: 17px 8px 0;
        }

        .main-area { margin-left: 255px; min-height: 100vh; }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .page-content { padding: 30px 32px 40px; max-width: 1600px; margin: auto; }

        .page-title { font-size: 23px; font-weight: 800; color: #1d3049; }
        .muted { color: var(--muted); }

        .user-avatar {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: #e8f0ff;
            color: #3478f6;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 3px 14px rgba(30, 55, 90, .035);
        }

        .stat-card { padding: 20px; height: 100%; }
        .stat-icon {
            width: 43px; height: 43px; border-radius: 12px;
            display: grid; place-items: center; font-size: 19px;
        }
        .stat-number { font-size: 27px; font-weight: 800; color: #1d3049; margin-top: 17px; }
        .stat-label { color: var(--muted); font-size: 12px; font-weight: 600; }
        .section-title { font-size: 15px; font-weight: 800; color: #26364b; }
        .table > :not(caption) > * > * { padding: 13px 16px; border-color: #edf1f6; }
        .table thead th { color: #8290a5; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; background: #fafbfd; }
        .role-pill { background: #edf3ff; color: #3478f6; padding: 6px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .btn-primary { background: var(--blue); border-color: var(--blue); }
        .mobile-menu { display: none; }

        @media(max-width: 991px) {
            .sidebar { transform: translateX(-100%); transition: .25s; }
            .sidebar.show { transform: translateX(0); }
            .main-area { margin-left: 0; }
            .topbar { padding: 0 18px; }
            .page-content { padding: 24px 17px; }
            .mobile-menu { display: inline-block; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
                <div class="brand-name">SiLokasi</div>
                <div class="brand-sub">CABANG DECISION SYSTEM</div>
            </div>
        </div>

        <div class="nav-caption">MENU UTAMA</div>
        <a href="{{ route('dashboard') }}" class="side-link active">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-caption">MANAJEMEN DATA</div>
        <a href="#" class="side-link" title="Modul alternatif akan dibuat pada tahap berikutnya">
            <i class="bi bi-geo"></i> Data Alternatif
        </a>
        <a href="#" class="side-link" title="Modul kriteria akan dibuat pada tahap berikutnya">
            <i class="bi bi-list-check"></i> Data Kriteria
        </a>
        <a href="#" class="side-link" title="Modul penilaian akan dibuat pada tahap berikutnya">
            <i class="bi bi-clipboard-data"></i> Penilaian
        </a>

        <div class="nav-caption">SISTEM KEPUTUSAN</div>
        <a href="#" class="side-link" title="Modul TOPSIS akan dibuat pada tahap berikutnya">
            <i class="bi bi-bar-chart-line"></i> Hasil TOPSIS
        </a>
        <a href="#" class="side-link" title="Modul Borda akan dibuat pada tahap berikutnya">
            <i class="bi bi-trophy"></i> Hasil Borda
        </a>
        <a href="#" class="side-link" title="Modul keputusan akan dibuat pada tahap berikutnya">
            <i class="bi bi-check2-circle"></i> Keputusan Akhir
        </a>

        <div class="sidebar-bottom">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-icon" style="width:34px;height:34px;font-size:15px"><i class="bi bi-shield-check"></i></div>
                <div>
                    <div class="small fw-bold">GDSS SiLokasi</div>
                    <div class="brand-sub">Sistem Pendukung Keputusan</div>
                </div>
            </div>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light mobile-menu" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <div class="fw-bold">@yield('topbar-title', 'Dashboard')</div>
                    <div class="muted small">Group Decision Support System</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                    <div class="muted small">{{ auth()->user()->role }}</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-light btn-sm" type="submit" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </header>

        <section class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>