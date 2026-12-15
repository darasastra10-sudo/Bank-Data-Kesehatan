<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data <?php echo e(strtoupper($jenisAktif ?? ($jenis ?? 'tbc'))); ?> - Bidang P3PL</title>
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

        /* Tabel Profil Kesehatan & Input Indikator */
        .pm-panel {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.03);
        }

        .pm-table th {
            font-size: 0.74rem;
            font-weight: 800;
            color: #0b2454;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            vertical-align: middle;
            background: #eef3fb;
            border-color: #cbd5e1;
        }

        .pm-table td {
            font-size: 0.84rem;
            vertical-align: middle;
            border-color: #dbe3ef;
        }

        .num-input {
            width: 78px;
            min-width: 72px;
            text-align: right;
            font-variant-numeric: tabular-nums;
            padding: 4px 7px;
            font-size: 0.84rem;
        }

        .total-row td {
            background: #f1f5f9 !important;
            font-weight: 800;
            color: #0b2454;
        }

        .summary-sub-row td {
            background: #f8fafc !important;
            font-size: 0.78rem;
            font-weight: 700;
            color: #0b2454;
        }

        .summary-muted-cell {
            background: #94a3b8 !important;
        }

        .summary-num-input {
            width: 96px;
            min-width: 86px;
            text-align: right;
            font-variant-numeric: tabular-nums;
            padding: 3px 6px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .summary-calc-cell {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-weight: 800;
            color: #0b2454;
        }

        .btn-accent-tbc {
            background: #1d6fe8;
            border-color: #1d6fe8;
            color: #ffffff;
            font-weight: 600;
        }

        .btn-accent-tbc:hover {
            background: #1558bd;
            border-color: #1558bd;
            color: #ffffff;
        }

        .btn-accent-dbd {
            background: #f97316;
            border-color: #f97316;
            color: #ffffff;
            font-weight: 600;
        }

        .btn-accent-dbd:hover {
            background: #ea580c;
            border-color: #ea580c;
            color: #ffffff;
        }
    </style>
</head>
<body>
<?php
    $user = auth()->user();
    $rawName = $namaTampil ?? ($user->name ?? 'Operator Penyakit Menular');
    $displayName = str_contains(strtolower((string) $rawName), 'binkesmas')
        ? 'Rekan P3PL'
        : $rawName;

    $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
    $activeTab = $activeTab ?? 'penyakit-menular';
    $jenisAktif = strtolower((string) ($jenis ?? request('jenis', 'tbc')));
    if (!in_array($jenisAktif, ['tbc', 'dbd'], true)) {
        $jenisAktif = 'tbc';
    }

    $dashP3plUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.dashboard')
        ? route('operator.p3pl.dashboard', ['tahun' => $tahunAktif])
        : (\Illuminate\Support\Facades\Route::has('operator.dashboard')
            ? route('operator.dashboard', ['bidang' => 'p3pl', 'tahun' => $tahunAktif])
            : url('/operator/dashboard?bidang=p3pl&tahun=' . $tahunAktif));

    $pmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular')
        ? route('operator.p3pl.penyakit-menular', ['tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular?tahun=' . $tahunAktif);

    $dataPmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.data')
        ? route('operator.p3pl.penyakit-menular.data', ['tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/data?tahun=' . $tahunAktif);

    $grafikPmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.grafik')
        ? route('operator.p3pl.penyakit-menular.grafik', ['tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/grafik?tahun=' . $tahunAktif);

    $simpanUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.input.simpan')
        ? route('operator.p3pl.penyakit-menular.input.simpan', ['jenis' => $jenisAktif, 'tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/input/' . $jenisAktif . '/simpan?tahun=' . $tahunAktif);

    $kecamatanList = $kecamatanList ?? [
        'Pontianak Kota',
        'Pontianak Selatan',
        'Pontianak Tenggara',
        'Pontianak Barat',
        'Pontianak Utara',
        'Pontianak Timur',
    ];

    $isTbc = $jenisAktif === 'tbc';

    $config = $isTbc
        ? [
            'kode' => 'TBC',
            'judul' => 'Tuberkulosis (TBC)',
            'subjudul' => 'Input data indikator TBC menurut Kecamatan, Puskesmas, dan Fasyankes Lainnya',
            'btn_class' => 'btn-accent-tbc',
            'img' => asset('images/tbc.png'),
            'ind_1' => 'Jumlah Terduga Tuberkulosis yang Mendapatkan Pelayanan Sesuai Standar',
            'ind_2_group' => 'Jumlah Semua Kasus Tuberkulosis',
            'ind_3' => 'Jumlah Kasus TB Sensitif Obat (SO) yang Memulai Pengobatan',
            'ind_4' => 'Jumlah Kontak Serumah yang Mendapatkan Terapi Pencegahan Tuberkulosis (TPT)',
            'items' => $items ?? [],
        ]
        : [
            'kode' => 'DBD',
            'judul' => 'Demam Berdarah (DBD)',
            'subjudul' => 'Input data indikator DBD menurut Kecamatan, Puskesmas, dan Fasyankes Lainnya',
            'btn_class' => 'btn-accent-dbd',
            'img' => asset('images/dbd.png'),
            'ind_1' => 'Jumlah Suspek / Terduga Demam Berdarah Dengue',
            'ind_2_group' => 'Jumlah Kasus DBD Konfirmasi',
            'ind_3' => 'Jumlah Kasus DBD yang Dilakukan Penyelidikan Epidemiologi (PE)',
            'ind_4' => 'Jumlah Kasus Meninggal Akibat DBD',
            'items' => $items ?? [],
        ];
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
            <span>Input Data</span>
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

<div class="yankes-main-wrapper">
    <header class="yankes-topbar">
        <div class="topbar-left">
            <button type="button" class="btn-toggle-sidebar" id="btnSidebarToggle" aria-label="Buka atau tutup sidebar">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
                </svg>
            </button>
            <div>
                <h1 class="topbar-page-title">Penyakit Menular &bull; <?php echo e($config['kode']); ?></h1>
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
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div id="notifLokal" class="alert alert-success py-2 px-3 small mb-3 d-none" role="alert"></div>

        
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-3">
                <img src="<?php echo e($config['img']); ?>"
                     alt="<?php echo e($config['judul']); ?>"
                     width="50"
                     height="50"
                     style="object-fit: contain; border-radius: 12px; background: #fff; padding: 5px; border: 1px solid var(--border-soft);"
                     onerror="this.style.display='none'">
                <div>
                    <h2 class="h5 fw-bold mb-0" style="color: #0b2454;"><?php echo e($config['judul']); ?> &mdash; Tahun <?php echo e($tahunAktif); ?></h2>
                    <p class="small text-muted mb-0"><?php echo e($config['subjudul']); ?></p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?php
                    $daftarBulan = [
                        '01' => 'Januari',
                        '02' => 'Februari',
                        '03' => 'Maret',
                        '04' => 'April',
                        '05' => 'Mei',
                        '06' => 'Juni',
                        '07' => 'Juli',
                        '08' => 'Agustus',
                        '09' => 'September',
                        '10' => 'Oktober',
                        '11' => 'November',
                        '12' => 'Desember',
                    ];
                    $bulanAktif = request('bulan', now()->format('m'));
                    $tahunAktif = (int) request('tahun', $tahunAktif ?? now()->year);
                ?>

                <select id="inputBulan" name="bulan" class="form-select form-select-sm fw-semibold" style="width: auto;" aria-label="Pilih Bulan">
                    <?php $__currentLoopData = $daftarBulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kode => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kode); ?>" <?php echo e((string) $bulanAktif === (string) $kode ? 'selected' : ''); ?>>
                            <?php echo e($nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-light text-muted">Tahun</span>
                    <input
                        type="number"
                        id="inputTahun"
                        name="tahun"
                        class="form-control fw-semibold"
                        style="width: 82px;"
                        min="2020"
                        max="2099"
                        value="<?php echo e($tahunAktif); ?>"
                        aria-label="Tahun"
                    >
                </div>
            </div>
        </div>

        
        <div class="pm-panel p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="filterKecamatan" class="form-select form-select-sm" style="width: 210px;">
                        <option value="ALL">Semua Kecamatan</option>
                        <?php $__currentLoopData = $kecamatanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($kec); ?>"><?php echo e($kec); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <input type="search"
                           id="cariFasyankes"
                           class="form-control form-control-sm"
                           style="width: 230px;"
                           placeholder="Cari puskesmas / klinik...">
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button"
                            class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahFasyankes">
                        + Tambah Puskesmas / Klinik
                    </button>
                    <button type="button" id="btnSimpanData" class="btn <?php echo e($config['btn_class']); ?> btn-sm px-4 py-2 rounded-pill">
                        Simpan Data 
                    </button>
                </div>
            
            </div>

            <form id="formIndikatorTabel" method="POST" action="<?php echo e($simpanUrl); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="jenis" value="<?php echo e($jenisAktif); ?>">
                <input type="hidden" name="tahun" value="<?php echo e($tahunAktif); ?>">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover pm-table mb-0" id="tabelIndikator">
                        <thead>
                            <tr>
                                <th rowspan="2" class="text-center" style="width: 48px;">No</th>
                                <th rowspan="2" style="min-width: 150px;">Kecamatan</th>
                                <th rowspan="2" style="min-width: 190px;">Puskesmas dan Fasyankes Lainnya</th>
                                <th rowspan="2" class="text-center" style="min-width: 165px;">
                                    <strong><?php echo e($config['ind_1']); ?></strong>
                                </th>
                                <th colspan="3" class="text-center">
                                    <strong><?php echo e($config['ind_2_group']); ?></strong>
                                </th>
                                <th rowspan="2" class="text-center" style="min-width: 160px;">
                                    <strong><?php echo e($config['ind_3']); ?></strong>
                                </th>
                                <th rowspan="2" class="text-center" style="min-width: 165px;">
                                    <strong><?php echo e($config['ind_4']); ?></strong>
                                </th>
                            </tr>
                            <tr>
                                <th class="text-center" style="min-width: 95px;"><strong>Laki-laki</strong></th>
                                <th class="text-center" style="min-width: 95px;"><strong>Perempuan</strong></th>
                                <th class="text-center" style="min-width: 110px;"><strong>Laki-laki + Perempuan</strong></th>
                            </tr>
                        </thead>
                        <tbody id="tbodyIndikator">
                            <?php $__currentLoopData = $config['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $lp = (int) ($item['k2_l'] ?? 0) + (int) ($item['k2_p'] ?? 0); ?>
                                <tr data-kecamatan="<?php echo e($item['kecamatan']); ?>">
                                    <td class="text-center text-muted fw-semibold row-no"><?php echo e($idx + 1); ?></td>
                                    <td class="fw-semibold"><?php echo e($item['kecamatan']); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="text"
                                                   name="rows[<?php echo e($idx); ?>][fasyankes]"
                                                   class="form-control form-control-sm fw-semibold col-faskes"
                                                   value="<?php echo e($item['fasyankes']); ?>"
                                                   placeholder="Nama puskesmas / klinik..."
                                                   required>
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm px-2 btn-hapus-baris"
                                                    title="Hapus baris">
                                                &times;
                                            </button>
                                        </div>
                                        <input type="hidden" name="rows[<?php echo e($idx); ?>][kecamatan]" value="<?php echo e($item['kecamatan']); ?>">
                                    </td>
                                    <td>
                                        <input type="number"
                                               min="0"
                                               name="rows[<?php echo e($idx); ?>][k1]"
                                               class="form-control form-control-sm num-input col-k1"
                                               value="<?php echo e((int) ($item['k1'] ?? 0)); ?>">
                                    </td>
                                    <td>
                                        <input type="number"
                                               min="0"
                                               name="rows[<?php echo e($idx); ?>][k2_l]"
                                               class="form-control form-control-sm num-input col-k2-l"
                                               value="<?php echo e((int) ($item['k2_l'] ?? 0)); ?>">
                                    </td>
                                    <td>
                                        <input type="number"
                                               min="0"
                                               name="rows[<?php echo e($idx); ?>][k2_p]"
                                               class="form-control form-control-sm num-input col-k2-p"
                                               value="<?php echo e((int) ($item['k2_p'] ?? 0)); ?>">
                                    </td>
                                    <td class="text-end fw-bold col-k2-lp"><?php echo e($lp); ?></td>
                                    <td>
                                        <input type="number"
                                               min="0"
                                               name="rows[<?php echo e($idx); ?>][k3]"
                                               class="form-control form-control-sm num-input col-k3"
                                               value="<?php echo e((int) ($item['k3'] ?? 0)); ?>">
                                    </td>
                                    <td>
                                        <input type="number"
                                               min="0"
                                               name="rows[<?php echo e($idx); ?>][k4]"
                                               class="form-control form-control-sm num-input col-k4"
                                               value="<?php echo e((int) ($item['k4'] ?? 0)); ?>">
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="3">TOTAL</td>
                                <td class="text-end" id="sumK1">0</td>
                                <td class="text-end" id="sumK2L">0</td>
                                <td class="text-end" id="sumK2P">0</td>
                                <td class="text-end" id="sumK2LP">0</td>
                                <td class="text-end" id="sumK3">0</td>
                                <td class="text-end" id="sumK4">0</td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="3">
                                    <?php echo e($isTbc ? 'JUMLAH TERDUGA TUBERKULOSIS' : 'JUMLAH SUSPEK / TERDUGA DBD'); ?>

                                </td>
                                <td class="summary-calc-cell" id="valJumlahTerduga">0</td>
                                <td class="summary-muted-cell" colspan="5"></td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="4">
                                    <?php echo e($isTbc ? '% ORANG TERDUGA TUBERKULOSIS MENDAPATKAN PELAYANAN TUBERKULOSIS SESUAI STANDAR' : '% SUSPEK / TERDUGA DBD MENDAPATKAN PELAYANAN SESUAI STANDAR'); ?>

                                </td>
                                <td class="summary-muted-cell"></td>
                                <td class="summary-calc-cell" id="pctPelayananStandar">0,0%</td>
                                <td class="summary-muted-cell" colspan="3"></td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="3">
                                    <?php echo e($isTbc ? 'PERKIRAAN INSIDEN TUBERKULOSIS (DALAM ABSOLUT)' : 'PERKIRAAN KASUS DBD (DALAM ABSOLUT)'); ?>

                                </td>
                                <td class="summary-muted-cell" colspan="3"></td>
                                <td class="text-end">
                                    <input type="number" min="0" id="refInsiden" name="summary[insiden]" class="form-control form-control-sm summary-num-input ms-auto" value="0">
                                </td>
                                <td class="summary-muted-cell" colspan="2"></td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="3">
                                    <?php echo e($isTbc ? 'CAKUPAN PENEMUAN KASUS TUBERKULOSIS (%)' : 'CAKUPAN PENEMUAN KASUS DBD (%)'); ?>

                                </td>
                                <td class="summary-muted-cell" colspan="3"></td>
                                <td class="summary-calc-cell" id="pctPenemuanKasus">0,0%</td>
                                <td class="summary-muted-cell" colspan="2"></td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="3">
                                    <?php echo e($isTbc ? 'KASUS TUBERKULOSIS SENSITIF OBAT (SO)' : 'KASUS DBD KONFIRMASI'); ?>

                                </td>
                                <td class="summary-muted-cell" colspan="4"></td>
                                <td class="text-end">
                                    <input type="number" min="0" id="refKasusSo" name="summary[kasus_so]" class="form-control form-control-sm summary-num-input ms-auto" value="0">
                                </td>
                                <td class="summary-muted-cell"></td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="3">
                                    <?php echo e($isTbc ? 'PERSENTASE PASIEN TB SO YANG MEMULAI PENGOBATAN (%)' : 'PERSENTASE KASUS DBD DILAKUKAN PE (%)'); ?>

                                </td>
                                <td class="summary-muted-cell" colspan="4"></td>
                                <td class="summary-calc-cell" id="pctPengobatan">0,0%</td>
                                <td class="summary-muted-cell"></td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="3">
                                    <?php echo e($isTbc ? 'PERKIRAAN JUMLAH KONTAK SERUMAH YANG DIBERIKAN TERAPI PENCEGAHAN TUBERKULOSIS (TPT)' : 'PERKIRAAN JUMLAH SASARAN PENGENDALIAN VEKTOR / LARVASIDASI'); ?>

                                </td>
                                <td class="summary-muted-cell" colspan="5"></td>
                                <td class="text-end">
                                    <input type="number" min="0" id="refKontakTpt" name="summary[kontak_tpt]" class="form-control form-control-sm summary-num-input ms-auto" value="0">
                                </td>
                            </tr>
                            <tr class="summary-sub-row">
                                <td colspan="3">
                                    <?php echo e($isTbc ? 'CAKUPAN PEMBERIAN TERAPI PENCEGAHAN TB PADA KONTAK SERUMAH' : 'CAKUPAN INTERVENSI / PENGENDALIAN DBD'); ?>

                                </td>
                                <td class="summary-muted-cell" colspan="5"></td>
                                <td class="summary-calc-cell" id="pctCakupanTpt">0,0%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </form>
        </div>
    </main>
</div>


<div class="modal fade" id="modalTambahFasyankes" tabindex="-1" aria-labelledby="modalTambahFasyankesLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahFasyankesLabel" style="color: #0b2454;">
                    Tambah Puskesmas / Fasyankes / Klinik Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formTambahFasyankes">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="inputKecamatanBaru" class="form-label small fw-semibold">Kecamatan</label>
                        <select id="inputKecamatanBaru" class="form-select form-select-sm" required>
                            <?php $__currentLoopData = $kecamatanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($kec); ?>"><?php echo e($kec); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="inputNamaFasyankesBaru" class="form-label small fw-semibold">
                            Nama Puskesmas / Rumah Sakit / Klinik Baru
                        </label>
                        <input type="text"
                               id="inputNamaFasyankesBaru"
                               class="form-control form-control-sm"
                               placeholder="Contoh: Klinik Pratama Sehat Sentosa"
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn <?php echo e($config['btn_class']); ?> btn-sm px-3">
                        + Tambahkan ke Tabel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-open');
        }

        document.getElementById('btnSidebarToggle')?.addEventListener('click', toggleSidebar);

        document.addEventListener('click', function (event) {
            if (!document.body.classList.contains('sidebar-open')) return;
            if (window.innerWidth >= 992) return;

            const clickedSidebar = event.target.closest('#yankesSidebar');
            const clickedToggle = event.target.closest('#btnSidebarToggle');
            if (!clickedSidebar && !clickedToggle) {
                document.body.classList.remove('sidebar-open');
            }
        });

        const tbody = document.getElementById('tbodyIndikator');
        const filterKec = document.getElementById('filterKecamatan');
        const cariFaskes = document.getElementById('cariFasyankes');
        const formTabel = document.getElementById('formIndikatorTabel');
        const btnSimpan = document.getElementById('btnSimpanData');
        const notifLokal = document.getElementById('notifLokal');

        const refSasaranTerduga = document.getElementById('refSasaranTerduga');
        const refInsiden = document.getElementById('refInsiden');
        const refKasusSo = document.getElementById('refKasusSo');
        const refKontakTpt = document.getElementById('refKontakTpt');

        const jenis = <?php echo json_encode($jenisAktif ?? ($jenis ?? 'tbc'), 15, 512) ?>;
        const tahunDefault = <?php echo e((int) ($tahunAktif ?? now()->year)); ?>;

        const elBulan = document.getElementById('inputBulan');
        const elTahun = document.getElementById('inputTahun');

        function getPeriodeInput() {
            const bulan = elBulan?.value || '01';
            const rawTahun = parseInt(elTahun?.value || tahunDefault, 10);
            const tahun = Number.isNaN(rawTahun) ? tahunDefault : rawTahun;
            return { bulan, tahun };
        }

        function getStorageKeysInput() {
            const { bulan, tahun } = getPeriodeInput();
            return {
                bulan,
                tahun,
                keyInput: `p3pl_pm_input_${jenis}_${tahun}_${bulan}`,
                keyRekap: `p3pl_pm_rekap_${jenis}_${tahun}_${bulan}`,
                keySummary: `p3pl_pm_summary_${jenis}_${tahun}_${bulan}`,
            };
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function toInt(val) {
            const n = parseInt(val, 10);
            return Number.isNaN(n) || n < 0 ? 0 : n;
        }

        function formatPersen(pembilang, penyebut) {
            if (!penyebut || penyebut <= 0) return '0,0%';
            const pct = (pembilang / penyebut) * 100;
            return pct.toFixed(1).replace('.', ',') + '%';
        }

        function formatRasio(pembilang, penyebut, desimal = 2) {
            if (!penyebut || penyebut <= 0) return (0).toFixed(desimal).replace('.', ',');
            return (pembilang / penyebut).toFixed(desimal).replace('.', ',');
        }

        function buatBarisHtml(idx, kec, faskes, k1 = 0, k2l = 0, k2p = 0, k3 = 0, k4 = 0) {
            const safeKec = escapeHtml(kec);
            const safeFaskes = escapeHtml(faskes);
            const lp = toInt(k2l) + toInt(k2p);

            return `
                <td class="text-center text-muted fw-semibold row-no">${idx + 1}</td>
                <td class="fw-semibold">${safeKec}</td>
                <td>
                    <div class="d-flex align-items-center gap-1">
                        <input type="text"
                               name="rows[${idx}][fasyankes]"
                               class="form-control form-control-sm fw-semibold col-faskes"
                               value="${safeFaskes}"
                               placeholder="Nama puskesmas / klinik..."
                               required>
                        <button type="button"
                                class="btn btn-outline-danger btn-sm px-2 btn-hapus-baris"
                                title="Hapus baris">
                            &times;
                        </button>
                    </div>
                    <input type="hidden" name="rows[${idx}][kecamatan]" value="${safeKec}">
                </td>
                <td><input type="number" min="0" name="rows[${idx}][k1]" class="form-control form-control-sm num-input col-k1" value="${toInt(k1)}"></td>
                <td><input type="number" min="0" name="rows[${idx}][k2_l]" class="form-control form-control-sm num-input col-k2-l" value="${toInt(k2l)}"></td>
                <td><input type="number" min="0" name="rows[${idx}][k2_p]" class="form-control form-control-sm num-input col-k2-p" value="${toInt(k2p)}"></td>
                <td class="text-end fw-bold col-k2-lp">${lp}</td>
                <td><input type="number" min="0" name="rows[${idx}][k3]" class="form-control form-control-sm num-input col-k3" value="${toInt(k3)}"></td>
                <td><input type="number" min="0" name="rows[${idx}][k4]" class="form-control form-control-sm num-input col-k4" value="${toInt(k4)}"></td>
            `;
        }

        function tambahBarisKeTabel(kec, faskes, k1 = 0, k2l = 0, k2p = 0, k3 = 0, k4 = 0) {
            if (!tbody) return;
            const idx = tbody.querySelectorAll('tr').length;
            const tr = document.createElement('tr');
            tr.setAttribute('data-kecamatan', kec);
            tr.innerHTML = buatBarisHtml(idx, kec, faskes, k1, k2l, k2p, k3, k4);
            tbody.appendChild(tr);
        }

        function simpanKeStorage() {
            if (!tbody) return;
            const { keyInput } = getStorageKeysInput();
            const dataRows = [];
            tbody.querySelectorAll('tr').forEach((tr) => {
                dataRows.push({
                    kecamatan: tr.getAttribute('data-kecamatan') || tr.querySelector('input[name$="[kecamatan]"]')?.value || '',
                    fasyankes: tr.querySelector('.col-faskes')?.value || '',
                    k1: toInt(tr.querySelector('.col-k1')?.value),
                    k2_l: toInt(tr.querySelector('.col-k2-l')?.value),
                    k2_p: toInt(tr.querySelector('.col-k2-p')?.value),
                    k3: toInt(tr.querySelector('.col-k3')?.value),
                    k4: toInt(tr.querySelector('.col-k4')?.value),
                });
            });

            try {
                localStorage.setItem(keyInput, JSON.stringify(dataRows));
            } catch (err) {
                // Abaikan jika penyimpanan browser penuh atau diblokir
            }
        }

        function simpanSummaryKeStorage() {
            const { keySummary } = getStorageKeysInput();
            try {
                localStorage.setItem(keySummary, JSON.stringify({
                    sasaran_terduga: toInt(refSasaranTerduga?.value),
                    insiden: toInt(refInsiden?.value),
                    kasus_so: toInt(refKasusSo?.value),
                    kontak_tpt: toInt(refKontakTpt?.value),
                }));
            } catch (err) {
                // Abaikan jika penyimpanan browser penuh atau diblokir
            }
        }

        function simpanRekapLengkap(totals, summaries) {
            if (!tbody) return;
            const { bulan, tahun, keyRekap } = getStorageKeysInput();
            const rows = [];
            tbody.querySelectorAll('tr').forEach((tr) => {
                const k1 = toInt(tr.querySelector('.col-k1')?.value);
                const k2_l = toInt(tr.querySelector('.col-k2-l')?.value);
                const k2_p = toInt(tr.querySelector('.col-k2-p')?.value);
                const k2_lp = k2_l + k2_p;
                const k3 = toInt(tr.querySelector('.col-k3')?.value);
                const k4 = toInt(tr.querySelector('.col-k4')?.value);

                rows.push({
                    kecamatan: tr.getAttribute('data-kecamatan') || tr.querySelector('input[name$="[kecamatan]"]')?.value || '',
                    fasyankes: tr.querySelector('.col-faskes')?.value || '',
                    k1,
                    k2_l,
                    k2_p,
                    k2_lp,
                    k3,
                    k4,
                });
            });

            try {
                localStorage.setItem(keyRekap, JSON.stringify({
                    jenis,
                    tahun,
                    bulan,
                    rows,
                    totals,
                    summaries,
                    updated_at: new Date().toLocaleString('id-ID'),
                }));
            } catch (err) {
                // Abaikan jika localStorage tidak tersedia
            }
        }

        function muatDariStorage() {
            const { keyInput } = getStorageKeysInput();
            try {
                const raw = localStorage.getItem(keyInput);
                if (!raw) return;
                const parsed = JSON.parse(raw);
                if (!Array.isArray(parsed) || parsed.length === 0) return;

                tbody.innerHTML = '';
                parsed.forEach((item) => {
                    tambahBarisKeTabel(
                        item.kecamatan || '',
                        item.fasyankes || '',
                        item.k1,
                        item.k2_l,
                        item.k2_p,
                        item.k3,
                        item.k4
                    );
                });
            } catch (err) {
                // Abaikan jika data rusak
            }
        }

        function muatSummaryDariStorage() {
            const { keySummary } = getStorageKeysInput();
            try {
                const raw = localStorage.getItem(keySummary);
                if (!raw) return;
                const data = JSON.parse(raw);
                if (refSasaranTerduga && data.sasaran_terduga !== undefined) refSasaranTerduga.value = toInt(data.sasaran_terduga);
                if (refInsiden && data.insiden !== undefined) refInsiden.value = toInt(data.insiden);
                if (refKasusSo && data.kasus_so !== undefined) refKasusSo.value = toInt(data.kasus_so);
                if (refKontakTpt && data.kontak_tpt !== undefined) refKontakTpt.value = toInt(data.kontak_tpt);
            } catch (err) {
                // Abaikan jika data rusak
            }
        }

        function hitungSemua(simpanKeRekap = false) {
            if (!tbody) return;

            let sumK1 = 0, sumK2L = 0, sumK2P = 0, sumK2LP = 0, sumK3 = 0, sumK4 = 0;
            let visibleNo = 0;

            const rows = tbody.querySelectorAll('tr');
            rows.forEach((tr, idx) => {
                const k1Input = tr.querySelector('.col-k1');
                const k2lInput = tr.querySelector('.col-k2-l');
                const k2pInput = tr.querySelector('.col-k2-p');
                const k3Input = tr.querySelector('.col-k3');
                const k4Input = tr.querySelector('.col-k4');
                const lpCell = tr.querySelector('.col-k2-lp');

                const v1 = toInt(k1Input?.value);
                const v2l = toInt(k2lInput?.value);
                const v2p = toInt(k2pInput?.value);
                const v2lp = v2l + v2p;
                const v3 = toInt(k3Input?.value);
                const v4 = toInt(k4Input?.value);

                if (lpCell) lpCell.textContent = v2lp;

                tr.querySelectorAll('input[name^="rows["]').forEach((inp) => {
                    inp.name = inp.name.replace(/^rows\[\d+\]/, `rows[${idx}]`);
                });

                const isHidden = tr.style.display === 'none';
                if (!isHidden) {
                    visibleNo += 1;
                    const noCell = tr.querySelector('.row-no');
                    if (noCell) noCell.textContent = visibleNo;

                    sumK1 += v1;
                    sumK2L += v2l;
                    sumK2P += v2p;
                    sumK2LP += v2lp;
                    sumK3 += v3;
                    sumK4 += v4;
                }
            });

            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };

            setText('sumK1', sumK1);
            setText('sumK2L', sumK2L);
            setText('sumK2P', sumK2P);
            setText('sumK2LP', sumK2LP);
            setText('sumK3', sumK3);
            setText('sumK4', sumK4);
            setText('valJumlahTerduga', sumK1);

            const vSasaranTerduga = toInt(refSasaranTerduga?.value);
            const vInsiden = toInt(refInsiden?.value);
            const vKasusSo = toInt(refKasusSo?.value);
            const vKontakTpt = toInt(refKontakTpt?.value);

            const pembagiPelayananStandar = vSasaranTerduga > 0 ? vSasaranTerduga : sumK1;

            setText('pctPelayananStandar', formatPersen(sumK1, pembagiPelayananStandar));
            setText('pctPenemuanKasus', formatPersen(sumK2LP, vInsiden));
            setText('pctPengobatan', formatRasio(sumK3, vKasusSo));
            setText('pctCakupanTpt', formatRasio(sumK4, vKontakTpt));

            simpanKeStorage();
            simpanSummaryKeStorage();

            if (simpanKeRekap) {
                simpanRekapLengkap(
                    {
                        k1: sumK1,
                        k2_l: sumK2L,
                        k2_p: sumK2P,
                        k2_lp: sumK2LP,
                        k3: sumK3,
                        k4: sumK4,
                    },
                    {
                        sasaran_terduga: vSasaranTerduga,
                        insiden: vInsiden,
                        kasus_so: vKasusSo,
                        kontak_tpt: vKontakTpt,
                    }
                );
            }
        }

        function saringBaris() {
            if (!tbody) return;
            const kecVal = filterKec?.value || 'ALL';
            const q = (cariFaskes?.value || '').trim().toLowerCase();

            tbody.querySelectorAll('tr').forEach((tr) => {
                const rowKec = tr.getAttribute('data-kecamatan') || '';
                const namaFaskes = (tr.querySelector('.col-faskes')?.value || '').toLowerCase();
                const text = (rowKec + ' ' + namaFaskes).toLowerCase();
                const cocokKec = (kecVal === 'ALL') || (rowKec === kecVal);
                const cocokCari = !q || text.includes(q);
                tr.style.display = (cocokKec && cocokCari) ? '' : 'none';
            });

            hitungSemua(false);
        }

        tbody?.addEventListener('input', function (e) {
            if (e.target.matches('.num-input, .col-faskes')) {
                hitungSemua(false);
            }
        });

        [refSasaranTerduga, refInsiden, refKasusSo, refKontakTpt].forEach((el) => {
            el?.addEventListener('input', function () {
                hitungSemua(false);
            });
        });

        filterKec?.addEventListener('change', saringBaris);
        cariFaskes?.addEventListener('input', saringBaris);

        const formTambahFaskes = document.getElementById('formTambahFasyankes');
        const modalTambahFaskes = document.getElementById('modalTambahFasyankes');

        formTambahFaskes?.addEventListener('submit', function (e) {
            e.preventDefault();

            const kec = (document.getElementById('inputKecamatanBaru')?.value || '').trim();
            const nama = (document.getElementById('inputNamaFasyankesBaru')?.value || '').trim();
            if (!tbody || !kec || !nama) return;

            tambahBarisKeTabel(kec, nama, 0, 0, 0, 0, 0);

            if (filterKec && filterKec.value !== 'ALL' && filterKec.value !== kec) {
                filterKec.value = 'ALL';
            }
            if (cariFaskes) {
                cariFaskes.value = '';
            }

            saringBaris();
            formTambahFaskes.reset();

            if (modalTambahFaskes && window.bootstrap?.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(modalTambahFaskes).hide();
            }
        });

        tbody?.addEventListener('click', async function (e) {
            const btnHapus = e.target.closest('.btn-hapus-baris');
            if (!btnHapus) return;

            const row = btnHapus.closest('tr');
            const namaFaskes = (row?.querySelector('.col-faskes')?.value || '').trim() || 'baris ini';
            const safeNama = escapeHtml(namaFaskes);

            const res = await Swal.fire({
                title: 'Hapus data fasyankes?',
                html: `Apakah Anda yakin ingin menghapus <strong>${safeNama}</strong> beserta isian indikatornya?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            });

            if (!res.isConfirmed) return;

            row?.remove();
            hitungSemua(false);
        });

        <?php
            $jenisFix = $jenisAktif ?? ($jenis ?? 'tbc');
            $tahunFix = $tahunAktif ?? now()->year;

            $urlDataFix = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.data')
                ? route('operator.p3pl.penyakit-menular.data', ['jenis' => $jenisFix, 'tahun' => $tahunFix])
                : url('/operator/p3pl/penyakit-menular/data') . '?jenis=' . $jenisFix . '&tahun=' . $tahunFix;

            $urlSimpanFix = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.input.simpan')
                ? route('operator.p3pl.penyakit-menular.input.simpan', ['jenis' => $jenisFix])
                : null;
        ?>

        const urlHalamanData = <?php echo json_encode($urlDataFix, 15, 512) ?>;
        const urlSimpanBackend = <?php echo json_encode($urlSimpanFix, 15, 512) ?>;

        function muatPeriodeAktif() {
            if (tbody && tbody.querySelectorAll('tr').length === 0) {
                const defaultKec = <?php echo json_encode($kecamatanList[0] ?? 'Pontianak Kota', 15, 512) ?>;
                tambahBarisKeTabel(defaultKec, 'Kampung Bali', 0, 0, 0, 0, 0);
            }
            muatDariStorage();
            muatSummaryDariStorage();
            saringBaris();
        }

        elBulan?.addEventListener('change', muatPeriodeAktif);
        elTahun?.addEventListener('change', muatPeriodeAktif);

        btnSimpan?.addEventListener('click', async function (e) {
            e.preventDefault();

            const { bulan, tahun } = getPeriodeInput();
            hitungSemua(true);

            if (notifLokal) {
                notifLokal.classList.add('d-none');
            }

            if (urlSimpanBackend && formTabel) {
                try {
                    const formData = new FormData(formTabel);
                    formData.set('bulan', bulan);
                    formData.set('tahun', tahun);
                    await fetch(urlSimpanBackend, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                } catch (err) {
                    // Tetap lanjut karena rekap lokal sudah tersimpan
                }
            }

            if (window.Swal) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Disimpan!',
                    text: `Data indikator (${bulan}/${tahun}) telah disimpan berhasil disimpan.`,
                    confirmButtonColor: '#1d6fe8',
                    confirmButtonText: 'Buka Halaman Data',
                    timer: 1500,
                    timerProgressBar: true,
                });
            }

            const tujuanData = new URL(urlHalamanData, window.location.origin);
            tujuanData.searchParams.set('jenis', jenis);
            tujuanData.searchParams.set('tahun', tahun);
            tujuanData.searchParams.set('bulan', bulan);

            window.location.href = tujuanData.toString();
        });

        // Inisialisasi awal
        muatPeriodeAktif();
    })();
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/p3pl/penyakit-menular-input.blade.php ENDPATH**/ ?>