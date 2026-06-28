<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KostPintar - Sistem Informasi Pembayaran Kos">
    <title>@yield('title', 'KostPintar') | Sistem Informasi Pembayaran Kos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            /* ── Premium Indigo / Violet Palette ── */
            --primary:         #6c63ff;
            --primary-dark:    #4c46c7;
            --primary-light:   #8b85ff;
            --accent:          #f093fb;
            --accent2:         #f5576c;
            --teal:            #4ecdc4;
            --gold:            #ffd700;

            /* Backgrounds */
            --bg-base:         #0d0d1a;
            --bg-card:         #14142b;
            --bg-sidebar:      #0f0f20;

            /* Text */
            --text-primary:    #f0efff;
            --text-muted:      #7b7a9d;
            --text-subtle:     #4f4e6e;

            /* Borders */
            --border:          rgba(108, 99, 255, 0.12);
            --border-hover:    rgba(108, 99, 255, 0.30);

            /* Shadows */
            --shadow-sm:       0 2px 8px rgba(0,0,0,0.25);
            --shadow-md:       0 8px 24px rgba(0,0,0,0.35);
            --shadow-lg:       0 20px 60px rgba(0,0,0,0.50);
            --glow-primary:    0 0 20px rgba(108,99,255,0.25);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-base);
            background-image:
                radial-gradient(ellipse 80% 60% at 50% -10%, rgba(108,99,255,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 90% 80%, rgba(240,147,251,0.05) 0%, transparent 50%);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ═══════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════ */
        .sidebar {
            width: 270px;
            height: 100vh;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform .35s cubic-bezier(.4,0,.2,1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Rainbow accent strip on top */
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--teal));
            z-index: 2;
        }

        /* Ambient glow */
        .sidebar::after {
            content: '';
            position: absolute;
            top: -80px; left: -80px;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(108,99,255,0.07) 0%, transparent 70%);
            pointer-events: none;
        }

        /* ── Brand ────────────────────────────── */
        .sidebar-brand {
            padding: 1.6rem 1.5rem 1.3rem;
            border-bottom: 1px solid var(--border);
            position: relative;
            z-index: 1;
        }

        .brand-logo-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
            box-shadow: var(--glow-primary);
        }

        .brand-name {
            font-size: 1.25rem;
            font-weight: 800;
            background: linear-gradient(135deg, #c4c1ff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.03em;
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 0.62rem;
            color: var(--text-muted);
            font-weight: 600;
            letter-spacing: 0.10em;
            text-transform: uppercase;
            margin-top: 0.15rem;
        }

        /* ── User Card ────────────────────────── */
        .sidebar-user {
            margin: 0.85rem 1rem;
            padding: 0.9rem 1rem;
            border-radius: 14px;
            background: linear-gradient(135deg,
                rgba(108,99,255,0.12) 0%,
                rgba(240,147,251,0.06) 100%);
            border: 1px solid rgba(108,99,255,0.18);
            display: flex;
            align-items: center;
            gap: 0.85rem;
            position: relative;
            overflow: hidden;
        }

        .sidebar-user::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 60%, rgba(240,147,251,0.04));
            pointer-events: none;
        }

        .avatar {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 1rem;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(108,99,255,0.35);
            position: relative;
        }

        /* Online indicator */
        .avatar::after {
            content: '';
            position: absolute;
            bottom: -2px; right: -2px;
            width: 11px; height: 11px;
            background: var(--teal);
            border-radius: 50%;
            border: 2px solid var(--bg-sidebar);
        }

        .user-name {
            font-weight: 700;
            font-size: .88rem;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            letter-spacing: -0.01em;
        }

        .user-role {
            font-size: .70rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 0.1rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .role-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            flex-shrink: 0;
        }

        /* ── Navigation ───────────────────────── */
        .sidebar-nav {
            flex: 1;
            padding: 0.5rem 0 1rem;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(108,99,255,0.2);
            border-radius: 99px;
        }

        .nav-section-title {
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .14em;
            color: var(--text-subtle);
            text-transform: uppercase;
            padding: 1.1rem 1.5rem 0.4rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.65rem 1.25rem 0.65rem 1.5rem;
            color: var(--text-muted);
            font-size: .875rem;
            font-weight: 500;
            border-radius: 0;
            transition: all .22s ease;
            position: relative;
            text-decoration: none;
        }

        .nav-icon {
            width: 34px; height: 34px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            background: rgba(255,255,255,0.03);
            transition: all .22s ease;
            flex-shrink: 0;
        }

        .nav-link:hover {
            color: var(--text-primary);
            background: rgba(108,99,255,0.08);
        }

        .nav-link:hover .nav-icon {
            background: rgba(108,99,255,0.15);
            color: var(--primary-light);
        }

        .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg,
                rgba(108,99,255,0.18) 0%,
                rgba(108,99,255,0.04) 100%);
            font-weight: 600;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 6px; bottom: 6px;
            width: 3.5px;
            border-radius: 0 3px 3px 0;
            background: linear-gradient(180deg, var(--primary), var(--accent));
        }

        .nav-link.active .nav-icon {
            background: linear-gradient(135deg,
                rgba(108,99,255,0.35),
                rgba(240,147,251,0.15));
            color: var(--primary-light);
            box-shadow: 0 2px 8px rgba(108,99,255,0.2);
        }

        /* ── Sidebar Footer ───────────────────── */
        .sidebar-footer {
            padding: 0.85rem 1rem 1.25rem;
            border-top: 1px solid var(--border);
            flex-shrink: 0;
        }

        .btn-logout-sidebar {
            background: rgba(245,87,108,0.10);
            border: 1px solid rgba(245,87,108,0.22);
            color: #fbb4c0;
            font-weight: 600;
            border-radius: 10px;
            font-size: .84rem;
            padding: .58rem 1rem;
            transition: all .2s;
            width: 100%;
            display: flex; align-items: center; gap: .6rem;
            cursor: pointer;
        }

        .btn-logout-sidebar:hover {
            background: rgba(245,87,108,0.22);
            color: #fdd0d8;
            border-color: rgba(245,87,108,0.4);
        }

        .sidebar-version {
            text-align: center;
            font-size: .60rem;
            color: var(--text-subtle);
            margin-top: 0.55rem;
            font-weight: 500;
            letter-spacing: .04em;
        }

        /* ═══════════════════════════════════════
           MAIN CONTENT
        ═══════════════════════════════════════ */
        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ───────────────────────────── */
        .topbar {
            background: rgba(13,13,26,0.80);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0.9rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .topbar .page-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #ffffff;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .topbar .breadcrumb { margin: 0; font-size: .78rem; margin-top: 0.1rem; }
        .topbar .breadcrumb-item + .breadcrumb-item::before { color: var(--text-subtle); }
        .topbar .breadcrumb-item { color: var(--text-muted); }
        .topbar .breadcrumb-item a { text-decoration: none; color: var(--text-muted); transition: color 0.2s; }
        .topbar .breadcrumb-item a:hover { color: var(--primary-light) !important; }
        .topbar .breadcrumb-item.active { color: var(--text-primary); font-weight: 500; }

        .topbar-date-badge {
            background: rgba(108,99,255,0.12);
            color: #c0bfff;
            border: 1px solid rgba(108,99,255,0.25);
            font-size: .75rem;
            font-weight: 600;
            padding: .38em .85em;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: .35rem;
            white-space: nowrap;
        }

        .btn-logout-topbar {
            background: rgba(245,87,108,0.12);
            border: 1px solid rgba(245,87,108,0.28);
            color: #fbb4c0;
            font-weight: 600;
            border-radius: 8px;
            font-size: .80rem;
            padding: .42rem .88rem;
            transition: all .2s;
            display: flex; align-items: center; gap: .35rem;
            cursor: pointer;
        }

        .btn-logout-topbar:hover {
            background: rgba(245,87,108,0.25);
            color: #fdd0d8;
        }

        .btn-toggle-sidebar {
            background: rgba(108,99,255,0.10);
            border: 1px solid rgba(108,99,255,0.25);
            color: var(--primary-light);
            border-radius: 9px;
            padding: .42rem .7rem;
            transition: all .2s;
            cursor: pointer;
        }

        .btn-toggle-sidebar:hover {
            background: rgba(108,99,255,0.22);
            color: #fff;
        }

        /* ── Page Body ────────────────────────── */
        .page-body {
            flex: 1;
            padding: 1.75rem;
        }

        /* ═══════════════════════════════════════
           CARDS
        ═══════════════════════════════════════ */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            color: var(--text-primary);
            box-shadow: var(--shadow-sm);
            transition: box-shadow .25s ease, border-color .25s ease;
        }

        .card:hover { border-color: var(--border-hover); }

        .card-header {
            background: rgba(255,255,255,0.02);
            border-bottom: 1px solid var(--border);
            padding: 1.1rem 1.4rem;
            font-weight: 700;
            color: #ffffff;
            border-radius: 16px 16px 0 0 !important;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 16px;
            padding: 1.4rem;
            position: relative;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
            border: 1px solid var(--border);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--border-hover);
        }

        .stat-card .icon-box {
            width: 48px; height: 48px;
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1.1rem;
        }

        .stat-card .stat-value {
            font-size: 1.9rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: .35rem;
            letter-spacing: -0.04em;
        }

        .stat-card .stat-label {
            font-size: .82rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        .stat-card.primary {
            background: linear-gradient(135deg,
                rgba(108,99,255,0.18) 0%, rgba(108,99,255,0.04) 100%);
        }
        .stat-card.success {
            background: linear-gradient(135deg,
                rgba(78,205,196,0.18) 0%, rgba(78,205,196,0.03) 100%);
        }
        .stat-card.warning {
            background: linear-gradient(135deg,
                rgba(255,215,0,0.15) 0%, rgba(255,215,0,0.03) 100%);
        }
        .stat-card.danger {
            background: linear-gradient(135deg,
                rgba(245,87,108,0.18) 0%, rgba(245,87,108,0.03) 100%);
        }
        .stat-card.info {
            background: linear-gradient(135deg,
                rgba(240,147,251,0.15) 0%, rgba(240,147,251,0.03) 100%);
        }

        /* ═══════════════════════════════════════
           TABLES
        ═══════════════════════════════════════ */
        .table { color: var(--text-primary); }
        .table thead th {
            background: rgba(108,99,255,0.06);
            border-color: var(--border);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 1rem;
        }
        .table td {
            border-color: var(--border);
            padding: 0.95rem 1rem;
            vertical-align: middle;
            font-size: .875rem;
        }
        .table tbody tr { transition: background .15s; }
        .table tbody tr:hover { background: rgba(108,99,255,0.05); }

        /* ═══════════════════════════════════════
           FORMS
        ═══════════════════════════════════════ */
        .form-control, .form-select {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(108,99,255,0.20);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 0.58rem 0.95rem;
            transition: all .2s;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(108,99,255,0.08);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(108,99,255,0.18);
            color: #ffffff;
        }
        .form-control::placeholder { color: var(--text-subtle); }
        .form-label { font-size: .88rem; font-weight: 600; color: #c0bfff; margin-bottom: .45rem; }
        .form-select option { background: #14142b; color: var(--text-primary); }
        .input-group-text {
            background: rgba(108,99,255,0.06);
            border-color: rgba(108,99,255,0.20);
            color: var(--text-muted);
        }

        /* ═══════════════════════════════════════
           BUTTONS
        ═══════════════════════════════════════ */
        .btn {
            font-weight: 600;
            font-size: .875rem;
            border-radius: 10px;
            padding: .58rem 1.2rem;
            transition: all .2s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: 1px solid rgba(255,255,255,0.08);
            color: #fff;
            box-shadow: 0 4px 12px rgba(108,99,255,0.30);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(108,99,255,0.40);
            color: #fff;
        }
        .btn-sm { font-size: .80rem; padding: .42rem .88rem; border-radius: 8px; }

        /* ═══════════════════════════════════════
           BADGES
        ═══════════════════════════════════════ */
        .badge { font-weight: 600; font-size: .70rem; padding: 0.38em 0.72em; border-radius: 7px; }

        /* ═══════════════════════════════════════
           ALERTS
        ═══════════════════════════════════════ */
        .alert {
            border: 1px solid transparent;
            border-radius: 13px;
            font-size: .875rem;
            padding: 1rem 1.25rem;
            box-shadow: var(--shadow-sm);
        }
        .alert-success {
            background: rgba(78,205,196,0.12);
            border-color: rgba(78,205,196,0.25);
            color: #9ef5f0;
        }
        .alert-danger {
            background: rgba(245,87,108,0.12);
            border-color: rgba(245,87,108,0.25);
            color: #fbb4c0;
        }
        .alert-warning {
            background: rgba(255,215,0,0.10);
            border-color: rgba(255,215,0,0.22);
            color: #ffe97a;
        }
        .alert-info {
            background: rgba(108,99,255,0.12);
            border-color: rgba(108,99,255,0.25);
            color: #c0bfff;
        }
        .btn-close-white { filter: invert(1) grayscale(1) brightness(2); }

        /* ═══════════════════════════════════════
           PAGINATION
        ═══════════════════════════════════════ */
        .pagination .page-link {
            background: var(--bg-card);
            border-color: var(--border);
            color: var(--text-muted);
            border-radius: 8px;
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(108,99,255,0.30);
        }
        .pagination .page-link:hover {
            background: rgba(108,99,255,0.15);
            color: var(--primary-light);
            border-color: rgba(108,99,255,0.30);
        }

        /* ═══════════════════════════════════════
           MODAL
        ═══════════════════════════════════════ */
        .modal-content {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 18px;
            box-shadow: var(--shadow-lg);
        }
        .modal-header { border-bottom: 1px solid var(--border); padding: 1.3rem 1.5rem; }
        .modal-footer { border-top: 1px solid var(--border); padding: 1rem 1.5rem; }

        /* ═══════════════════════════════════════
           UTILITIES
        ═══════════════════════════════════════ */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .separator { border-color: var(--border); }

        /* ── Scrollbar ────────────────────────── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: rgba(108,99,255,0.20);
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover { background: rgba(108,99,255,0.35); }

        /* ── Mobile ───────────────────────────── */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 8px 0 40px rgba(0,0,0,0.60);
            }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar Overlay (mobile) --}}
