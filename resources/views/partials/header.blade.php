@php
    $judul_halaman = $judul_halaman ?? 'To Do List';
    $menu_aktif = $menu_aktif ?? 'dashboard';
    $nu = $jumlahUndangan ?? 0;
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>{{ $judul_halaman === 'To Do List' ? 'To Do List' : $judul_halaman . ' - To Do List' }}</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            :root {
                --bg-main: linear-gradient(135deg, #090d16 0%, #0f172a 55%, #13112b 100%);
                --bg-card: rgba(30, 41, 59, 0.68);
                --border-subtle: rgba(148, 163, 184, 0.16);
                --text-primary: #f1f5f9;
                --text-muted: #94a3b8;
            }

            /* Latar belakang utama */
            body.sb-nav-fixed,
            #layoutSidenav_content {
                background: var(--bg-main) !important;
                color: var(--text-primary) !important;
            }

            /* Topbar & Sidebar */
            .sb-topnav.navbar-dark.bg-dark {
                background: rgba(9, 13, 22, 0.92) !important;
                backdrop-filter: blur(12px);
                border-bottom: 1px solid var(--border-subtle);
            }
            .sb-topnav .navbar-brand {
                font-weight: 700;
                letter-spacing: 0.3px;
                background: linear-gradient(90deg, #f8fafc, #a5b4fc);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            .sb-sidenav-dark {
                background: linear-gradient(180deg, #090d16 0%, #0f172a 100%) !important;
                border-right: 1px solid var(--border-subtle);
            }
            .sb-sidenav-dark .sb-sidenav-menu .sb-sidenav-menu-heading {
                color: #64748b !important;
                letter-spacing: 1px;
                font-size: 0.7rem;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link {
                color: #cbd5e1 !important;
                border-radius: 10px;
                margin: 2px 10px;
                padding: 10px 14px;
                transition: all 0.2s ease;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link:hover {
                background: rgba(99, 102, 241, 0.14) !important;
                color: #ffffff !important;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link.active {
                background: linear-gradient(90deg, rgba(244, 63, 94, 0.2), rgba(99, 102, 241, 0.12)) !important;
                color: #ffffff !important;
                border: 1px solid rgba(244, 63, 94, 0.3);
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link .sb-nav-link-icon,
            .sb-sidenav-dark .sb-sidenav-menu .nav-link .sb-nav-link-icon svg {
                color: #fb7185 !important;
            }
            .sb-sidenav-dark .sb-sidenav-footer {
                background: rgba(9, 13, 22, 0.75) !important;
                border-top: 1px solid var(--border-subtle);
                color: var(--text-primary) !important;
            }

            /* Dropdown menu kanan atas */
            .dropdown-menu {
                background: #0f172a !important;
                border: 1px solid var(--border-subtle) !important;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
            }
            .dropdown-item {
                color: #e2e8f0 !important;
            }
            .dropdown-item:hover {
                background: rgba(99, 102, 241, 0.2) !important;
                color: #fff !important;
            }
            .dropdown-divider {
                border-color: var(--border-subtle) !important;
            }

            /* Judul, Breadcrumb & Teks */
            h1, h2, h3, h4, h5, h6, .fw-semibold, .fw-bold {
                color: var(--text-primary);
            }
            .text-muted {
                color: var(--text-muted) !important;
            }
            .breadcrumb-item.active {
                color: #94a3b8 !important;
            }
            .breadcrumb-item a {
                color: #818cf8 !important;
                text-decoration: none;
            }
            .breadcrumb-item a:hover {
                color: #a5b4fc !important;
            }
            hr {
                border-color: var(--border-subtle) !important;
                opacity: 1;
            }

            /* Card Dark Glass (default untuk halaman Profil, Tentang, Undangan, Detail) */
            .card {
                background: var(--bg-card);
                backdrop-filter: blur(12px);
                border: 1px solid var(--border-subtle) !important;
                border-radius: 16px !important;
                color: var(--text-primary) !important;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.28) !important;
                transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            }
            .card-header {
                background: rgba(15, 23, 42, 0.45) !important;
                border-bottom: 1px solid var(--border-subtle) !important;
                color: var(--text-primary) !important;
                border-radius: 16px 16px 0 0 !important;
            }
            .card-footer {
                background: rgba(0, 0, 0, 0.18) !important;
                border-top: 1px solid rgba(255, 255, 255, 0.12) !important;
                border-radius: 0 0 16px 16px !important;
            }

            /* Seragamkan semua teks & ikon "View Details" jadi putih bersih */
            .card-footer,
            .card-footer a,
            .card-footer .small,
            .card-footer .text-dark,
            .card-footer .text-white,
            .card-footer .text-black,
            .card-footer i,
            .card-footer svg {
                color: #f8fafc !important;
                text-decoration: none;
            }
            .card-footer a:hover {
                text-decoration: underline;
            }

            /* Override utility terang di halaman Profil & Tentang */
            .bg-white {
                background: rgba(15, 23, 42, 0.45) !important;
                color: var(--text-primary) !important;
            }
            .bg-light {
                background: rgba(15, 23, 42, 0.65) !important;
                color: var(--text-primary) !important;
            }
            .border {
                border-color: var(--border-subtle) !important;
            }

            /* ===== WARNA GRADASI KARTU BULAN (DASHBOARD) ===== */
            .card:has(a[href$="bulan=1"])  { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%) !important; } /* Januari - Sapphire */
            .card:has(a[href$="bulan=2"])  { background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%) !important; } /* Februari - Royal Violet */
            .card:has(a[href$="bulan=3"])  { background: linear-gradient(135deg, #065f46 0%, #10b981 100%) !important; } /* Maret - Emerald */
            .card:has(a[href$="bulan=4"])  { background: linear-gradient(135deg, #115e59 0%, #14b8a6 100%) !important; } /* April - Teal */
            .card:has(a[href$="bulan=5"])  { background: linear-gradient(135deg, #92400e 0%, #d97706 100%) !important; } /* Mei - Warm Amber */
            .card:has(a[href$="bulan=6"])  { background: linear-gradient(135deg, #9a3412 0%, #ea580c 100%) !important; } /* Juni - Sunset Orange */
            .card:has(a[href$="bulan=7"])  { background: linear-gradient(135deg, #881337 0%, #e11d48 100%) !important; } /* Juli - Crimson Rose */
            .card:has(a[href$="bulan=8"])  { background: linear-gradient(135deg, #831843 0%, #db2777 100%) !important; } /* Agustus - Berry Pink */
            .card:has(a[href$="bulan=9"])  { background: linear-gradient(135deg, #155e75 0%, #0891b2 100%) !important; } /* September - Deep Cyan */
            .card:has(a[href$="bulan=10"]) { background: linear-gradient(135deg, #581c87 0%, #9333ea 100%) !important; } /* Oktober - Orchid Purple */
            .card:has(a[href$="bulan=11"]) { background: linear-gradient(135deg, #334155 0%, #64748b 100%) !important; } /* November - Steel Slate */
            .card:has(a[href$="bulan=12"]) { background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%) !important; } /* Desember - Midnight Indigo */

            /* ===== WARNA GRADASI KARTU MINGGU (HALAMAN BULAN) ===== */
            .row > [class*="col-"]:nth-child(5n+1) .card:has(a[href*="minggu"]) { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%) !important; }
            .row > [class*="col-"]:nth-child(5n+2) .card:has(a[href*="minggu"]) { background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%) !important; }
            .row > [class*="col-"]:nth-child(5n+3) .card:has(a[href*="minggu"]) { background: linear-gradient(135deg, #065f46 0%, #10b981 100%) !important; }
            .row > [class*="col-"]:nth-child(5n+4) .card:has(a[href*="minggu"]) { background: linear-gradient(135deg, #9a3412 0%, #ea580c 100%) !important; }
            .row > [class*="col-"]:nth-child(5n+5) .card:has(a[href*="minggu"]) { background: linear-gradient(135deg, #881337 0%, #e11d48 100%) !important; }

            /* Efek hover kartu bulan & minggu */
            .card:has(a[href*="bulan="]):hover,
            .card:has(a[href*="minggu"]):hover {
                transform: translateY(-4px);
                box-shadow: 0 16px 36px rgba(0, 0, 0, 0.48) !important;
                border-color: rgba(255, 255, 255, 0.3) !important;
            }
            .card:has(a[href*="bulan="]) .card-body,
            .card:has(a[href*="minggu"]) .card-body,
            .card:has(a[href*="bulan="]) .text-dark,
            .card:has(a[href*="minggu"]) .text-dark {
                color: #ffffff !important;
            }

            /* Form input gelap */
            .form-control,
            .form-select {
                background-color: rgba(15, 23, 42, 0.85) !important;
                border: 1px solid rgba(148, 163, 184, 0.24) !important;
                color: #f8fafc !important;
                border-radius: 0.5rem;
            }
            .form-control::placeholder {
                color: #64748b !important;
            }
            .form-control:focus,
            .form-select:focus {
                border-color: #6366f1 !important;
                box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25) !important;
                color: #ffffff !important;
            }
            .input-group-text {
                background-color: rgba(30, 41, 59, 0.9) !important;
                border: 1px solid rgba(148, 163, 184, 0.24) !important;
                color: #94a3b8 !important;
            }

            /* Tabel gelap */
            .table {
                color: #e2e8f0 !important;
                border-color: var(--border-subtle) !important;
            }
            .table > :not(caption) > * > * {
                background-color: transparent !important;
                border-bottom-color: var(--border-subtle) !important;
                color: #e2e8f0 !important;
            }
            .table thead th {
                color: #94a3b8 !important;
                font-weight: 600;
            }

            /* Tombol Primary (Indigo-Ungu) */
            .btn-primary {
                background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%) !important;
                border: none !important;
                color: #ffffff !important;
                box-shadow: 0 6px 18px rgba(99, 102, 241, 0.35);
            }
            .btn-primary:hover {
                filter: brightness(1.1);
                transform: translateY(-1px);
            }

            /* Tombol Kembali (Merah Gradasi) */
            .btn-secondary {
                background: linear-gradient(135deg, #be123c 0%, #f43f5e 100%) !important;
                border: none !important;
                color: #ffffff !important;
                box-shadow: 0 6px 18px rgba(244, 63, 94, 0.35);
                transition: all 0.2s ease;
            }
            .btn-secondary:hover {
                filter: brightness(1.12);
                transform: translateY(-1px);
                color: #ffffff !important;
            }

            .btn-light {
                background: rgba(51, 65, 85, 0.65) !important;
                border: 1px solid var(--border-subtle) !important;
                color: #f1f5f9 !important;
            }
            .btn-light:hover {
                background: rgba(71, 85, 105, 0.85) !important;
                color: #ffffff !important;
            }

            /* ===== TOMBOL HARI DI HALAMAN DETAIL (SENIN - MINGGU) ===== */
            /* Hari yang BISA diklik -> Abu-abu terang jelas */
            .btn-outline-dark,
            a.btn-outline-secondary:not(.disabled) {
                background: rgba(148, 163, 184, 0.22) !important;
                border: 1px solid rgba(203, 213, 225, 0.38) !important;
                color: #f1f5f9 !important;
                transition: all 0.2s ease;
            }
            .btn-outline-dark:hover,
            a.btn-outline-secondary:not(.disabled):hover {
                background: rgba(99, 102, 241, 0.35) !important;
                border-color: #818cf8 !important;
                color: #ffffff !important;
            }

            /* Hari yang TIDAK bisa diklik -> Gelap redup */
            .btn.disabled,
            .btn:disabled,
            .btn-outline-secondary.disabled,
            .btn-outline-dark.disabled,
            span.btn-outline-secondary {
                background: rgba(15, 23, 42, 0.72) !important;
                border: 1px solid rgba(51, 65, 85, 0.45) !important;
                color: #475569 !important;
                opacity: 0.65 !important;
                cursor: not-allowed !important;
                pointer-events: none;
            }

            /* Hari yang sedang AKTIF */
            .btn-dark {
                background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%) !important;
                border: none !important;
                color: #ffffff !important;
                box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
            }

            /* Badge gradasi lembut */
            .badge.bg-white.text-primary {
                background: rgba(255, 255, 255, 0.16) !important;
                color: #ffffff !important;
                backdrop-filter: blur(6px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            /* Footer gelap */
            footer.bg-light {
                background: rgba(9, 13, 22, 0.82) !important;
                border-top: 1px solid var(--border-subtle);
                color: #94a3b8 !important;
            }
            footer a {
                color: #818cf8 !important;
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3" href="{{ url('/dashboard') }}">To Do List</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button"><i class="fas fa-bars"></i></button>
            <ul class="navbar-nav ms-auto me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ url('/about') }}">Profil</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="{{ url('/logout') }}">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Menu</div>
                            <a class="nav-link {{ $menu_aktif === 'dashboard' ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-list-check"></i></div>
                                To Do List
                            </a>
                            <a class="nav-link {{ $menu_aktif === 'undangan' ? 'active' : '' }}" href="{{ url('/undangan') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                                Undangan
                                @if ($nu > 0)
                                    <span class="badge bg-danger ms-2">{{ $nu }}</span>
                                @endif
                            </a>
                            <a class="nav-link {{ $menu_aktif === 'about' ? 'active' : '' }}" href="{{ url('/about') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                                Profil
                            </a>
                            <a class="nav-link {{ $menu_aktif === 'tentang' ? 'active' : '' }}" href="{{ url('/tentang') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-circle-info"></i></div>
                                Tentang Aplikasi
                            </a>
                            <a class="nav-link" href="{{ url('/logout') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-right-from-bracket"></i></div>
                                Logout
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        {{ session('nama', 'User') }}
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>