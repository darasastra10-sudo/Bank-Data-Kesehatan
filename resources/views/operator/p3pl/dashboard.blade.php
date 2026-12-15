<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator - Bidang P3PL</title>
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

        /* Wrapper Utama P3PL (Full Width) */
        .p3pl-main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Top Bar Instansi & Operator */
        .p3pl-topbar {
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

        .p3pl-topbar-brand {
            line-height: 1.18;
        }

        .p3pl-topbar-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0b2966;
            letter-spacing: -0.01em;
        }

        .p3pl-topbar-tagline {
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
            min-width: 215px;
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
        .p3pl-content {
            padding: 18px 24px 28px;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        /* Card Selamat Datang (Hero Banner P3PL) */
        .p3pl-hero {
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

        .p3pl-hero-img {
            position: absolute;
            top: 0;
            right: 0;
            width: 72%;
            height: 100%;
            object-fit: cover;
            object-position: right center;
            filter: saturate(1.12) contrast(1.04) brightness(0.98);
            z-index: 0;
        }

        .p3pl-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                #07285e 0%,
                #07285e 38%,
                rgba(7, 40, 94, 0.88) 52%,
                rgba(11, 55, 128, 0.45) 70%,
                rgba(15, 70, 158, 0.08) 100%
            );
            z-index: 1;
        }

        @media (max-width: 767.98px) {
            .p3pl-hero-img {
                width: 100%;
                object-position: 80% center;
            }

            .p3pl-hero-overlay {
                background: linear-gradient(
                    90deg,
                    rgba(7, 40, 94, 0.94) 0%,
                    rgba(7, 40, 94, 0.82) 60%,
                    rgba(11, 55, 128, 0.48) 100%
                );
            }
        }

        .hero-bottom-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 70px;
            pointer-events: none;
            z-index: 2;
        }

        .p3pl-hero-body {
            position: relative;
            z-index: 2;
            padding: 24px 34px;
            max-width: 540px;
            color: #ffffff;
        }

        @media (max-width: 991.98px) {
            .p3pl-hero-body {
                padding: 20px 22px;
                max-width: 100%;
            }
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
            gap: 8px;
            background: rgba(7, 28, 66, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(5px);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 6px 14px;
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

        /* Kartu Timker & SPM P3PL */
        .p3pl-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            color: inherit;
            border-radius: 14px;
            padding: 18px 13px 16px;
            height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.24s ease;
        }

        .p3pl-card:hover {
            transform: translateY(-4px);
            border-color: var(--p3-border-hover);
            box-shadow: 0 0 0 3px var(--p3-ring),
                        0 12px 22px -6px var(--p3-shadow);
            color: inherit;
        }

        .p3pl-icon-box {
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

        .p3pl-icon-box i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .p3pl-card-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.28;
            margin: 0 0 6px 0;
            position: relative;
            z-index: 2;
        }

        .p3pl-card-desc {
            font-size: 0.72rem;
            line-height: 1.42;
            color: var(--text-muted);
            margin: 0 0 13px 0;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .p3pl-card-btn {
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

        .p3pl-card:hover .p3pl-card-btn {
            filter: brightness(1.06);
            transform: translateX(1px);
        }

        /* 1. Surveilans dan Imunisasi (Biru) */
        .p3-surveilans {
            --p3-border-hover: rgba(37, 99, 235, 0.45);
            --p3-ring: rgba(37, 99, 235, 0.12);
            --p3-shadow: rgba(37, 99, 235, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #dceaff 100%);
            border: 1px solid #d7e5fb;
        }
        .p3-surveilans .p3pl-icon-box {
            background: #e1eeff;
            color: #1a68e8;
        }
        .p3-surveilans .p3pl-card-btn {
            background: linear-gradient(135deg, #2575f0 0%, #165ad1 100%);
        }

        /* 2. Pengembangan Inovasi/Teknologi Tepat Guna (Amber/Emas) */
        .p3-inovasi {
            --p3-border-hover: rgba(217, 119, 6, 0.45);
            --p3-ring: rgba(217, 119, 6, 0.12);
            --p3-shadow: rgba(217, 119, 6, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #fef0c7 100%);
            border: 1px solid #f6e3b4;
        }
        .p3-inovasi .p3pl-icon-box {
            background: #fef0c7;
            color: #b45309;
        }
        .p3-inovasi .p3pl-card-btn {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        }

        /* 3. Penyehatan Lingkungan (Hijau) */
        .p3-lingkungan {
            --p3-border-hover: rgba(16, 185, 129, 0.45);
            --p3-ring: rgba(16, 185, 129, 0.12);
            --p3-shadow: rgba(16, 185, 129, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #d8f6e5 100%);
            border: 1px solid #d4efe0;
        }
        .p3-lingkungan .p3pl-icon-box {
            background: #dcf6e7;
            color: #10945d;
        }
        .p3-lingkungan .p3pl-card-btn {
            background: linear-gradient(135deg, #17a86b 0%, #0f8754 100%);
        }

        /* 4. Penyakit Tidak Menular (Ungu) */
        .p3-ptm {
            --p3-border-hover: rgba(124, 58, 237, 0.45);
            --p3-ring: rgba(124, 58, 237, 0.12);
            --p3-shadow: rgba(124, 58, 237, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #e8e0ff 100%);
            border: 1px solid #e1d9fc;
        }
        .p3-ptm .p3pl-icon-box {
            background: #eae2ff;
            color: #7240e6;
        }
        .p3-ptm .p3pl-card-btn {
            background: linear-gradient(135deg, #7e4cf2 0%, #6333d4 100%);
        }

        /* 5. Penyakit Menular (Oranye Merah) */
        .p3-pm {
            --p3-border-hover: rgba(234, 88, 12, 0.45);
            --p3-ring: rgba(234, 88, 12, 0.12);
            --p3-shadow: rgba(234, 88, 12, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #ffe6d5 100%);
            border: 1px solid #f8decb;
        }
        .p3-pm .p3pl-icon-box {
            background: #ffe6d5;
            color: #c2410c;
        }
        .p3-pm .p3pl-card-btn {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
        }

        /* 6. SPM (Teal) */
        .p3-spm {
            --p3-border-hover: rgba(13, 148, 136, 0.45);
            --p3-ring: rgba(13, 148, 136, 0.12);
            --p3-shadow: rgba(13, 148, 136, 0.16);
            background: linear-gradient(180deg, #ffffff 42%, #d3f5f1 100%);
            border: 1px solid #ccece8;
        }
        .p3-spm .p3pl-icon-box {
            background: #d7f5f1;
            color: #0d9488;
        }
        .p3-spm .p3pl-card-btn {
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
        }

        @media (max-width: 991.98px) {
            .p3pl-topbar {
                padding: 10px 16px;
            }
            .p3pl-topbar-title {
                font-size: 0.9rem;
            }
            .p3pl-content {
                padding: 14px 16px 22px;
            }
            .p3pl-hero-img {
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
    $rawName = $namaTampil ?? $currentUser->name ?? $currentUser->username ?? 'Rekan P3PL';
    $displayName = str_contains(strtolower((string) $rawName), 'binkesmas')
        ? 'Rekan P3PL'
        : $rawName;
    $operatorLabel = $displayName;
    $tahunAktif = $tahun ?? now()->year;

    $timkerUrl = fn (string $slug) => \Illuminate\Support\Facades\Route::has('operator.p3pl.timker')
        ? route('operator.p3pl.timker', ['timker' => $slug])
        : url('/operator/p3pl/timker/' . $slug);

    $spmUrl = \Illuminate\Support\Facades\Route::has('operator.spm')
        ? route('operator.spm', ['bidang' => 'p3pl', 'tahun' => $tahunAktif])
        : url('/operator/spm?bidang=p3pl&tahun=' . $tahunAktif);
@endphp

<div class="p3pl-main-wrapper">
    {{-- Header Atas Instansi & Menu Operator --}}
    <header class="p3pl-topbar">
        <div class="p3pl-topbar-brand">
            <div class="p3pl-topbar-title">Dinas Kesehatan Kota Pontianak</div>
            <div class="p3pl-topbar-tagline">Sehat Bersama, Pontianak Maju</div>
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
                    <div class="operator-dropdown-sub">Bidang P3PL</div>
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

    <main class="p3pl-content">
        @if (request('timker'))
            <div class="alert alert-primary alert-dismissible fade show rounded-3 py-2 px-3 mb-3 small" role="alert">
                Tim Kerja terpilih: <strong>{{ str_replace('-', ' ', ucwords(request('timker'), '-')) }}</strong> (Bidang P3PL).
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Card Selamat Datang P3PL --}}
        <section class="p3pl-hero">
            <img src="{{ asset('images/p3pl.png') }}"
                 alt="Bidang Pencegahan, Pengendalian Penyakit dan Penyehatan Lingkungan"
                 class="p3pl-hero-img"
                 onerror="this.style.display='none'">
            <div class="p3pl-hero-overlay"></div>

            <div class="p3pl-hero-body">
                <p class="hero-greeting-small">Selamat Datang,</p>
                <h2 class="hero-operator-name">{{ $displayName }}</h2>
                <p class="hero-sub-intro">Anda masuk sebagai Operator pada</p>
                <div class="hero-bidang-pill">
                    <i class="bi bi-shield-plus"></i>
                    <span>Bidang Pencegahan, Pengendalian Penyakit dan Penyehatan Lingkungan</span>
                </div>
            </div>

            <svg class="hero-bottom-wave" viewBox="0 0 1000 70" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M430 70C585 52 765 44 1000 10V70H430Z" fill="rgba(13, 61, 140, 0.45)"/>
                <path d="M560 70C705 56 845 48 1000 22V70H560Z" fill="rgba(16, 76, 173, 0.65)"/>
            </svg>
        </section>

        {{-- Menu Utama: Timker & SPM P3PL --}}
        <section>
            <div class="menu-section-header">
                <span class="menu-vertical-bar"></span>
                <div>
                    <h3 class="menu-section-title">Menu Utama</h3>
                    <p class="menu-section-sub">Akses cepat untuk mengelola data dan layanan Bidang P3PL</p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-6 g-3">
                {{-- 1. Surveilans dan Imunisasi --}}
                <div class="col">
                    <a href="{{ $timkerUrl('surveilans-dan-imunisasi') }}" class="p3pl-card p3-surveilans">
                        <div class="p3pl-icon-box">
                            <i class="bi bi-activity fs-5"></i>
                        </div>
                        <h4 class="p3pl-card-title">Surveilans dan<br>Imunisasi</h4>
                        <p class="p3pl-card-desc">
                            Kelola data surveilans epidemiologi dan program imunisasi.
                        </p>
                        <span class="p3pl-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 2. Pengembangan Inovasi/Teknologi Tepat Guna --}}
                <div class="col">
                    <a href="{{ $timkerUrl('pengembangan-inovasi-teknologi-tepat-guna') }}" class="p3pl-card p3-inovasi">
                        <div class="p3pl-icon-box">
                            <i class="bi bi-lightbulb-fill fs-5"></i>
                        </div>
                        <h4 class="p3pl-card-title">Pengembangan Inovasi/<br>Teknologi Tepat Guna</h4>
                        <p class="p3pl-card-desc">
                            Kelola data pengembangan inovasi dan teknologi tepat guna kesehatan.
                        </p>
                        <span class="p3pl-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 3. Penyehatan Lingkungan --}}
                <div class="col">
                    <a href="{{ $timkerUrl('penyehatan-lingkungan') }}" class="p3pl-card p3-lingkungan">
                        <div class="p3pl-icon-box">
                            <i class="bi bi-droplet-half fs-5"></i>
                        </div>
                        <h4 class="p3pl-card-title">Penyehatan<br>Lingkungan</h4>
                        <p class="p3pl-card-desc">
                            Kelola data inspeksi kualitas dan penyehatan lingkungan.
                        </p>
                        <span class="p3pl-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 4. Penyakit Tidak Menular --}}
                <div class="col">
                    <a href="{{ $timkerUrl('penyakit-tidak-menular') }}" class="p3pl-card p3-ptm">
                        <div class="p3pl-icon-box">
                            <i class="bi bi-heart-pulse-fill fs-5"></i>
                        </div>
                        <h4 class="p3pl-card-title">Penyakit Tidak<br>Menular</h4>
                        <p class="p3pl-card-desc">
                            Kelola data deteksi dini dan pengendalian penyakit tidak menular.
                        </p>
                        <span class="p3pl-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 5. Penyakit Menular --}}
                <div class="col">
                    <a href="{{ $timkerUrl('penyakit-menular') }}" class="p3pl-card p3-pm">
                        <div class="p3pl-icon-box">
                            <i class="bi bi-shield-exclamation fs-5"></i>
                        </div>
                        <h4 class="p3pl-card-title">Penyakit<br>Menular</h4>
                        <p class="p3pl-card-desc">
                            Kelola data pencegahan dan pengendalian penyakit menular.
                        </p>
                        <span class="p3pl-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                {{-- 6. SPM --}}
                <div class="col">
                    <a href="{{ $spmUrl }}" class="p3pl-card p3-spm">
                        <div class="p3pl-icon-box">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <h4 class="p3pl-card-title">SPM</h4>
                        <p class="p3pl-card-desc">
                            Kelola data dan layanan Standar Pelayanan Minimal.
                        </p>
                        <span class="p3pl-card-btn">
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