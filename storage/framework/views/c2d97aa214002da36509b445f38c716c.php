<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penyakit Menular - Bidang P3PL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <style>
        :root {
            --sidebar-w: 224px;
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

        .edge-sidebar-trigger {
            position: fixed;
            top: 13px;
            left: calc(var(--sidebar-w) - 1px);
            z-index: 1045;
            width: 30px;
            height: 36px;
            border: 1px solid var(--border-soft);
            border-left: 0;
            border-radius: 0 9px 9px 0;
            background: #ffffff;
            color: #0f2c66;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 2px 4px 12px rgba(15, 23, 42, 0.08);
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .edge-sidebar-trigger:hover {
            background: #eef4ff;
        }

        body.sidebar-open .edge-sidebar-trigger {
            display: inline-flex;
        }

        @media (max-width: 991.98px) {
            body.sidebar-open .edge-sidebar-trigger {
                display: none;
            }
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

        /* Header Bagian Pilihan Penyakit */
        .pm-section-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .pm-section-icon {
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

        .pm-section-title {
            font-size: 1.18rem;
            font-weight: 800;
            color: #0b2454;
            line-height: 1.2;
            margin: 0 0 2px;
        }

        .pm-section-sub {
            font-size: 0.85rem;
            color: #475569;
            margin: 0;
        }

        /* Kartu Pilihan Penyakit Horizontal */
        .pm-choice-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .pm-choice-card {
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

        .pm-choice-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 43, 102, 0.08);
        }

        .pm-choice-card.card-tbc:hover {
            border-color: #93c5fd;
        }

        .pm-choice-card.card-dbd:hover {
            border-color: #fdba74;
        }

        .pm-choice-left {
            display: flex;
            align-items: center;
            gap: 22px;
            min-width: 0;
            flex: 1;
        }

        .pm-choice-art {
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

        .pm-choice-art img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .pm-choice-art.art-tbc {
            background: radial-gradient(circle at 50% 50%, #e0f2fe 0%, #f0f9ff 72%);
        }

        .pm-choice-art.art-dbd {
            background: radial-gradient(circle at 50% 50%, #ffedd5 0%, #fff7ed 72%);
        }

        .pm-choice-divider {
            width: 1.5px;
            align-self: stretch;
            min-height: 64px;
            flex-shrink: 0;
        }

        .pm-choice-divider.divider-tbc {
            background: #93c5fd;
        }

        .pm-choice-divider.divider-dbd {
            background: #fdba74;
        }

        .pm-choice-info {
            min-width: 0;
        }

        .pm-choice-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0b2454;
            line-height: 1.25;
            margin: 0 0 4px;
        }

        .pm-choice-desc {
            font-size: 0.92rem;
            color: #475569;
            margin: 0;
        }

        .pm-detail-btn {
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

        .pm-detail-btn.btn-tbc {
            background: #1d6fe8;
            box-shadow: 0 4px 12px rgba(29, 111, 232, 0.25);
        }

        .pm-detail-btn.btn-dbd {
            background: #f97316;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25);
        }

        .pm-choice-card:hover .pm-detail-btn {
            transform: translateX(2px);
            filter: brightness(1.04);
        }

        @media (max-width: 767.98px) {
            .pm-choice-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px 18px;
            }

            .pm-choice-left {
                gap: 14px;
                width: 100%;
            }

            .pm-choice-art {
                width: 76px;
                height: 64px;
            }

            .pm-choice-divider {
                display: none;
            }

            .pm-choice-title {
                font-size: 1.12rem;
            }

            .pm-detail-btn {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
<?php
    $user = auth()->user();
    $displayName = $user->name ?? 'Operator Penyakit Menular';
    $displayRole = ucfirst($user->role ?? 'operator');
    $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
    $activeTab = $activeTab ?? 'penyakit-menular';

    $dashP3plUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.dashboard')
        ? route('operator.p3pl.dashboard')
        : (\Illuminate\Support\Facades\Route::has('operator.dashboard')
            ? route('operator.dashboard', ['bidang' => 'p3pl'])
            : url('/operator/dashboard?bidang=p3pl'));

    $pmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular')
        ? route('operator.p3pl.penyakit-menular', ['tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular?tahun=' . $tahunAktif);

    $dataPmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.data')
        ? route('operator.p3pl.penyakit-menular.data', ['tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/data?tahun=' . $tahunAktif);

    $grafikPmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.grafik')
        ? route('operator.p3pl.penyakit-menular.grafik', ['tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/grafik?tahun=' . $tahunAktif);

    $inputTbcUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.input')
        ? route('operator.p3pl.penyakit-menular.input', ['jenis' => 'tbc', 'tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/input/tbc?tahun=' . $tahunAktif);

    $inputDbdUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.input')
        ? route('operator.p3pl.penyakit-menular.input', ['jenis' => 'dbd', 'tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/input/dbd?tahun=' . $tahunAktif);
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
        <a href="<?php echo e($dashP3plUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'dashboard' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"/></svg>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo e($pmUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'penyakit-menular' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 3.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zM7.5 1.5a.5.5 0 0 1 1 0v1.05a5.5 5.5 0 0 1 2.28.94l.74-.74a.5.5 0 1 1 .71.71l-.74.74c.42.66.72 1.4.88 2.2h1.05a.5.5 0 0 1 0 1h-1.05a5.5 5.5 0 0 1-.88 2.2l.74.74a.5.5 0 0 1-.71.71l-.74-.74a5.5 5.5 0 0 1-2.28.94v1.05a.5.5 0 0 1-1 0v-1.05a5.5 5.5 0 0 1-2.28-.94l-.74.74a.5.5 0 0 1-.71-.71l.74-.74a5.5 5.5 0 0 1-.88-2.2H1.5a.5.5 0 0 1 0-1h1.05c.16-.8.46-1.54.88-2.2l-.74-.74a.5.5 0 1 1 .71-.71l.74.74a5.5 5.5 0 0 1 2.28-.94V1.5z"/></svg>
            <span>Penyakit Menular</span>
        </a>

        <a href="<?php echo e($dataPmUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'data' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1c3.314 0 6 1.12 6 2.5S11.314 6 8 6 2 4.88 2 3.5 4.686 1 8 1zm0 6c3.04 0 5.54-.94 5.94-2.16V7c0 1.38-2.686 2.5-6 2.5S2 8.38 2 7V4.84C2.46 6.06 4.96 7 8 7zm0 3.5c3.04 0 5.54-.94 5.94-2.16V10.5c0 1.38-2.686 2.5-6 2.5S2 11.88 2 10.5V8.34c.46 1.22 2.96 2.16 5.94 2.16z"/></svg>
            <span>Data</span>
        </a>

        <a href="<?php echo e($grafikPmUrl); ?>" class="sidebar-link <?php echo e($activeTab === 'grafik' ? 'active' : ''); ?>">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z"/></svg>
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
                <svg viewBox="0 0 16 16" aria-hidden="true"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/></svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<button type="button" class="edge-sidebar-trigger" id="btnEdgeSidebarToggle" aria-label="Tutup sidebar">
    <svg width="15" height="15" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
    </svg>
</button>

<div class="yankes-main-wrapper">
    <header class="yankes-topbar">
    <div class="topbar-left">
        <button type="button" class="btn-toggle-sidebar" id="btnSidebarToggle" aria-label="Buka atau tutup sidebar">
            <svg width="20" height="20" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
            </svg>
        </button>
        <div>
            <h1 class="topbar-page-title">Penyakit Menular</h1>
            <p class="topbar-page-sub">Dinas Kesehatan Kota Pontianak</p>
        </div>
    </div>

    <div class="dropdown">
        <button class="user-dropdown-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="user-avatar-circle" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                </svg>
            </span>
            <span class="user-name-label"><?php echo e($displayName); ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
            <li><a class="dropdown-item small" href="<?php echo e($dashP3plUrl); ?>">Dashboard P3PL</a></li>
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

    <main class="p-3 p-md-4 flex-grow-1">
        <?php if(session('info')): ?>
            <div class="alert alert-info alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
                <?php echo e(session('info')); ?>

                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="pm-section-header">
            <span class="pm-section-icon" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                    <line x1="12" y1="2.5" x2="12" y2="6" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="12" cy="2.5" r="1.5" fill="#1d6fe8"/>
                    <line x1="12" y1="18" x2="12" y2="21.5" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="12" cy="21.5" r="1.5" fill="#1d6fe8"/>
                    <line x1="2.5" y1="12" x2="6" y2="12" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="2.5" cy="12" r="1.5" fill="#1d6fe8"/>
                    <line x1="18" y1="12" x2="21.5" y2="12" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="21.5" cy="12" r="1.5" fill="#1d6fe8"/>
                    <line x1="5.3" y1="5.3" x2="7.8" y2="7.8" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="5.3" cy="5.3" r="1.4" fill="#2563eb"/>
                    <line x1="16.2" y1="16.2" x2="18.7" y2="18.7" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="18.7" cy="18.7" r="1.4" fill="#2563eb"/>
                    <line x1="18.7" y1="5.3" x2="16.2" y2="7.8" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="18.7" cy="5.3" r="1.4" fill="#2563eb"/>
                    <line x1="7.8" y1="16.2" x2="5.3" y2="18.7" stroke="#1d6fe8" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="5.3" cy="18.7" r="1.4" fill="#2563eb"/>
                    <circle cx="12" cy="12" r="6.2" fill="#3b82f6"/>
                    <circle cx="10.2" cy="10.2" r="1.3" fill="#93c5fd"/>
                    <circle cx="13.8" cy="11.2" r="1.1" fill="#1e40af"/>
                    <circle cx="11.4" cy="14.1" r="1.2" fill="#1e40af"/>
                </svg>
            </span>
            <div>
                <h2 class="pm-section-title">Pilih Jenis Penyakit Menular</h2>
                <p class="pm-section-sub">Silakan pilih salah satu jenis penyakit menular untuk mengelola data lebih lanjut.</p>
            </div>
        </div>

        <div class="pm-choice-stack">
            
            <a href="<?php echo e($inputTbcUrl); ?>" class="pm-choice-card card-tbc" title="Input dan kelola data Tuberkulosis (TBC)">
                <div class="pm-choice-left">
                    <div class="pm-choice-art art-tbc">
                        <img src="<?php echo e(asset('images/tbc.png')); ?>"
                             alt="Ilustrasi Tuberkulosis (TBC)"
                             onerror="this.style.display='none'">
                    </div>

                    <span class="pm-choice-divider divider-tbc" aria-hidden="true"></span>

                    <div class="pm-choice-info">
                        <h3 class="pm-choice-title">Tuberkulosis (TBC)</h3>
                        <p class="pm-choice-desc">Input dan kelola data penyakit Tuberkulosis.</p>
                    </div>
                </div>

                <span class="pm-detail-btn btn-tbc">
                    <span>Input Data</span>
                    <span aria-hidden="true">&rarr;</span>
                </span>
            </a>

            
            <a href="<?php echo e($inputDbdUrl); ?>" class="pm-choice-card card-dbd" title="Input dan kelola data Demam Berdarah Dengue (DBD)">
                <div class="pm-choice-left">
                    <div class="pm-choice-art art-dbd">
                        <img src="<?php echo e(asset('images/dbd.png')); ?>"
                             alt="Ilustrasi Demam Berdarah (DBD)"
                             onerror="this.style.display='none'">
                    </div>

                    <span class="pm-choice-divider divider-dbd" aria-hidden="true"></span>

                    <div class="pm-choice-info">
                        <h3 class="pm-choice-title">Demam Berdarah (DBD)</h3>
                        <p class="pm-choice-desc">Input dan kelola data penyakit Demam Berdarah Dengue.</p>
                    </div>
                </div>

                <span class="pm-detail-btn btn-dbd">
                    <span>Input Data</span>
                    <span aria-hidden="true">&rarr;</span>
                </span>
            </a>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-open');
        }

        document.getElementById('btnSidebarToggle')?.addEventListener('click', toggleSidebar);
        document.getElementById('btnEdgeSidebarToggle')?.addEventListener('click', toggleSidebar);

        document.addEventListener('click', function (event) {
            if (!document.body.classList.contains('sidebar-open')) return;
            if (window.innerWidth >= 992) return;

            const clickedSidebar = event.target.closest('#yankesSidebar');
            const clickedToggle = event.target.closest('#btnSidebarToggle, #btnEdgeSidebarToggle');
            if (!clickedSidebar && !clickedToggle) {
                document.body.classList.remove('sidebar-open');
            }
        });
    })();
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/p3pl/penyakit-menular.blade.php ENDPATH**/ ?>