<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator - Bidang Yankesfar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #f3f5fa;
            --border-soft: #e4e9f2;
            --text-main: #0f172a;
            --text-muted: #5a677b;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
        }

        .yankes-main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Topbar Atas */
        .yankes-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 28px;
            background: linear-gradient(
                105deg,
                rgba(226, 237, 255, 0.92) 0%,
                rgba(241, 246, 255, 0.96) 52%,
                rgba(219, 233, 255, 0.92) 100%
            );
            border-bottom: 1px solid #dce6f7;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            z-index: 20;
        }

        .yankes-topbar-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0b2966;
            letter-spacing: -0.01em;
        }

        .yankes-topbar-tagline {
            font-size: 0.72rem;
            font-style: italic;
            color: #475569;
            margin-top: 1px;
        }

        .btn-operator-menu {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 4px 10px;
            border: 0;
            background: transparent;
            border-radius: 999px;
            color: #0b2966;
            font-size: 0.84rem;
            font-weight: 700;
            transition: background-color 0.18s ease;
        }

        .btn-operator-menu:hover,
        .btn-operator-menu:focus {
            background: rgba(255, 255, 255, 0.75);
            color: #092152;
        }

        .btn-operator-menu::after {
            display: none !important;
        }

        .operator-avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1d6ef2 0%, #0d47a1 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(13, 71, 161, 0.25);
        }

        .operator-dropdown-menu {
            min-width: 230px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 6px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .operator-dropdown-header {
            padding: 6px 10px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 4px;
        }

        .operator-dropdown-name {
            font-size: 0.8rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .operator-dropdown-sub {
            font-size: 0.7rem;
            color: #64748b;
        }

        .btn-dropdown-logout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #b91c1c;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: left;
            transition: background-color 0.16s ease;
        }

        .btn-dropdown-logout:hover {
            background: #fef2f2;
            color: #991b1b;
        }

        /* Konten Utama */
        .yankes-content {
            padding: 16px 24px 24px;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        /* Hero Banner */
        .yankes-hero {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            min-height: clamp(215px, 24vw, 265px);
            display: flex;
            align-items: center;
            background: #07285e;
            box-shadow: 0 10px 24px rgba(10, 42, 99, 0.14);
            margin-bottom: 20px;
        }

        .yankes-hero-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: right 65%;
            filter: saturate(1.16) contrast(1.05) brightness(1.03);
            z-index: 0;
        }

        .yankes-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                #07285e 0%,
                #07285e 28%,
                rgba(7, 40, 94, 0.90) 38%,
                rgba(9, 49, 114, 0.68) 50%,
                rgba(12, 59, 136, 0.36) 64%,
                rgba(15, 70, 158, 0.10) 80%,
                rgba(20, 86, 186, 0.0) 100%
            );
            z-index: 1;
        }

        .hero-bottom-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 62px;
            pointer-events: none;
            z-index: 2;
        }

        .yankes-hero-body {
            position: relative;
            z-index: 2;
            padding: 22px 30px;
            max-width: 520px;
            color: #ffffff;
        }

        .hero-greeting-small {
            font-size: 1rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.92);
            margin: 0 0 2px 0;
        }

        .hero-operator-name {
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.12;
            margin: 0 0 9px 0;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(4, 20, 48, 0.25);
        }

        .hero-sub-intro {
            font-size: 0.84rem;
            color: rgba(255, 255, 255, 0.88);
            margin: 0 0 7px 0;
        }

        .hero-bidang-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(5px);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 8px;
        }

        /* Judul Menu Utama */
        .menu-section-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
        }

        .menu-vertical-bar {
            width: 3.5px;
            height: 32px;
            border-radius: 999px;
            background: #1c6cf0;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .menu-section-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.25;
        }

        .menu-section-sub {
            font-size: 0.76rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* 4 Kartu Timker Yankesfar */
        .timker-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            color: inherit;
            border-radius: 14px;
            padding: 18px 14px 16px;
            height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.24s ease;
        }

        .timker-card:hover {
            transform: translateY(-4px);
            border-color: var(--tk-border-hover);
            box-shadow: 0 0 0 3px var(--tk-ring),
                        0 12px 22px -6px var(--tk-shadow);
            color: inherit;
        }

        .timker-icon-box {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 11px;
            position: relative;
            z-index: 2;
        }

        .timker-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.28;
            margin: 0 0 6px 0;
            position: relative;
            z-index: 2;
        }

        .timker-desc {
            font-size: 0.73rem;
            line-height: 1.42;
            color: var(--text-muted);
            margin: 0 0 13px 0;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .timker-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 14px;
            border-radius: 7px;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            position: relative;
            z-index: 2;
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.12);
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .timker-card:hover .timker-btn {
            filter: brightness(1.06);
            transform: translateX(1px);
        }

        .tk-pelayanan {
            --tk-border-hover: rgba(37, 99, 235, 0.45);
            --tk-ring: rgba(37, 99, 235, 0.12);
            --tk-shadow: rgba(37, 99, 235, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #dceaff 100%);
            border: 1px solid #d7e5fb;
        }
        .tk-pelayanan .timker-icon-box {
            background: #e1eeff;
            color: #1a68e8;
        }
        .tk-pelayanan .timker-btn {
            background: linear-gradient(135deg, #2575f0 0%, #165ad1 100%);
        }

        .tk-kefarmasian {
            --tk-border-hover: rgba(16, 185, 129, 0.45);
            --tk-ring: rgba(16, 185, 129, 0.12);
            --tk-shadow: rgba(16, 185, 129, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #d8f6e5 100%);
            border: 1px solid #d4efe0;
        }
        .tk-kefarmasian .timker-icon-box {
            background: #dcf6e7;
            color: #10945d;
        }
        .tk-kefarmasian .timker-btn {
            background: linear-gradient(135deg, #17a86b 0%, #0f8754 100%);
        }

        .tk-sisfo {
            --tk-border-hover: rgba(124, 58, 237, 0.45);
            --tk-ring: rgba(124, 58, 237, 0.12);
            --tk-shadow: rgba(124, 58, 237, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #e8e0ff 100%);
            border: 1px solid #e1d9fc;
        }
        .tk-sisfo .timker-icon-box {
            background: #eae2ff;
            color: #7240e6;
        }
        .tk-sisfo .timker-btn {
            background: linear-gradient(135deg, #7e4cf2 0%, #6333d4 100%);
        }

        .tk-sarpras {
            --tk-border-hover: rgba(249, 115, 22, 0.45);
            --tk-ring: rgba(249, 115, 22, 0.12);
            --tk-shadow: rgba(249, 115, 22, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #ffe9d2 100%);
            border: 1px solid #f6e1cb;
        }
        .tk-sarpras .timker-icon-box {
            background: #ffe8d2;
            color: #e46b10;
        }
        .tk-sarpras .timker-btn {
            background: linear-gradient(135deg, #f58622 0%, #db6b0d 100%);
        }

        @media (max-width: 991.98px) {
            .yankes-topbar {
                padding: 10px 16px;
            }
            .yankes-content {
                padding: 14px 16px 24px;
            }
            .hero-operator-name {
                font-size: 1.65rem;
            }
        }
    </style>
</head>
<body>
@php
    $currentUser = $user ?? auth()->user();
    $displayName = $currentUser->name ?? $currentUser->username ?? 'Rekan Yankesfar';
    $operatorLabel = $currentUser->name ?? $currentUser->username ?? 'Operator Yankesfar';

    $dashUrl = \Illuminate\Support\Facades\Route::has('operator.dashboard')
        ? route('operator.dashboard')
        : url('/operator/dashboard');

    $timkerUrl = fn (string $slug) => \Illuminate\Support\Facades\Route::has('operator.yankesfar.timker')
        ? route('operator.yankesfar.timker', ['timker' => $slug])
        : $dashUrl . '?timker=' . $slug;
@endphp

<div class="yankes-main-wrapper">
    {{-- Topbar Atas --}}
    <header class="yankes-topbar">
        <div>
            <div class="yankes-topbar-title">Dinas Kesehatan Kota Pontianak</div>
            <div class="yankes-topbar-tagline">Sehat Bersama, Pontianak Maju</div>
        </div>

        <div class="dropdown">
            <button type="button"
                    class="btn-operator-menu dropdown-toggle"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <span class="operator-avatar-circle">
                    <i class="bi bi-person-fill"></i>
                </span>
                <span>{{ $operatorLabel }}</span>
                <i class="bi bi-chevron-down small"></i>
            </button>

            <div class="dropdown-menu dropdown-menu-end operator-dropdown-menu">
                <div class="operator-dropdown-header">
                    <div class="operator-dropdown-name">{{ $displayName }}</div>
                    <div class="operator-dropdown-sub">Bidang Yankesfar</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn-dropdown-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Isi Utama --}}
    <main class="yankes-content">
        @if (request('timker'))
            <div class="alert alert-primary alert-dismissible fade show rounded-3 py-2 px-3 mb-3 small" role="alert">
                Tim Kerja terpilih: <strong>{{ str_replace('-', ' ', ucwords(request('timker'), '-')) }}</strong> (Bidang Yankesfar).
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Hero Banner Yankesfar --}}
        <section class="yankes-hero">
            <img src="{{ asset('images/yankes.png') }}"
                alt="Pelayanan Kesehatan dan Kefarmasian Yankesfar"
                class="yankes-hero-img"
                onerror="this.style.display='none'">
            <div class="yankes-hero-overlay"></div>

            <div class="yankes-hero-body">
                <p class="hero-greeting-small">Selamat Datang,</p>
                <h2 class="hero-operator-name">{{ $displayName }}</h2>
                <p class="hero-sub-intro">Anda masuk sebagai Operator pada</p>
                <div class="hero-bidang-pill">
                    <i class="bi bi-bank2"></i>
                    <span>Bidang Yankesfar</span>
                </div>
            </div>

            <svg class="hero-bottom-wave" viewBox="0 0 1000 70" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M430 70C585 52 765 44 1000 10V70H430Z" fill="rgba(13, 61, 140, 0.55)"/>
                <path d="M560 70C705 56 845 48 1000 22V70H560Z" fill="rgba(16, 76, 173, 0.78)"/>
            </svg>
        </section>

        {{-- Menu Utama: 4 Timker Yankesfar --}}
        <section>
            <div class="menu-section-header">
                <span class="menu-vertical-bar"></span>
                <div>
                    <h3 class="menu-section-title">Menu Utama</h3>
                    <p class="menu-section-sub">Akses cepat untuk mengelola data dan layanan</p>
                </div>
            </div>

            <div class="row g-3">
                {{-- 1. Pelayanan Kesehatan --}}
                <div class="col-6 col-xl-3">
                    <a href="{{ $timkerUrl('pelayanan-kesehatan') }}" class="timker-card tk-pelayanan">
                        <div class="timker-icon-box">
                            <i class="bi bi-heart-pulse-fill fs-4"></i>
                        </div>
                        <h4 class="timker-title">Pelayanan<br>Kesehatan</h4>
                        <p class="timker-desc">
                            Kelola data pelayanan kesehatan pada fasilitas kesehatan di Kota Pontianak.
                        </p>
                        <span class="timker-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 2. Kefarmasian dan Perbekalan Kesehatan --}}
                <div class="col-6 col-xl-3">
                    <a href="{{ $timkerUrl('kefarmasian-perbekalan-kesehatan') }}" class="timker-card tk-kefarmasian">
                        <div class="timker-icon-box">
                            <i class="bi bi-capsule fs-4"></i>
                        </div>
                        <h4 class="timker-title">Kefarmasian dan<br>Perbekalan Kesehatan</h4>
                        <p class="timker-desc">
                            Kelola data kefarmasian dan perbekalan kesehatan.
                        </p>
                        <span class="timker-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 3. Sistem Informasi --}}
                <div class="col-6 col-xl-3">
                    <a href="{{ $timkerUrl('sistem-informasi') }}" class="timker-card tk-sisfo">
                        <div class="timker-icon-box">
                            <i class="bi bi-graph-up-arrow fs-4"></i>
                        </div>
                        <h4 class="timker-title">Sistem<br>Informasi</h4>
                        <p class="timker-desc">
                            Kelola data sistem informasi kesehatan.
                        </p>
                        <span class="timker-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 4. Sarana dan Prasarana Kesehatan --}}
                <div class="col-6 col-xl-3">
                    <a href="{{ $timkerUrl('sarana-prasarana-kesehatan') }}" class="timker-card tk-sarpras">
                        <div class="timker-icon-box">
                            <i class="bi bi-hospital-fill fs-4"></i>
                        </div>
                        <h4 class="timker-title">Sarana dan Prasarana<br>Kesehatan</h4>
                        <p class="timker-desc">
                            Kelola data sarana dan prasarana kesehatan.
                        </p>
                        <span class="timker-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>