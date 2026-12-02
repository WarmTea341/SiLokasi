<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | SiLokasi-Cabang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; font-family:'DM Sans',sans-serif; background:#f3f6fb; color:#20334d; }
        .login-shell { min-height:100vh; display:grid; grid-template-columns:1.05fr .95fr; }
        .login-visual { background:linear-gradient(145deg,#0d2039,#183e68 65%,#2868ad); color:white; padding:55px 9%; display:flex; flex-direction:column; justify-content:space-between; position:relative; overflow:hidden; }
        .login-visual:before,.login-visual:after { content:""; position:absolute; border:1px solid rgba(255,255,255,.10); border-radius:50%; width:480px;height:480px;right:-150px;bottom:-130px; }
        .login-visual:after { width:340px;height:340px;right:-80px;bottom:-60px; }
        .brand { display:flex;align-items:center;gap:12px;position:relative;z-index:1; }
        .brand-icon { width:45px;height:45px;border-radius:14px;background:#3478f6;display:grid;place-items:center;font-size:22px; }
        .hero { max-width:540px;position:relative;z-index:1; }
        .hero h1 { font-size:clamp(34px,4vw,53px);font-weight:800;line-height:1.15;letter-spacing:-1.5px; }
        .hero p { color:#c0d1e5;line-height:1.8;font-size:15px;max-width:450px; }
        .hero-tag { display:inline-flex;gap:8px;align-items:center;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);padding:9px 14px;border-radius:30px;font-size:11px;letter-spacing:.6px; }
        .visual-footer { color:#9eb4d0;font-size:11px;position:relative;z-index:1; }
        .login-panel { display:grid;place-items:center;padding:35px 25px; }
        .login-card { width:100%;max-width:420px; }
        .login-card h2 { font-weight:800;font-size:28px; }
        .form-label { font-weight:700;font-size:12px; }
        .form-control { padding:13px 14px;border-color:#e0e7f0;border-radius:10px;font-size:13px; }
        .form-control:focus { border-color:#3478f6;box-shadow:0 0 0 3px rgba(52,120,246,.12); }
        .input-group-text { background:white;border-color:#e0e7f0;border-radius:10px 0 0 10px;color:#8290a5; }
        .input-group .form-control { border-radius:0 10px 10px 0; }
        .btn-login { padding:13px;border-radius:10px;font-weight:700;background:#3478f6;border:0; }
        .btn-login:hover { background:#2466df; }
        @media(max-width:800px) { .login-shell {grid-template-columns:1fr;} .login-visual {display:none;} .login-panel {min-height:100vh;} }
    </style>
</head>
<body>
<div class="login-shell">
    <section class="login-visual">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
                <div class="fw-bold fs-5">SiLokasi-Cabang</div>
                <div class="small text-white-50">GROUP DECISION SUPPORT SYSTEM</div>
            </div>
        </div>

        <div class="hero">
            <div class="hero-tag mb-4"><i class="bi bi-stars"></i> SMART BUSINESS LOCATION DECISION</div>
            <h1>Keputusan Strategis, Berbasis Data.</h1>
            <p>Platform pendukung keputusan kelompok untuk membantu menentukan lokasi cabang usaha melalui pendekatan evaluasi multi-kriteria dan pemeringkatan alternatif.</p>
            <div class="d-flex gap-4 mt-4">
                <div><div class="fs-3 fw-bold">30</div><div class="small text-white-50">Alternatif lokasi</div></div>
                <div><div class="fs-3 fw-bold">6</div><div class="small text-white-50">Kriteria evaluasi</div></div>
                <div><div class="fs-3 fw-bold">3</div><div class="small text-white-50">Pengambil keputusan</div></div>
            </div>
        </div>

        <div class="visual-footer">© {{ date('Y') }} SiLokasi-Cabang · Group Decision Support System</div>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <div class="mb-4">
                <div class="d-inline-grid rounded-3 p-3 mb-4" style="background:#eaf1ff;color:#3478f6;font-size:23px">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h2>Selamat Datang</h2>
                <p class="text-secondary small">Masuk ke akun Anda untuk melanjutkan ke sistem.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">USERNAME</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Masukkan username" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" autocomplete="current-password" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()" style="border-radius:0 10px 10px 0">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                        <label class="form-check-label small text-secondary" for="remember">Ingat saya</label>
                    </div>
                    <span class="small text-secondary">Akses pengguna terdaftar</span>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100">
                    Masuk ke Sistem <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="text-center mt-4 small text-secondary">
                Sistem Pendukung Keputusan Pemilihan Lokasi Cabang
            </div>
        </div>
    </section>
</div>
<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye-slash');
}
</script>
</body>
</html>