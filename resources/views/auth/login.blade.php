<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KostPintar - Login Sistem Informasi Pembayaran Kos">
    <title>Login | KostPintar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        /* Animated background blobs */
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            animation: float 8s ease-in-out infinite;
        }
        .bg-blob-1 { width: 500px; height: 500px; background: #4f46e5; top: -100px; left: -100px; }
        .bg-blob-2 { width: 400px; height: 400px; background: #06b6d4; bottom: -100px; right: -100px; animation-delay: -4s; }
        .bg-blob-3 { width: 300px; height: 300px; background: #10b981; top: 40%; left: 40%; animation-delay: -2s; }
        @keyframes float {
            0%, 100% { transform: translate(0,0) scale(1); }
            50%       { transform: translate(20px,-20px) scale(1.05); }
        }
        .auth-card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .brand-logo {
            font-size: 2.5rem;
            margin-bottom: .5rem;
        }
        .brand-title {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #818cf8, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: .25rem;
        }
        .brand-sub { color: #64748b; font-size: .875rem; }
        .form-control {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            color: #e2e8f0;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .9rem;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.09);
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.2);
            color: #e2e8f0;
        }
        .form-control::placeholder { color: #475569; }
        .form-label { color: #94a3b8; font-size: .85rem; font-weight: 600; }
        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #3730a3);
            border: none;
            border-radius: 10px;
            padding: .75rem;
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            transition: all .3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
            opacity: 0;
            transition: opacity .3s ease;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79,70,229,0.4); }
        .btn-login:hover::before { opacity: 1; }
        .input-group-text {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.12);
            color: #64748b;
        }
        .alert-danger { background: rgba(239,68,68,0.15); border: none; color: #fca5a5; border-radius: 10px; }
        .form-check-input { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); }
        .form-check-label { color: #94a3b8; font-size: .85rem; }
        .divider { border-color: rgba(255,255,255,0.08); }
        .demo-info { background: rgba(79,70,229,0.1); border: 1px solid rgba(79,70,229,0.2); border-radius: 10px; padding: 1rem; }
        .demo-info p { color: #a5b4fc; font-size: .8rem; margin: 0; }
        .demo-info strong { color: #c7d2fe; }
    </style>
</head>
<body>
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>
    <div class="bg-blob bg-blob-3"></div>

    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="brand-logo">🏠</div>
            <div class="brand-title">KostPintar</div>
            <p class="brand-sub">Sistem Informasi Pembayaran Kos</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert" style="background:rgba(16,185,129,0.15);border:none;color:#6ee7b7;border-radius:10px;" class="mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" placeholder="nama@email.com"
                           value="{{ old('email') }}" autocomplete="email" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control"
                           id="password" name="password" placeholder="••••••••"
                           autocomplete="current-password" required>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat Saya</label>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
            </button>
        </form>

        <hr class="divider my-4">

        <div class="demo-info">
            <p class="mb-2"><i class="bi bi-info-circle me-1"></i> <strong>Akun Demo:</strong></p>
            <p class="mb-1">👑 Admin: <strong>admin@kost.com</strong> / <strong>password</strong></p>
            <p>🏠 Penghuni: <strong>penghuni@kost.com</strong> / <strong>password</strong></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
