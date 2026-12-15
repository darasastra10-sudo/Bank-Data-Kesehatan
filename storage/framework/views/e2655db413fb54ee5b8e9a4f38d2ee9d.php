<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Status Gizi Balita - Bidang Binkesmas</title>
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

        /* Header & Kartu */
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
            font-size: 1.08rem;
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

        .btn-blue-save {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            border-radius: 999px;
            border: 0;
            background: #1d6fe8;
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(29, 111, 232, 0.25);
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn-blue-save:hover {
            transform: translateY(-1px);
            filter: brightness(1.04);
        }

        /* Tabel 20 Kolom Sheet 1 */
        .gizi-grid-table {
            font-size: 0.76rem;
            vertical-align: middle;
        }

        .gizi-grid-table thead th {
            background: #0f3d8a;
            color: #ffffff;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            border-color: rgba(255, 255, 255, 0.18);
            padding: 6px 6px;
        }

        .gizi-grid-table thead tr:last-child th {
            background: #1e40af;
            font-size: 0.7rem;
            padding: 4px 5px;
        }

        .gizi-grid-table tbody td {
            padding: 5px 5px;
            border-color: #e2e8f0;
        }

        .gizi-grid-table tfoot td {
            padding: 8px 6px;
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .gizi-cell-input {
            width: 78px;
            min-width: 68px;
            text-align: right;
            font-size: 0.76rem;
            padding: 4px 5px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
        }

        .gizi-cell-input:focus {
            outline: none;
            border-color: #1d6fe8;
            box-shadow: 0 0 0 2px rgba(29, 111, 232, 0.16);
        }

        .gizi-cell-input.is-synced-sheet2 {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #0b2454;
            font-weight: 600;
        }

        .gizi-cell-pct {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
            font-weight: 600;
            color: #1e3a8a;
            background: #f8fafc;
        }

        .tot-num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .btn-row-action {
            font-size: 0.7rem;
            padding: 1px 6px;
        }

        @media (max-width: 767.98px) {
            .yankes-topbar {
                padding: 10px 14px;
            }

            .yankes-content {
                padding: 16px 14px 28px;
            }

            .gizi-section-title {
                font-size: 0.94rem;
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
    $activeTab = $activeTab ?? 'input';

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

    $giziStoreUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.store')
        ? route('operator.binkesmas.gizi.store')
        : url('/operator/binkesmas/gizi/input/simpan');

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

    $defaultPuskesmasRows = [
        ['id' => 1, 'no' => 1, 'kecamatan' => 'Pontianak Kota', 'puskesmas' => 'Kampung Bali'],
        ['id' => 2, 'no' => 2, 'kecamatan' => '', 'puskesmas' => 'Alianyang'],
        ['id' => 3, 'no' => 3, 'kecamatan' => '', 'puskesmas' => 'Pal III'],
        ['id' => 4, 'no' => 4, 'kecamatan' => '', 'puskesmas' => 'Karya Mulia'],
        ['id' => 5, 'no' => 5, 'kecamatan' => 'Pontianak Barat', 'puskesmas' => 'Perumnas I'],
        ['id' => 6, 'no' => 6, 'kecamatan' => '', 'puskesmas' => 'Perumnas II'],
        ['id' => 7, 'no' => 7, 'kecamatan' => '', 'puskesmas' => 'Kom Yos Sudarso'],
        ['id' => 8, 'no' => 8, 'kecamatan' => '', 'puskesmas' => 'Pal V'],
        ['id' => 9, 'no' => 9, 'kecamatan' => 'Pontianak Selatan', 'puskesmas' => 'Gang Sehat'],
        ['id' => 10, 'no' => 10, 'kecamatan' => '', 'puskesmas' => 'Purnama'],
        ['id' => 11, 'no' => 11, 'kecamatan' => 'Pontianak Tenggara', 'puskesmas' => 'Kampung Bangka'],
        ['id' => 12, 'no' => 12, 'kecamatan' => '', 'puskesmas' => 'Parit H. Husin II'],
        ['id' => 13, 'no' => 13, 'kecamatan' => 'Pontianak Timur', 'puskesmas' => 'Saigon'],
        ['id' => 14, 'no' => 14, 'kecamatan' => '', 'puskesmas' => 'Kampung Dalam'],
        ['id' => 15, 'no' => 15, 'kecamatan' => '', 'puskesmas' => 'Tambelan Sampit'],
        ['id' => 16, 'no' => 16, 'kecamatan' => '', 'puskesmas' => 'Banjar Serasan'],
        ['id' => 17, 'no' => 17, 'kecamatan' => '', 'puskesmas' => 'Tanjung Hulu'],
        ['id' => 18, 'no' => 18, 'kecamatan' => '', 'puskesmas' => 'Parit Mayor'],
        ['id' => 19, 'no' => 19, 'kecamatan' => 'Pontianak Utara', 'puskesmas' => 'Siantan Hilir'],
        ['id' => 20, 'no' => 20, 'kecamatan' => '', 'puskesmas' => 'Siantan Tengah'],
        ['id' => 21, 'no' => 21, 'kecamatan' => '', 'puskesmas' => 'Siantan Hulu'],
        ['id' => 22, 'no' => 22, 'kecamatan' => '', 'puskesmas' => 'Telaga Biru'],
        ['id' => 23, 'no' => 23, 'kecamatan' => '', 'puskesmas' => 'Khatulistiwa'],
    ];

    $rows = (!empty($puskesmasList) && collect($puskesmasList)->isNotEmpty())
        ? collect($puskesmasList)->values()->map(function ($item, $idx) {
            return [
                'id' => is_array($item) ? ($item['id'] ?? ($idx + 1)) : ($item->id ?? ($idx + 1)),
                'no' => $idx + 1,
                'kecamatan' => is_array($item) ? ($item['kecamatan'] ?? '') : ($item->kecamatan ?? ''),
                'puskesmas' => is_array($item)
                    ? ($item['nama_puskesmas'] ?? $item['puskesmas'] ?? $item['nama'] ?? '-')
                    : ($item->nama_puskesmas ?? $item->puskesmas ?? $item->nama ?? '-'),
            ];
        })->all()
        : $defaultPuskesmasRows;

    $sheet2Lookup = [];
    if (isset($ditimbangMap) && is_array($ditimbangMap)) {
        foreach ($ditimbangMap as $k => $val) {
            $sheet2Lookup[strtolower(trim((string) $k))] = (int) $val;
        }
    } elseif (isset($balitaDitimbangRecords)) {
        foreach (collect($balitaDitimbangRecords) as $rec) {
            $namaRec = is_array($rec)
                ? ($rec['puskesmas'] ?? $rec['nama_puskesmas'] ?? '')
                : ($rec->puskesmas ?? $rec->nama_puskesmas ?? '');
            $keyRec = strtolower(trim((string) $namaRec));
            if ($keyRec !== '') {
                $totRec = is_array($rec)
                    ? ($rec['ditimbang_lp'] ?? $rec['ditimbang_total'] ?? $rec['d_lp'] ?? null)
                    : ($rec->ditimbang_lp ?? $rec->ditimbang_total ?? $rec->d_lp ?? null);
                if ($totRec !== null && $totRec !== '') {
                    $sheet2Lookup[$keyRec] = (int) $totRec;
                }
            }
        }
    }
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

        <a href="<?php echo e($giziHomeUrl); ?>" class="sidebar-link <?php echo e(in_array($activeTab, ['gizi', 'input'], true) ? 'active' : ''); ?>">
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
                <h1 class="topbar-page-title">Input Status Gizi Balita</h1>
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

        <form method="POST" action="<?php echo e($giziStoreUrl); ?>" id="formStatusGiziBalita">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="sheet" value="status-gizi-balita">

            <div class="gizi-section-header">
                <div class="gizi-section-left">
                    <div class="gizi-section-icon">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="gizi-section-title">Status Gizi Balita Berdasarkan Indeks BB/U, TB/U, dan BB/TB dan Tata Laksana Menurut Kecamatan dan Puskesmas</h2>
                        <p class="gizi-section-sub">Kolom 4 (Jumlah Balita yang Ditimbang) otomatis menarik nilai L+P dari Sheet 2 bila tersedia untuk Puskesmas &amp; periode yang sama.</p>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" id="btnTambahPuskesmas">
                        + Tambah Puskesmas
                    </button>
                    <a href="<?php echo e($giziDataUrl); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                        Lihat Data
                    </a>
                    <button type="submit" class="btn-blue-save">
                        Simpan Data Status Gizi
                    </button>
                </div>
            </div>

            <div class="gizi-card">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-md-3">
                        <label for="bulan" class="form-label small fw-semibold mb-1">Bulan</label>
                        <select name="bulan" id="bulan" class="form-select form-select-sm">
                            <?php $__currentLoopData = $daftarBulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $angkaBulan => $namaBulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($angkaBulan); ?>" <?php echo e($bulanAktif === $angkaBulan ? 'selected' : ''); ?>>
                                    <?php echo e($namaBulan); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <label for="tahun" class="form-label small fw-semibold mb-1">Tahun</label>
                        <input type="number"
                               name="tahun"
                               id="tahun"
                               class="form-control form-control-sm"
                               min="2000"
                               max="2100"
                               value="<?php echo e($tahunAktif); ?>">
                    </div>
                </div>
            </div>

            <div class="gizi-card mb-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover gizi-grid-table mb-0" id="gridGiziTable">
                        <thead>
                            <tr>
                                <th rowspan="3">NO</th>
                                <th rowspan="3">KECAMATAN</th>
                                <th rowspan="3">PUSKESMAS</th>
                                <th rowspan="3">AKSI</th>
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
                                <th>-</th>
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
                        <tbody id="gridGiziBody">
                            <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $kecVal = old("rows.$idx.kecamatan", $r['kecamatan']);
                                    $pusVal = old("rows.$idx.puskesmas", $r['puskesmas']);
                                    $keyPus = strtolower(trim((string) $pusVal));

                                    $fromSheet2 = $sheet2Lookup[$keyPus] ?? null;
                                    $defaultV4 = $fromSheet2 ?? 0;

                                    $v4 = old("rows.$idx.k4_ditimbang", $defaultV4);
                                    $v5 = old("rows.$idx.k5_bbu_kurang_jml", 0);
                                    $v7 = old("rows.$idx.k7_diukur_tb", 0);
                                    $v8 = old("rows.$idx.k8_stunting_jml", 0);
                                    $v10 = old("rows.$idx.k10_diukur_bb_tb", 0);
                                    $v11 = old("rows.$idx.k11_gizi_kurang_jml", 0);
                                    $v13 = old("rows.$idx.k13_gizi_buruk_jml", 0);
                                    $v15 = old("rows.$idx.k15_sasaran_pmt", 0);
                                    $v16 = old("rows.$idx.k16_pmt_jml", 0);
                                    $v18 = old("rows.$idx.k18_kasus_buruk", 0);
                                    $v19 = old("rows.$idx.k19_tatalaksana_jml", 0);
                                ?>
                                <tr data-row="<?php echo e($idx); ?>" data-puskesmas-id="<?php echo e($r['id']); ?>">
                                    <td class="text-center fw-semibold row-no"><?php echo e($r['no']); ?></td>
                                    <td class="text-nowrap row-kecamatan-label"><?php echo e($kecVal); ?></td>
                                    <td class="fw-semibold text-nowrap row-puskesmas-label">
                                        <?php echo e($pusVal); ?>

                                        <input type="hidden" name="rows[<?php echo e($idx); ?>][puskesmas_id]" value="<?php echo e($r['id']); ?>" class="inp-puskesmas-id">
                                        <input type="hidden" name="rows[<?php echo e($idx); ?>][kecamatan]" value="<?php echo e($kecVal); ?>" class="inp-kecamatan">
                                        <input type="hidden" name="rows[<?php echo e($idx); ?>][puskesmas]" value="<?php echo e($pusVal); ?>" class="inp-puskesmas">
                                        <input type="hidden" name="rows[<?php echo e($idx); ?>][is_edited]" value="0" class="inp-is-edited">
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="btn btn-outline-primary btn-row-action btn-edit-puskesmas" title="Edit Puskesmas">
                                            Edit
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-row-action btn-hapus-puskesmas" title="Hapus Puskesmas">
                                            Hapus
                                        </button>
                                    </td>

                                    
                                    <td>
                                        <input type="number"
                                               min="0"
                                               step="1"
                                               name="rows[<?php echo e($idx); ?>][k4_ditimbang]"
                                               value="<?php echo e($v4); ?>"
                                               class="gizi-cell-input col-4 <?php echo e($fromSheet2 !== null ? 'is-synced-sheet2' : ''); ?>"
                                               data-col="0"
                                               <?php if($fromSheet2 !== null): ?> readonly title="Otomatis dari Sheet 2 (Ditimbang L+P)" <?php endif; ?>>
                                    </td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k5_bbu_kurang_jml]" value="<?php echo e($v5); ?>" class="gizi-cell-input col-5" data-col="1"></td>
                                    <td class="gizi-cell-pct col-6">0,00</td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k7_diukur_tb]" value="<?php echo e($v7); ?>" class="gizi-cell-input col-7" data-col="2"></td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k8_stunting_jml]" value="<?php echo e($v8); ?>" class="gizi-cell-input col-8" data-col="3"></td>
                                    <td class="gizi-cell-pct col-9">0,00</td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k10_diukur_bb_tb]" value="<?php echo e($v10); ?>" class="gizi-cell-input col-10" data-col="4"></td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k11_gizi_kurang_jml]" value="<?php echo e($v11); ?>" class="gizi-cell-input col-11" data-col="5"></td>
                                    <td class="gizi-cell-pct col-12">0,00</td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k13_gizi_buruk_jml]" value="<?php echo e($v13); ?>" class="gizi-cell-input col-13" data-col="6"></td>
                                    <td class="gizi-cell-pct col-14">0,00</td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k15_sasaran_pmt]" value="<?php echo e($v15); ?>" class="gizi-cell-input col-15" data-col="7"></td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k16_pmt_jml]" value="<?php echo e($v16); ?>" class="gizi-cell-input col-16" data-col="8"></td>
                                    <td class="gizi-cell-pct col-17">0,00</td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k18_kasus_buruk]" value="<?php echo e($v18); ?>" class="gizi-cell-input col-18" data-col="9"></td>

                                    
                                    <td><input type="number" min="0" step="1" name="rows[<?php echo e($idx); ?>][k19_tatalaksana_jml]" value="<?php echo e($v19); ?>" class="gizi-cell-input col-19" data-col="10"></td>
                                    <td class="gizi-cell-pct col-20">0,00</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">TOTAL</td>
                                <td class="tot-num" id="tot-k4">0</td>
                                <td class="tot-num" id="tot-k5">0</td>
                                <td class="tot-num" id="tot-k6">0,00</td>
                                <td class="tot-num" id="tot-k7">0</td>
                                <td class="tot-num" id="tot-k8">0</td>
                                <td class="tot-num" id="tot-k9">0,00</td>
                                <td class="tot-num" id="tot-k10">0</td>
                                <td class="tot-num" id="tot-k11">0</td>
                                <td class="tot-num" id="tot-k12">0,00</td>
                                <td class="tot-num" id="tot-k13">0</td>
                                <td class="tot-num" id="tot-k14">0,00</td>
                                <td class="tot-num" id="tot-k15">0</td>
                                <td class="tot-num" id="tot-k16">0</td>
                                <td class="tot-num" id="tot-k17">0,00</td>
                                <td class="tot-num" id="tot-k18">0</td>
                                <td class="tot-num" id="tot-k19">0</td>
                                <td class="tot-num" id="tot-k20">0,00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </form>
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

    function toNonNegInt(val) {
        const cleaned = String(val ?? '').replace(/[^0-9-]/g, '');
        const n = parseInt(cleaned, 10);
        return Number.isNaN(n) || n < 0 ? 0 : n;
    }

    function fmtInt(n) {
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(n);
    }

    function fmtPct(num, den) {
        if (!den || den <= 0) return '0,00';
        const p = (num / den) * 100;
        return p.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function hitungGridSheet1() {
        const tbody = document.getElementById('gridGiziBody');
        const trs = Array.from(tbody.querySelectorAll('tr'));

        let t4 = 0, t5 = 0, t7 = 0, t8 = 0, t10 = 0, t11 = 0, t13 = 0, t15 = 0, t16 = 0, t18 = 0, t19 = 0;

        trs.forEach((tr, idx) => {
            const noCell = tr.querySelector('.row-no');
            if (noCell) noCell.textContent = String(idx + 1);

            const v4 = toNonNegInt(tr.querySelector('.col-4')?.value);
            const v5 = toNonNegInt(tr.querySelector('.col-5')?.value);
            const v7 = toNonNegInt(tr.querySelector('.col-7')?.value);
            const v8 = toNonNegInt(tr.querySelector('.col-8')?.value);
            const v10 = toNonNegInt(tr.querySelector('.col-10')?.value);
            const v11 = toNonNegInt(tr.querySelector('.col-11')?.value);
            const v13 = toNonNegInt(tr.querySelector('.col-13')?.value);
            const v15 = toNonNegInt(tr.querySelector('.col-15')?.value);
            const v16 = toNonNegInt(tr.querySelector('.col-16')?.value);
            const v18 = toNonNegInt(tr.querySelector('.col-18')?.value);
            const v19 = toNonNegInt(tr.querySelector('.col-19')?.value);

            t4 += v4; t5 += v5; t7 += v7; t8 += v8; t10 += v10;
            t11 += v11; t13 += v13; t15 += v15; t16 += v16; t18 += v18; t19 += v19;

            tr.querySelector('.col-6').textContent = fmtPct(v5, v4);
            tr.querySelector('.col-9').textContent = fmtPct(v8, v7);
            tr.querySelector('.col-12').textContent = fmtPct(v11, v10);
            tr.querySelector('.col-14').textContent = fmtPct(v13, v10);
            tr.querySelector('.col-17').textContent = fmtPct(v16, v15);
            tr.querySelector('.col-20').textContent = fmtPct(v19, v18);
        });

        document.getElementById('tot-k4').textContent = fmtInt(t4);
        document.getElementById('tot-k5').textContent = fmtInt(t5);
        document.getElementById('tot-k6').textContent = fmtPct(t5, t4);
        document.getElementById('tot-k7').textContent = fmtInt(t7);
        document.getElementById('tot-k8').textContent = fmtInt(t8);
        document.getElementById('tot-k9').textContent = fmtPct(t8, t7);
        document.getElementById('tot-k10').textContent = fmtInt(t10);
        document.getElementById('tot-k11').textContent = fmtInt(t11);
        document.getElementById('tot-k12').textContent = fmtPct(t11, t10);
        document.getElementById('tot-k13').textContent = fmtInt(t13);
        document.getElementById('tot-k14').textContent = fmtPct(t13, t10);
        document.getElementById('tot-k15').textContent = fmtInt(t15);
        document.getElementById('tot-k16').textContent = fmtInt(t16);
        document.getElementById('tot-k17').textContent = fmtPct(t16, t15);
        document.getElementById('tot-k18').textContent = fmtInt(t18);
        document.getElementById('tot-k19').textContent = fmtInt(t19);
        document.getElementById('tot-k20').textContent = fmtPct(t19, t18);
    }

    function reindexGridSheet1() {
        const tbody = document.getElementById('gridGiziBody');
        const trs = Array.from(tbody.querySelectorAll('tr'));
        const fieldMap = {
            0: 'k4_ditimbang',
            1: 'k5_bbu_kurang_jml',
            2: 'k7_diukur_tb',
            3: 'k8_stunting_jml',
            4: 'k10_diukur_bb_tb',
            5: 'k11_gizi_kurang_jml',
            6: 'k13_gizi_buruk_jml',
            7: 'k15_sasaran_pmt',
            8: 'k16_pmt_jml',
            9: 'k18_kasus_buruk',
            10: 'k19_tatalaksana_jml',
        };

        trs.forEach((tr, idx) => {
            tr.dataset.row = String(idx);
            tr.querySelector('.inp-puskesmas-id').name = `rows[${idx}][puskesmas_id]`;
            tr.querySelector('.inp-kecamatan').name = `rows[${idx}][kecamatan]`;
            tr.querySelector('.inp-puskesmas').name = `rows[${idx}][puskesmas]`;
            tr.querySelector('.inp-is-edited').name = `rows[${idx}][is_edited]`;

            tr.querySelectorAll('.gizi-cell-input').forEach((inp) => {
                const c = parseInt(inp.dataset.col, 10);
                if (fieldMap[c]) {
                    inp.name = `rows[${idx}][${fieldMap[c]}]`;
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setSidebarOpen(false);
        hitungGridSheet1();

        const tbody = document.getElementById('gridGiziBody');

        tbody.addEventListener('input', function (e) {
            if (e.target.classList.contains('gizi-cell-input')) {
                hitungGridSheet1();
            }
        });

        tbody.addEventListener('keydown', function (e) {
            if (!e.target.classList.contains('gizi-cell-input')) return;
            const col = e.target.dataset.col;
            const tr = e.target.closest('tr');
            const targetTr = (e.key === 'Enter' || e.key === 'ArrowDown')
                ? tr.nextElementSibling
                : (e.key === 'ArrowUp' ? tr.previousElementSibling : null);

            if (targetTr) {
                const nextInp = targetTr.querySelector(`.gizi-cell-input[data-col="${col}"]`);
                if (nextInp) {
                    e.preventDefault();
                    nextInp.focus();
                    nextInp.select();
                }
            }
        });

        tbody.addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-hapus-puskesmas')) {
                if (tbody.querySelectorAll('tr').length <= 1) {
                    alert('Minimal harus ada 1 baris Puskesmas.');
                    return;
                }
                e.target.closest('tr').remove();
                reindexGridSheet1();
                hitungGridSheet1();
            }

            if (e.target.classList.contains('btn-edit-puskesmas')) {
                const tr = e.target.closest('tr');
                const inpKec = tr.querySelector('.inp-kecamatan');
                const inpPus = tr.querySelector('.inp-puskesmas');
                const kecBaru = prompt('Nama Kecamatan:', inpKec.value);
                if (kecBaru === null) return;
                const pusBaru = prompt('Nama Puskesmas:', inpPus.value);
                if (pusBaru === null || pusBaru.trim() === '') return;

                inpKec.value = kecBaru.trim();
                inpPus.value = pusBaru.trim();
                tr.querySelector('.row-kecamatan-label').textContent = inpKec.value;
                tr.querySelector('.row-puskesmas-label').firstChild.textContent = inpPus.value;
                tr.querySelector('.inp-is-edited').value = '1';
            }
        });

        document.getElementById('btnTambahPuskesmas').addEventListener('click', function () {
            const kecBaru = prompt('Nama Kecamatan:') ?? '';
            const pusBaru = prompt('Nama Puskesmas:');
            if (!pusBaru || pusBaru.trim() === '') return;

            const idx = tbody.querySelectorAll('tr').length;
            const tr = document.createElement('tr');
            tr.dataset.row = String(idx);
            tr.dataset.puskesmasId = String(idx + 1);
            tr.innerHTML = `
                <td class="text-center fw-semibold row-no">${idx + 1}</td>
                <td class="text-nowrap row-kecamatan-label">${kecBaru.trim()}</td>
                <td class="fw-semibold text-nowrap row-puskesmas-label">
                    ${pusBaru.trim()}
                    <input type="hidden" name="rows[${idx}][puskesmas_id]" value="${idx + 1}" class="inp-puskesmas-id">
                    <input type="hidden" name="rows[${idx}][kecamatan]" value="${kecBaru.trim()}" class="inp-kecamatan">
                    <input type="hidden" name="rows[${idx}][puskesmas]" value="${pusBaru.trim()}" class="inp-puskesmas">
                    <input type="hidden" name="rows[${idx}][is_edited]" value="1" class="inp-is-edited">
                </td>
                <td class="text-center text-nowrap">
                    <button type="button" class="btn btn-outline-primary btn-row-action btn-edit-puskesmas" title="Edit Puskesmas">Edit</button>
                    <button type="button" class="btn btn-outline-danger btn-row-action btn-hapus-puskesmas" title="Hapus Puskesmas">Hapus</button>
                </td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k4_ditimbang]" value="0" class="gizi-cell-input col-4" data-col="0"></td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k5_bbu_kurang_jml]" value="0" class="gizi-cell-input col-5" data-col="1"></td>
                <td class="gizi-cell-pct col-6">0,00</td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k7_diukur_tb]" value="0" class="gizi-cell-input col-7" data-col="2"></td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k8_stunting_jml]" value="0" class="gizi-cell-input col-8" data-col="3"></td>
                <td class="gizi-cell-pct col-9">0,00</td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k10_diukur_bb_tb]" value="0" class="gizi-cell-input col-10" data-col="4"></td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k11_gizi_kurang_jml]" value="0" class="gizi-cell-input col-11" data-col="5"></td>
                <td class="gizi-cell-pct col-12">0,00</td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k13_gizi_buruk_jml]" value="0" class="gizi-cell-input col-13" data-col="6"></td>
                <td class="gizi-cell-pct col-14">0,00</td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k15_sasaran_pmt]" value="0" class="gizi-cell-input col-15" data-col="7"></td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k16_pmt_jml]" value="0" class="gizi-cell-input col-16" data-col="8"></td>
                <td class="gizi-cell-pct col-17">0,00</td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k18_kasus_buruk]" value="0" class="gizi-cell-input col-18" data-col="9"></td>
                <td><input type="number" min="0" step="1" name="rows[${idx}][k19_tatalaksana_jml]" value="0" class="gizi-cell-input col-19" data-col="10"></td>
                <td class="gizi-cell-pct col-20">0,00</td>
            `;
            tbody.appendChild(tr);
            hitungGridSheet1();
        });
    });
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/binkesmas/gizi-input.blade.php ENDPATH**/ ?>