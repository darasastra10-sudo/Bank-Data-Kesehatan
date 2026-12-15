<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Yankes') - Bank Data Kesehatan Kota Pontianak</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --spm-navy-top: #173f75;
            --spm-navy-mid: #143869;
            --spm-navy-bot: #194784;
            --spm-active: #2768c4;
            --spm-bg: #f3f6fb;
        }

        body.app-shell-body {
            background-color: var(--spm-bg);
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
            margin: 0;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Kiri */
        .app-sidebar {
            width: 245px;
            min-width: 245px;
            background: linear-gradient(180deg, var(--spm-navy-top) 0%, var(--spm-navy-mid) 58%, var(--spm-navy-bot) 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            z-index: 1040;
            transition: transform 0.25s ease, margin-left 0.25s ease;
        }

        .app-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.15rem 1.15rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.11);
            text-decoration: none;
            color: #ffffff;
            position: relative;
            z-index: 2;
        }

        .app-brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ffffff;
            padding: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .app-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .app-user-box {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.11);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 2;
        }

        .app-user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(168, 198, 236, 0.28);
            color: #d8e8fb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .app-nav {
            padding: 0.85rem 0.8rem;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            position: relative;
            z-index: 2;
        }

        .app-nav .nav-link,
        .app-nav-link,
        .app-logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.68rem 0.95rem;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .app-nav .nav-link i,
        .app-nav-link i,
        .app-logout-btn i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .app-nav .nav-link:hover,
        .app-nav-link:hover,
        .app-logout-btn:hover {
            background: rgba(255, 255, 255, 0.11);
            color: #ffffff;
        }

        .app-nav .nav-link.active,
        .app-nav-link.active {
            background: var(--spm-active);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(9, 28, 56, 0.28);
        }

        .app-nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.13);
            margin: 0.55rem 0.25rem;
        }

        /* Ornamen Bawah Sidebar (Hati + Gelombang + Keluarga SVG) */
        .app-sidebar-art {
        position: relative;
        width: 100%;
        height: 210px;
        margin-top: auto;
        pointer-events: none;
        user-select: none;
        z-index: 1;
        line-height: 0;
        }

        .app-sidebar-art svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        /* Area Kanan */
        .app-main-wrap {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dbe4f0;
            padding: 0.75rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .app-toggle-btn {
            border: 1px solid #dbe4f0;
            background-color: #ffffff;
            color: #1e293b;
            border-radius: 8px;
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .btn-navy {
            background-color: #143869;
            color: #ffffff;
            border: none;
        }

        .btn-navy:hover {
            background-color: #0b1f3a;
            color: #ffffff;
        }

        .card {
            border: 1px solid #dbe4f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(11, 31, 58, 0.04);
        }

        .app-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                transform: translateX(-100%);
            }

            .app-sidebar.show {
                transform: translateX(0);
            }

            .app-backdrop.show {
                display: block;
            }
        }

        @media (min-width: 992px) {
            .app-sidebar.collapsed {
                margin-left: -245px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="app-shell-body">
<div class="app-backdrop" id="appSidebarBackdrop"></div>

<div class="app-layout">
    <aside class="app-sidebar" id="appSidebar">
        <div>
            <a href="{{ route('operator.dashboard') }}" class="app-brand">
                <span class="app-brand-logo">
                    <img src="{{ asset('images/logo-dinkes.png') }}"
                         alt="Logo Kota Pontianak"
                         onload="this.nextElementSibling.style.display='none'"
                         onerror="this.style.display='none'">
                    <i class="bi bi-shield-plus text-success fs-4"></i>
                </span>
                <span style="line-height: 1.18;">
                    <span class="d-block fw-bold" style="font-size: 0.86rem; letter-spacing: 0.3px;">BANK DATA</span>
                    <span class="d-block fw-bold" style="font-size: 0.86rem; letter-spacing: 0.3px;">KESEHATAN</span>
                    <span class="d-block fst-italic" style="font-size: 0.74rem; color: rgba(255,255,255,0.82); margin-top: 2px;">Kota Pontianak</span>
                </span>
            </a>

            <div class="app-user-box">
                <span class="app-user-avatar">
                    <i class="bi bi-person-fill"></i>
                </span>
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-bold text-truncate" style="font-size: 0.92rem; line-height: 1.2;">
                        {{ Auth::user()->name ?? ($user->username ?? 'Operator SPM') }}
                    </div>
                    <div class="text-truncate" style="font-size: 0.78rem; color: rgba(255,255,255,0.74);">
                        {{ Auth::user()->bidang->nama ?? 'Bidang SPM' }}
                    </div>
                </div>
                <i class="bi bi-chevron-down small" style="color: rgba(255,255,255,0.82);"></i>
            </div>

            <nav class="app-nav">
                <a href="{{ route('operator.dashboard') }}"
                   class="app-nav-link {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('operator.spm') }}"
                   class="app-nav-link {{ request()->routeIs('operator.spm') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-plus-fill"></i>
                    <span>Input Data</span>
                </a>

                <a href="{{ route('operator.spm') }}#rekap-spm"
                   class="app-nav-link">
                    <i class="bi bi-database-fill"></i>
                    <span>Data Kesehatan</span>
                </a>

                <a href="{{ route('operator.spm') }}#grafik-spm"
                   class="app-nav-link">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Grafik &amp; Statistik</span>
                </a>

                <a href="{{ route('operator.spm') }}#rekap-spm"
                   class="app-nav-link">
                    <i class="bi bi-file-earmark-text-fill"></i>
                    <span>Laporan</span>
                </a>

                @hasSection('sidebar-menu')
                    @yield('sidebar-menu')
                @endif

                <div class="app-nav-divider"></div>

                <a href="{{ route('operator.dashboard') }}"
                   class="app-nav-link">
                    <i class="bi bi-person-fill"></i>
                    <span>Profil Operator</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="app-logout-btn">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </div>

        <div class="app-sidebar-art" aria-hidden="true">
    <svg viewBox="0 0 245 210" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <defs>
            <linearGradient id="spmWaveMidGrad" x1="122.5" y1="36" x2="122.5" y2="210" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#609FE6" stop-opacity="0.72" />
                <stop offset="100%" stop-color="#4A89D4" stop-opacity="0.82" />
            </linearGradient>

            <linearGradient id="spmWaveFrontGrad" x1="122.5" y1="68" x2="122.5" y2="210" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#9AC8FA" stop-opacity="0.88" />
                <stop offset="100%" stop-color="#BDD9FC" stop-opacity="0.95" />
            </linearGradient>

            <linearGradient id="spmFamilyGrad" x1="122.5" y1="78" x2="122.5" y2="185" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#3E82D2" stop-opacity="0.78" />
                <stop offset="100%" stop-color="#5B9CE6" stop-opacity="0.62" />
            </linearGradient>
        </defs>

        {{-- Lapisan gelombang biru sedang di belakang --}}
        <path d="M0 42C56 26 112 76 176 78C206 79 229 68 245 58V210H0V42Z"
              fill="url(#spmWaveMidGrad)" />

        {{-- Lapisan gelombang biru muda lembut di depan --}}
        <path d="M0 78C62 56 124 104 188 98C212 96 231 87 245 80V210H0V78Z"
              fill="url(#spmWaveFrontGrad)" />

        {{-- Ikon hati di bagian atas (pusat x = 122.5) --}}
        <path d="M122.5 53C122.5 53 94 34.5 94 18.5C94 10.6 100.4 4.5 108.3 4.5C113.8 4.5 118.7 7.4 122.5 11.8C126.3 7.4 131.2 4.5 136.7 4.5C144.6 4.5 151 10.6 151 18.5C151 34.5 122.5 53 122.5 53Z"
              fill="#4E93E4" />

        {{-- Tanda tambah (+) presisi di tengah hati (pusat x = 122.5, y = 25.5) --}}
        <rect x="119.5" y="16.5" width="6" height="18" rx="1.2" fill="#D5E8FD" />
        <rect x="113.5" y="22.5" width="18" height="6" rx="1.2" fill="#D5E8FD" />

        {{-- Siluet 4 anggota keluarga --}}
        <g fill="url(#spmFamilyGrad)">
            {{-- Orang dewasa kiri (Ayah) --}}
            <circle cx="67" cy="86" r="12" />
            <path d="M35 168C35 123 48 103 67 103C86 103 99 123 99 168H35Z" />

            {{-- Orang dewasa kanan (Ibu) --}}
            <circle cx="149" cy="105" r="10.5" />
            <path d="M121 174C121 136 133 120 149 120C165 120 177 136 177 174H121Z" />

            {{-- Anak di depan tengah-kiri --}}
            <circle cx="103" cy="114" r="9.8" />
            <path d="M75 178C75 144 87 128 103 128C119 128 131 144 131 178H75Z" />

            {{-- Anak kecil di kanan --}}
            <circle cx="192" cy="134" r="8.5" />
            <path d="M169 184C169 156 178 146 192 146C206 146 215 156 215 184H169Z" />
        </g>
    </svg>
</div>
    </aside>

    <div class="app-main-wrap">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="app-toggle-btn" id="appToggleSidebar" aria-label="Toggle Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h6 class="mb-0 fw-bold" style="color: #0b1f3a;">@yield('page-title', 'Dashboard')</h6>
                    <small class="text-muted">
                        User: <strong>{{ $user->username ?? ($user['username'] ?? '-') }}</strong> | Role: <strong>{{ strtoupper($role ?? 'USER') }}</strong>
                    </small>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                    Logout
                </button>
            </form>
        </header>

        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        const sidebar = document.getElementById('appSidebar');
        const toggleBtn = document.getElementById('appToggleSidebar');
        const backdrop = document.getElementById('appSidebarBackdrop');

        toggleBtn?.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                sidebar?.classList.toggle('show');
                backdrop?.classList.toggle('show');
            } else {
                sidebar?.classList.toggle('collapsed');
            }
        });

        backdrop?.addEventListener('click', function () {
            sidebar?.classList.remove('show');
            backdrop?.classList.remove('show');
        });
    })();

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.replace("{{ route('login') }}");
        }
    });

    @if (session('success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                confirmButtonColor: '#143869'
            });
        }
    @endif

    @if ($errors->any())
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: @json($errors->first()),
                confirmButtonColor: '#143869'
            });
        }
    @endif
</script>
@stack('scripts')
</body>
</html>