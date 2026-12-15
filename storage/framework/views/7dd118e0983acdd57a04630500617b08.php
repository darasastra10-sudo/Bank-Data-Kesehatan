<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gizi - Bidang Binkesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 224px;
            --page-bg: #f3f5fa;
            --border-soft: #e4e9f2;
            --text-main: #0f172a;
            --text-muted: #5a677b;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--text-main);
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
            transition: transform 0.25s ease;
            overflow: hidden;
            box-shadow: 4px 0 18px rgba(9, 44, 102, 0.14);
        }

        body.sidebar-open .yankes-sidebar {
            transform: translateX(0);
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
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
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
            backdrop-filter: blur(2px);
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

        /* Wrapper Kanan */
        .yankes-main-wrapper {
            margin-left: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            transition: margin-left 0.25s ease;
        }

        @media (min-width: 992px) {
            body.sidebar-open .yankes-main-wrapper {
                margin-left: var(--sidebar-w);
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
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .btn-toggle-sidebar {
            border: 0;
            background: transparent;
            color: #0b2454;
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-toggle-sidebar:hover {
            background: rgba(29, 111, 232, 0.1);
            color: #1d6fe8;
        }

        .topbar-page-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0b2454;
            line-height: 1.2;
            margin: 0;
        }

        .topbar-page-sub {
            font-size: 0.78rem;
            color: #475569;
            margin: 1px 0 0;
        }

        .user-dropdown-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 0;
            background: transparent;
            padding: 4px 8px;
            border-radius: 10px;
            text-align: left;
            cursor: pointer;
        }

        .user-dropdown-btn:hover {
            background: rgba(255, 255, 255, 0.65);
        }

        .user-avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #1d6fe8;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(29, 111, 232, 0.25);
        }

        .user-name-label {
            font-size: 0.86rem;
            font-weight: 700;
            color: #0b2454;
            line-height: 1.2;
        }

        .user-role-label {
            font-size: 0.72rem;
            color: var(--text-muted);
            line-height: 1.15;
        }

        .yankes-content {
            padding: 22px 24px 32px;
            flex: 1;
        }

        /* Header Bagian Gizi */
        .gizi-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 16px;
        }

        .gizi-section-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .gizi-section-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #eff6ff;
            color: #1d6fe8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .gizi-section-title {
            font-size: 1.18rem;
            font-weight: 800;
            color: #0b2454;
            line-height: 1.2;
            margin: 0 0 2px;
        }

        .gizi-section-sub {
            font-size: 0.85rem;
            color: #475569;
            margin: 0;
        }

        /* Kartu Pilihan Sheet Horizontal */
        .gizi-choice-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .gizi-choice-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 18px 26px;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.03);
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }

        .gizi-choice-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 43, 102, 0.08);
        }

        .gizi-choice-card.card-sheet-1:hover {
            border-color: #93c5fd;
        }

        .gizi-choice-card.card-sheet-2:hover {
            border-color: #fdba74;
        }

        .gizi-choice-left {
            display: flex;
            align-items: center;
            gap: 22px;
            min-width: 0;
            flex: 1;
        }

        .gizi-choice-art {
            width: 112px;
            height: 82px;
            border-radius: 14px;
            padding: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .gizi-choice-art.art-sheet-1 {
            background: radial-gradient(circle at 50% 50%, #e0f2fe 0%, #f0f9ff 72%);
            color: #1d6fe8;
        }

        .gizi-choice-art.art-sheet-2 {
            background: radial-gradient(circle at 50% 50%, #ffedd5 0%, #fff7ed 72%);
            color: #f97316;
        }

        .gizi-choice-divider {
            width: 1.5px;
            align-self: stretch;
            min-height: 64px;
            flex-shrink: 0;
        }

        .gizi-choice-divider.divider-sheet-1 {
            background: #93c5fd;
        }

        .gizi-choice-divider.divider-sheet-2 {
            background: #fdba74;
        }

        .gizi-choice-info {
            min-width: 0;
        }

        .gizi-sheet-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 2px 9px;
            border-radius: 999px;
            margin-bottom: 6px;
        }

        .badge-sheet-1 {
            background: #eff6ff;
            color: #1d6fe8;
        }

        .badge-sheet-2 {
            background: #fff7ed;
            color: #ea580c;
        }

        .gizi-choice-title {
            font-size: 1.12rem;
            font-weight: 800;
            color: #0b2454;
            line-height: 1.32;
            margin: 0 0 4px;
            text-transform: uppercase;
        }

        .gizi-choice-desc {
            font-size: 0.88rem;
            color: #475569;
            margin: 0;
        }

        .gizi-detail-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #ffffff;
            white-space: nowrap;
            flex-shrink: 0;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .gizi-detail-btn.btn-sheet-1 {
            background: #1d6fe8;
            box-shadow: 0 4px 12px rgba(29, 111, 232, 0.25);
        }

        .gizi-detail-btn.btn-sheet-2 {
            background: #f97316;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25);
        }

        .gizi-choice-card:hover .gizi-detail-btn {
            transform: translateX(2px);
            filter: brightness(1.04);
        }

        @media (max-width: 767.98px) {
            .yankes-topbar {
                padding: 10px 14px;
            }

            .yankes-content {
                padding: 16px 14px 28px;
            }

            .gizi-choice-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px 18px;
            }

            .gizi-choice-left {
                gap: 14px;
                width: 100%;
            }

            .gizi-choice-art {
                width: 76px;
                height: 64px;
            }

            .gizi-choice-divider {
                display: none;
            }

            .gizi-choice-title {
                font-size: 0.98rem;
            }

            .gizi-detail-btn {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
<?php
    $user = auth()->user();
    $displayName = $user->name ?? 'Operator Gizi';
    $displayRole = ucfirst($user->role ?? 'operator');
    $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
    $bulanAktif = max(1, min(12, (int) ($bulan ?? request('bulan', now()->month))));
    $activeTab = $activeTab ?? 'gizi';

    $dashBinkesmasUrl = \Illuminate\Support\Facades\Route::has('operator.dashboard')
        ? route('operator.dashboard', ['bidang' => 'binkesmas', 'tahun' => $tahunAktif])
        : url('/operator/dashboard?bidang=binkesmas&tahun=' . $tahunAktif);

    $giziHomeUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.timker.gizi')
        ? route('operator.binkesmas.timker.gizi', ['tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/timker/gizi?tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziDataUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.index')
        ? route('operator.binkesmas.gizi.index', ['sheet' => 'status-gizi-balita', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/data?sheet=status-gizi-balita&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziGrafikUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.grafik')
        ? route('operator.binkesmas.gizi.grafik', ['sheet' => 'status-gizi-balita', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/grafik?sheet=status-gizi-balita&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    // Sheet 1: mengarah ke tempat INPUT data Status Gizi Balita
    $sheetStatusGiziInputUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.create')
        ? route('operator.binkesmas.gizi.create', [
            'sheet' => 'status-gizi-balita',
            'tahun' => $tahunAktif,
            'bulan' => $bulanAktif,
        ])
        : url('/operator/binkesmas/gizi/input?sheet=status-gizi-balita&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    // Sheet 2: mengarah ke tempat INPUT data Jumlah Balita Ditimbang
    $sheetBalitaDitimbangInputUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.create')
        ? route('operator.binkesmas.gizi.create', [
            'sheet' => 'balita-ditimbang',
            'tahun' => $tahunAktif,
            'bulan' => $bulanAktif,
        ])
        : url('/operator/binkesmas/gizi/input?sheet=balita-ditimbang&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);
?>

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

        <a href="<?php echo e($giziGrafikUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'grafik' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true">
                <path d="M4 11H2v3h2v-3zm5-4H7v7h2V7zm5-5v12h-2V2h2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1h-2zM6 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3z"/>
            </svg>
            <span>Grafik</span>
        </a>
    </nav>

    <div class="sidebar-batik-insang" aria-hidden="true">
        <img src="<?php echo e(asset('images/corak-insang.png')); ?>" alt="Corak Insang" onerror="this.style.display='none'">
    </div>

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
</aside>

<div class="yankes-main-wrapper">
    <header class="yankes-topbar">
        <div class="topbar-left">
            <button type="button"
                    class="btn-toggle-sidebar"
                    onclick="toggleSidebar()"
                    title="Buka/Tutup sidebar"
                    aria-label="Buka/Tutup sidebar">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor">
                    <path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/>
                </svg>
            </button>
            <div>
                <h1 class="topbar-page-title">Tim Kerja Gizi</h1>
                <p class="topbar-page-sub">Bidang Bina Kesehatan Masyarakat (Binkesmas) &bull; Kota Pontianak</p>
            </div>
        </div>

        <div class="dropdown">
            <button class="user-dropdown-btn dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <span class="user-avatar-circle">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                </span>
                <span>
                    <span class="d-block user-name-label"><?php echo e($displayName); ?></span>
                    <span class="d-block user-role-label"><?php echo e($displayRole); ?></span>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                <li>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item text-danger">Keluar</button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <main class="yankes-content">
        <?php if(session('status') || session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
                <?php echo e(session('status') ?? session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <div class="gizi-section-header">
            <div class="gizi-section-left">
                <div class="gizi-section-icon">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="gizi-section-title">Pilih Sheet Input Modul Gizi</h2>
                    <p class="gizi-section-sub">Pilih judul tabel/sheet Gizi untuk membuka form input data per periode Bulan &amp; Tahun</p>
                </div>
            </div>
        </div>

        <div class="gizi-choice-stack">
            
            <a href="<?php echo e($sheetStatusGiziInputUrl); ?>" class="gizi-choice-card card-sheet-1">
                <div class="gizi-choice-left">
                    <div class="gizi-choice-art art-sheet-1">
                        <svg viewBox="0 0 24 24" width="40" height="40" fill="currentColor">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                        </svg>
                    </div>
                    <div class="gizi-choice-divider divider-sheet-1"></div>
                    <div class="gizi-choice-info">
                        <span class="gizi-sheet-badge badge-sheet-1">Sheet 1</span>
                        <h3 class="gizi-choice-title">STATUS GIZI BALITA BERDASARKAN INDEKS BB/U, TB/U, DAN BB/TB DAN TATA LAKSANA MENURUT KECAMATAN DAN PUSKESMAS</h3>
                        <p class="gizi-choice-desc">Input data status gizi balita serta tata laksana per Kecamatan &amp; Puskesmas</p>
                    </div>
                </div>
                <span class="gizi-detail-btn btn-sheet-1">
                    <span>Input Data</span>
                    <span aria-hidden="true">&rarr;</span>
                </span>
            </a>

            
            <a href="<?php echo e($sheetBalitaDitimbangInputUrl); ?>" class="gizi-choice-card card-sheet-2">
                <div class="gizi-choice-left">
                    <div class="gizi-choice-art art-sheet-2">
                        <svg viewBox="0 0 24 24" width="40" height="40" fill="currentColor">
                            <path d="M5 9.2h3V19H5V9.2zM10.6 5h2.8v14h-2.8V5zm5.6 8H19v6h-2.8v-6z"/>
                        </svg>
                    </div>
                    <div class="gizi-choice-divider divider-sheet-2"></div>
                    <div class="gizi-choice-info">
                        <span class="gizi-sheet-badge badge-sheet-2">Sheet 2</span>
                        <h3 class="gizi-choice-title">JUMLAH BALITA DITIMBANG MENURUT JENIS KELAMIN, KECAMATAN, DAN PUSKESMAS</h3>
                        <p class="gizi-choice-desc">Input jumlah balita ditimbang berdasarkan jenis kelamin per Kecamatan &amp; Puskesmas</p>
                    </div>
                </div>
                <span class="gizi-detail-btn btn-sheet-2">
                    <span>Input Data</span>
                    <span aria-hidden="true">&rarr;</span>
                </span>
            </a>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function setSidebarOpen(open) {
        document.body.classList.toggle('sidebar-open', Boolean(open));
    }

    function toggleSidebar() {
        setSidebarOpen(!document.body.classList.contains('sidebar-open'));
    }

    document.addEventListener('DOMContentLoaded', function () {
        setSidebarOpen(false);
    });
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/binkesmas/gizi.blade.php ENDPATH**/ ?>