<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik &amp; Statistik TBC - Bank Data Kesehatan Kota Pontianak</title>
    <link href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-bg: #0b2c5d;
            --sidebar-hover: rgba(255, 255, 255, 0.10);
            --sidebar-active: #1d6fe8;
            --page-bg: #f3f5fa;
            --card-border: #e3ebf6;
            --border-soft: #e4e9f2;
            --text-navy: #0b2454;
            --sidebar-width: 224px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Sidebar (mendukung .yankes-sidebar dan .sidebar) */
        .yankes-sidebar,
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background:
                radial-gradient(circle at 18% 88%, rgba(59, 130, 246, 0.16) 0%, transparent 55%),
                linear-gradient(180deg, #092c66 0%, #0f4396 55%, #0a316e 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 4px 0 18px rgba(9, 44, 102, 0.14);
            transition: transform 0.25s ease, margin-left 0.25s ease;
        }

        .sidebar-batik-insang {
            position: relative;
            z-index: 1;
            width: 100%;
            padding: 0;
            margin-top: auto;
            margin-bottom: -2px;
            pointer-events: none;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.85) 28%, #000000 55%);
            mask-image: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.85) 28%, #000000 55%);
        }

        .sidebar-batik-insang img {
            display: block;
            width: 100%;
            height: auto;
            max-height: none;
            border-radius: 0;
            opacity: 0.44;
            mix-blend-mode: screen;
            filter: contrast(1.16) brightness(1.00) saturate(1.08);
        }

        .sidebar-brand {
            position: relative;
            z-index: 2;
            padding: 16px 14px 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            padding: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar-brand-text {
            font-size: 0.7rem;
            font-weight: 800;
            line-height: 1.24;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            color: #ffffff;
        }

        .sidebar-user {
            position: relative;
            z-index: 2;
            padding: 0.75rem 0.9rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .sidebar-nav {
            position: relative;
            z-index: 2;
            padding: 14px 11px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1;
        }

        .sidebar-link,
        .nav-side-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9.5px 14px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 0;
            background: transparent;
            width: 100%;
            text-align: left;
            white-space: nowrap;
        }

        .sidebar-link svg,
        .nav-side-link svg,
        .btn-sidebar-logout svg {
            width: 17px;
            height: 17px;
            min-width: 17px;
            max-width: 17px;
            max-height: 17px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .sidebar-link:hover,
        .nav-side-link:hover {
            background: rgba(255, 255, 255, 0.13);
            color: #ffffff;
        }

        .sidebar-link.active,
        .nav-side-link.active {
            background: linear-gradient(90deg, #1b66db 0%, #2b7df5 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 14px rgba(5, 22, 54, 0.3);
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            margin: 0.6rem 0.25rem;
        }

        .sidebar-bottom {
            position: relative;
            z-index: 2;
            padding: 10px 14px 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(7, 30, 68, 0.35);
        }

        .btn-sidebar-logout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 10px;
            border: 0;
            background: transparent;
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.88rem;
            font-weight: 500;
            border-radius: 8px;
            text-align: left;
            transition: all 0.18s ease;
            cursor: pointer;
        }

        .btn-sidebar-logout:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
        }

        /* Wrapper & Topbar */
        .yankes-main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        .user-dropdown-btn {
            background-color: transparent;
            border: 1px solid transparent;
            border-radius: 999px;
            padding: 4px 12px 4px 5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #0b2454;
            font-weight: 700;
            font-size: 0.875rem;
            transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .user-dropdown-btn:hover,
        .user-dropdown-btn:focus-visible,
        .dropdown.show .user-dropdown-btn {
            background-color: #ffffff;
            border-color: rgba(15, 23, 42, 0.08);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            color: #0b2454;
        }

        .user-dropdown-btn::after {
            margin-left: 2px;
            vertical-align: middle;
            color: #1e293b;
        }

        .user-avatar-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #2563eb;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-name-label {
            line-height: 1.2;
        }

        .btn-menu-garis,
        .btn-toggle-sidebar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.75);
            border: 1px solid #cbd5e1;
            color: var(--text-navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
        }

        .btn-menu-garis:hover,
        .btn-toggle-sidebar:hover {
            background-color: #ffffff;
            color: #1d6fe8;
        }

        @media (min-width: 992px) {
            body.sidebar-collapsed .yankes-sidebar,
            body.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-collapsed .yankes-main-wrapper {
                margin-left: 0;
            }
        }

        .yankes-topbar,
        .topbar {
            background:
                repeating-linear-gradient(
                    -55deg,
                    rgba(219, 234, 254, 0.28) 0px,
                    rgba(219, 234, 254, 0.28) 12px,
                    rgba(255, 255, 255, 0) 12px,
                    rgba(255, 255, 255, 0) 26px
                ),
                linear-gradient(90deg, #f8faff 0%, #eff6ff 58%, #e4efff 100%);
            border-bottom: 1px solid #dbe6f5;
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: nowrap;
            min-width: 0;
        }

        .content-area {
            padding: 1.35rem 1.5rem 2rem;
            flex: 1;
        }

        .panel-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 39, 77, 0.03);
        }

        .ring-persen-box {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0.75rem auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ring-persen-inner {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .chart-box-kategori {
            position: relative;
            height: 290px;
            width: 100%;
        }

        .chart-box-tren {
            position: relative;
            height: 250px;
            width: 100%;
        }

        .chart-box-semua {
            position: relative;
            height: 320px;
            width: 100%;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(7, 22, 46, 0.45);
            z-index: 1035;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .yankes-sidebar,
            .sidebar {
                transform: translateX(-100%);
            }
            .yankes-sidebar.show,
            .sidebar.show {
                transform: translateX(0);
            }
            .yankes-main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <?php
        $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
        $bulanAktif = request('bulan', now()->format('m'));
        $jenisAktif = strtolower(request('jenis', $jenis ?? 'tbc'));
        $namaOperator = $user->name ?? 'Operator P3PL';
        $bidangOperator = $user->bidang->nama ?? 'Bidang P3PL';
    ?>

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <aside class="yankes-sidebar" id="yankesSidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">
            <img src="<?php echo e(asset('images/logo-dinkes.png')); ?>"
                 alt="Logo Kota Pontianak"
                 onerror="this.style.display='none'">
        </div>
        <div class="sidebar-brand-text">
            DINAS KESEHATAN<br>KOTA PONTIANAK
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <a href="<?php echo e($dashP3plUrl ?? url('/operator/dashboard?bidang=p3pl')); ?>" class="sidebar-link">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"/></svg>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo e($inputPmUrl ?? url('/operator/p3pl/penyakit-menular')); ?>" class="sidebar-link">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 3.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zM7.5 1.5a.5.5 0 0 1 1 0v1.05a5.5 5.5 0 0 1 2.28.94l.74-.74a.5.5 0 1 1 .71.71l-.74.74c.42.66.72 1.4.88 2.2h1.05a.5.5 0 0 1 0 1h-1.05a5.5 5.5 0 0 1-.88 2.2l.74.74a.5.5 0 0 1-.71.71l-.74-.74a5.5 5.5 0 0 1-2.28.94v1.05a.5.5 0 0 1-1 0v-1.05a5.5 5.5 0 0 1-2.28-.94l-.74.74a.5.5 0 0 1-.71-.71l.74-.74a5.5 5.5 0 0 1-.88-2.2H1.5a.5.5 0 0 1 0-1h1.05c.16-.8.46-1.54.88-2.2l-.74-.74a.5.5 0 1 1 .71-.71l.74.74a5.5 5.5 0 0 1 2.28-.94V1.5z"/></svg>
            <span>Input Data</span>
        </a>

        <a href="<?php echo e($dataPmUrl ?? url('/operator/p3pl/penyakit-menular/data')); ?>" class="sidebar-link">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1c3.314 0 6 1.12 6 2.5S11.314 6 8 6 2 4.88 2 3.5 4.686 1 8 1zm0 6c3.04 0 5.54-.94 5.94-2.16V7c0 1.38-2.686 2.5-6 2.5S2 8.38 2 7V4.84C2.46 6.06 4.96 7 8 7zm0 3.5c3.04 0 5.54-.94 5.94-2.16V10.5c0 1.38-2.686 2.5-6 2.5S2 11.88 2 10.5V8.34c.46 1.22 2.96 2.16 5.94 2.16z"/></svg>
            <span>Data</span>
        </a>

        <a href="<?php echo e($grafikPmUrl ?? url('/operator/p3pl/penyakit-menular/grafik')); ?>" class="sidebar-link active">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z"/></svg>
            <span>Grafik</span>
        </a>
    </nav>

    <div class="sidebar-batik-insang" aria-hidden="true">
        <img src="<?php echo e(asset('images/corak-insang.png')); ?>" alt="Corak Insang" onerror="this.style.display='none'">
    </div>

    <?php if(Route::has('logout')): ?>
        <div class="sidebar-bottom">
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-sidebar-logout">
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    <?php endif; ?>
</aside>

   <div class="yankes-main-wrapper">
        <header class="yankes-topbar d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="topbar-left d-flex align-items-center gap-3 flex-nowrap">
                <button type="button"
                        class="btn-toggle-sidebar"
                        id="btnSidebarToggle"
                        onclick="toggleSidebar()"
                        aria-label="Buka atau tutup menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 fw-bold mb-0" style="color: var(--text-navy);">
                        Grafik &amp; Statistik <span id="labelJenisJudul"><?php echo e(strtoupper($jenisAktif)); ?></span>
                    </h1>
                    <div class="small text-muted" id="subjudulGrafikTbc">
                        Kota Pontianak &bull; Tahun : <?php echo e($tahunAktif); ?> &bull; Sumber: Inputan Terbaru Lokal
                    </div>
                </div>
            </div>

            <div class="dropdown" id="operatorDropdownBox">
                <button class="user-dropdown-btn dropdown-toggle"
                        type="button"
                        id="btnOperatorDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="user-avatar-circle" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                        </svg>
                    </span>
                    <span class="user-name-label"><?php echo e($displayName ?? ($namaOperator ?? 'Operator P3PL')); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2"
                    id="menuOperatorDropdown"
                    style="z-index: 1060;">
                    <li>
                        <a class="dropdown-item small" href="<?php echo e($dashP3plUrl ?? url('/operator/dashboard?bidang=p3pl')); ?>">
                            Dashboard P3PL
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item small text-danger">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="content-area">
            <div class="panel-card p-3 mb-3">
                <form id="formFilterGrafikTbc" class="d-flex flex-column gap-2 m-0">
                    <div>
                        <select id="selectIndikatorTbc" class="form-select form-select-sm fw-semibold w-100">
                            <option value="pelayanan_standar">% Pelayanan Sesuai Standar</option>
                            <option value="penemuan_kasus">Cakupan Penemuan Kasus (%)</option>
                            <option value="pengobatan_so">Persentase Pengobatan TB SO (Rasio)</option>
                            <option value="cakupan_tpt">Cakupan Pemberian TPT (Rasio)</option>
                        </select>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="input-group input-group-sm" style="width: auto;">
                            <span class="input-group-text bg-white text-muted">Dari</span>
                            <input type="date" id="tanggalAwal" class="form-control form-control-sm">
                            <span class="input-group-text bg-white text-muted">s/d</span>
                            <input type="date" id="tanggalAkhir" class="form-control form-control-sm">
                        </div>

                        <div class="btn-group btn-group-sm" role="group" aria-label="Preset Triwulan">
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanTbc(1)">TW I</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanTbc(2)">TW II</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanTbc(3)">TW III</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanTbc(4)">TW IV</button>
                        </div>

                        <button type="submit" class="btn btn-outline-primary btn-sm fw-semibold">
                            <i class="bi bi-funnel"></i> Terapkan
                        </button>

                        <button type="button" id="btnResetRentangTbc" class="btn btn-light border btn-sm">
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-lg-4">
                    <div class="panel-card p-3 p-md-4 h-100 text-center d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">
                                Indikator Terpilih
                            </span>
                            <h2 class="h5 fw-bold mb-1" style="color: var(--text-navy);" id="judulIndikatorKartu">
                                % Pelayanan Sesuai Standar
                            </h2>
                            <div class="small text-muted" id="formulaIndikatorKartu">
                                Formula: (Total Terduga Sesuai Standar / Baris Jumlah Terduga) x 100
                            </div>
                        </div>

                        <div class="ring-persen-box" id="ringPersenBox">
                            <div class="ring-persen-inner shadow-sm">
                                <div class="h4 fw-bold mb-0" style="color: var(--text-navy);" id="nilaiUtamaGrafik">0,0%</div>
                                <div style="font-size: 0.7rem;" class="text-muted" id="subNilaiGrafik">rentang terpilih</div>
                            </div>
                        </div>

                        <div class="row g-2 text-start border-top pt-3 mt-1 small">
                            <div class="col-4">
                                <div class="text-muted" id="labelStat1">Terduga Standar</div>
                                <div class="fw-bold" id="valStat1">0</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted" id="labelStat2">Baris Terduga</div>
                                <div class="fw-bold" id="valStat2">0</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted" id="labelStat3">Kasus L+P</div>
                                <div class="fw-bold text-primary" id="valStat3">0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="panel-card p-3 p-md-4 h-100">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div>
                                <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);" id="judulRincianGrafik">
                                    Grafik Rincian Indikator (Tahun <?php echo e($tahunAktif); ?>)
                                </h2>
                                <div class="small text-muted" id="infoUpdateGrafik">
                                    Rentang aktif: - &bull; Mengambil data inputan terbaru di browser
                                </div>
                            </div>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" id="badgeStatusData">
                                Memuat...
                            </span>
                        </div>
                        <div class="chart-box-kategori">
                            <canvas id="chartKategoriIndikator"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div id="bagianGrafik" class="panel-card p-3 p-md-4 mb-3">
                <div class="mb-2">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);" id="judulTrenGrafik">
                        Grafik Perkembangan Bulanan (Tahun <?php echo e($tahunAktif); ?>)
                    </h2>
                    <div class="small text-muted">Otomatis mengikuti pembaruan data input/rekap TBC pada rentang tanggal</div>
                </div>
                <div class="chart-box-tren">
                    <canvas id="chartTrenIndikator"></canvas>
                </div>
            </div>

            <div class="panel-card p-3 p-md-4 mb-3">
                <div class="mb-2">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);" id="judulTwGrafik">
                        Perbandingan Antar Triwulan (Tahun <?php echo e($tahunAktif); ?>)
                    </h2>
                    <div class="small text-muted">Akumulasi capaian per triwulan (TW I s/d TW IV)</div>
                </div>
                <div class="chart-box-tren">
                    <canvas id="chartPerbandinganTw"></canvas>
                </div>
            </div>

            <div class="panel-card p-3 p-md-4">
                <div class="mb-2">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);">
                        Ringkasan Komponen Data TBC pada Rentang Tanggal (Tahun <?php echo e($tahunAktif); ?>)
                    </h2>
                    <div class="small text-muted" id="subSemuaIndikator">
                        Total Terduga Standar: 0 &bull; Total Kasus L+P: 0 &bull; TB SO Mulai Obati: 0 &bull; Kontak Dapat TPT: 0
                    </div>
                </div>
                <div class="chart-box-semua">
                    <canvas id="chartSemuaIndikator"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const urlParams = new URLSearchParams(window.location.search);
            let jenis = (urlParams.get('jenis') || '<?php echo e($jenisAktif ?? 'tbc'); ?>').toLowerCase();
            let tahun = parseInt(urlParams.get('tahun') || '<?php echo e($tahunAktif ?? date('Y')); ?>', 10);
            if (Number.isNaN(tahun)) tahun = <?php echo e($tahunAktif ?? date('Y')); ?>;

            const elIndikator = document.getElementById('selectIndikatorTbc');
            const elAwal = document.getElementById('tanggalAwal');
            const elAkhir = document.getElementById('tanggalAkhir');
            const formFilter = document.getElementById('formFilterGrafikTbc');
            const btnReset = document.getElementById('btnResetRentangTbc');

            const SIDEBAR_COLLAPSED_KEY = 'tbc_chart_sidebar_collapsed';
            if (window.innerWidth >= 992 && sessionStorage.getItem(SIDEBAR_COLLAPSED_KEY) === '1') {
                document.body.classList.add('sidebar-collapsed');
            }

            const namaBulan = {
                '01': 'Jan', '02': 'Feb', '03': 'Mar', '04': 'Apr',
                '05': 'Mei', '06': 'Jun', '07': 'Jul', '08': 'Ags',
                '09': 'Sep', '10': 'Okt', '11': 'Nov', '12': 'Des'
            };

            function toInt(v) {
                const n = parseInt(v, 10);
                return Number.isNaN(n) || n < 0 ? 0 : n;
            }

            function formatPersen(pembilang, penyebut) {
                if (!penyebut || penyebut <= 0) return '0,0%';
                return ((pembilang / penyebut) * 100).toFixed(1).replace('.', ',') + '%';
            }

            function formatRasio(pembilang, penyebut, desimal = 2) {
                if (!penyebut || penyebut <= 0) return (0).toFixed(desimal).replace('.', ',');
                return (pembilang / penyebut).toFixed(desimal).replace('.', ',');
            }

            function ambilRentangTanggal() {
                const awalVal = elAwal?.value || `${tahun}-01-01`;
                const akhirVal = elAkhir?.value || `${tahun}-12-31`;

                let tglAwal = new Date(awalVal + 'T00:00:00');
                let tglAkhir = new Date(akhirVal + 'T23:59:59');

                if (tglAwal > tglAkhir) {
                    const tmp = tglAwal;
                    tglAwal = new Date(akhirVal + 'T00:00:00');
                    tglAkhir = new Date(awalVal + 'T23:59:59');
                }

                const bulanDalamRentang = [];
                for (let m = 1; m <= 12; m++) {
                    const mm = String(m).padStart(2, '0');
                    const awalBulan = new Date(`${tahun}-${mm}-01T00:00:00`);
                    const akhirBulan = new Date(tahun, m, 0, 23, 59, 59);
                    if (akhirBulan >= tglAwal && awalBulan <= tglAkhir) {
                        bulanDalamRentang.push(mm);
                    }
                }

                return { tglAwal, tglAkhir, bulanDalamRentang };
            }

            function ambilDataBulanTbc(mm) {
                const rekapKey = `p3pl_pm_rekap_${jenis}_${tahun}_${mm}`;
                const inputKey = `p3pl_pm_input_${jenis}_${tahun}_${mm}`;

                let rows = [];
                let summaries = {};
                let adaData = false;
                let updatedAt = '';

                try {
                    const rawRekap = localStorage.getItem(rekapKey);
                    if (rawRekap) {
                        const parsed = JSON.parse(rawRekap);
                        if (parsed && Array.isArray(parsed.rows)) {
                            rows = parsed.rows;
                            summaries = parsed.summaries || {};
                            updatedAt = parsed.updated_at || '';
                            adaData = rows.length > 0;
                        }
                    }

                    if (!adaData) {
                        const rawInput = localStorage.getItem(inputKey);
                        if (rawInput) {
                            const parsedInput = JSON.parse(rawInput);
                            if (Array.isArray(parsedInput) && parsedInput.length > 0) {
                                rows = parsedInput;
                                adaData = true;
                                updatedAt = 'Dari input lokal';
                            }
                        }
                    }
                } catch (e) {}

                let k1 = 0, k2_l = 0, k2_p = 0, k2_lp = 0, k3 = 0, k4 = 0;
                rows.forEach((r) => {
                    const v1 = toInt(r.k1);
                    const v2l = toInt(r.k2_l);
                    const v2p = toInt(r.k2_p);
                    const v2lp = v2l + v2p;
                    const v3 = toInt(r.k3);
                    const v4 = toInt(r.k4);

                    k1 += v1;
                    k2_l += v2l;
                    k2_p += v2p;
                    k2_lp += v2lp;
                    k3 += v3;
                    k4 += v4;
                });

                const sasaranTerduga = toInt(summaries.sasaran_terduga);
                const insiden = toInt(summaries.insiden);
                const kasusSo = toInt(summaries.kasus_so);
                const kontakTpt = toInt(summaries.kontak_tpt);

                return {
                    bulan: mm,
                    label: `${namaBulan[mm]} ${tahun}`,
                    adaData,
                    updatedAt,
                    k1, k2_l, k2_p, k2_lp, k3, k4,
                    sasaranTerduga,
                    insiden,
                    kasusSo,
                    kontakTpt,
                };
            }

            function hitungNilaiIndikator(indikator, agg) {
                if (indikator === 'penemuan_kasus') {
                    return {
                        judul: 'Cakupan Penemuan Kasus TB (%)',
                        formula: '(Total Laki-laki + Perempuan / Perkiraan Insiden) x 100',
                        tampilanUtama: formatPersen(agg.k2_lp, agg.insiden),
                        persenVisual: agg.insiden > 0 ? Math.min(100, Math.max(0, (agg.k2_lp / agg.insiden) * 100)) : 0,
                        subRing: 'thd Insiden',
                        stat1: ['Laki-laki', agg.k2_l],
                        stat2: ['Perempuan', agg.k2_p],
                        stat3: ['L+P / Insiden', `${agg.k2_lp} / ${agg.insiden}`],
                        rincianLabel: ['Laki-laki', 'Perempuan', 'Total L+P', 'Perkiraan Insiden'],
                        rincianNilai: [agg.k2_l, agg.k2_p, agg.k2_lp, agg.insiden],
                        rincianWarna: ['#1d6fe8', '#ec4899', '#0ea5e9', '#64748b'],
                        trenNilai: (d) => d.k2_lp,
                        labelTren: 'Total Kasus TB (L+P)',
                    };
                }

                if (indikator === 'pengobatan_so') {
                    const rasio = agg.kasusSo > 0 ? agg.k3 / agg.kasusSo : 0;
                    return {
                        judul: 'Persentase Pengobatan TB SO (Rasio)',
                        formula: 'Kasus TB SO Memulai Pengobatan / Kasus TB SO ',
                        tampilanUtama: formatRasio(agg.k3, agg.kasusSo),
                        persenVisual: Math.min(100, Math.max(0, rasio * 100)),
                        subRing: 'rasio TB SO',
                        stat1: ['Mulai Pengobatan', agg.k3],
                        stat2: ['Kasus TB SO', agg.kasusSo],
                        stat3: ['Rasio', formatRasio(agg.k3, agg.kasusSo)],
                        rincianLabel: ['Mulai Pengobatan', 'Kasus TB SO'],
                        rincianNilai: [agg.k3, agg.kasusSo],
                        rincianWarna: ['#1d6fe8', '#0b2c5d'],
                        trenNilai: (d) => d.k3,
                        labelTren: 'Kasus TB SO Memulai Pengobatan',
                    };
                }

                if (indikator === 'cakupan_tpt') {
                    const rasio = agg.kontakTpt > 0 ? agg.k4 / agg.kontakTpt : 0;
                    return {
                        judul: 'Cakupan Pemberian TPT Kontak Serumah',
                        formula: 'Kontak Serumah Mendapat TPT / Perkiraan Kontak TPT ',
                        tampilanUtama: formatRasio(agg.k4, agg.kontakTpt),
                        persenVisual: Math.min(100, Math.max(0, rasio * 100)),
                        subRing: 'rasio TPT',
                        stat1: ['Kontak Dapat TPT', agg.k4],
                        stat2: ['Perkiraan TPT', agg.kontakTpt],
                        stat3: ['Rasio', formatRasio(agg.k4, agg.kontakTpt)],
                        rincianLabel: ['Kontak Dapat TPT', 'Perkiraan Kontak TPT'],
                        rincianNilai: [agg.k4, agg.kontakTpt],
                        rincianWarna: ['#0ea5e9', '#0b2c5d'],
                        trenNilai: (d) => d.k4,
                        labelTren: 'Kontak Serumah Mendapat TPT',
                    };
                }

                const pembagiStandar = agg.sasaranTerduga > 0 ? agg.sasaranTerduga : agg.k1;
                return {
                    judul: '% Pelayanan Sesuai Standar',
                    formula: '(Total Terduga Sesuai Standar / Baris Jumlah Terduga) x 100',
                    tampilanUtama: formatPersen(agg.k1, pembagiStandar),
                    persenVisual: pembagiStandar > 0 ? Math.min(100, Math.max(0, (agg.k1 / pembagiStandar) * 100)) : 0,
                    subRing: 'standar TB',
                    stat1: ['Terduga Standar', agg.k1],
                    stat2: ['Baris Terduga', pembagiStandar],
                    stat3: ['Kasus L+P', agg.k2_lp],
                    rincianLabel: ['Terduga Standar', 'Baris Terduga', 'Kasus Laki-laki', 'Kasus Perempuan'],
                    rincianNilai: [agg.k1, pembagiStandar, agg.k2_l, agg.k2_p],
                    rincianWarna: ['#1d6fe8', '#0ea5e9', '#38bdf8', '#ec4899'],
                    trenNilai: (d) => d.k1,
                    labelTren: 'Jumlah Terduga Sesuai Standar',
                };
            }

            let chartKategori = null;
            let chartTren = null;
            let chartTw = null;
            let chartSemua = null;

            function renderSemuaGrafikTbc() {
                const indikator = elIndikator?.value || 'pelayanan_standar';
                const { tglAwal, tglAkhir, bulanDalamRentang } = ambilRentangTanggal();
                const listBulan = bulanDalamRentang.length > 0 ? bulanDalamRentang : ['01'];

                const semuaBulanTahun = Array.from({ length: 12 }, (_, idx) =>
                    ambilDataBulanTbc(String(idx + 1).padStart(2, '0'))
                );
                const dataRentang = listBulan.map((mm) => ambilDataBulanTbc(mm));

                const agg = dataRentang.reduce((acc, item) => {
                    acc.k1 += item.k1;
                    acc.k2_l += item.k2_l;
                    acc.k2_p += item.k2_p;
                    acc.k2_lp += item.k2_lp;
                    acc.k3 += item.k3;
                    acc.k4 += item.k4;
                    acc.sasaranTerduga += item.sasaranTerduga;
                    acc.insiden += item.insiden;
                    acc.kasusSo += item.kasusSo;
                    acc.kontakTpt += item.kontakTpt;
                    if (item.adaData) acc.adaData = true;
                    if (item.updatedAt) acc.lastUpdate = item.updatedAt;
                    return acc;
                }, {
                    k1: 0, k2_l: 0, k2_p: 0, k2_lp: 0, k3: 0, k4: 0,
                    sasaranTerduga: 0, insiden: 0, kasusSo: 0, kontakTpt: 0,
                    adaData: false, lastUpdate: 'Belum ada inputan lokal'
                });

                const info = hitungNilaiIndikator(indikator, agg);

                document.getElementById('judulIndikatorKartu').textContent = info.judul;
                document.getElementById('formulaIndikatorKartu').textContent = `Formula: ${info.formula}`;
                document.getElementById('nilaiUtamaGrafik').textContent = info.tampilanUtama;
                document.getElementById('subNilaiGrafik').textContent = info.subRing;

                const ringBox = document.getElementById('ringPersenBox');
                if (ringBox) {
                    ringBox.style.background = `conic-gradient(#1d6fe8 ${info.persenVisual * 3.6}deg, #e2e8f0 0deg)`;
                }

                document.getElementById('labelStat1').textContent = info.stat1[0];
                document.getElementById('valStat1').textContent = info.stat1[1];
                document.getElementById('labelStat2').textContent = info.stat2[0];
                document.getElementById('valStat2').textContent = info.stat2[1];
                document.getElementById('labelStat3').textContent = info.stat3[0];
                document.getElementById('valStat3').textContent = info.stat3[1];

                document.getElementById('judulRincianGrafik').textContent = `Grafik Rincian ${info.judul} (Tahun ${tahun})`;
                document.getElementById('judulTrenGrafik').textContent = `Grafik Perkembangan ${info.judul} (Tahun ${tahun})`;
                document.getElementById('judulTwGrafik').textContent = `Perbandingan Antar Triwulan — ${info.judul} (Tahun ${tahun})`;

                document.getElementById('infoUpdateGrafik').textContent =
                    `Rentang: ${tglAwal.toLocaleDateString('id-ID')} s/d ${tglAkhir.toLocaleDateString('id-ID')} • Pembaruan: ${agg.lastUpdate}`;

                const badge = document.getElementById('badgeStatusData');
                if (badge) {
                    badge.textContent = agg.adaData ? 'Data Terisi' : 'Belum Ada Input';
                    badge.className = agg.adaData
                        ? 'badge bg-success-subtle text-success border border-success-subtle'
                        : 'badge bg-secondary-subtle text-secondary border border-secondary-subtle';
                }

                document.getElementById('subSemuaIndikator').textContent =
                    `Terduga Standar: ${agg.k1} • Kasus L+P: ${agg.k2_lp} • TB SO Mulai Obati: ${agg.k3} • Kontak Dapat TPT: ${agg.k4}`;

                const twValues = [0, 1, 2, 3].map((twIdx) => {
                    const start = twIdx * 3;
                    return semuaBulanTahun.slice(start, start + 3).reduce((s, item) => s + info.trenNilai(item), 0);
                });

                chartKategori?.destroy();
                chartKategori = new Chart(document.getElementById('chartKategoriIndikator'), {
                    type: 'bar',
                    data: {
                        labels: info.rincianLabel,
                        datasets: [{
                            label: info.judul,
                            data: info.rincianNilai,
                            backgroundColor: info.rincianWarna,
                            borderRadius: 8,
                            maxBarThickness: 90
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });

                chartTren?.destroy();
                chartTren = new Chart(document.getElementById('chartTrenIndikator'), {
                    type: 'line',
                    data: {
                        labels: dataRentang.map((d) => d.label),
                        datasets: [{
                            label: info.labelTren,
                            data: dataRentang.map((d) => info.trenNilai(d)),
                            borderColor: '#1d6fe8',
                            backgroundColor: 'rgba(29, 111, 232, 0.14)',
                            borderWidth: 2.5,
                            pointRadius: 5,
                            pointBackgroundColor: '#1d6fe8',
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } }
                    }
                });

                chartTw?.destroy();
                chartTw = new Chart(document.getElementById('chartPerbandinganTw'), {
                    type: 'bar',
                    data: {
                        labels: ['TW I', 'TW II', 'TW III', 'TW IV'],
                        datasets: [{
                            label: info.labelTren,
                            data: twValues,
                            backgroundColor: ['#0b2c5d', '#1d6fe8', '#0ea5e9', '#38bdf8'],
                            borderRadius: 8,
                            maxBarThickness: 85
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });

                chartSemua?.destroy();
                chartSemua = new Chart(document.getElementById('chartSemuaIndikator'), {
                    type: 'bar',
                    data: {
                        labels: [
                            'Terduga Standar',
                            'Kasus Laki-laki',
                            'Kasus Perempuan',
                            'Total Kasus L+P',
                            'TB SO Mulai Obati',
                            'Kontak Dapat TPT'
                        ],
                        datasets: [{
                            label: 'Akumulasi pada Rentang Tanggal',
                            data: [agg.k1, agg.k2_l, agg.k2_p, agg.k2_lp, agg.k3, agg.k4],
                            backgroundColor: '#0b2c5d',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }

            window.setTriwulanTbc = function (tw) {
                const peta = {
                    1: [`${tahun}-01-01`, `${tahun}-03-31`],
                    2: [`${tahun}-04-01`, `${tahun}-06-30`],
                    3: [`${tahun}-07-01`, `${tahun}-09-30`],
                    4: [`${tahun}-10-01`, `${tahun}-12-31`],
                };
                if (!peta[tw] || !elAwal || !elAkhir) return;
                elAwal.value = peta[tw][0];
                elAkhir.value = peta[tw][1];
                renderSemuaGrafikTbc();
            };

            window.toggleSidebar = function () {
                const sidebar = document.getElementById('sidebarMenu');
                const backdrop = document.getElementById('sidebarBackdrop');

                if (window.innerWidth >= 992) {
                    const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                    sessionStorage.setItem(SIDEBAR_COLLAPSED_KEY, isCollapsed ? '1' : '0');
                } else {
                    sidebar?.classList.toggle('show');
                    backdrop?.classList.toggle('show');
                }
            };

            const btnOp = document.getElementById('btnOperatorDropdown');
            const menuOp = document.getElementById('menuOperatorDropdown');
            const boxOp = document.getElementById('operatorDropdownBox');

            if (btnOp && menuOp && boxOp) {
                btnOp.addEventListener('click', function (e) {
                    if (window.bootstrap && window.bootstrap.Dropdown) return;
                    e.preventDefault();
                    e.stopPropagation();
                    const terbuka = menuOp.classList.toggle('show');
                    boxOp.classList.toggle('show', terbuka);
                    btnOp.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
                });

                document.addEventListener('click', function (e) {
                    if (!boxOp.contains(e.target)) {
                        menuOp.classList.remove('show');
                        boxOp.classList.remove('show');
                        btnOp.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            formFilter?.addEventListener('submit', function (e) {
                e.preventDefault();
                renderSemuaGrafikTbc();
            });

            elIndikator?.addEventListener('change', renderSemuaGrafikTbc);

            btnReset?.addEventListener('click', function () {
                if (elAwal) elAwal.value = `${tahun}-01-01`;
                if (elAkhir) elAkhir.value = `${tahun}-12-31`;
                renderSemuaGrafikTbc();
            });

            if (elAwal && !elAwal.value) elAwal.value = `${tahun}-01-01`;
            if (elAkhir && !elAkhir.value) elAkhir.value = `${tahun}-12-31`;

            renderSemuaGrafikTbc();
        })();
    </script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/p3pl/penyakit-menular-grafik.blade.php ENDPATH**/ ?>