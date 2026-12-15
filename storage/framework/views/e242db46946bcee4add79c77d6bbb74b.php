<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap &amp; Edit Data <?php echo e(strtoupper($jenisAktif ?? 'tbc')); ?> - Bidang P3PL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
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
            color: #fff;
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
            background: #fff;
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
            color: #fff;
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
            color: #fff;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #1b66db 0%, #2b7df5 100%);
            color: #fff;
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
            color: #fff;
        }

        /* Wrapper Kanan & Topbar */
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

        /* Tabel Profil Kesehatan & Rekap Data (dipertahankan) */
        .pm-panel {
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.03);
        }

        .pm-table th {
            font-size: 0.74rem;
            font-weight: 800;
            color: #0b2454;
            text-transform: uppercase;
            vertical-align: middle;
            background: #eef3fb;
            border-color: #cbd5e1;
        }

        .pm-table td {
            font-size: 0.84rem;
            vertical-align: middle;
            border-color: #dbe3ef;
        }

        .num-input, .summary-num-input {
            width: 86px;
            text-align: right;
            font-variant-numeric: tabular-nums;
            padding: 3px 6px;
            font-size: 0.82rem;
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

        .summary-calc-cell {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-weight: 800;
            color: #0b2454;
        }
</style>
</head>
<body>
<?php
    $user = auth()->user();
    $displayName = $user->name ?? 'Operator Penyakit Menular';
    $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
    $jenisAktif = strtolower($jenis ?? request('jenis', 'tbc'));
    if (!in_array($jenisAktif, ['tbc', 'dbd'], true)) {
        $jenisAktif = 'tbc';
    }
    $isTbc = $jenisAktif === 'tbc';

    $dashP3plUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.dashboard')
        ? route('operator.p3pl.dashboard')
        : url('/operator/dashboard?bidang=p3pl');

    $inputPmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.input')
        ? route('operator.p3pl.penyakit-menular.input', ['jenis' => $jenisAktif, 'tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/input/' . $jenisAktif . '?tahun=' . $tahunAktif);

    $dataPmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.data')
        ? route('operator.p3pl.penyakit-menular.data', ['jenis' => $jenisAktif, 'tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/data?jenis=' . $jenisAktif . '&tahun=' . $tahunAktif);

    $grafikPmUrl = \Illuminate\Support\Facades\Route::has('operator.p3pl.penyakit-menular.grafik')
        ? route('operator.p3pl.penyakit-menular.grafik', ['jenis' => $jenisAktif, 'tahun' => $tahunAktif])
        : url('/operator/p3pl/timker/penyakit-menular/grafik?jenis=' . $jenisAktif . '&tahun=' . $tahunAktif);

    $kecamatanList = $kecamatanList ?? [
        'Pontianak Kota',
        'Pontianak Selatan',
        'Pontianak Tenggara',
        'Pontianak Barat',
        'Pontianak Utara',
        'Pontianak Timur',
    ];
?>

<aside class="yankes-sidebar" id="yankesSidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">
            <img src="<?php echo e(asset('images/logo-dinkes.png')); ?>" alt="Logo Kota Pontianak" onerror="this.style.display='none'">
        </div>
        <div class="sidebar-brand-text">DINAS KESEHATAN<br>KOTA PONTIANAK</div>
    </div>

    <nav class="sidebar-nav">
        <a href="<?php echo e($dashP3plUrl); ?>" class="sidebar-link">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"/></svg>
            <span>Dashboard</span>
        </a>
        <a href="<?php echo e($inputPmUrl); ?>" class="sidebar-link">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 3.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zM7.5 1.5a.5.5 0 0 1 1 0v1.05a5.5 5.5 0 0 1 2.28.94l.74-.74a.5.5 0 1 1 .71.71l-.74.74c.42.66.72 1.4.88 2.2h1.05a.5.5 0 0 1 0 1h-1.05a5.5 5.5 0 0 1-.88 2.2l.74.74a.5.5 0 0 1-.71.71l-.74-.74a5.5 5.5 0 0 1-2.28.94v1.05a.5.5 0 0 1-1 0v-1.05a5.5 5.5 0 0 1-2.28-.94l-.74.74a.5.5 0 0 1-.71-.71l.74-.74a5.5 5.5 0 0 1-.88-2.2H1.5a.5.5 0 0 1 0-1h1.05c.16-.8.46-1.54.88-2.2l-.74-.74a.5.5 0 1 1 .71-.71l.74.74a5.5 5.5 0 0 1 2.28-.94V1.5z"/></svg>
            <span>Input Data</span>
        </a>
        <a href="<?php echo e($dataPmUrl); ?>" class="sidebar-link active">
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1c3.314 0 6 1.12 6 2.5S11.314 6 8 6 2 4.88 2 3.5 4.686 1 8 1zm0 6c3.04 0 5.54-.94 5.94-2.16V7c0 1.38-2.686 2.5-6 2.5S2 8.38 2 7V4.84C2.46 6.06 4.96 7 8 7zm0 3.5c3.04 0 5.54-.94 5.94-2.16V10.5c0 1.38-2.686 2.5-6 2.5S2 11.88 2 10.5V8.34c.46 1.22 2.96 2.16 5.94 2.16z"/></svg>
            <span>Data</span>
        </a>
        <a href="<?php echo e($grafikPmUrl); ?>" class="sidebar-link">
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
                <h1 class="topbar-page-title">Penyakit Menular &bull; <?php echo e(strtoupper($jenisAktif)); ?></h1>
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
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0" style="color:#0b2454;">
                    Data <?php echo e($isTbc ? 'Tuberkulosis (TBC)' : 'Demam Berdarah (DBD)'); ?> &mdash; Tahun <?php echo e($tahunAktif); ?>

                </h2>
                <p class="small text-muted mb-0" id="infoUpdate">Memuat data rekapitulasi...</p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <?php
                    $daftarBulanData = [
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
                    $bulanDataAktif = request('bulan', now()->format('m'));
                    $tahunDataDasar = now()->year;
                    $tahunDataAktif = (int) request('tahun', $tahunAktif ?? $tahunDataDasar);
                ?>

                <select id="dataBulan" name="bulan"
                        class="form-select form-select-sm fw-semibold rounded-pill pe-4 ps-3"
                        style="min-width: 126px;"
                        aria-label="Pilih Bulan">
                    <?php $__currentLoopData = $daftarBulanData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kodeBulan => $namaBulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kodeBulan); ?>" <?php echo e((string) $bulanDataAktif === (string) $kodeBulan ? 'selected' : ''); ?>>
                            <?php echo e($namaBulan); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-light text-muted rounded-start-pill">Tahun</span>
                    <input
                        type="number"
                        id="dataTahun"
                        name="tahun"
                        class="form-control fw-semibold rounded-end-pill"
                        style="width: 82px;"
                        min="2020"
                        max="2099"
                        value="<?php echo e($tahunDataAktif); ?>"
                        aria-label="Tahun"
                    >
                </div>

                <button type="button"
                        class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahFasyankes">
                    + Tambah Puskesmas / Klinik
                </button>

                <button type="button" id="btnToggleEdit" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                    Edit Data
                </button>

                <button type="button" id="btnSimpanPerubahan" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold d-none">
                    Simpan Perubahan
                </button>

                <a href="<?php echo e($grafikPmUrl); ?>" id="linkKeGrafik" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                    Lihat Grafik
                </a>
            </div>
        </div>

        <div class="pm-panel p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <select id="filterKecamatan" class="form-select form-select-sm" style="width: 210px;">
                    <option value="ALL">Semua Kecamatan</option>
                    <?php $__currentLoopData = $kecamatanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kec); ?>"><?php echo e($kec); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <input type="search" id="cariFasyankes" class="form-control form-control-sm" style="width: 230px;" placeholder="Cari puskesmas / klinik...">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover pm-table mb-0" id="tabelRekapData">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center" style="width:48px;">No</th>
                            <th rowspan="2">Kecamatan</th>
                            <th rowspan="2">Puskesmas dan Fasyankes Lainnya</th>
                            <th rowspan="2" class="text-center">
                                <?php echo e($isTbc ? 'Jumlah Terduga Tuberkulosis yang Mendapatkan Pelayanan Sesuai Standar' : 'Jumlah Suspek / Terduga DBD'); ?>

                            </th>
                            <th colspan="3" class="text-center">
                                <?php echo e($isTbc ? 'Jumlah Semua Kasus Tuberkulosis' : 'Jumlah Kasus DBD Konfirmasi'); ?>

                            </th>
                            <th rowspan="2" class="text-center">
                                <?php echo e($isTbc ? 'Jumlah Kasus TB Sensitif Obat (SO) yang Memulai Pengobatan' : 'Jumlah Kasus DBD Dilakukan PE'); ?>

                            </th>
                            <th rowspan="2" class="text-center">
                                <?php echo e($isTbc ? 'Jumlah Kontak Serumah yang Mendapatkan Terapi Pencegahan Tuberkulosis (TPT)' : 'Jumlah Kasus Meninggal DBD'); ?>

                            </th>
                        </tr>
                        <tr>
                            <th class="text-center">Laki-laki</th>
                            <th class="text-center">Perempuan</th>
                            <th class="text-center">Laki-laki + Perempuan</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyRekap"></tbody>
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
                            <td colspan="3"><?php echo e($isTbc ? 'JUMLAH TERDUGA TUBERKULOSIS' : 'JUMLAH SUSPEK / TERDUGA DBD'); ?></td>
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
                            <td colspan="3"><?php echo e($isTbc ? 'PERKIRAAN INSIDEN TUBERKULOSIS (DALAM ABSOLUT)' : 'PERKIRAAN KASUS DBD (DALAM ABSOLUT)'); ?></td>
                            <td class="summary-muted-cell" colspan="3"></td>
                            <td class="text-end">
                                <input type="number" min="0" id="refInsiden" class="form-control form-control-sm summary-num-input ms-auto" value="0" disabled>
                            </td>
                            <td class="summary-muted-cell" colspan="2"></td>
                        </tr>
                        <tr class="summary-sub-row">
                            <td colspan="3"><?php echo e($isTbc ? 'CAKUPAN PENEMUAN KASUS TUBERKULOSIS (%)' : 'CAKUPAN PENEMUAN KASUS DBD (%)'); ?></td>
                            <td class="summary-muted-cell" colspan="3"></td>
                            <td class="summary-calc-cell" id="pctPenemuanKasus">0,0%</td>
                            <td class="summary-muted-cell" colspan="2"></td>
                        </tr>
                        <tr class="summary-sub-row">
                            <td colspan="3"><?php echo e($isTbc ? 'KASUS TUBERKULOSIS SENSITIF OBAT (SO)' : 'KASUS DBD KONFIRMASI'); ?></td>
                            <td class="summary-muted-cell" colspan="4"></td>
                            <td class="text-end">
                                <input type="number" min="0" id="refKasusSo" class="form-control form-control-sm summary-num-input ms-auto" value="0" disabled>
                            </td>
                            <td class="summary-muted-cell"></td>
                        </tr>
                        <tr class="summary-sub-row">
                            <td colspan="3"><?php echo e($isTbc ? 'PERSENTASE PASIEN TB SO YANG MEMULAI PENGOBATAN (%)' : 'PERSENTASE KASUS DBD DILAKUKAN PE (%)'); ?></td>
                            <td class="summary-muted-cell" colspan="4"></td>
                            <td class="summary-calc-cell" id="pctPengobatan">0,0%</td>
                            <td class="summary-muted-cell"></td>
                        </tr>
                        <tr class="summary-sub-row">
                            <td colspan="3"><?php echo e($isTbc ? 'PERKIRAAN JUMLAH KONTAK SERUMAH YANG DIBERIKAN TERAPI PENCEGAHAN TUBERKULOSIS (TPT)' : 'PERKIRAAN JUMLAH SASARAN PENGENDALIAN VEKTOR / LARVASIDASI'); ?></td>
                            <td class="summary-muted-cell" colspan="5"></td>
                            <td class="text-end">
                                <input type="number" min="0" id="refKontakTpt" class="form-control form-control-sm summary-num-input ms-auto" value="0" disabled>
                            </td>
                        </tr>
                        <tr class="summary-sub-row">
                            <td colspan="3"><?php echo e($isTbc ? 'CAKUPAN PEMBERIAN TERAPI PENCEGAHAN TB PADA KONTAK SERUMAH' : 'CAKUPAN INTERVENSI / PENGENDALIAN DBD'); ?></td>
                            <td class="summary-muted-cell" colspan="5"></td>
                            <td class="summary-calc-cell" id="pctCakupanTpt">0,0%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Puskesmas / Klinik (Halaman Data) -->
    <div class="modal fade" id="modalTambahFasyankes" tabindex="-1" aria-labelledby="modalTambahFasyankesLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="modalTambahFasyankesLabel">Tambah Puskesmas / Fasyankes Lainnya</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="inputKecamatanBaru" class="form-label small fw-semibold">Kecamatan</label>
                        <input type="text" id="inputKecamatanBaru" class="form-control form-control-sm" placeholder="Contoh: Pontianak Kota" list="daftarKecamatanData">
                        <datalist id="daftarKecamatanData">
                            <option value="Pontianak Kota">
                            <option value="Pontianak Barat">
                            <option value="Pontianak Timur">
                            <option value="Pontianak Utara">
                            <option value="Pontianak Selatan">
                            <option value="Pontianak Tenggara">
                        </datalist>
                    </div>
                    <div class="mb-0">
                        <label for="inputFasyankesBaru" class="form-label small fw-semibold">Nama Puskesmas / Klinik / Fasyankes</label>
                        <input type="text" id="inputFasyankesBaru" class="form-control form-control-sm" placeholder="Contoh: Puskesmas Saigon">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnSimpanFasyankesBaru" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                        Tambahkan ke Tabel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    document.getElementById('btnSidebarToggle')?.addEventListener('click', function () {
        document.body.classList.toggle('sidebar-open');
    });

    const urlParams = new URLSearchParams(window.location.search);
    let tahun = parseInt(urlParams.get('tahun') || <?php echo e((int) $tahunAktif); ?>, 10);
    if (Number.isNaN(tahun)) tahun = <?php echo e((int) $tahunAktif); ?>;

    let bulan = (urlParams.get('bulan') || '<?php echo e(now()->format('m')); ?>').padStart(2, '0');
    let jenis = urlParams.get('jenis') || '<?php echo e($jenisAktif); ?>';
    let isEditing = false;

    const tbody = document.getElementById('tbodyRekap');
    const btnToggleEdit = document.getElementById('btnToggleEdit');
    const btnSimpanPerubahan = document.getElementById('btnSimpanPerubahan');
    const filterKec = document.getElementById('filterKecamatan');
    const cariFaskes = document.getElementById('cariFasyankes');
    const pilihJenis = document.getElementById('pilihJenis');
    const dataBulan = document.getElementById('dataBulan');
    const dataTahun = document.getElementById('dataTahun');
    const infoUpdate = document.getElementById('infoUpdate');

    const refSasaranTerduga = document.getElementById('refSasaranTerduga');
    const refInsiden = document.getElementById('refInsiden');
    const refKasusSo = document.getElementById('refKasusSo');
    const refKontakTpt = document.getElementById('refKontakTpt');

    if (dataBulan) dataBulan.value = bulan;
    if (dataTahun) dataTahun.value = tahun;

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

    function sinkronkanPeriodeDariKontrol() {
        if (dataBulan?.value) {
            bulan = String(dataBulan.value).padStart(2, '0');
        }
        if (dataTahun?.value) {
            const parsedTahun = parseInt(dataTahun.value, 10);
            if (!Number.isNaN(parsedTahun)) {
                tahun = parsedTahun;
            }
        }

        const url = new URL(window.location.href);
        url.searchParams.set('jenis', jenis);
        url.searchParams.set('tahun', tahun);
        url.searchParams.set('bulan', bulan);
        window.history.replaceState({}, '', url.toString());
    }

    function getRekapKey(j = jenis, t = tahun, b = bulan) {
        return `p3pl_pm_rekap_${j}_${t}_${b}`;
    }

    function getInputKey(j = jenis, t = tahun, b = bulan) {
        return `p3pl_pm_input_${j}_${t}_${b}`;
    }

    function ambilDataAwal() {
        try {
            const rawRekap = localStorage.getItem(getRekapKey());
            if (rawRekap) {
                const parsed = JSON.parse(rawRekap);
                if (parsed && Array.isArray(parsed.rows)) {
                    return parsed;
                }
            }
            const rawInput = localStorage.getItem(getInputKey());
            if (rawInput) {
                const rows = JSON.parse(rawInput);
                if (Array.isArray(rows)) {
                    return { rows, summaries: {}, updated_at: 'Dari input lokal' };
                }
            }
        } catch (e) {}
        return { rows: [], summaries: {}, updated_at: 'Belum ada data tersimpan' };
    }

    function renderRows(rows) {
        tbody.innerHTML = '';
        rows.forEach((item, i) => {
            const tr = document.createElement('tr');
            tr.setAttribute('data-kecamatan', item.kecamatan || '');
            const lp = toInt(item.k2_l) + toInt(item.k2_p);

            tr.innerHTML = `
                <td class="text-center text-muted fw-semibold row-no">${i + 1}</td>
                <td class="fw-semibold">${item.kecamatan || ''}</td>
                <td>
                    <input type="text" class="form-control form-control-sm fw-semibold col-faskes" value="${item.fasyankes || ''}" ${isEditing ? '' : 'readonly'}>
                </td>
                <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k1" value="${toInt(item.k1)}" ${isEditing ? '' : 'readonly'}></td>
                <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k2-l" value="${toInt(item.k2_l)}" ${isEditing ? '' : 'readonly'}></td>
                <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k2-p" value="${toInt(item.k2_p)}" ${isEditing ? '' : 'readonly'}></td>
                <td class="text-end fw-bold col-k2-lp">${lp}</td>
                <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k3" value="${toInt(item.k3)}" ${isEditing ? '' : 'readonly'}></td>
                <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k4" value="${toInt(item.k4)}" ${isEditing ? '' : 'readonly'}></td>
            `;
            tbody.appendChild(tr);
        });
    }

    function hitungRekap() {
        let sumK1 = 0, sumK2L = 0, sumK2P = 0, sumK2LP = 0, sumK3 = 0, sumK4 = 0;
        let no = 0;

        tbody.querySelectorAll('tr').forEach((tr) => {
            const v1 = toInt(tr.querySelector('.col-k1')?.value);
            const v2l = toInt(tr.querySelector('.col-k2-l')?.value);
            const v2p = toInt(tr.querySelector('.col-k2-p')?.value);
            const v2lp = v2l + v2p;
            const v3 = toInt(tr.querySelector('.col-k3')?.value);
            const v4 = toInt(tr.querySelector('.col-k4')?.value);

            const lpCell = tr.querySelector('.col-k2-lp');
            if (lpCell) lpCell.textContent = v2lp;

            if (tr.style.display !== 'none') {
                no += 1;
                const noCell = tr.querySelector('.row-no');
                if (noCell) noCell.textContent = no;
                sumK1 += v1;
                sumK2L += v2l;
                sumK2P += v2p;
                sumK2LP += v2lp;
                sumK3 += v3;
                sumK4 += v4;
            }
        });

        document.getElementById('sumK1').textContent = sumK1;
        document.getElementById('sumK2L').textContent = sumK2L;
        document.getElementById('sumK2P').textContent = sumK2P;
        document.getElementById('sumK2LP').textContent = sumK2LP;
        document.getElementById('sumK3').textContent = sumK3;
        document.getElementById('sumK4').textContent = sumK4;

        document.getElementById('valJumlahTerduga').textContent = sumK1;

        const vInsiden = toInt(refInsiden?.value);
        const vKasusSo = toInt(refKasusSo?.value);
        const vKontakTpt = toInt(refKontakTpt?.value);

        document.getElementById('pctPenemuanKasus').textContent = formatPersen(sumK2LP, vInsiden);
        document.getElementById('pctPengobatan').textContent = formatRasio(sumK3, vKasusSo);
        document.getElementById('pctCakupanTpt').textContent = formatRasio(sumK4, vKontakTpt);

        const vSasaranStandar = toInt(
            (typeof refSasaranTerduga !== 'undefined' ? refSasaranTerduga?.value : null) ??
            (typeof refSasaranStandar !== 'undefined' ? refSasaranStandar?.value : null)
        );
        const pembagiStandar = vSasaranStandar > 0 ? vSasaranStandar : sumK1;

        const elPctStandar = document.getElementById('pctPelayananStandar');
        if (elPctStandar) {
            elPctStandar.textContent = formatPersen(sumK1, pembagiStandar);
        }
    }

    const btnSimpanFasyankesBaru = document.getElementById('btnSimpanFasyankesBaru');
    const inputKecamatanBaru = document.getElementById('inputKecamatanBaru');
    const inputFasyankesBaru = document.getElementById('inputFasyankesBaru');
    const modalFasyankesEl = document.getElementById('modalTambahFasyankes');

    function simpanSnapshotDataKeStorage() {
        const rows = [];
        tbody?.querySelectorAll('tr').forEach((tr) => {
            const k2l = toInt(tr.querySelector('.col-k2-l')?.value);
            const k2p = toInt(tr.querySelector('.col-k2-p')?.value);
            rows.push({
                kecamatan: tr.getAttribute('data-kecamatan') || '',
                fasyankes: tr.querySelector('.col-faskes')?.value || '',
                k1: toInt(tr.querySelector('.col-k1')?.value),
                k2_l: k2l,
                k2_p: k2p,
                k2_lp: k2l + k2p,
                k3: toInt(tr.querySelector('.col-k3')?.value),
                k4: toInt(tr.querySelector('.col-k4')?.value),
            });
        });

        const summaries = {
            sasaran_terduga: toInt(
                (typeof refSasaranTerduga !== 'undefined' ? refSasaranTerduga?.value : null) ??
                (typeof refSasaranStandar !== 'undefined' ? refSasaranStandar?.value : null)
            ),
            insiden: toInt(refInsiden?.value),
            kasus_so: toInt(refKasusSo?.value),
            kontak_tpt: toInt(refKontakTpt?.value),
        };

        const updatedAt = new Date().toLocaleString('id-ID');
        localStorage.setItem(getRekapKey(), JSON.stringify({
            jenis,
            tahun,
            bulan,
            rows,
            summaries,
            updated_at: updatedAt,
        }));
        localStorage.setItem(getInputKey(), JSON.stringify(rows));

        if (infoUpdate) {
            infoUpdate.textContent = `Sumber data: ${jenis.toUpperCase()} Bulan ${bulan} Tahun ${tahun} • Pembaruan terakhir: ${updatedAt}`;
        }
    }

    btnSimpanFasyankesBaru?.addEventListener('click', () => {
        const kec = (inputKecamatanBaru?.value || '').trim();
        const namaFaskes = (inputFasyankesBaru?.value || '').trim();

        if (!kec || !namaFaskes) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data belum lengkap',
                    text: 'Silakan isi Kecamatan serta Nama Puskesmas / Klinik terlebih dahulu.',
                    confirmButtonColor: '#1d6fe8',
                });
            }
            return;
        }

        const tr = document.createElement('tr');
        tr.setAttribute('data-kecamatan', kec);
        tr.innerHTML = `
            <td class="text-center text-muted fw-semibold row-no">0</td>
            <td class="fw-semibold">${kec}</td>
            <td>
                <input type="text" class="form-control form-control-sm fw-semibold col-faskes" value="${namaFaskes}" ${isEditing ? '' : 'readonly'}>
            </td>
            <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k1" value="0" ${isEditing ? '' : 'readonly'}></td>
            <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k2-l" value="0" ${isEditing ? '' : 'readonly'}></td>
            <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k2-p" value="0" ${isEditing ? '' : 'readonly'}></td>
            <td class="text-end fw-bold col-k2-lp">0</td>
            <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k3" value="0" ${isEditing ? '' : 'readonly'}></td>
            <td><input type="number" min="0" class="form-control form-control-sm num-input ms-auto col-k4" value="0" ${isEditing ? '' : 'readonly'}></td>
        `;

        tbody?.appendChild(tr);

        if (filterKec && ![...filterKec.options].some((opt) => opt.value === kec)) {
            const opt = document.createElement('option');
            opt.value = kec;
            opt.textContent = kec;
            filterKec.appendChild(opt);
        }

        saring();
        simpanSnapshotDataKeStorage();

        if (inputKecamatanBaru) inputKecamatanBaru.value = '';
        if (inputFasyankesBaru) inputFasyankesBaru.value = '';

        if (modalFasyankesEl && window.bootstrap?.Modal) {
            const modalInstance = bootstrap.Modal.getInstance(modalFasyankesEl) || new bootstrap.Modal(modalFasyankesEl);
            modalInstance.hide();
        }

        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: 'Fasyankes ditambahkan',
                text: `${namaFaskes} (${kec}) berhasil ditambahkan ke data periode ${bulan}/${tahun}.`,
                timer: 1400,
                showConfirmButton: false,
            });
        }
    });

    function setEditMode(state) {
        isEditing = state;
        [refSasaranTerduga, refInsiden, refKasusSo, refKontakTpt].forEach((el) => {
            if (el) el.disabled = !isEditing;
        });
        btnToggleEdit.classList.toggle('d-none', isEditing);
        btnSimpanPerubahan.classList.toggle('d-none', !isEditing);
        const payload = ambilDataAwal();
        renderRows(payload.rows || []);
        saring();
    }

    function saring() {
        const kecVal = filterKec?.value || 'ALL';
        const q = (cariFaskes?.value || '').trim().toLowerCase();

        tbody.querySelectorAll('tr').forEach((tr) => {
            const rowKec = tr.getAttribute('data-kecamatan') || '';
            const nama = (tr.querySelector('.col-faskes')?.value || '').toLowerCase();
            const cocokKec = kecVal === 'ALL' || rowKec === kecVal;
            const cocokCari = !q || (rowKec + ' ' + nama).toLowerCase().includes(q);
            tr.style.display = (cocokKec && cocokCari) ? '' : 'none';
        });

        hitungRekap();
    }

    function muatHalaman() {
        const payload = ambilDataAwal();
        const s = payload.summaries || {};
        if (refSasaranTerduga) refSasaranTerduga.value = toInt(s.sasaran_terduga);
        if (refInsiden) refInsiden.value = toInt(s.insiden);
        if (refKasusSo) refKasusSo.value = toInt(s.kasus_so);
        if (refKontakTpt) refKontakTpt.value = toInt(s.kontak_tpt);

        if (infoUpdate) {
            infoUpdate.textContent = `Sumber data: ${jenis.toUpperCase()} Bulan ${bulan} Tahun ${tahun} • Pembaruan terakhir: ${payload.updated_at || '-'}`;
        }
        const linkGrafik = document.getElementById('linkKeGrafik');
        if (linkGrafik) {
            linkGrafik.href = `?jenis=${jenis}&tahun=${tahun}&bulan=${bulan}`;
        }
        renderRows(payload.rows || []);
        saring();
    }

    btnToggleEdit?.addEventListener('click', () => setEditMode(true));

    btnSimpanPerubahan?.addEventListener('click', () => {
        simpanSnapshotDataKeStorage();
        setEditMode(false);
        Swal.fire({
            icon: 'success',
            title: 'Perubahan tersimpan',
            text: 'Data rekap diperbarui dan siap dilihat pada halaman Grafik.',
            timer: 1500,
            showConfirmButton: false
        });
    });

    tbody?.addEventListener('input', hitungRekap);
    [refSasaranTerduga, refInsiden, refKasusSo, refKontakTpt].forEach((el) => el?.addEventListener('input', hitungRekap));
    filterKec?.addEventListener('change', saring);
    cariFaskes?.addEventListener('input', saring);

    pilihJenis?.addEventListener('change', (e) => {
        jenis = e.target.value;
        isEditing = false;
        btnToggleEdit.classList.remove('d-none');
        btnSimpanPerubahan.classList.add('d-none');
        sinkronkanPeriodeDariKontrol();
        muatHalaman();
    });

    dataBulan?.addEventListener('change', () => {
        isEditing = false;
        btnToggleEdit.classList.remove('d-none');
        btnSimpanPerubahan.classList.add('d-none');
        sinkronkanPeriodeDariKontrol();
        muatHalaman();
    });

    dataTahun?.addEventListener('change', () => {
        isEditing = false;
        btnToggleEdit.classList.remove('d-none');
        btnSimpanPerubahan.classList.add('d-none');
        sinkronkanPeriodeDariKontrol();
        muatHalaman();
    });

    muatHalaman();
})();
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/p3pl/penyakit-menular-data.blade.php ENDPATH**/ ?>