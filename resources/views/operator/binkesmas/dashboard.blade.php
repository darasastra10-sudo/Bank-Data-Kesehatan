<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator - Bidang Bina Kesehatan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #f3f5fa;
            --border-soft: #e4e9f2;
            --text-main: #0f172a;
            --text-muted: #5a677b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Wrapper Utama Binkesmas (Full Width) */
        .binkesmas-main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Top Bar Instansi & Operator */
        .binkesmas-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 28px;
            background:
                linear-gradient(
                    105deg,
                    rgba(226, 237, 255, 0.92) 0%,
                    rgba(241, 246, 255, 0.96) 52%,
                    rgba(219, 233, 255, 0.92) 100%
                );
            border-bottom: 1px solid #dce6f7;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .binkesmas-topbar-brand {
            line-height: 1.18;
        }

        .binkesmas-topbar-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0b2966;
            letter-spacing: -0.01em;
        }

        .binkesmas-topbar-tagline {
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
            min-width: 205px;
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
        .binkesmas-content {
            padding: 18px 24px 24px;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        /* Card Selamat Datang (Hero Banner Binkesmas) */
        .binkesmas-hero {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            min-height: clamp(215px, 24vw, 265px);
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #07285e 0%, #0f4396 60%, #1658b8 100%);
            box-shadow: 0 10px 24px rgba(10, 42, 99, 0.14);
            margin-bottom: 22px;
        }

        .binkesmas-hero-img {
            position: absolute;
            top: 0;
            right: 0;
            width: 68%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: saturate(1.15) contrast(1.06) brightness(0.96);
            z-index: 0;
        }

        .binkesmas-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                #07285e 0%,
                #07285e 32%,
                rgba(7, 40, 94, 0.92) 44%,
                rgba(11, 55, 128, 0.65) 58%,
                rgba(15, 70, 158, 0.25) 78%,
                rgba(15, 70, 158, 0.12) 100%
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

        .binkesmas-hero-body {
            position: relative;
            z-index: 2;
            padding: 24px 34px;
            max-width: 540px;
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
            margin: 0 0 8px 0;
        }

        .hero-bidang-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(7, 28, 66, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(5px);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 5px 13px;
            border-radius: 8px;
        }

        /* Judul Menu Utama */
        .menu-section-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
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
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.25;
        }

        .menu-section-sub {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Kartu Timker & SPM Binkesmas */
        .binkesmas-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            color: inherit;
            border-radius: 14px;
            padding: 18px 12px 16px;
            height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.24s ease;
        }

        .binkesmas-card:hover {
            transform: translateY(-4px);
            border-color: var(--bk-border-hover);
            box-shadow: 0 0 0 3px var(--bk-ring),
                        0 12px 22px -6px var(--bk-shadow);
            color: inherit;
        }

        .binkesmas-icon-box {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 11px;
            line-height: 1;
            flex-shrink: 0;
            position: relative;
            z-index: 2;
        }

        .binkesmas-icon-box i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .binkesmas-card-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.28;
            margin: 0 0 6px 0;
            position: relative;
            z-index: 2;
        }

        .binkesmas-card-desc {
            font-size: 0.72rem;
            line-height: 1.42;
            color: var(--text-muted);
            margin: 0 0 13px 0;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .binkesmas-card-btn {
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

        .binkesmas-card:hover .binkesmas-card-btn {
            filter: brightness(1.06);
            transform: translateX(1px);
        }

        /* 1. Promosi Kesehatan, Kesehatan Komunitas, dan Kesehatan Jiwa (Biru) */
        .bk-promkes {
            --bk-border-hover: rgba(37, 99, 235, 0.45);
            --bk-ring: rgba(37, 99, 235, 0.12);
            --bk-shadow: rgba(37, 99, 235, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #dceaff 100%);
            border: 1px solid #d7e5fb;
        }
        .bk-promkes .binkesmas-icon-box {
            background: #e1eeff;
            color: #1a68e8;
        }
        .bk-promkes .binkesmas-card-btn {
            background: linear-gradient(135deg, #2575f0 0%, #165ad1 100%);
        }

        /* 2. Tata Kelola Kesehatan Masyarakat (Hijau) */
        .bk-tatakelola {
            --bk-border-hover: rgba(16, 185, 129, 0.45);
            --bk-ring: rgba(16, 185, 129, 0.12);
            --bk-shadow: rgba(16, 185, 129, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #d8f6e5 100%);
            border: 1px solid #d4efe0;
        }
        .bk-tatakelola .binkesmas-icon-box {
            background: #dcf6e7;
            color: #10945d;
        }
        .bk-tatakelola .binkesmas-card-btn {
            background: linear-gradient(135deg, #17a86b 0%, #0f8754 100%);
        }

        /* 3. Gizi (Ungu) */
        .bk-gizi {
            --bk-border-hover: rgba(124, 58, 237, 0.45);
            --bk-ring: rgba(124, 58, 237, 0.12);
            --bk-shadow: rgba(124, 58, 237, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #e8e0ff 100%);
            border: 1px solid #e1d9fc;
        }
        .bk-gizi .binkesmas-icon-box {
            background: #eae2ff;
            color: #7240e6;
        }
        .bk-gizi .binkesmas-card-btn {
            background: linear-gradient(135deg, #7e4cf2 0%, #6333d4 100%);
        }

        /* 4. Kesehatan Keluarga dan Kesehatan Reproduksi (Oranye) */
        .bk-kesga {
            --bk-border-hover: rgba(249, 115, 22, 0.45);
            --bk-ring: rgba(249, 115, 22, 0.12);
            --bk-shadow: rgba(249, 115, 22, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #ffe9d2 100%);
            border: 1px solid #f6e1cb;
        }
        .bk-kesga .binkesmas-icon-box {
            background: #ffe8d2;
            color: #e46b10;
        }
        .bk-kesga .binkesmas-card-btn {
            background: linear-gradient(135deg, #f58622 0%, #db6b0d 100%);
        }

        /* 5. SPM (Teal) */
        .bk-spm {
            --bk-border-hover: rgba(13, 148, 136, 0.45);
            --bk-ring: rgba(13, 148, 136, 0.12);
            --bk-shadow: rgba(13, 148, 136, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #d3f5f1 100%);
            border: 1px solid #ccece8;
        }
        .bk-spm .binkesmas-icon-box {
            background: #d7f5f1;
            color: #0d9488;
        }
        .bk-spm .binkesmas-card-btn {
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
        }

        @media (max-width: 991.98px) {
            .binkesmas-topbar {
                padding: 10px 16px;
            }
            .binkesmas-topbar-title {
                font-size: 0.9rem;
            }
            .binkesmas-content {
                padding: 14px 16px 20px;
            }
            .binkesmas-hero-img {
                width: 100%;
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
    $displayName = $currentUser->name ?? 'Rekan Binkesmas';
    $operatorLabel = $currentUser->name ?? 'Operator Dinkes';

    $timkerUrl = fn (string $slug) => \Illuminate\Support\Facades\Route::has('operator.binkesmas.timker')
        ? route('operator.binkesmas.timker', ['timker' => $slug])
        : url('/operator/binkesmas/timker/' . $slug);
@endphp

<div class="binkesmas-main-wrapper">
    {{-- Header Atas Instansi & Menu Operator --}}
    <header class="binkesmas-topbar">
        <div class="binkesmas-topbar-brand">
            <div class="binkesmas-topbar-title">Dinas Kesehatan Kota Pontianak</div>
            <div class="binkesmas-topbar-tagline">Sehat Bersama, Pontianak Maju</div>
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
                    <div class="operator-dropdown-sub">Bidang Bina Kesehatan Masyarakat</div>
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

    <main class="binkesmas-content">
        @if (request('timker'))
            <div class="alert alert-primary alert-dismissible fade show rounded-3 py-2 px-3 mb-3 small" role="alert">
                Tim Kerja terpilih: <strong>{{ str_replace('-', ' ', ucwords(request('timker'), '-')) }}</strong> (Bidang Bina Kesehatan Masyarakat).
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Card Selamat Datang Binkesmas --}}
        <section class="binkesmas-hero">
            <img src="{{ asset('images/binkesmas.png') }}"
                alt="Bidang Bina Kesehatan Masyarakat"
                class="binkesmas-hero-img"
                onerror="this.style.display='none'">
            <div class="binkesmas-hero-overlay"></div>

            <div class="binkesmas-hero-body">
                <p class="hero-greeting-small">Selamat Datang,</p>
                <h2 class="hero-operator-name">{{ $displayName }}</h2>
                <p class="hero-sub-intro">Anda masuk sebagai Operator pada</p>
                <div class="hero-bidang-pill">
                    <i class="bi bi-bank2"></i>
                    <span>Bidang Bina Kesehatan Masyarakat</span>
                </div>
            </div>

            <svg class="hero-bottom-wave" viewBox="0 0 1000 70" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M430 70C585 52 765 44 1000 10V70H430Z" fill="rgba(13, 61, 140, 0.45)"/>
                <path d="M560 70C705 56 845 48 1000 22V70H560Z" fill="rgba(16, 76, 173, 0.65)"/>
            </svg>
        </section>

        {{-- Menu Utama: Binkesmas & SPM --}}
        <section>
            <div class="menu-section-header">
                <span class="menu-vertical-bar"></span>
                <div>
                    <h3 class="menu-section-title">Menu Utama</h3>
                    <p class="menu-section-sub">Akses cepat untuk mengelola data dan layanan</p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3">
                {{-- 1. Promosi Kesehatan, Kesehatan Komunitas, dan Kesehatan Jiwa --}}
                <div class="col">
                    <a href="{{ $timkerUrl('promosi-kesehatan-kesehatan-komunitas-kesehatan-jiwa') }}" class="binkesmas-card bk-promkes">
                        <div class="binkesmas-icon-box">
                            <i class="bi bi-megaphone-fill fs-5"></i>
                        </div>
                        <h4 class="binkesmas-card-title">Promosi Kesehatan,<br>Kesehatan Komunitas,<br>dan Kesehatan Jiwa</h4>
                        <p class="binkesmas-card-desc">
                            Kelola data promosi kesehatan, kesehatan komunitas, dan kesehatan jiwa.
                        </p>
                        <span class="binkesmas-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 2. Tata Kelola Kesehatan Masyarakat --}}
                <div class="col">
                    <a href="{{ $timkerUrl('tata-kelola-kesehatan-masyarakat') }}" class="binkesmas-card bk-tatakelola">
                        <div class="binkesmas-icon-box">
                            <i class="bi bi-clipboard2-check-fill fs-5"></i>
                        </div>
                        <h4 class="binkesmas-card-title">Tata Kelola<br>Kesehatan Masyarakat</h4>
                        <p class="binkesmas-card-desc">
                            Kelola data tata kelola kesehatan masyarakat.
                        </p>
                        <span class="binkesmas-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 3. Gizi --}}
                <div class="col">
                    <a href="{{ $timkerUrl('gizi') }}" class="binkesmas-card bk-gizi">
                        <div class="binkesmas-icon-box">
                            <i class="bi bi-heart-pulse-fill fs-5"></i>
                        </div>
                        <h4 class="binkesmas-card-title">Gizi</h4>
                        <p class="binkesmas-card-desc">
                            Kelola data program dan layanan gizi masyarakat.
                        </p>
                        <span class="binkesmas-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 4. Kesehatan Keluarga dan Kesehatan Reproduksi --}}
                <div class="col">
                    <a href="{{ $timkerUrl('kesehatan-keluarga-kesehatan-reproduksi') }}" class="binkesmas-card bk-kesga">
                        <div class="binkesmas-icon-box">
                            <i class="bi bi-people-fill fs-5"></i>
                        </div>
                        <h4 class="binkesmas-card-title">Kesehatan Keluarga<br>dan Kesehatan Reproduksi</h4>
                        <p class="binkesmas-card-desc">
                            Kelola data kesehatan keluarga dan kesehatan reproduksi.
                        </p>
                        <span class="binkesmas-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 5. SPM --}}
                <div class="col">
                    <a href="{{ $timkerUrl('spm') }}" class="binkesmas-card bk-spm">
                        <div class="binkesmas-icon-box">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <h4 class="binkesmas-card-title">SPM</h4>
                        <p class="binkesmas-card-desc">
                            Kelola data dan layanan Standar Pelayanan Minimal.
                        </p>
                        <span class="binkesmas-card-btn">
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