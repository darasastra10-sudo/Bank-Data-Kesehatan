<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik &amp; Statistik Gizi - Bidang Binkesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-w: 224px;
            --page-bg: #f3f5fa;
            --card-border: #e3ebf6;
            --border-soft: #e4e9f2;
            --text-navy: #0b2454;
            --text-muted: #5a677b;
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

        /* Sidebar Kiri */
        .yankes-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background:
                radial-gradient(circle at 18% 88%, rgba(59, 130, 246, 0.16) 0%, transparent 55%),
                linear-gradient(180deg, #092c66 0%, #0f4396 55%, #0a316e 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transform: translateX(-100%);
            transition: transform 0.25s ease, margin-left 0.25s ease;
            overflow: hidden;
            box-shadow: 4px 0 18px rgba(9, 44, 102, 0.14);
        }

        body.sidebar-open .yankes-sidebar {
            transform: translateX(0);
        }

        @media (min-width: 992px) {
            body.sidebar-collapsed .yankes-sidebar {
                transform: translateX(-100%);
            }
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

        .sidebar-nav {
            position: relative;
            z-index: 2;
            padding: 14px 11px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1;
        }

        .sidebar-link {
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
            white-space: nowrap;
        }

        .sidebar-link svg {
            width: 17px;
            height: 17px;
            min-width: 17px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.13);
            color: #ffffff;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #1b66db 0%, #2b7df5 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 14px rgba(5, 22, 54, 0.3);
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

        .btn-sidebar-logout svg {
            width: 17px;
            height: 17px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .btn-sidebar-logout:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
        }

        /* Wrapper & Topbar */
        .yankes-main-wrapper {
            margin-left: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        @media (min-width: 992px) {
            body.sidebar-open .yankes-main-wrapper {
                margin-left: var(--sidebar-w);
            }
            body.sidebar-collapsed .yankes-main-wrapper {
                margin-left: 0;
            }
        }

        .yankes-topbar {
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

        .btn-toggle-sidebar:hover {
            background-color: #ffffff;
            color: #1d6fe8;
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

        .sheet-switch-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .sheet-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sheet-tab-btn:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #0b2454;
        }

        .sheet-tab-btn.active {
            background: #1d6fe8;
            border-color: #1d6fe8;
            color: #ffffff;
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
            .yankes-main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<?php
    $user = auth()->user();
    $displayName = $user->name ?? 'Operator Gizi';
    $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
    $bulanAktif = max(1, min(12, (int) ($bulan ?? request('bulan', now()->month))));
    $activeTab = $activeTab ?? 'grafik';

    $sheetAktif = strtolower((string) ($sheet ?? request('sheet', 'status-gizi-balita')));
    if ($sheetAktif === 'balita') {
        $sheetAktif = 'balita-ditimbang';
    }
    if (!in_array($sheetAktif, ['status-gizi-balita', 'balita-ditimbang'], true)) {
        $sheetAktif = 'status-gizi-balita';
    }
    $isSheet2 = $sheetAktif === 'balita-ditimbang';

    $dashBinkesmasUrl = \Illuminate\Support\Facades\Route::has('operator.dashboard')
        ? route('operator.dashboard', ['bidang' => 'binkesmas', 'tahun' => $tahunAktif])
        : url('/operator/dashboard?bidang=binkesmas&tahun=' . $tahunAktif);

    $giziHomeUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.timker.gizi')
        ? route('operator.binkesmas.timker.gizi', ['tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/timker/gizi?tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziDataUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.index')
        ? route('operator.binkesmas.gizi.index', ['sheet' => $sheetAktif, 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/data?sheet=' . $sheetAktif . '&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziGrafikUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.grafik')
        ? route('operator.binkesmas.gizi.grafik', ['sheet' => $sheetAktif, 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/grafik?sheet=' . $sheetAktif . '&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $sheet1GrafikUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.grafik')
        ? route('operator.binkesmas.gizi.grafik', ['sheet' => 'status-gizi-balita', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/grafik?sheet=status-gizi-balita&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $sheet2GrafikUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.grafik')
        ? route('operator.binkesmas.gizi.grafik', ['sheet' => 'balita-ditimbang', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/grafik?sheet=balita-ditimbang&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziInputUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.create')
        ? route('operator.binkesmas.gizi.create', ['sheet' => $sheetAktif, 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/input?sheet=' . $sheetAktif . '&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $serverPayload = [
        'sheet' => $sheetAktif,
        'tahun' => $tahunAktif,
        'bulan' => sprintf('%02d', $bulanAktif),
        'records' => collect($records ?? $data ?? $rows ?? [])->values()->all(),
        'balitaDitimbangRecords' => collect($balitaDitimbangRecords ?? [])->values()->all(),
        'ditimbangMap' => $ditimbangMap ?? [],
    ];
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
        <a href="<?php echo e($dashBinkesmasUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'dashboard' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true">
                <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo e($giziHomeUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'gizi' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true">
                <path d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z"/>
            </svg>
            <span>Gizi</span>
        </a>

        <a href="<?php echo e($giziDataUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'data' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true">
                <path d="M8 1c3.314 0 6 1.12 6 2.5S11.314 6 8 6 2 4.88 2 3.5 4.686 1 8 1zm0 6c3.04 0 5.54-.94 5.94-2.16V7c0 1.38-2.686 2.5-6 2.5S2 8.38 2 7V4.84C2.46 6.06 4.96 7 8 7zm0 3.5c3.04 0 5.54-.94 5.94-2.16V10.5c0 1.38-2.686 2.5-6 2.5S2 11.88 2 10.5V8.34c.46 1.22 2.96 2.16 5.94 2.16z"/>
            </svg>
            <span>Data</span>
        </a>

        <a href="<?php echo e($giziGrafikUrl); ?>" class="sidebar-link active">
            <svg viewBox="0 0 16 16" aria-hidden="true">
                <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z"/>
            </svg>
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
                    <svg viewBox="0 0 16 16" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                        <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                    </svg>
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
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                    <path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/>
                </svg>
            </button>
            <div>
                <h1 class="h5 fw-bold mb-0" style="color: var(--text-navy);">
                    Grafik &amp; Statistik Gizi <span id="labelSheetJudul"><?php echo e($isSheet2 ? 'BALITA DITIMBANG' : 'STATUS GIZI BALITA'); ?></span>
                </h1>
                <div class="small text-muted" id="subjudulGrafikGizi">
                    Bidang Binkesmas &bull; Kota Pontianak &bull; Tahun : <?php echo e($tahunAktif); ?>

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
                <span class="user-name-label"><?php echo e($displayName); ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2"
                id="menuOperatorDropdown"
                style="z-index: 1060;">
                <li>
                    <a class="dropdown-item small" href="<?php echo e($giziDataUrl); ?>">Lihat Tabel Data</a>
                </li>
                <li>
                    <a class="dropdown-item small" href="<?php echo e($giziInputUrl); ?>">Input / Edit Data</a>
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
        <div class="sheet-switch-bar">
            <a href="<?php echo e($sheet1GrafikUrl); ?>" class="sheet-tab-btn <?php echo e(!$isSheet2 ? 'active' : ''); ?>">
                <span>Sheet 1: Status Gizi Balita</span>
            </a>
            <a href="<?php echo e($sheet2GrafikUrl); ?>" class="sheet-tab-btn <?php echo e($isSheet2 ? 'active' : ''); ?>">
                <span>Sheet 2: Jumlah Balita Ditimbang</span>
            </a>
        </div>

        <div class="panel-card p-3 mb-3">
            <form id="formFilterGrafikGizi" class="d-flex flex-column gap-2 m-0">
                <div>
                    <select id="selectIndikatorGizi" class="form-select form-select-sm fw-semibold w-100">
                        <?php if($isSheet2): ?>
                            <option value="pct_ds_lp">% (D/S) L+P Balita Ditimbang</option>
                            <option value="cakupan_ditimbang">Total Balita Ditimbang (D) L+P vs Sasaran (S) L+P</option>
                        <?php else: ?>
                            <option value="pct_bbu">% Balita Berat Badan Kurang (BB/U)</option>
                            <option value="pct_stunting">% Balita Pendek / Stunting (TB/U)</option>
                            <option value="pct_gizi_kurang">% Balita Gizi Kurang (BB/TB)</option>
                            <option value="pct_gizi_buruk">% Balita Gizi Buruk (BB/TB)</option>
                        <?php endif; ?>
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
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanGizi(1)">TW I</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanGizi(2)">TW II</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanGizi(3)">TW III</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanGizi(4)">TW IV</button>
                    </div>

                    <button type="submit" id="btnTerapkanGizi" class="btn btn-outline-primary btn-sm fw-semibold">
                        Terapkan
                    </button>

                    <button type="button" id="btnResetRentangGizi" class="btn btn-light border btn-sm">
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
                            -
                        </h2>
                        <div class="small text-muted" id="formulaIndikatorKartu">
                            Formula: -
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
                            <div class="text-muted" id="labelStat1">Komponen 1</div>
                            <div class="fw-bold" id="valStat1">0</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted" id="labelStat2">Komponen 2</div>
                            <div class="fw-bold" id="valStat2">0</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted" id="labelStat3">Capaian</div>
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
                                Rentang aktif: -
                            </div>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" id="badgeStatusData">
                            Belum Ditentukan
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
                <div class="small text-muted">Perkembangan nilai indikator pada rentang bulan terpilih</div>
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
                <div class="small text-muted">Akumulasi per triwulan (TW I s/d TW IV)</div>
            </div>
            <div class="chart-box-tren">
                <canvas id="chartPerbandinganTw"></canvas>
            </div>
        </div>

        <div class="panel-card p-3 p-md-4">
            <div class="mb-2">
                <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);">
                    Ringkasan Komponen Data Gizi pada Rentang Tanggal (Tahun <?php echo e($tahunAktif); ?>)
                </h2>
                <div class="small text-muted" id="subSemuaIndikator">-</div>
            </div>
            <div class="chart-box-semua">
                <canvas id="chartSemuaIndikator"></canvas>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const payload = <?php echo json_encode($serverPayload, 15, 512) ?>;
        const isSheet2 = payload.sheet === 'balita-ditimbang';
        const tahun = parseInt(payload.tahun, 10) || new Date().getFullYear();

        const elIndikator = document.getElementById('selectIndikatorGizi');
        const elAwal = document.getElementById('tanggalAwal');
        const elAkhir = document.getElementById('tanggalAkhir');
        const formFilter = document.getElementById('formFilterGrafikGizi');
        const btnTerapkan = document.getElementById('btnTerapkanGizi') || formFilter?.querySelector('button[type="submit"]');
        const btnReset = document.getElementById('btnResetRentangGizi') || formFilter?.querySelector('button[type="button"]:not([onclick])');

        const SIDEBAR_COLLAPSED_KEY = 'gizi_chart_sidebar_collapsed';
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

        function ringkasBarisBulan(rows, ditimbangMap) {
            let slp = 0, dlp = 0;
            let k4 = 0, k5 = 0, k7 = 0, k8 = 0, k10 = 0, k11 = 0, k13 = 0;

            (Array.isArray(rows) ? rows : []).forEach((r) => {
                const pus = String(r.puskesmas || r.nama_puskesmas || '').trim().toLowerCase();
                const sL = toInt(r.sasaran_l ?? r.s_l ?? r.k4_sasaran_l);
                const sP = toInt(r.sasaran_p ?? r.s_p ?? r.k5_sasaran_p);
                const sLP = sL + sP;
                const dLP = toInt(r.ditimbang_lp ?? r.ditimbang_total ?? r.d_lp ?? r.k9_ditimbang_lp);

                slp += sLP;
                dlp += dLP;

                const fromS2 = (ditimbangMap && Object.prototype.hasOwnProperty.call(ditimbangMap, pus))
                    ? toInt(ditimbangMap[pus])
                    : null;

                const v4 = fromS2 !== null ? fromS2 : toInt(r.k4_ditimbang);
                const v5 = toInt(r.k5_bbu_kurang_jml);
                const v7 = toInt(r.k7_diukur_tb);
                const v8 = toInt(r.k8_stunting_jml);
                const v10 = toInt(r.k10_diukur_bb_tb);
                const v11 = toInt(r.k11_gizi_kurang_jml);
                const v13 = toInt(r.k13_gizi_buruk_jml);

                k4 += v4;
                k5 += v5;
                k7 += v7;
                k8 += v8;
                k10 += v10;
                k11 += v11;
                k13 += v13;
            });

            return { slp, dlp, k4, k5, k7, k8, k10, k11, k13 };
        }

        function ambilDataBulanGizi(mm) {
            const bulanAktifPayload = String(payload.bulan || '01').padStart(2, '0');
            let adaData = false;
            let s2Rows = [];
            let s1Rows = [];
            const mapS2 = Object.assign({}, payload.ditimbangMap || {});

            if (bulanAktifPayload === mm) {
                if (Array.isArray(payload.balitaDitimbangRecords) && payload.balitaDitimbangRecords.length > 0) {
                    s2Rows = payload.balitaDitimbangRecords;
                    adaData = true;
                }
                if (Array.isArray(payload.records) && payload.records.length > 0) {
                    if (isSheet2) {
                        s2Rows = payload.records;
                    } else {
                        s1Rows = payload.records;
                    }
                    adaData = true;
                }
            }

            if (!adaData) {
                return {
                    bulan: mm,
                    label: `${namaBulan[mm]} ${tahun}`,
                    adaData: false,
                    slp: 0, dlp: 0, k4: 0, k5: 0, k7: 0, k8: 0, k10: 0, k11: 0, k13: 0
                };
            }

            const ringkas = ringkasBarisBulan(isSheet2 ? s2Rows : s1Rows, mapS2);
            return Object.assign({
                bulan: mm,
                label: `${namaBulan[mm]} ${tahun}`,
                adaData: true
            }, ringkas);
        }

        function hitungIndikator(indikator, agg) {
            if (isSheet2) {
                if (indikator === 'cakupan_ditimbang') {
                    return {
                        judul: 'Total Balita Ditimbang (D) L+P vs Sasaran (S) L+P',
                        formula: 'Akumulasi Ditimbang L+P (Kolom 9) terhadap Sasaran L+P (Kolom 6)',
                        tampilanUtama: formatPersen(agg.dlp, agg.slp),
                        persenVisual: agg.slp > 0 ? Math.min(100, Math.max(0, (agg.dlp / agg.slp) * 100)) : 0,
                        subRing: '% (D/S) L+P',
                        stat1: ['Ditimbang L+P', agg.dlp],
                        stat2: ['Sasaran L+P', agg.slp],
                        stat3: ['% (D/S)', formatPersen(agg.dlp, agg.slp)],
                        rincianLabel: ['Sasaran (S) L+P', 'Ditimbang (D) L+P'],
                        rincianNilai: [agg.slp, agg.dlp],
                        rincianWarna: ['#1d6fe8', '#f97316'],
                        trenNilai: (d) => d.dlp,
                        labelTren: 'Balita Ditimbang (D) L+P',
                    };
                }

                return {
                    judul: '% (D/S) L+P Balita Ditimbang',
                    formula: '(Jumlah Ditimbang L+P / Jumlah Sasaran Balita L+P) x 100',
                    tampilanUtama: formatPersen(agg.dlp, agg.slp),
                    persenVisual: agg.slp > 0 ? Math.min(100, Math.max(0, (agg.dlp / agg.slp) * 100)) : 0,
                    subRing: 'cakupan D/S',
                    stat1: ['Ditimbang L+P', agg.dlp],
                    stat2: ['Sasaran L+P', agg.slp],
                    stat3: ['% (D/S)', formatPersen(agg.dlp, agg.slp)],
                    rincianLabel: ['Sasaran (S) L+P', 'Ditimbang (D) L+P'],
                    rincianNilai: [agg.slp, agg.dlp],
                    rincianWarna: ['#0b2c5d', '#1d6fe8'],
                    trenNilai: (d) => d.slp > 0 ? Number(((d.dlp / d.slp) * 100).toFixed(2)) : 0,
                    labelTren: '% (D/S) L+P',
                };
            }

            if (indikator === 'pct_stunting') {
                return {
                    judul: '% Balita Pendek / Stunting (TB/U)',
                    formula: '(Jumlah Stunting TB/U / Jumlah Diukur TB) x 100',
                    tampilanUtama: formatPersen(agg.k8, agg.k7),
                    persenVisual: agg.k7 > 0 ? Math.min(100, Math.max(0, (agg.k8 / agg.k7) * 100)) : 0,
                    subRing: 'TB/U',
                    stat1: ['Stunting (TB/U)', agg.k8],
                    stat2: ['Diukur TB', agg.k7],
                    stat3: ['Ditimbang (K4)', agg.k4],
                    rincianLabel: ['Ditimbang (K4)', 'Diukur TB', 'Stunting (TB/U)'],
                    rincianNilai: [agg.k4, agg.k7, agg.k8],
                    rincianWarna: ['#1d6fe8', '#0ea5e9', '#f59e0b'],
                    trenNilai: (d) => d.k7 > 0 ? Number(((d.k8 / d.k7) * 100).toFixed(2)) : 0,
                    labelTren: '% Stunting (TB/U)',
                };
            }

            if (indikator === 'pct_gizi_kurang') {
                return {
                    judul: '% Balita Gizi Kurang (BB/TB)',
                    formula: '(Jumlah Gizi Kurang BB/TB / Jumlah Diukur BB & TB) x 100',
                    tampilanUtama: formatPersen(agg.k11, agg.k10),
                    persenVisual: agg.k10 > 0 ? Math.min(100, Math.max(0, (agg.k11 / agg.k10) * 100)) : 0,
                    subRing: 'BB/TB',
                    stat1: ['Gizi Kurang', agg.k11],
                    stat2: ['Diukur BB & TB', agg.k10],
                    stat3: ['Gizi Buruk', agg.k13],
                    rincianLabel: ['Diukur BB & TB', 'Gizi Kurang', 'Gizi Buruk'],
                    rincianNilai: [agg.k10, agg.k11, agg.k13],
                    rincianWarna: ['#0b2c5d', '#f97316', '#dc2626'],
                    trenNilai: (d) => d.k10 > 0 ? Number(((d.k11 / d.k10) * 100).toFixed(2)) : 0,
                    labelTren: '% Gizi Kurang (BB/TB)',
                };
            }

            if (indikator === 'pct_gizi_buruk') {
                return {
                    judul: '% Balita Gizi Buruk (BB/TB)',
                    formula: '(Jumlah Gizi Buruk BB/TB / Jumlah Diukur BB & TB) x 100',
                    tampilanUtama: formatPersen(agg.k13, agg.k10),
                    persenVisual: agg.k10 > 0 ? Math.min(100, Math.max(0, (agg.k13 / agg.k10) * 100)) : 0,
                    subRing: 'BB/TB < -3 SD',
                    stat1: ['Gizi Buruk', agg.k13],
                    stat2: ['Diukur BB & TB', agg.k10],
                    stat3: ['Gizi Kurang', agg.k11],
                    rincianLabel: ['Diukur BB & TB', 'Gizi Kurang', 'Gizi Buruk'],
                    rincianNilai: [agg.k10, agg.k11, agg.k13],
                    rincianWarna: ['#0b2c5d', '#f97316', '#dc2626'],
                    trenNilai: (d) => d.k10 > 0 ? Number(((d.k13 / d.k10) * 100).toFixed(2)) : 0,
                    labelTren: '% Gizi Buruk (BB/TB)',
                };
            }

            return {
                judul: '% Balita Berat Badan Kurang (BB/U)',
                formula: '(Jumlah BB/U Kurang / Jumlah Balita Ditimbang) x 100',
                tampilanUtama: formatPersen(agg.k5, agg.k4),
                persenVisual: agg.k4 > 0 ? Math.min(100, Math.max(0, (agg.k5 / agg.k4) * 100)) : 0,
                subRing: 'BB/U',
                stat1: ['BB/U Kurang', agg.k5],
                stat2: ['Ditimbang (K4)', agg.k4],
                stat3: ['Stunting (TB/U)', agg.k8],
                rincianLabel: ['Ditimbang (K4)', 'BB/U Kurang', 'Stunting (TB/U)'],
                rincianNilai: [agg.k4, agg.k5, agg.k8],
                rincianWarna: ['#1d6fe8', '#0ea5e9', '#f59e0b'],
                trenNilai: (d) => d.k4 > 0 ? Number(((d.k5 / d.k4) * 100).toFixed(2)) : 0,
                labelTren: '% BB/U Kurang',
            };
        }

        let chartKategori = null;
        let chartTren = null;
        let chartTw = null;
        let chartSemua = null;

        function renderSemuaGrafikGizi() {
            const indikator = elIndikator?.value || (isSheet2 ? 'pct_ds_lp' : 'pct_bbu');
            const { tglAwal, tglAkhir, bulanDalamRentang } = ambilRentangTanggal();
            const listBulan = bulanDalamRentang.length > 0 ? bulanDalamRentang : [String(payload.bulan || '01').padStart(2, '0')];

            const semuaBulanTahun = Array.from({ length: 12 }, (_, idx) =>
                ambilDataBulanGizi(String(idx + 1).padStart(2, '0'))
            );
            const dataRentang = listBulan.map((mm) => ambilDataBulanGizi(mm));

            const agg = dataRentang.reduce((acc, item) => {
                acc.slp += item.slp;
                acc.dlp += item.dlp;
                acc.k4 += item.k4;
                acc.k5 += item.k5;
                acc.k7 += item.k7;
                acc.k8 += item.k8;
                acc.k10 += item.k10;
                acc.k11 += item.k11;
                acc.k13 += item.k13;
                if (item.adaData) acc.adaData = true;
                return acc;
            }, {
                slp: 0, dlp: 0, k4: 0, k5: 0, k7: 0, k8: 0, k10: 0, k11: 0, k13: 0,
                adaData: false
            });

            const info = hitungIndikator(indikator, agg);

            document.getElementById('judulIndikatorKartu').textContent = info.judul;
            document.getElementById('formulaIndikatorKartu').textContent = `Formula: ${info.formula}`;
            document.getElementById('nilaiUtamaGrafik').textContent = info.tampilanUtama;
            document.getElementById('subNilaiGrafik').textContent = info.subRing;

            const ringBox = document.getElementById('ringPersenBox');
            if (ringBox) {
                ringBox.style.background = `conic-gradient(#1d6fe8 ${info.persenVisual * 3.6}deg, #e2e8f0 0deg)`;
            }

            document.getElementById('labelStat1').textContent = info.stat1[0];
            document.getElementById('valStat1').textContent = info.stat1[1].toLocaleString('id-ID');
            document.getElementById('labelStat2').textContent = info.stat2[0];
            document.getElementById('valStat2').textContent = info.stat2[1].toLocaleString('id-ID');
            document.getElementById('labelStat3').textContent = info.stat3[0];
            document.getElementById('valStat3').textContent = typeof info.stat3[1] === 'number'
                ? info.stat3[1].toLocaleString('id-ID')
                : info.stat3[1];

            document.getElementById('judulRincianGrafik').textContent = `Grafik Rincian ${info.judul} (Tahun ${tahun})`;
            document.getElementById('judulTrenGrafik').textContent = `Grafik Perkembangan ${info.judul} (Tahun ${tahun})`;
            document.getElementById('judulTwGrafik').textContent = `Perbandingan Antar Triwulan — ${info.judul} (Tahun ${tahun})`;

            document.getElementById('infoUpdateGrafik').textContent =
                `Rentang: ${tglAwal.toLocaleDateString('id-ID')} s/d ${tglAkhir.toLocaleDateString('id-ID')}`;

            const badge = document.getElementById('badgeStatusData');
            if (badge) {
                badge.textContent = agg.adaData ? 'Data Terisi' : 'Belum Ditentukan';
                badge.className = agg.adaData
                    ? 'badge bg-success-subtle text-success border border-success-subtle'
                    : 'badge bg-secondary-subtle text-secondary border border-secondary-subtle';
            }

            if (isSheet2) {
                document.getElementById('subSemuaIndikator').textContent =
                    `Sasaran (S) L+P: ${agg.slp.toLocaleString('id-ID')} • Ditimbang (D) L+P: ${agg.dlp.toLocaleString('id-ID')} • % (D/S) L+P: ${formatPersen(agg.dlp, agg.slp)}`;
            } else {
                document.getElementById('subSemuaIndikator').textContent =
                    `Ditimbang (K4): ${agg.k4.toLocaleString('id-ID')} • BB/U Kurang: ${agg.k5.toLocaleString('id-ID')} • Stunting: ${agg.k8.toLocaleString('id-ID')} • Gizi Kurang: ${agg.k11.toLocaleString('id-ID')} • Gizi Buruk: ${agg.k13.toLocaleString('id-ID')}`;
            }

            const twValues = [0, 1, 2, 3].map((twIdx) => {
                const start = twIdx * 3;
                const slice = semuaBulanTahun.slice(start, start + 3);
                if (isSheet2 && indikator === 'pct_ds_lp') {
                    const twSlp = slice.reduce((s, d) => s + d.slp, 0);
                    const twDlp = slice.reduce((s, d) => s + d.dlp, 0);
                    return twSlp > 0 ? Number(((twDlp / twSlp) * 100).toFixed(2)) : 0;
                }
                if (!isSheet2 && indikator === 'pct_bbu') {
                    const den = slice.reduce((s, d) => s + d.k4, 0);
                    const num = slice.reduce((s, d) => s + d.k5, 0);
                    return den > 0 ? Number(((num / den) * 100).toFixed(2)) : 0;
                }
                if (!isSheet2 && indikator === 'pct_stunting') {
                    const den = slice.reduce((s, d) => s + d.k7, 0);
                    const num = slice.reduce((s, d) => s + d.k8, 0);
                    return den > 0 ? Number(((num / den) * 100).toFixed(2)) : 0;
                }
                if (!isSheet2 && indikator === 'pct_gizi_kurang') {
                    const den = slice.reduce((s, d) => s + d.k10, 0);
                    const num = slice.reduce((s, d) => s + d.k11, 0);
                    return den > 0 ? Number(((num / den) * 100).toFixed(2)) : 0;
                }
                if (!isSheet2 && indikator === 'pct_gizi_buruk') {
                    const den = slice.reduce((s, d) => s + d.k10, 0);
                    const num = slice.reduce((s, d) => s + d.k13, 0);
                    return den > 0 ? Number(((num / den) * 100).toFixed(2)) : 0;
                }
                return slice.reduce((s, item) => s + info.trenNilai(item), 0);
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

            const semuaLabels = isSheet2
                ? ['Sasaran (S) L+P', 'Ditimbang (D) L+P']
                : ['Ditimbang (K4)', 'BB/U Kurang', 'Diukur TB', 'Stunting (TB/U)', 'Diukur BB & TB', 'Gizi Kurang', 'Gizi Buruk'];
            const semuaValues = isSheet2
                ? [agg.slp, agg.dlp]
                : [agg.k4, agg.k5, agg.k7, agg.k8, agg.k10, agg.k11, agg.k13];

            chartSemua?.destroy();
            chartSemua = new Chart(document.getElementById('chartSemuaIndikator'), {
                type: 'bar',
                data: {
                    labels: semuaLabels,
                    datasets: [{
                        label: 'Akumulasi pada Rentang Tanggal',
                        data: semuaValues,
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

        function terapkanRentangTanggal() {
            if (elAwal && !elAwal.value) elAwal.value = `${tahun}-01-01`;
            if (elAkhir && !elAkhir.value) elAkhir.value = `${tahun}-12-31`;
            renderSemuaGrafikGizi();
        }

        function resetRentangTanggal() {
            if (elAwal) elAwal.value = `${tahun}-01-01`;
            if (elAkhir) elAkhir.value = `${tahun}-12-31`;
            if (elIndikator && elIndikator.options.length > 0) {
                elIndikator.selectedIndex = 0;
            }
            renderSemuaGrafikGizi();
        }

        window.setTriwulanGizi = function (tw) {
            const peta = {
                1: [`${tahun}-01-01`, `${tahun}-03-31`],
                2: [`${tahun}-04-01`, `${tahun}-06-30`],
                3: [`${tahun}-07-01`, `${tahun}-09-30`],
                4: [`${tahun}-10-01`, `${tahun}-12-31`],
            };
            if (!peta[tw] || !elAwal || !elAkhir) return;
            elAwal.value = peta[tw][0];
            elAkhir.value = peta[tw][1];
            renderSemuaGrafikGizi();
        };

        window.toggleSidebar = function () {
            const sidebar = document.getElementById('yankesSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (window.innerWidth >= 992) {
                const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                sessionStorage.setItem(SIDEBAR_COLLAPSED_KEY, isCollapsed ? '1' : '0');
            } else {
                sidebar?.classList.toggle('show');
                backdrop?.classList.toggle('show');
            }
        };

        formFilter?.addEventListener('submit', function (e) {
            e.preventDefault();
            terapkanRentangTanggal();
        });

        btnTerapkan?.addEventListener('click', function (e) {
            if (formFilter) return;
            e.preventDefault();
            terapkanRentangTanggal();
        });

        btnReset?.addEventListener('click', function (e) {
            e.preventDefault();
            resetRentangTanggal();
        });

        elIndikator?.addEventListener('change', function () {
            renderSemuaGrafikGizi();
        });

        if (elAwal && !elAwal.value) elAwal.value = `${tahun}-01-01`;
        if (elAkhir && !elAkhir.value) elAkhir.value = `${tahun}-12-31`;

        renderSemuaGrafikGizi();
    })();
</script>
</body>
</html>
<?php /**PATH D:\laragon\www\yankes\resources\views/operator/binkesmas/gizi-grafik.blade.php ENDPATH**/ ?>