<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Gizi - Bidang Binkesmas</title>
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

        /* Header & Kartu Konten */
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
            font-size: 1.15rem;
            font-weight: 800;
            color: #0b2454;
            line-height: 1.25;
            margin: 0 0 3px;
            text-transform: uppercase;
        }

        .gizi-section-sub {
            font-size: 0.84rem;
            color: #475569;
            margin: 0;
        }

        .gizi-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 16px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.03);
        }

        .sheet-switch-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .sheet-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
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

        .btn-gizi-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            border: 0;
            background: #1d6fe8;
            color: #ffffff;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(29, 111, 232, 0.22);
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn-gizi-primary:hover {
            color: #ffffff;
            transform: translateY(-1px);
            filter: brightness(1.04);
        }

        /* Tabel Data / Rekap */
        .gizi-data-table {
            font-size: 0.78rem;
            vertical-align: middle;
        }

        .gizi-data-table thead th {
            background: #0f3d8a;
            color: #ffffff;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            border-color: rgba(255, 255, 255, 0.18);
            padding: 7px 8px;
        }

        .gizi-data-table thead tr:last-child th {
            background: #1e40af;
            font-size: 0.72rem;
            padding: 4px 6px;
        }

        .gizi-data-table tbody td {
            padding: 6px 8px;
            border-color: #e2e8f0;
        }

        .gizi-data-table tfoot td {
            padding: 8px 8px;
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .num-cell {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        @media (max-width: 767.98px) {
            .yankes-topbar {
                padding: 10px 14px;
            }

            .yankes-content {
                padding: 16px 14px 28px;
            }

            .gizi-section-title {
                font-size: 0.98rem;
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
    $activeTab = $activeTab ?? 'data';

    $sheetAktif = strtolower((string) ($sheet ?? request('sheet', 'status-gizi-balita')));
    if (!in_array($sheetAktif, ['status-gizi-balita', 'balita-ditimbang'], true)) {
        $sheetAktif = 'status-gizi-balita';
    }

    $dashBinkesmasUrl = \Illuminate\Support\Facades\Route::has('operator.dashboard')
        ? route('operator.dashboard', ['bidang' => 'binkesmas', 'tahun' => $tahunAktif])
        : url('/operator/dashboard?bidang=binkesmas&tahun=' . $tahunAktif);

    $giziHomeUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.timker.gizi')
        ? route('operator.binkesmas.timker.gizi', ['tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/timker/gizi?tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziDataUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.index')
        ? route('operator.binkesmas.gizi.index', ['sheet' => $sheetAktif, 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/data?sheet=' . $sheetAktif . '&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $sheet1DataUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.index')
        ? route('operator.binkesmas.gizi.index', ['sheet' => 'status-gizi-balita', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/data?sheet=status-gizi-balita&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $sheet2DataUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.balita-ditimbang')
        ? route('operator.binkesmas.gizi.balita-ditimbang', ['sheet' => 'balita-ditimbang', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : (\Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.index')
            ? route('operator.binkesmas.gizi.index', ['sheet' => 'balita-ditimbang', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
            : url('/operator/binkesmas/gizi/data?sheet=balita-ditimbang&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif));

    $giziInputUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.create')
        ? route('operator.binkesmas.gizi.create', ['sheet' => $sheetAktif, 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/input?sheet=' . $sheetAktif . '&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziGrafikUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.grafik')
        ? route('operator.binkesmas.gizi.grafik', ['sheet' => $sheetAktif, 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/grafik?sheet=' . $sheetAktif . '&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $daftarBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $isSheet2 = $sheetAktif === 'balita-ditimbang';
    $judulSheet = $isSheet2
        ? 'JUMLAH BALITA DITIMBANG MENURUT JENIS KELAMIN, KECAMATAN, DAN PUSKESMAS'
        : 'STATUS GIZI BALITA BERDASARKAN INDEKS BB/U, TB/U, DAN BB/TB DAN TATA LAKSANA MENURUT KECAMATAN DAN PUSKESMAS';

    $rawRecords = collect($records ?? $data ?? $rows ?? []);
    $fmtInt = fn ($n) => number_format((int) $n, 0, ',', '.');
    $pct = fn ($num, $den) => ($den && $den > 0)
        ? number_format(((float) $num / (float) $den) * 100, 2, ',', '.')
        : '0,00';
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
                <h1 class="topbar-page-title">Data &amp; Rekap Gizi</h1>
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
                        <path d="M5 9.2h3V19H5V9.2zM10.6 5h2.8v14h-2.8V5zm5.6 8H19v6h-2.8v-6z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="gizi-section-title"><?php echo e($judulSheet); ?></h2>
                    <p class="gizi-section-sub">
                        Periode: <strong><?php echo e($daftarBulan[$bulanAktif] ?? $bulanAktif); ?> <?php echo e($tahunAktif); ?></strong>
                    </p>
                </div>
            </div>

            <a href="<?php echo e($giziInputUrl); ?>" class="btn-gizi-primary">
                <span>+ Input / Edit Data</span>
            </a>
        </div>

        
        <div class="sheet-switch-bar">
            <a href="<?php echo e($sheet1DataUrl); ?>" class="sheet-tab-btn <?php echo e(!$isSheet2 ? 'active' : ''); ?>">
                <span>Sheet 1: Status Gizi Balita &amp; Tata Laksana</span>
            </a>
            <a href="<?php echo e($sheet2DataUrl); ?>" class="sheet-tab-btn <?php echo e($isSheet2 ? 'active' : ''); ?>">
                <span>Sheet 2: Jumlah Balita Ditimbang</span>
            </a>
        </div>

        
        <div class="gizi-card">
            <form method="GET" action="<?php echo e($giziDataUrl); ?>" class="row g-3 align-items-end">
                <input type="hidden" name="sheet" value="<?php echo e($sheetAktif); ?>">

                <div class="col-sm-6 col-md-3">
                    <label for="filterBulan" class="form-label small fw-semibold mb-1">Bulan</label>
                    <select name="bulan" id="filterBulan" class="form-select form-select-sm">
                        <?php $__currentLoopData = $daftarBulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $angkaBulan => $namaBulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($angkaBulan); ?>" <?php echo e($bulanAktif === $angkaBulan ? 'selected' : ''); ?>>
                                <?php echo e($namaBulan); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-sm-6 col-md-3">
                    <label for="filterTahun" class="form-label small fw-semibold mb-1">Tahun</label>
                    <input type="number"
                           name="tahun"
                           id="filterTahun"
                           class="form-control form-control-sm"
                           min="2000"
                           max="2100"
                           value="<?php echo e($tahunAktif); ?>">
                </div>

                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold rounded-pill px-4">
                        Tampilkan Data
                    </button>
                </div>
            </form>
        </div>

        
        <div class="gizi-card mb-0">
            <?php if(!$isSheet2): ?>
                <?php
                    $t4 = $t5 = $t7 = $t8 = $t10 = $t11 = $t13 = $t15 = $t16 = $t18 = $t19 = 0;
                ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover gizi-data-table mb-0">
                        <thead>
                            <tr>
                                <th rowspan="3">NO</th>
                                <th rowspan="3">KECAMATAN</th>
                                <th rowspan="3">PUSKESMAS</th>
                                <th colspan="11">STATUS GIZI BALITA</th>
                                <th colspan="6">TATA LAKSANA MASALAH GIZI</th>
                            </tr>
                            <tr>
                                <th rowspan="2">JUMLAH<br>BALITA YANG<br>DITIMBANG</th>
                                <th colspan="2">BALITA BERAT BADAN<br>KURANG (BB/U)</th>
                                <th rowspan="2">JUMLAH BALITA<br>YANG DIUKUR<br>TINGGI BADAN</th>
                                <th colspan="2">BALITA PENDEK<br>(TB/U) / STUNTING</th>
                                <th rowspan="2">JUMLAH BALITA<br>YANG DIUKUR<br>BERAT BADAN &amp;<br>TINGGI BADAN</th>
                                <th colspan="2">BALITA GIZI KURANG<br>(BB/TB: &lt; -2 s.d -3<br>SD)</th>
                                <th colspan="2">BALITA GIZI<br>BURUK<br>(BB/TB: &lt; -3 SD)</th>
                                <th rowspan="2">JUMLAH BALITA<br>USIA 6-59 BULAN<br>YANG GIZI KURANG<br>DENGAN ATAU<br>TANPA STUNTING*</th>
                                <th colspan="2">BALITA GIZI KURANG<br>MENDAPAT MAKANAN<br>TAMBAHAN</th>
                                <th rowspan="2">JUMLAH KASUS<br>BALITA GIZI BURUK</th>
                                <th colspan="2">BALITA GIZI BURUK<br>MENDAPAT<br>TATALAKSANA</th>
                            </tr>
                            <tr>
                                <th>JUMLAH</th>
                                <th>%</th>
                                <th>JUMLAH</th>
                                <th>%</th>
                                <th>JUMLAH</th>
                                <th>%</th>
                                <th>JUMLAH</th>
                                <th>%</th>
                                <th>JUMLAH</th>
                                <th>%</th>
                                <th>JUMLAH</th>
                                <th>%</th>
                            </tr>
                            <tr>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>5</th>
                                <th>6</th>
                                <th>7</th>
                                <th>8</th>
                                <th>9</th>
                                <th>10</th>
                                <th>11</th>
                                <th>12</th>
                                <th>13</th>
                                <th>14</th>
                                <th>15</th>
                                <th>16</th>
                                <th>17</th>
                                <th>18</th>
                                <th>19</th>
                                <th>20</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $rawRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $getVal = fn ($key) => (int) (is_array($item) ? ($item[$key] ?? 0) : ($item->{$key} ?? 0));
                                    $kec = is_array($item) ? ($item['kecamatan'] ?? '') : ($item->kecamatan ?? '');
                                    $pus = is_array($item) ? ($item['puskesmas'] ?? $item['nama_puskesmas'] ?? '-') : ($item->puskesmas ?? $item->nama_puskesmas ?? '-');
                                    $keyPus = strtolower(trim((string) $pus));

                                    $fromSheet2 = null;
                                    if (isset($ditimbangMap) && is_array($ditimbangMap) && array_key_exists($keyPus, $ditimbangMap)) {
                                        $fromSheet2 = (int) $ditimbangMap[$keyPus];
                                    } elseif (isset($balitaDitimbangRecords)) {
                                        $matchS2 = collect($balitaDitimbangRecords)->first(function ($r) use ($keyPus) {
                                            $namaR = is_array($r)
                                                ? ($r['puskesmas'] ?? $r['nama_puskesmas'] ?? '')
                                                : ($r->puskesmas ?? $r->nama_puskesmas ?? '');
                                            return strtolower(trim((string) $namaR)) === $keyPus;
                                        });
                                        if ($matchS2) {
                                            $totS2 = is_array($matchS2)
                                                ? ($matchS2['ditimbang_lp'] ?? $matchS2['ditimbang_total'] ?? $matchS2['d_lp'] ?? null)
                                                : ($matchS2->ditimbang_lp ?? $matchS2->ditimbang_total ?? $matchS2->d_lp ?? null);
                                            if ($totS2 !== null && $totS2 !== '') {
                                                $fromSheet2 = (int) $totS2;
                                            }
                                        }
                                    }

                                    $v4 = $fromSheet2 ?? $getVal('k4_ditimbang');
                                    $v5 = $getVal('k5_bbu_kurang_jml');
                                    $v7 = $getVal('k7_diukur_tb');
                                    $v8 = $getVal('k8_stunting_jml');
                                    $v10 = $getVal('k10_diukur_bb_tb');
                                    $v11 = $getVal('k11_gizi_kurang_jml');
                                    $v13 = $getVal('k13_gizi_buruk_jml');
                                    $v15 = $getVal('k15_sasaran_pmt');
                                    $v16 = $getVal('k16_pmt_jml');
                                    $v18 = $getVal('k18_kasus_buruk');
                                    $v19 = $getVal('k19_tatalaksana_jml');

                                    $t4 += $v4; $t5 += $v5; $t7 += $v7; $t8 += $v8;
                                    $t10 += $v10; $t11 += $v11; $t13 += $v13;
                                    $t15 += $v15; $t16 += $v16; $t18 += $v18; $t19 += $v19;
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo e($idx + 1); ?></td>
                                    <td class="text-nowrap"><?php echo e($kec); ?></td>
                                    <td class="fw-semibold text-nowrap"><?php echo e($pus); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v4)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v5)); ?></td>
                                    <td class="num-cell"><?php echo e($pct($v5, $v4)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v7)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v8)); ?></td>
                                    <td class="num-cell"><?php echo e($pct($v8, $v7)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v10)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v11)); ?></td>
                                    <td class="num-cell"><?php echo e($pct($v11, $v10)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v13)); ?></td>
                                    <td class="num-cell"><?php echo e($pct($v13, $v10)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v15)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v16)); ?></td>
                                    <td class="num-cell"><?php echo e($pct($v16, $v15)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v18)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v19)); ?></td>
                                    <td class="num-cell"><?php echo e($pct($v19, $v18)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="20" class="text-center text-muted py-4">
                                        Belum ada data Status Gizi Balita untuk periode <?php echo e($daftarBulan[$bulanAktif] ?? $bulanAktif); ?> <?php echo e($tahunAktif); ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">TOTAL</td>
                                <td class="num-cell"><?php echo e($fmtInt($t4)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t5)); ?></td>
                                <td class="num-cell"><?php echo e($pct($t5, $t4)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t7)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t8)); ?></td>
                                <td class="num-cell"><?php echo e($pct($t8, $t7)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t10)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t11)); ?></td>
                                <td class="num-cell"><?php echo e($pct($t11, $t10)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t13)); ?></td>
                                <td class="num-cell"><?php echo e($pct($t13, $t10)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t15)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t16)); ?></td>
                                <td class="num-cell"><?php echo e($pct($t16, $t15)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t18)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($t19)); ?></td>
                                <td class="num-cell"><?php echo e($pct($t19, $t18)); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else: ?>
                <?php
                    $s4 = $s5 = $s6 = $s9 = 0;
                ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover gizi-data-table mb-0">
                        <thead>
                            <tr>
                                <th rowspan="3">NO</th>
                                <th rowspan="3">KECAMATAN</th>
                                <th rowspan="3">PUSKESMAS</th>
                                <th colspan="9">BALITA</th>
                            </tr>
                            <tr>
                                <th colspan="3">JUMLAH SASARAN BALITA (S)</th>
                                <th colspan="6">DITIMBANG</th>
                            </tr>
                            <tr>
                                <th>L</th>
                                <th>P</th>
                                <th>L+P</th>
                                <th>L<br><small class="fw-normal">(JUMLAH)</small></th>
                                <th>P<br><small class="fw-normal">(JUMLAH)</small></th>
                                <th>L+P<br><small class="fw-normal">(JUMLAH)</small></th>
                                <th>L<br><small class="fw-normal">(% D/S)</small></th>
                                <th>P<br><small class="fw-normal">(% D/S)</small></th>
                                <th>L+P<br><small class="fw-normal">(% D/S)</small></th>
                            </tr>
                            <tr>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>5</th>
                                <th>6</th>
                                <th>7</th>
                                <th>8</th>
                                <th>9</th>
                                <th>10</th>
                                <th>11</th>
                                <th>12</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $rawRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $getVal = fn ($keys) => (int) (collect($keys)->map(fn ($k) => is_array($item) ? ($item[$k] ?? null) : ($item->{$k} ?? null))->first(fn ($v) => $v !== null && $v !== '') ?? 0);
                                    $kec = is_array($item) ? ($item['kecamatan'] ?? '') : ($item->kecamatan ?? '');
                                    $pus = is_array($item) ? ($item['puskesmas'] ?? $item['nama_puskesmas'] ?? '-') : ($item->puskesmas ?? $item->nama_puskesmas ?? '-');

                                    $v4 = $getVal(['sasaran_l', 's_l', 'k4_sasaran_l']);
                                    $v5 = $getVal(['sasaran_p', 's_p', 'k5_sasaran_p']);
                                    $v6 = $v4 + $v5;
                                    $v9 = $getVal(['ditimbang_lp', 'ditimbang_total', 'd_lp', 'k9_ditimbang_lp']);

                                    $s4 += $v4;
                                    $s5 += $v5;
                                    $s6 += $v6;
                                    $s9 += $v9;
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo e($idx + 1); ?></td>
                                    <td class="text-nowrap"><?php echo e($kec); ?></td>
                                    <td class="fw-semibold text-nowrap"><?php echo e($pus); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v4)); ?></td>
                                    <td class="num-cell"><?php echo e($fmtInt($v5)); ?></td>
                                    <td class="num-cell fw-semibold"><?php echo e($fmtInt($v6)); ?></td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="num-cell fw-semibold"><?php echo e($fmtInt($v9)); ?></td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    <td class="num-cell fw-bold"><?php echo e($pct($v9, $v6)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-4">
                                        Belum ada data Jumlah Balita Ditimbang untuk periode <?php echo e($daftarBulan[$bulanAktif] ?? $bulanAktif); ?> <?php echo e($tahunAktif); ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">TOTAL</td>
                                <td class="num-cell"><?php echo e($fmtInt($s4)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($s5)); ?></td>
                                <td class="num-cell"><?php echo e($fmtInt($s6)); ?></td>
                                <td class="text-center text-muted">-</td>
                                <td class="text-center text-muted">-</td>
                                <td class="num-cell"><?php echo e($fmtInt($s9)); ?></td>
                                <td class="text-center text-muted">-</td>
                                <td class="text-center text-muted">-</td>
                                <td class="num-cell"><?php echo e($pct($s9, $s6)); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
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
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/binkesmas/gizi-data.blade.php ENDPATH**/ ?>