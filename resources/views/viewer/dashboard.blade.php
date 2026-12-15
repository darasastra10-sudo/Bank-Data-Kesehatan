<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Data Kesehatan - Kota Pontianak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #f3f6fb;
            --surface-white: #ffffff;
            --border-subtle: #e5ebf3;
            --text-dark: #0f172a;
            --text-muted: #475569;
        }

        body {
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--text-dark);
            margin: 0;
            min-height: 100vh;
        }

        /* Top Bar */
        .topbar {
            background-color: var(--surface-white);
            border-bottom: 1px solid var(--border-subtle);
            padding: 10px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-dark);
        }

        .brand-logo-box {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-title {
            font-size: 0.72rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: 0.25px;
            color: #0f172a;
            text-transform: uppercase;
        }

        .btn-logout-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #1e293b;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .btn-logout-top:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        /* Container Utama */
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px 24px 36px;
        }

        /* Hero Banner Jembatan: Rasio & Crop Persis Referensi */
        .hero-banner {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            height: 268px;
            display: flex;
            align-items: center;
            margin-bottom: 22px;
            background: #0d3b82;
            box-shadow: 0 8px 22px rgba(13, 59, 130, 0.12);
        }

        .hero-bridge-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 42%;
            z-index: 0;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(12, 54, 118, 0.88) 0%,
                rgba(16, 66, 140, 0.58) 28%,
                rgba(22, 82, 168, 0.14) 50%,
                rgba(22, 82, 168, 0) 70%
            );
            z-index: 1;
        }

        .hero-text-content {
            position: relative;
            z-index: 2;
            padding: 32px 38px;
            max-width: 480px;
        }

        .hero-heading {
            font-size: 2.25rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.02em;
            line-height: 1.15;
            margin: 0 0 8px 0;
        }

        .hero-sub {
            font-size: 0.95rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.94);
            margin: 0 0 16px 0;
        }

        .hero-line {
            width: 30px;
            height: 3px;
            border-radius: 999px;
            background-color: #2b8cff;
        }

        /* Kartu Kategori */
        .category-card {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            text-decoration: none;
            color: inherit;
            border-radius: 14px;
            padding: 20px 22px;
            height: 100%;
            min-height: 150px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .category-card:hover {
            transform: translateY(-4px);
            border-color: var(--card-border-hover, rgba(37, 99, 235, 0.45));
            box-shadow: 0 0 0 3px var(--card-ring, rgba(37, 99, 235, 0.12)),
                        0 14px 26px -6px var(--card-shadow, rgba(29, 111, 235, 0.16));
            color: inherit;
        }

        .category-card:hover .card-badge {
            transform: scale(1.06);
        }

        .category-card:hover .card-illustration {
            transform: translate(-2px, -2px) scale(1.04);
            opacity: 0.72;
        }

        .card-top-row {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 12px;
            position: relative;
            z-index: 2;
        }

        .card-badge {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
            transition: transform 0.22s ease;
        }

        .card-title-text {
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.22;
            color: #0f2544;
            margin: 0;
        }

        .card-desc {
            font-size: 0.83rem;
            line-height: 1.48;
            color: #334155;
            max-width: 63%;
            position: relative;
            z-index: 2;
            margin: 0;
        }

        .card-illustration {
            position: absolute;
            right: 12px;
            bottom: 4px;
            z-index: 1;
            pointer-events: none;
            opacity: 0.56;
            transition: transform 0.24s ease, opacity 0.24s ease;
        }

        /* Palet Warna Pastel Sesuai Gambar Referensi */
        .theme-spm {
            --card-border-hover: rgba(37, 99, 235, 0.45);
            --card-ring: rgba(37, 99, 235, 0.12);
            --card-shadow: rgba(37, 99, 235, 0.16);
            background: linear-gradient(135deg, #f2f6fe 0%, #eaf1fd 100%);
            border: 1px solid #dce7fb;
        }
        .theme-spm .card-badge {
            background: #1d6feb;
        }

        .theme-perencanaan {
            --card-border-hover: rgba(16, 185, 129, 0.45);
            --card-ring: rgba(16, 185, 129, 0.12);
            --card-shadow: rgba(16, 185, 129, 0.16);
            background: linear-gradient(135deg, #f0faf4 0%, #e7f6ed 100%);
            border: 1px solid #d5eee0;
        }
        .theme-perencanaan .card-badge {
            background: #2cb178;
        }

        .theme-umum {
            --card-border-hover: rgba(124, 58, 237, 0.45);
            --card-ring: rgba(124, 58, 237, 0.12);
            --card-shadow: rgba(124, 58, 237, 0.16);
            background: linear-gradient(135deg, #f5f2fe 0%, #ede8fd 100%);
            border: 1px solid #dfd7fb;
        }
        .theme-umum .card-badge {
            background: #876ae8;
        }

        .theme-yankesfar {
            --card-border-hover: rgba(6, 182, 212, 0.48);
            --card-ring: rgba(6, 182, 212, 0.13);
            --card-shadow: rgba(6, 182, 212, 0.16);
            background: linear-gradient(135deg, #eef9fc 0%, #e3f4f9 100%);
            border: 1px solid #cfeaf2;
        }
        .theme-yankesfar .card-badge {
            background: #16a3be;
        }

        .theme-p3pl {
            --card-border-hover: rgba(249, 115, 22, 0.45);
            --card-ring: rgba(249, 115, 22, 0.12);
            --card-shadow: rgba(249, 115, 22, 0.16);
            background: linear-gradient(135deg, #fff6ec 0%, #feefe0 100%);
            border: 1px solid #fae2c8;
        }
        .theme-p3pl .card-badge {
            background: #f59329;
        }

        .theme-binkesmas {
            --card-border-hover: rgba(101, 163, 13, 0.45);
            --card-ring: rgba(101, 163, 13, 0.12);
            --card-shadow: rgba(101, 163, 13, 0.16);
            background: linear-gradient(135deg, #f3faee 0%, #ebf6e3 100%);
            border: 1px solid #dbedce;
        }
        .theme-binkesmas .card-badge {
            background: #6ab845;
        }

        @media (max-width: 767.98px) {
            .topbar {
                padding: 10px 16px;
            }
            .dashboard-container {
                padding: 14px 14px 28px;
            }
            .hero-banner {
                height: 190px;
            }
            .hero-text-content {
                padding: 20px;
            }
            .hero-heading {
                font-size: 1.55rem;
            }
            .hero-sub {
                font-size: 0.88rem;
            }
        }
    </style>
</head>
<body>
@php
    $dashboardUrl = \Illuminate\Support\Facades\Route::has('viewer.dashboard')
        ? route('viewer.dashboard')
        : url('/viewer/dashboard');

    $spmUrl = \Illuminate\Support\Facades\Route::has('viewer.spm')
        ? route('viewer.spm')
        : url('/viewer/spm');

    $kategoriFallback = fn (string $slug) => \Illuminate\Support\Facades\Route::has('viewer.kategori')
        ? route('viewer.kategori', ['kategori' => $slug])
        : $dashboardUrl . '?kategori=' . $slug;
@endphp

{{-- Top Header --}}
<header class="topbar">
    <a href="{{ $dashboardUrl }}" class="brand-wrap">
        <div class="brand-logo-box">
            <img src="{{ asset('images/logo-dinkes.png') }}"
                 alt="Logo Kota Pontianak"
                 onload="this.nextElementSibling.style.display='none'"
                 onerror="this.style.display='none'">
            <i class="bi bi-hospital-fill fs-5 text-primary"></i>
        </div>
        <div class="brand-title">
            DINAS KESEHATAN<br>KOTA PONTIANAK
        </div>
    </a>

    <form method="POST" action="{{ route('logout') }}" class="m-0">
        @csrf
        <button type="submit" class="btn-logout-top">
            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>
        </button>
    </form>
</header>

{{-- Konten Utama --}}
<main class="dashboard-container">
    @if (!empty($kategoriInfo))
        <div class="alert alert-info alert-dismissible fade show rounded-3 mb-3 py-2 px-3" role="alert">
            <strong>{{ $kategoriInfo['title'] }}</strong> — {{ $kategoriInfo['message'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Hero Banner Jembatan --}}
    <section class="hero-banner">
        <img src="{{ asset('images/jembatan.png') }}"
             alt="Jembatan Kapuas Kota Pontianak"
             class="hero-bridge-img"
             onerror="this.style.display='none'">
        <div class="hero-overlay"></div>

        <div class="hero-text-content">
            <h1 class="hero-heading">Bank Data Kesehatan</h1>
            <p class="hero-sub">Data Akurat, untuk Pelayanan Kesehatan yang Lebih Baik</p>
            <div class="hero-line"></div>
        </div>
    </section>

   {{-- 6 Kartu Kategori (3 Kolom x 2 Baris, Tanpa Tombol "Lihat Data") --}}
    <section class="row g-3 g-lg-4">
        {{-- 1. SPM -> Membuka Grafik SPM --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ $spmUrl }}" class="category-card theme-spm">
                <div class="card-top-row">
                    <div class="card-badge">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                            <rect x="5" y="4" width="14" height="17" rx="2.5" fill="white"/>
                            <rect x="9" y="2.5" width="6" height="3" rx="1.2" fill="#93c5fd"/>
                            <path d="M8.5 10.5L10 12L13 9" stroke="#1d6feb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="14.5" y1="10.5" x2="16.5" y2="10.5" stroke="#1d6feb" stroke-width="1.8" stroke-linecap="round"/>
                            <path d="M8.5 15.5L10 17L13 14" stroke="#1d6feb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="14.5" y1="15.5" x2="16.5" y2="15.5" stroke="#1d6feb" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="card-title-text">SPM</h2>
                </div>
                <p class="card-desc">
                    Data Standar Pelayanan Minimal (SPM) Bidang Kesehatan
                </p>

                {{-- Watermark Clipboard 4 Centang --}}
                <svg class="card-illustration" width="88" height="96" viewBox="0 0 92 100" fill="none">
                    <rect x="18" y="14" width="56" height="76" rx="8" fill="#dbe8fc" stroke="#9ec0f7" stroke-width="2.5"/>
                    <rect x="33" y="7" width="26" height="12" rx="4" fill="#9ec0f7"/>
                    <path d="M28 31L32 35L39 28" stroke="#85b0f5" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="45" y="30" width="20" height="4" rx="2" fill="#9ec0f7"/>
                    <path d="M28 45L32 49L39 42" stroke="#85b0f5" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="45" y="44" width="20" height="4" rx="2" fill="#9ec0f7"/>
                    <path d="M28 59L32 63L39 56" stroke="#85b0f5" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="45" y="58" width="20" height="4" rx="2" fill="#9ec0f7"/>
                    <path d="M28 73L32 77L39 70" stroke="#85b0f5" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="45" y="72" width="16" height="4" rx="2" fill="#9ec0f7"/>
                </svg>
            </a>
        </div>

        {{-- 2. Perencanaan & Keuangan --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ $kategoriFallback('perencanaan-keuangan') }}" class="category-card theme-perencanaan">
                <div class="card-top-row">
                    <div class="card-badge">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                            <rect x="5" y="3" width="14" height="18" rx="2.5" fill="white"/>
                            <rect x="8" y="6" width="8" height="4" rx="1" fill="#2cb178"/>
                            <circle cx="8.5" cy="13.5" r="1.1" fill="#2cb178"/>
                            <circle cx="12" cy="13.5" r="1.1" fill="#2cb178"/>
                            <circle cx="15.5" cy="13.5" r="1.1" fill="#2cb178"/>
                            <circle cx="8.5" cy="17" r="1.1" fill="#2cb178"/>
                            <circle cx="12" cy="17" r="1.1" fill="#2cb178"/>
                            <circle cx="15.5" cy="17" r="1.1" fill="#2cb178"/>
                        </svg>
                    </div>
                    <h2 class="card-title-text">Perencanaan &amp;<br>Keuangan</h2>
                </div>
                <p class="card-desc">
                    Data Perencanaan dan Pengelolaan Keuangan
                </p>

                {{-- Watermark Grafik Batang + Panah Naik --}}
                <svg class="card-illustration" width="96" height="90" viewBox="0 0 100 92" fill="none">
                    <rect x="14" y="56" width="12" height="28" rx="2" fill="#a7e3c4"/>
                    <rect x="33" y="46" width="12" height="38" rx="2" fill="#a7e3c4"/>
                    <rect x="52" y="34" width="12" height="50" rx="2" fill="#a7e3c4"/>
                    <rect x="71" y="22" width="12" height="62" rx="2" fill="#a7e3c4"/>
                    <path d="M16 44L39 27L55 34L81 10" stroke="#8fd6b2" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M70 10H81V21" stroke="#8fd6b2" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>

        {{-- 3. Umum & Aparatur --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ $kategoriFallback('umum-aparatur') }}" class="category-card theme-umum">
                <div class="card-top-row">
                    <div class="card-badge">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="8.5" r="3.1" fill="white"/>
                            <path d="M6.5 18.5C6.5 15.6 9 13.8 12 13.8C15 13.8 17.5 15.6 17.5 18.5" fill="white"/>
                            <circle cx="5.8" cy="10" r="2.2" fill="white" fill-opacity="0.85"/>
                            <path d="M2.2 18C2.2 15.8 3.9 14.4 6 14.4C7 14.4 7.8 14.7 8.4 15.1" fill="white" fill-opacity="0.85"/>
                            <circle cx="18.2" cy="10" r="2.2" fill="white" fill-opacity="0.85"/>
                            <path d="M21.8 18C21.8 15.8 20.1 14.4 18 14.4C17 14.4 16.2 14.7 15.6 15.1" fill="white" fill-opacity="0.85"/>
                        </svg>
                    </div>
                    <h2 class="card-title-text">Umum &amp; Aparatur</h2>
                </div>
                <p class="card-desc">
                    Data Kepegawaian dan Administrasi Umum
                </p>

                {{-- Watermark 3 Siluet Pegawai Berjas --}}
                <svg class="card-illustration" width="102" height="88" viewBox="0 0 108 92" fill="none">
                    {{-- Pegawai Kiri --}}
                    <circle cx="24" cy="36" r="9.5" fill="#cfc3f7"/>
                    <path d="M8 86V62C8 54 14 49 24 49C34 49 40 54 40 62V86H8Z" fill="#cfc3f7"/>
                    <polygon points="24,52 21,66 24,70 27,66" fill="#ede8fd"/>

                    {{-- Pegawai Kanan --}}
                    <circle cx="84" cy="36" r="9.5" fill="#cfc3f7"/>
                    <path d="M68 86V62C68 54 74 49 84 49C94 49 100 54 100 62V86H68Z" fill="#cfc3f7"/>
                    <polygon points="84,52 81,66 84,70 87,66" fill="#ede8fd"/>

                    {{-- Pegawai Tengah (Utama) --}}
                    <circle cx="54" cy="28" r="12" fill="#bfb0f5"/>
                    <path d="M33 88V58C33 48 41 42 54 42C67 42 75 48 75 58V88H33Z" fill="#bfb0f5"/>
                    <polygon points="54,45 50,64 54,70 58,64" fill="#ede8fd"/>
                </svg>
            </a>
        </div>

        {{-- 4. Yankesfar --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ $kategoriFallback('yankesfar') }}" class="category-card theme-yankesfar">
                <div class="card-top-row">
                    <div class="card-badge">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                            <g transform="translate(12, 12) rotate(-42)">
                                <rect x="-8" y="-4" width="16" height="8" rx="4" stroke="white" stroke-width="1.9"/>
                                <path d="M0 -4H4C6.2 -4 8 -2.2 8 0C8 2.2 6.2 4 4 4H0V-4Z" fill="white"/>
                            </g>
                        </svg>
                    </div>
                    <h2 class="card-title-text">Yankesfar</h2>
                </div>
                <p class="card-desc">
                    Data Pelayanan Kesehatan dan Kefarmasian
                </p>

                {{-- Watermark Botol Obat + Kapsul --}}
                <svg class="card-illustration" width="90" height="92" viewBox="0 0 94 96" fill="none">
                    <rect x="27" y="10" width="32" height="10" rx="3" fill="#9cd7e6"/>
                    <rect x="31" y="20" width="24" height="5" fill="#bce6f0"/>
                    <rect x="21" y="25" width="44" height="58" rx="9" fill="#bce6f0"/>
                    <rect x="21" y="42" width="44" height="24" fill="#e3f4f9"/>
                    <path d="M43 48V60M37 54H49" stroke="#9cd7e6" stroke-width="3.6" stroke-linecap="round"/>
                    <g transform="translate(52, 74) rotate(-32)">
                        <rect x="0" y="0" width="30" height="14" rx="7" fill="#ffffff" stroke="#9cd7e6" stroke-width="2.4"/>
                        <path d="M15 0H23C26.9 0 30 3.1 30 7C30 10.9 26.9 14 23 14H15V0Z" fill="#9cd7e6"/>
                    </g>
                </svg>
            </a>
        </div>

        {{-- 5. P3PL --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('viewer.p3pl', ['jenis' => 'tbc', 'tahun' => now()->year]) }}" class="category-card theme-p3pl">
                <div class="card-top-row">
                    <div class="card-badge">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                            <circle cx="9" cy="6.5" r="2" fill="white"/>
                            <path d="M6.5 13.5V10.5C6.5 9.7 7.2 9 8 9H10C10.8 9 11.5 9.7 11.5 10.5V13.5H10.2V19H7.8V13.5H6.5Z" fill="white"/>
                            <circle cx="15.5" cy="6.5" r="2" fill="white"/>
                            <path d="M13 14.5L14.2 9.5C14.4 9.2 14.8 9 15.2 9H15.8C16.2 9 16.6 9.2 16.8 9.5L18 14.5H16.6V19H14.4V14.5H13Z" fill="white"/>
                        </svg>
                    </div>
                    <h2 class="card-title-text">P3PL</h2>
                </div>
                <p class="card-desc">
                    Data Pengendalian Penyakit dan Penanggulangan KLB
                </p>

                {{-- Watermark Rambu Larangan Nyamuk + Gundukan Semak --}}
                <svg class="card-illustration" width="96" height="94" viewBox="0 0 100 96" fill="none">
                    {{-- Gundukan Tanah/Semak di Bawah --}}
                    <path d="M6 88C24 76 42 74 56 80C70 74 86 78 96 88V96H6V88Z" fill="#f7cfa8"/>
                    <rect x="48.5" y="64" width="3" height="18" fill="#eec092"/>
                    {{-- Lingkaran Larangan --}}
                    <circle cx="50" cy="38" r="26" fill="#fff6ec" stroke="#eec092" stroke-width="3.2"/>
                    <line x1="31" y1="57" x2="69" y2="19" stroke="#eec092" stroke-width="3.2" stroke-linecap="round"/>
                    {{-- Siluet Nyamuk --}}
                    <ellipse cx="50" cy="39" rx="4" ry="10" fill="#e6b07c"/>
                    <circle cx="50" cy="27" r="3" fill="#e6b07c"/>
                    <path d="M46 34L33 27M54 34L67 27M46 39L31 41M54 39L69 41M46 44L35 53M54 44L65 53" stroke="#e6b07c" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>
        </div>

        {{-- 6. Binkesmas --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ $kategoriFallback('binkesmas') }}" class="category-card theme-binkesmas">
                <div class="card-top-row">
                    <div class="card-badge">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                            <path d="M3.5 11.5L12 4.5L20.5 11.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6 10V19.5H18V10L12 5L6 10Z" fill="white"/>
                            <path d="M12 10.5V15.5M9.5 13H14.5" stroke="#6ab845" stroke-width="2.2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="card-title-text">Binkesmas</h2>
                </div>
                <p class="card-desc">
                    Data Pembinaan Kesehatan Masyarakat
                </p>

                {{-- Watermark Puskesmas + Pepohonan --}}
                <svg class="card-illustration" width="106" height="92" viewBox="0 0 112 94" fill="none">
                    {{-- Semak & Pohon Kiri --}}
                    <circle cx="15" cy="64" r="10" fill="#b7e2a4"/>
                    <rect x="13.5" y="72" width="3" height="14" fill="#a3d68d"/>
                    <circle cx="25" cy="76" r="8" fill="#c7eab7"/>

                    {{-- Semak & Pohon Kanan --}}
                    <circle cx="96" cy="64" r="10" fill="#b7e2a4"/>
                    <rect x="94.5" y="72" width="3" height="14" fill="#a3d68d"/>
                    <circle cx="86" cy="76" r="8" fill="#c7eab7"/>

                    {{-- Bangunan Puskesmas --}}
                    <polygon points="30,42 56,22 82,42" fill="#a9da94"/>
                    <rect x="33" y="42" width="46" height="44" rx="2" fill="#c7eab7"/>
                    {{-- Simbol Plus --}}
                    <path d="M56 32V42M51 37H61" stroke="#ebf6e3" stroke-width="3" stroke-linecap="round"/>
                    {{-- Jendela & Pintu --}}
                    <rect x="39" y="50" width="8" height="8" rx="1" fill="#ebf6e3"/>
                    <rect x="65" y="50" width="8" height="8" rx="1" fill="#ebf6e3"/>
                    <rect x="50" y="64" width="12" height="22" rx="1.5" fill="#9fd189"/>
                </svg>
            </a>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>