<div class="sidebar-overlay d-lg-none" id="sidebarOverlay"
     style="display:none!important;position:fixed;inset:0;background:rgba(0,0,0,0.65);z-index:999;backdrop-filter:blur(5px);"
     onclick="toggleSidebar()"></div>

{{-- ─── SIDEBAR ──────────────────────────────────────── --}}
<nav class="sidebar" id="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-logo-wrap">
            <div class="brand-icon">🏠</div>
            <div>
                <div class="brand-name">KostPintar</div>
                <div class="brand-sub">Sistem Informasi Kos</div>
            </div>
        </div>
    </div>

    {{-- User Card --}}
    <div class="sidebar-user">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div style="min-width:0;">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">
                <span class="role-dot"></span>
                {{ auth()->user()->isAdmin() ? 'Administrator' : 'Penghuni' }}
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="nav-section-title">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>
                Dashboard
            </a>

            <div class="nav-section-title">Master Data</div>
            <a href="{{ route('admin.kamar.index') }}"
               class="nav-link {{ request()->routeIs('admin.kamar*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-door-open-fill"></i></span>
                Data Kamar
            </a>
            <a href="{{ route('admin.penghuni.index') }}"
               class="nav-link {{ request()->routeIs('admin.penghuni*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
                Data Penghuni
            </a>

            <div class="nav-section-title">Keuangan</div>
            <a href="{{ route('admin.tagihan.index') }}"
               class="nav-link {{ request()->routeIs('admin.tagihan*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-receipt-cutoff"></i></span>
                Manajemen Tagihan
            </a>
        @else
            <div class="nav-section-title">Menu Utama</div>
            <a href="{{ route('penghuni.dashboard') }}"
               class="nav-link {{ request()->routeIs('penghuni.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>
                Dashboard
            </a>

            <div class="nav-section-title">Informasi Saya</div>
            <a href="{{ route('penghuni.profil') }}"
               class="nav-link {{ request()->routeIs('penghuni.profil') ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-person-fill"></i></span>
                Profil Saya
            </a>
            <a href="{{ route('penghuni.tagihan.index') }}"
               class="nav-link {{ request()->routeIs('penghuni.tagihan*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="bi bi-receipt-cutoff"></i></span>
                Tagihan Saya
            </a>
        @endif
    </div>

    {{-- Footer --}}
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout-sidebar">
                <i class="bi bi-box-arrow-left"></i>
                Keluar dari Akun
            </button>
        </form>
        <div class="sidebar-version">KostPintar v1.0 &bull; {{ now()->year }}</div>
    </div>
</nav>

{{-- ─── MAIN CONTENT ──────────────────────────────────── --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn-toggle-sidebar d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-list" style="font-size:1.2rem;"></i>
            </button>
            <div>
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="topbar-date-badge d-none d-md-flex">
                <i class="bi bi-calendar3"></i>
                {{ now()->format('d M Y') }}
            </div>
            @if(auth()->user()->isAdmin())
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-logout-topbar" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-md-inline">Logout</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Page Body --}}
    <div class="page-body">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-x-circle-fill"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('warning') }}</div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('show');
        overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
    }

    // Auto-hide alerts setelah 4 detik
    document.querySelectorAll('.alert-dismissible').forEach(el => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert.close();
        }, 4000);
    });
</script>
@stack('scripts')
</body>
</html>