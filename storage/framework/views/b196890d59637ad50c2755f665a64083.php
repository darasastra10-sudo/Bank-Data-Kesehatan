<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Balita Ditimbang - Bidang Binkesmas</title>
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

        /* Header & Form Card */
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
            background: #fff7ed;
            color: #f97316;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .gizi-section-title {
            font-size: 1.12rem;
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

        .btn-orange-save {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            border-radius: 999px;
            border: 0;
            background: #f97316;
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25);
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn-orange-save:hover {
            transform: translateY(-1px);
            filter: brightness(1.04);
        }

        /* Tabel Grid Input Sheet 2 */
        .gizi-input-table {
            font-size: 0.78rem;
            vertical-align: middle;
        }

        .gizi-input-table thead th {
            background: #0f3d8a;
            color: #ffffff;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            border-color: rgba(255, 255, 255, 0.18);
            padding: 7px 6px;
        }

        .gizi-input-table thead tr:last-child th {
            background: #1e40af;
            font-size: 0.72rem;
            padding: 4px 6px;
        }

        .gizi-input-table tbody td {
            padding: 5px 6px;
            border-color: #e2e8f0;
        }

        .gizi-input-table tfoot td {
            padding: 8px 6px;
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .cell-num-input {
            width: 84px;
            min-width: 74px;
            text-align: right;
            font-size: 0.78rem;
            padding: 4px 6px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
        }

        .cell-num-input:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.18);
        }

        .cell-inline-edit {
            font-size: 0.78rem;
            padding: 3px 6px;
            border: 1px solid #93c5fd;
            border-radius: 6px;
            background: #eff6ff;
            width: 100%;
            min-width: 120px;
        }

        .calc-val {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .calc-badge {
            background: #fff7ed;
            color: #c2410c;
            font-weight: 700;
        }

        @media (max-width: 767.98px) {
            .yankes-topbar {
                padding: 10px 14px;
            }

            .yankes-content {
                padding: 16px 14px 28px;
            }

            .gizi-section-title {
                font-size: 0.96rem;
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
        ? route('operator.binkesmas.gizi.index', ['sheet' => 'balita-ditimbang', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/data?sheet=balita-ditimbang&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

    $giziGrafikUrl = \Illuminate\Support\Facades\Route::has('operator.binkesmas.gizi.grafik')
        ? route('operator.binkesmas.gizi.grafik', ['sheet' => 'balita-ditimbang', 'tahun' => $tahunAktif, 'bulan' => $bulanAktif])
        : url('/operator/binkesmas/gizi/grafik?sheet=balita-ditimbang&tahun=' . $tahunAktif . '&bulan=' . $bulanAktif);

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
        ['no' => 1, 'kecamatan' => 'Pontianak Kota', 'puskesmas' => 'Kampung Bali'],
        ['no' => 2, 'kecamatan' => '', 'puskesmas' => 'Alianyang'],
        ['no' => 3, 'kecamatan' => '', 'puskesmas' => 'Pal III'],
        ['no' => 4, 'kecamatan' => '', 'puskesmas' => 'Karya Mulia'],
        ['no' => 5, 'kecamatan' => 'Pontianak Barat', 'puskesmas' => 'Perumnas I'],
        ['no' => 6, 'kecamatan' => '', 'puskesmas' => 'Perumnas II'],
        ['no' => 7, 'kecamatan' => '', 'puskesmas' => 'Kom Yos Sudarso'],
        ['no' => 8, 'kecamatan' => '', 'puskesmas' => 'Pal V'],
        ['no' => 9, 'kecamatan' => 'Pontianak Selatan', 'puskesmas' => 'Gang Sehat'],
        ['no' => 10, 'kecamatan' => '', 'puskesmas' => 'Purnama'],
        ['no' => 11, 'kecamatan' => 'Pontianak Tenggara', 'puskesmas' => 'Kampung Bangka'],
        ['no' => 12, 'kecamatan' => '', 'puskesmas' => 'Parit H. Husin II'],
        ['no' => 13, 'kecamatan' => 'Pontianak Timur', 'puskesmas' => 'Saigon'],
        ['no' => 14, 'kecamatan' => '', 'puskesmas' => 'Kampung Dalam'],
        ['no' => 15, 'kecamatan' => '', 'puskesmas' => 'Tambelan Sampit'],
        ['no' => 16, 'kecamatan' => '', 'puskesmas' => 'Banjar Serasan'],
        ['no' => 17, 'kecamatan' => '', 'puskesmas' => 'Tanjung Hulu'],
        ['no' => 18, 'kecamatan' => '', 'puskesmas' => 'Parit Mayor'],
        ['no' => 19, 'kecamatan' => 'Pontianak Utara', 'puskesmas' => 'Siantan Hilir'],
        ['no' => 20, 'kecamatan' => '', 'puskesmas' => 'Siantan Tengah'],
        ['no' => 21, 'kecamatan' => '', 'puskesmas' => 'Siantan Hulu'],
        ['no' => 22, 'kecamatan' => '', 'puskesmas' => 'Telaga Biru'],
        ['no' => 23, 'kecamatan' => '', 'puskesmas' => 'Khatulistiwa'],
    ];

    $existingByKey = collect($existingData ?? $records ?? [])->keyBy(function ($row) {
        $pus = is_array($row)
            ? ($row['puskesmas'] ?? $row['nama_puskesmas'] ?? '')
            : ($row->puskesmas ?? $row->nama_puskesmas ?? '');
        return strtolower(trim((string) $pus));
    });

    $rows = (!empty($puskesmasList) && collect($puskesmasList)->isNotEmpty())
        ? collect($puskesmasList)->values()->map(function ($item, $idx) use ($existingByKey) {
            $kec = is_array($item) ? ($item['kecamatan'] ?? '') : ($item->kecamatan ?? '');
            $pus = is_array($item)
                ? ($item['nama_puskesmas'] ?? $item['puskesmas'] ?? $item['nama'] ?? '-')
                : ($item->nama_puskesmas ?? $item->puskesmas ?? $item->nama ?? '-');
            $ex = $existingByKey->get(strtolower(trim((string) $pus)));
            $val = fn ($keys) => (int) (collect($keys)->map(fn ($k) => is_array($ex) ? ($ex[$k] ?? null) : ($ex->{$k} ?? null))->first(fn ($v) => $v !== null && $v !== '') ?? 0);

            return [
                'id' => is_array($item) ? ($item['id'] ?? ($idx + 1)) : ($item->id ?? ($idx + 1)),
                'no' => $idx + 1,
                'kecamatan' => $kec,
                'puskesmas' => $pus,
                'sasaran_l' => $val(['sasaran_l', 's_l', 'k4_sasaran_l']),
                'sasaran_p' => $val(['sasaran_p', 's_p', 'k5_sasaran_p']),
                'ditimbang_lp' => $val(['ditimbang_lp', 'ditimbang_total', 'd_lp', 'k9_ditimbang_lp']),
            ];
        })->all()
        : collect($defaultPuskesmasRows)->map(function ($item, $idx) use ($existingByKey) {
            $ex = $existingByKey->get(strtolower(trim((string) $item['puskesmas'])));
            $val = fn ($keys) => (int) (collect($keys)->map(fn ($k) => is_array($ex) ? ($ex[$k] ?? null) : ($ex->{$k} ?? null))->first(fn ($v) => $v !== null && $v !== '') ?? 0);

            return [
                'id' => $idx + 1,
                'no' => $idx + 1,
                'kecamatan' => $item['kecamatan'],
                'puskesmas' => $item['puskesmas'],
                'sasaran_l' => $val(['sasaran_l', 's_l', 'k4_sasaran_l']),
                'sasaran_p' => $val(['sasaran_p', 's_p', 'k5_sasaran_p']),
                'ditimbang_lp' => $val(['ditimbang_lp', 'ditimbang_total', 'd_lp', 'k9_ditimbang_lp']),
            ];
        })->all();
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
                <h1 class="topbar-page-title">Input Data Balita Ditimbang</h1>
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

        <form method="POST" action="<?php echo e($giziStoreUrl); ?>" id="formBalitaDitimbang">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="sheet" value="balita-ditimbang">

            <div class="gizi-section-header">
                <div class="gizi-section-left">
                    <div class="gizi-section-icon">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor">
                            <path d="M5 9.2h3V19H5V9.2zM10.6 5h2.8v14h-2.8V5zm5.6 8H19v6h-2.8v-6z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="gizi-section-title">Jumlah Balita Ditimbang Menurut Jenis Kelamin, Kecamatan, dan Puskesmas</h2>
                        <p class="gizi-section-sub">Isi Sasaran (L, P) dan Ditimbang L+P. Sasaran L+P otomatis dijumlahkan, dan % (D/S) L+P = (Ditimbang L+P / Sasaran L+P) &times; 100.</p>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" onclick="tambahBarisPuskesmas()">
                        + Tambah Puskesmas
                    </button>
                    <a href="<?php echo e($giziDataUrl); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                        Lihat Data
                    </a>
                    <button type="submit" class="btn-orange-save">
                        Simpan Data Balita Ditimbang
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

                    <div class="col-md-6 text-md-end small text-muted">
                        Navigasi cepat: <strong>Enter</strong> / <strong>Panah Atas-Bawah</strong> antar baris pada kolom yang sama.
                    </div>
                </div>
            </div>

            <div class="gizi-card mb-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover gizi-input-table mb-0" id="tabelBalitaDitimbang">
                        <thead>
                            <tr>
                                <th rowspan="3">NO</th>
                                <th rowspan="3">KECAMATAN</th>
                                <th rowspan="3">PUSKESMAS</th>
                                <th rowspan="3">AKSI</th>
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
                            </tr>
                        </thead>
                        <tbody id="tbodyBalitaDitimbang">
                            <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr data-row-index="<?php echo e($index); ?>">
                                    <td class="text-center fw-semibold row-no"><?php echo e($index + 1); ?></td>
                                    <td class="text-nowrap">
                                        <span class="label-kecamatan"><?php echo e($row['kecamatan']); ?></span>
                                        <input type="text"
                                               name="rows[<?php echo e($index); ?>][kecamatan]"
                                               class="cell-inline-edit input-kecamatan d-none"
                                               value="<?php echo e($row['kecamatan']); ?>">
                                    </td>
                                    <td class="fw-semibold text-nowrap">
                                        <span class="label-puskesmas"><?php echo e($row['puskesmas']); ?></span>
                                        <input type="text"
                                               name="rows[<?php echo e($index); ?>][puskesmas]"
                                               class="cell-inline-edit input-puskesmas d-none"
                                               value="<?php echo e($row['puskesmas']); ?>">
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <button type="button"
                                                class="btn btn-outline-primary btn-sm py-0 px-2"
                                                style="font-size:0.72rem;"
                                                onclick="toggleEditRow(this)">Edit</button>
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm py-0 px-2"
                                                style="font-size:0.72rem;"
                                                onclick="hapusBarisRow(this)">Hapus</button>
                                    </td>
                                    
                                    <td>
                                        <input type="number"
                                               min="0"
                                               step="1"
                                               name="rows[<?php echo e($index); ?>][sasaran_l]"
                                               class="cell-num-input grid-inp inp-sl"
                                               data-col="sl"
                                               value="<?php echo e($row['sasaran_l']); ?>">
                                    </td>
                                    
                                    <td>
                                        <input type="number"
                                               min="0"
                                               step="1"
                                               name="rows[<?php echo e($index); ?>][sasaran_p]"
                                               class="cell-num-input grid-inp inp-sp"
                                               data-col="sp"
                                               value="<?php echo e($row['sasaran_p']); ?>">
                                    </td>
                                    
                                    <td class="calc-val fw-semibold out-s-lp">0</td>
                                    
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    
                                    <td>
                                        <input type="number"
                                               min="0"
                                               step="1"
                                               name="rows[<?php echo e($index); ?>][ditimbang_lp]"
                                               class="cell-num-input grid-inp inp-dlp"
                                               data-col="dlp"
                                               value="<?php echo e($row['ditimbang_lp']); ?>">
                                    </td>
                                    
                                    <td class="text-center text-muted">-</td>
                                    <td class="text-center text-muted">-</td>
                                    
                                    <td class="calc-val calc-badge out-pct-lp">0,00</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">TOTAL</td>
                                <td class="calc-val" id="totSl">0</td>
                                <td class="calc-val" id="totSp">0</td>
                                <td class="calc-val" id="totSlp">0</td>
                                <td class="text-center text-muted">-</td>
                                <td class="text-center text-muted">-</td>
                                <td class="calc-val" id="totDlp">0</td>
                                <td class="text-center text-muted">-</td>
                                <td class="text-center text-muted">-</td>
                                <td class="calc-val calc-badge" id="totPctLp">0,00</td>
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

    function parseNonNegInt(val) {
        const cleaned = String(val ?? '').replace(/[^0-9-]/g, '');
        const n = parseInt(cleaned, 10);
        return Number.isNaN(n) || n < 0 ? 0 : n;
    }

    function formatIntId(n) {
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(n);
    }

    function formatPctId(num, den) {
        if (!den || den <= 0) return '0,00';
        const pct = (num / den) * 100;
        return pct.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function hitungUlangSemua() {
        const rows = document.querySelectorAll('#tbodyBalitaDitimbang tr');
        let sumSl = 0, sumSp = 0, sumSlp = 0, sumDlp = 0;

        rows.forEach((tr, idx) => {
            const noCell = tr.querySelector('.row-no');
            if (noCell) noCell.textContent = String(idx + 1);

            const sl = parseNonNegInt(tr.querySelector('.inp-sl')?.value);
            const sp = parseNonNegInt(tr.querySelector('.inp-sp')?.value);
            const dlp = parseNonNegInt(tr.querySelector('.inp-dlp')?.value);

            const slp = sl + sp;

            sumSl += sl;
            sumSp += sp;
            sumSlp += slp;
            sumDlp += dlp;

            tr.querySelector('.out-s-lp').textContent = formatIntId(slp);
            tr.querySelector('.out-pct-lp').textContent = formatPctId(dlp, slp);
        });

        document.getElementById('totSl').textContent = formatIntId(sumSl);
        document.getElementById('totSp').textContent = formatIntId(sumSp);
        document.getElementById('totSlp').textContent = formatIntId(sumSlp);
        document.getElementById('totDlp').textContent = formatIntId(sumDlp);
        document.getElementById('totPctLp').textContent = formatPctId(sumDlp, sumSlp);
    }

    function reindexFormNames() {
        const rows = document.querySelectorAll('#tbodyBalitaDitimbang tr');
        rows.forEach((tr, idx) => {
            tr.dataset.rowIndex = String(idx);
            tr.querySelector('.input-kecamatan').name = `rows[${idx}][kecamatan]`;
            tr.querySelector('.input-puskesmas').name = `rows[${idx}][puskesmas]`;
            tr.querySelector('.inp-sl').name = `rows[${idx}][sasaran_l]`;
            tr.querySelector('.inp-sp').name = `rows[${idx}][sasaran_p]`;
            tr.querySelector('.inp-dlp').name = `rows[${idx}][ditimbang_lp]`;
        });
    }

    function toggleEditRow(btn) {
        const tr = btn.closest('tr');
        const lblKec = tr.querySelector('.label-kecamatan');
        const inpKec = tr.querySelector('.input-kecamatan');
        const lblPus = tr.querySelector('.label-puskesmas');
        const inpPus = tr.querySelector('.input-puskesmas');

        const isEditing = !inpPus.classList.contains('d-none');
        if (isEditing) {
            lblKec.textContent = inpKec.value;
            lblPus.textContent = inpPus.value || '-';
            lblKec.classList.remove('d-none');
            inpKec.classList.add('d-none');
            lblPus.classList.remove('d-none');
            inpPus.classList.add('d-none');
            btn.textContent = 'Edit';
        } else {
            lblKec.classList.add('d-none');
            inpKec.classList.remove('d-none');
            lblPus.classList.add('d-none');
            inpPus.classList.remove('d-none');
            inpPus.focus();
            btn.textContent = 'Selesai';
        }
    }

    function hapusBarisRow(btn) {
        const tbody = document.getElementById('tbodyBalitaDitimbang');
        if (tbody.querySelectorAll('tr').length <= 1) {
            alert('Minimal harus ada 1 baris Puskesmas.');
            return;
        }
        btn.closest('tr').remove();
        reindexFormNames();
        hitungUlangSemua();
    }

    function tambahBarisPuskesmas() {
        const tbody = document.getElementById('tbodyBalitaDitimbang');
        const idx = tbody.querySelectorAll('tr').length;
        const tr = document.createElement('tr');
        tr.dataset.rowIndex = String(idx);
        tr.innerHTML = `
            <td class="text-center fw-semibold row-no">${idx + 1}</td>
            <td class="text-nowrap">
                <span class="label-kecamatan d-none"></span>
                <input type="text" name="rows[${idx}][kecamatan]" class="cell-inline-edit input-kecamatan" placeholder="Kecamatan">
            </td>
            <td class="fw-semibold text-nowrap">
                <span class="label-puskesmas d-none"></span>
                <input type="text" name="rows[${idx}][puskesmas]" class="cell-inline-edit input-puskesmas" placeholder="Nama Puskesmas">
            </td>
            <td class="text-center text-nowrap">
                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size:0.72rem;" onclick="toggleEditRow(this)">Selesai</button>
                <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size:0.72rem;" onclick="hapusBarisRow(this)">Hapus</button>
            </td>
            <td><input type="number" min="0" step="1" name="rows[${idx}][sasaran_l]" class="cell-num-input grid-inp inp-sl" data-col="sl" value="0"></td>
            <td><input type="number" min="0" step="1" name="rows[${idx}][sasaran_p]" class="cell-num-input grid-inp inp-sp" data-col="sp" value="0"></td>
            <td class="calc-val fw-semibold out-s-lp">0</td>
            <td class="text-center text-muted">-</td>
            <td class="text-center text-muted">-</td>
            <td><input type="number" min="0" step="1" name="rows[${idx}][ditimbang_lp]" class="cell-num-input grid-inp inp-dlp" data-col="dlp" value="0"></td>
            <td class="text-center text-muted">-</td>
            <td class="text-center text-muted">-</td>
            <td class="calc-val calc-badge out-pct-lp">0,00</td>
        `;
        tbody.appendChild(tr);
        hitungUlangSemua();
    }

    document.addEventListener('DOMContentLoaded', function () {
        setSidebarOpen(false);
        hitungUlangSemua();

        const tbody = document.getElementById('tbodyBalitaDitimbang');

        tbody.addEventListener('input', function (e) {
            if (e.target.classList.contains('grid-inp')) {
                hitungUlangSemua();
            }
        });

        tbody.addEventListener('keydown', function (e) {
            if (!e.target.classList.contains('grid-inp')) return;
            const col = e.target.dataset.col;
            const tr = e.target.closest('tr');
            const targetTr = (e.key === 'Enter' || e.key === 'ArrowDown')
                ? tr.nextElementSibling
                : (e.key === 'ArrowUp' ? tr.previousElementSibling : null);

            if (targetTr) {
                const nextInp = targetTr.querySelector(`.grid-inp[data-col="${col}"]`);
                if (nextInp) {
                    e.preventDefault();
                    nextInp.focus();
                    nextInp.select();
                }
            }
        });

        tbody.addEventListener('paste', function (e) {
            if (!e.target.classList.contains('grid-inp')) return;
            const text = (e.clipboardData || window.clipboardData)?.getData('text');
            if (!text || (!text.includes('\t') && !text.includes('\n'))) return;

            e.preventDefault();
            const colsOrder = ['sl', 'sp', 'dlp'];
            const startTr = e.target.closest('tr');
            const allTrs = Array.from(tbody.querySelectorAll('tr'));
            const startRowIdx = allTrs.indexOf(startTr);
            const startColIdx = colsOrder.indexOf(e.target.dataset.col);

            const lines = text.replace(/\r/g, '').split('\n').filter((l) => l.length > 0);
            lines.forEach((line, rOffset) => {
                const tr = allTrs[startRowIdx + rOffset];
                if (!tr) return;
                const cells = line.split('\t');
                cells.forEach((cellVal, cOffset) => {
                    const colName = colsOrder[startColIdx + cOffset];
                    if (!colName) return;
                    const inp = tr.querySelector(`.grid-inp[data-col="${colName}"]`);
                    if (inp) {
                        inp.value = String(parseNonNegInt(cellVal));
                    }
                });
            });

            hitungUlangSemua();
        });
    });
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/binkesmas/gizi-input-balita.blade.php ENDPATH**/ ?>