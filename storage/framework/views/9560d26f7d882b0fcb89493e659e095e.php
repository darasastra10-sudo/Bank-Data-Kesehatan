<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Kesehatan / SPM - Bank Data Kesehatan Kota Pontianak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 245px;
            --sidebar-bg: #0b2c5d;
            --sidebar-hover: rgba(255, 255, 255, 0.10);
            --sidebar-active: #1d6fe8;
            --page-bg: #f1f5fb;
            --card-border: #e3ebf6;
            --text-navy: #0b2c5d;
        }

        body {
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #071e42 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            transform: translateX(-100%);
            transition: transform 0.25s ease;
        }

        .sidebar.show {
            transform: translateX(0);
            box-shadow: 6px 0 24px rgba(7, 22, 46, 0.28);
        }

        .main-wrapper {
            margin-left: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(7, 22, 46, 0.45);
            z-index: 1040;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(7, 22, 46, 0.45);
            z-index: 1040;
        }

        .sidebar-brand {
            padding: 1.15rem 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-logo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #ffffff;
            padding: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar-user {
            padding: 0.9rem 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .sidebar-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 0.85rem 0.75rem;
            flex: 1;
        }

        .nav-side-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
            transition: background-color 0.15s ease, color 0.15s ease;
            border: 0;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .nav-side-link:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .nav-side-link.active {
            background-color: var(--sidebar-active);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(29, 111, 232, 0.35);
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            margin: 0.6rem 0.25rem;
        }

        .main-wrapper {
            margin-left: 0;
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease, width 0.25s ease;
        }

        .topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--card-border);
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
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

        /* Gaya Tabel Spreadsheet */
        .excel-table th {
            background-color: #0b2c5d;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.82rem;
            vertical-align: middle;
            border-color: #1e4278;
            white-space: nowrap;
        }

        .excel-table td {
            vertical-align: middle;
            font-size: 0.85rem;
            padding: 0.35rem 0.45rem;
            border-color: #dbe4f0;
        }

        .excel-input {
            width: 100%;
            min-width: 105px;
            text-align: right;
            font-variant-numeric: tabular-nums;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0.32rem 0.5rem;
            font-size: 0.85rem;
            background-color: #ffffff;
            transition: border-color 0.12s ease, box-shadow 0.12s ease;
        }

        .excel-input:focus {
            outline: none;
            border-color: #1d6fe8;
            box-shadow: 0 0 0 3px rgba(29, 111, 232, 0.18);
            background-color: #f8fbff;
        }

        .excel-calc {
            text-align: right;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            background-color: #f8fafc;
            white-space: nowrap;
        }

        @media (min-width: 992px) {
            .sidebar.show ~ .main-wrapper {
                margin-left: var(--sidebar-w, 245px);
                width: calc(100% - var(--sidebar-w, 245px));
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
</head>
<body>
    <?php
        $isEdit = request()->boolean('edit');
        $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
        $bulanAktif = max(1, min(4, (int) ($bulan ?? request('bulan', ceil(now()->month / 3)))));
        $jumlahPenduduk = $jumlahPenduduk ?? null;
        $namaOperator = $user->name ?? 'Operator Bidang 1';
        $bidangOperator = $user->bidang->nama ?? 'Bidang SPM';

        $daftarTriwulan = [
            1 => 'TW 1',
            2 => 'TW 2',
            3 => 'TW 3',
            4 => 'TW 4',
        ];

        $baseRows = $indikatorList ?? [
            ['kode' => 'ibu_hamil', 'nama' => 'Ibu Hamil', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'ibu_bersalin', 'nama' => 'Ibu Bersalin', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'bayi_baru_lahir', 'nama' => 'Kelahiran Hidup/Bayi Baru Lahir', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'balita', 'nama' => 'Balita', 'formula' => '0 - 59 Bulan 29 Hari', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'anak_usia_dasar', 'nama' => 'Anak Usia Pendidikan Dasar', 'formula' => '7 - 15 tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'usia_lanjut', 'nama' => 'Usia Lanjut', 'formula' => '≥ 60 Tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'odgj', 'nama' => 'ODGJ', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ];

        $existingByNama = collect();
        if ($isEdit) {
            $existingByNama = isset($savedSpm)
                ? collect($savedSpm)->keyBy(fn ($item) => is_array($item) ? ($item['indikator'] ?? '') : ($item->indikator ?? ''))
                : \App\Models\SpmSasaran::query()
                    ->where('tahun', $tahunAktif)
                    ->where('bulan', $bulanAktif)
                    ->get()
                    ->keyBy('indikator');
        }

        $rows = collect($baseRows)->map(function ($item) use ($existingByNama) {
            $nama = is_array($item) ? ($item['nama'] ?? '') : ($item->nama ?? '');
            $saved = $existingByNama->get($nama);

            $formulaDefault = is_array($item) ? ($item['formula'] ?? '-') : ($item->formula ?? '-');
            $lakiDefault = is_array($item) ? ($item['laki'] ?? 0) : ($item->laki ?? 0);
            $perempuanDefault = is_array($item) ? ($item['perempuan'] ?? 0) : ($item->perempuan ?? 0);

            $savedFormula = $saved ? (is_array($saved) ? ($saved['formula'] ?? null) : ($saved->formula ?? null)) : null;
            $savedLaki = $saved ? (is_array($saved) ? ($saved['laki'] ?? $saved['laki_laki'] ?? null) : ($saved->laki ?? $saved->laki_laki ?? null)) : null;
            $savedPerempuan = $saved ? (is_array($saved) ? ($saved['perempuan'] ?? null) : ($saved->perempuan ?? null)) : null;

            return [
                'kode' => is_array($item) ? ($item['kode'] ?? '') : ($item->kode ?? ''),
                'nama' => $nama,
                'formula' => (!is_null($savedFormula) && $savedFormula !== '') ? $savedFormula : $formulaDefault,
                'laki' => !is_null($savedLaki) ? (int) $savedLaki : (int) $lakiDefault,
                'perempuan' => !is_null($savedPerempuan) ? (int) $savedPerempuan : (int) $perempuanDefault,
            ];
        })->all();
    ?>

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebarMenu">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <img src="<?php echo e(asset('images/logo-dinkes.png')); ?>"
                     alt="Logo"
                     onerror="this.classList.add('d-none'); document.getElementById('sidebarLogoFallback')?.classList.remove('d-none');">
                <i id="sidebarLogoFallback" class="bi bi-hospital-fill text-primary d-none"></i>
            </div>
            <div class="lh-sm">
                <div class="fw-bold small">BANK DATA KESEHATAN</div>
                <div style="font-size: 0.72rem; color: rgba(255,255,255,0.75);">Kota Pontianak</div>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
                <div class="fw-semibold small text-truncate"><?php echo e($namaOperator); ?></div>
                <div style="font-size: 0.73rem; color: rgba(255,255,255,0.72);" class="text-truncate"><?php echo e($bidangOperator); ?></div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="<?php echo e(route('operator.dashboard', ['tahun' => $tahunAktif])); ?>" class="nav-side-link">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?php echo e(route('operator.spm', ['tahun' => $tahunAktif])); ?>" class="nav-side-link active">
                <i class="bi bi-plus-square-fill"></i>
                <span>Input Data</span>
            </a>

            <a href="<?php echo e(route('operator.data-kesehatan', ['tahun' => $tahunAktif ?? now()->year])); ?>"
                class="nav-side-link <?php echo e(request()->routeIs('operator.data-kesehatan') ? 'active' : ''); ?>">
                <i class="bi bi-database-fill"></i>
                <span>Data Kesehatan</span>
            </a>

            <a href="<?php echo e(route('operator.statistik', ['tahun' => $tahunAktif ?? now()->year])); ?>"
               class="nav-side-link <?php echo e(request()->routeIs('operator.statistik') ? 'active' : ''); ?>">
                <i class="bi bi-bar-chart-line-fill"></i>
                <span>Grafik &amp; Statistik</span>
            </a>

            <div class="sidebar-divider"></div>

            <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-side-link">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="topbar d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <button type="button"
                    class="btn btn-light border d-inline-flex align-items-center justify-content-center"
                    style="width: 38px; height: 38px; border-radius: 10px;"
                    onclick="toggleSidebar()"
                    aria-label="Buka/Tutup menu">
                <i class="bi bi-list fs-5"></i>
            </button>
                <div>
                    <h1 class="h5 fw-bold mb-0" style="color: var(--text-navy);">Input Data Penduduk Sasaran / Indikator SPM</h1>
                    <div class="small text-muted">Kota : KOTA PONTIANAK &bull; Tahun : <?php echo e($tahunAktif); ?></div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="pilihBulan"
                    class="form-select form-select-sm w-auto"
                    aria-label="Pilih Triwulan"
                    onchange="document.getElementById('inputBulanForm').value = this.value; window.location='<?php echo e(route('operator.spm')); ?>?tahun=' + document.getElementById('pilihTahun').value + '&bulan=' + this.value">
                    <?php $__currentLoopData = $daftarTriwulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $angkaTw => $labelTw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($angkaTw); ?>" <?php echo e((string) $bulanAktif === (string) $angkaTw ? 'selected' : ''); ?>>
                            <?php echo e($labelTw); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <div class="input-group input-group-sm w-auto">
                    <span class="input-group-text">Tahun</span>
                    <input type="number"
                        id="pilihTahun"
                        class="form-control"
                        style="width: 92px;"
                        step="1"
                        value="<?php echo e($tahunAktif); ?>"
                        aria-label="Tahun"
                        onchange="if(this.value) window.location='<?php echo e(route('operator.spm')); ?>?tahun=' + this.value + '&bulan=<?php echo e($bulanAktif); ?>'"
                        onkeydown="if(event.key === 'Enter'){ event.preventDefault(); if(this.value) window.location='<?php echo e(route('operator.spm')); ?>?tahun=' + this.value + '&bulan=<?php echo e($bulanAktif); ?>'; }">
                </div>

                <div class="input-group input-group-sm w-auto">
                    <span class="input-group-text">Jml Penduduk</span>
                    <input type="number"
                        id="inputJumlahPenduduk"
                        class="form-control"
                        style="width: 125px;"
                        min="0"
                        step="1"
                        placeholder="Opsional"
                        value="<?php echo e(old('jumlah_penduduk', $jumlahPendudukInput ?? '')); ?>"
                        aria-label="Jumlah Penduduk"
                        oninput="sinkronJumlahPenduduk(); hitungUlangTabel();">
                </div>
            </div>
        </header>

        <main class="content-area">
            <?php if(session('status')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> <?php echo e(session('status')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                    <div class="fw-semibold mb-1">Periksa kembali inputan:</div>
                    <ul class="mb-0 small">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('operator.spm.store')); ?>" id="formSpmExcel">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="bulan" id="inputBulanForm" value="<?php echo e($bulanAktif); ?>">
                <input type="hidden" name="tahun" id="inputTahunForm" value="<?php echo e($tahunAktif ?? request('tahun', date('Y'))); ?>">
                <input type="hidden" name="jumlah_penduduk" id="jumlahPendudukForm" value="<?php echo e(old('jumlah_penduduk', $jumlahPendudukInput ?? '')); ?>">
                

                <div class="panel-card p-3 p-md-4 mb-3" id="tabel-indikator">
                    <div class="row g-2 align-items-center justify-content-between mb-3">
                        <div class="col-md-7">
                            <div class="small text-muted">
                                Tip: Ketik angka langsung pada kolom <strong>Laki-laki</strong> atau <strong>Perempuan</strong>, gunakan tombol panah/Enter untuk pindah sel, atau <em>paste</em> kolom angka dari Excel.
                            </div>
                        </div>
                        <div class="col-md-5 d-flex flex-wrap gap-2 justify-content-md-end">
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3">
                                <i class="bi bi-save"></i> Simpan Semua Data
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered excel-table mb-0" id="gridIndikator">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 46px;">No</th>
                                    <th>Sasaran Program / Indikator</th>
                                    <th>Formula</th>
                                    <th class="text-end" style="width: 135px;">Laki-laki</th>
                                    <th class="text-end" style="width: 135px;">Perempuan</th>
                                    <th class="text-end" style="width: 135px;">Jumlah</th>
                                    <th class="text-end" style="width: 110px;">% thd Pddk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $kode = $row['kode'] ?? ('indikator_' . $index);
                                        $formulaVal = old("items.$index.formula", '');
                                        $lakiVal = old("items.$index.laki", 0);
                                        $perempuanVal = old("items.$index.perempuan", 0);
                                    ?>
                                    <tr data-row="<?php echo e($index); ?>">
                                        <td class="text-center text-muted fw-semibold"><?php echo e($index + 1); ?></td>
                                        <td class="fw-semibold">
                                            <?php echo e($row['nama']); ?>

                                            <input type="hidden" name="items[<?php echo e($index); ?>][kode]" value="<?php echo e($kode); ?>">
                                            <input type="hidden" name="items[<?php echo e($index); ?>][indikator]" value="<?php echo e($row['nama']); ?>">
                                        </td>
                                        <td>
                                            <input type="text"
                                                name="items[<?php echo e($index); ?>][formula]"
                                                value="<?php echo e($formulaVal); ?>"
                                                placeholder="Input formula..."
                                                class="excel-input text-start"
                                                style="min-width: 185px;"
                                                data-col="0"
                                                aria-label="Formula <?php echo e($row['nama']); ?>">
                                        </td>
                                        <td>
                                            <input type="number"
                                                min="0"
                                                step="1"
                                                name="items[<?php echo e($index); ?>][laki]"
                                                value="<?php echo e($lakiVal); ?>"
                                                class="excel-input cell-laki"
                                                data-col="1"
                                                aria-label="Laki-laki <?php echo e($row['nama']); ?>">
                                        </td>
                                        <td>
                                            <input type="number"
                                                min="0"
                                                step="1"
                                                name="items[<?php echo e($index); ?>][perempuan]"
                                                value="<?php echo e($perempuanVal); ?>"
                                                class="excel-input cell-perempuan"
                                                data-col="2"
                                                aria-label="Perempuan <?php echo e($row['nama']); ?>">
                                        </td>
                                        <td class="excel-calc cell-jumlah">0</td>
                                        <td class="excel-calc cell-persen">0,00</td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-light fw-bold">
                                    <td colspan="3" class="text-end">Total Keseluruhan</td>
                                    <td class="text-end" id="totalLaki">0</td>
                                    <td class="text-end" id="totalPerempuan">0</td>
                                    <td class="text-end" id="totalJumlah">0</td>
                                    <td class="text-end" id="totalPersen">0,00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </form>
        </main>
    </div>

  <script>
    const rawJumlahPenduduk = <?php echo json_encode($jumlahPenduduk, 15, 512) ?>;
    const jumlahPendudukAwal = rawJumlahPenduduk !== null && Number(rawJumlahPenduduk) > 0
        ? Number(rawJumlahPenduduk)
        : null;

    function parseAngka(val) {
        const str = String(val ?? '').trim();
        if (!str) return 0;
        const cleaned = str.replace(/\./g, '').replace(/[^0-9-]/g, '');
        const num = parseInt(cleaned, 10);
        return Number.isFinite(num) && num >= 0 ? num : 0;
    }

    function sinkronJumlahPenduduk() {
        const elInput = document.getElementById('inputJumlahPenduduk');
        const elHidden = document.getElementById('jumlahPendudukForm');
        if (elInput && elHidden) {
            elHidden.value = String(elInput.value ?? '').trim();
        }
    }

    function getJumlahPendudukAktif() {
        const elInput = document.getElementById('inputJumlahPenduduk');
        const raw = String(elInput?.value ?? '').trim();
        if (raw !== '') {
            const parsed = parseAngka(raw);
            if (parsed > 0) return parsed;
        }
        return jumlahPendudukAwal > 0 ? jumlahPendudukAwal : null;
    }

    function formatPersenPddk(nilai) {
        const angka = Number.isFinite(nilai) ? nilai : 0;
        return angka.toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function hitungUlangTabel() {
        const jumlahPenduduk = getJumlahPendudukAktif();
        let grandLaki = 0;
        let grandPerempuan = 0;
        let grandJumlah = 0;

        document.querySelectorAll('#gridIndikator tbody tr').forEach((tr) => {
            const inputLaki = tr.querySelector('.cell-laki');
            const inputPerempuan = tr.querySelector('.cell-perempuan');
            const cellJumlah = tr.querySelector('.cell-jumlah');
            const cellPersen = tr.querySelector('.cell-persen');

            const laki = parseAngka(inputLaki?.value);
            const perempuan = parseAngka(inputPerempuan?.value);
            const jumlah = laki + perempuan;

            if (cellJumlah) {
                cellJumlah.textContent = jumlah.toLocaleString('id-ID');
            }

            // Hitung dan isi otomatis kolom % thd Pddk
            const persen = jumlahPenduduk > 0 ? ((jumlah / jumlahPenduduk) * 100) : 0;
            if (cellPersen) {
                cellPersen.textContent = formatPersenPddk(persen);
            }

            grandLaki += laki;
            grandPerempuan += perempuan;
            grandJumlah += jumlah;
        });

        const grandPersen = jumlahPenduduk > 0 ? ((grandJumlah / jumlahPenduduk) * 100) : 0;

        const elTotalLaki = document.getElementById('totalLaki');
        const elTotalPerempuan = document.getElementById('totalPerempuan');
        const elTotalJumlah = document.getElementById('totalJumlah');
        const elTotalPersen = document.getElementById('totalPersen');

        if (elTotalLaki) elTotalLaki.textContent = grandLaki.toLocaleString('id-ID');
        if (elTotalPerempuan) elTotalPerempuan.textContent = grandPerempuan.toLocaleString('id-ID');
        if (elTotalJumlah) elTotalJumlah.textContent = grandJumlah.toLocaleString('id-ID');
        if (elTotalPersen) elTotalPersen.textContent = formatPersenPddk(grandPersen);
    }

    function bersihkanNilai() {
        document.querySelectorAll('#gridIndikator tbody input[type="number"]').forEach((input) => {
            if (input.id !== 'inputJumlahPenduduk' && input.id !== 'pilihTahun') {
                input.value = 0;
            }
        });
        hitungUlangTabel();
    }

    // Navigasi keyboard mirip Excel (Enter / ArrowUp / ArrowDown)
    const inputs = Array.from(document.querySelectorAll('#gridIndikator tbody input[type="number"]'));
    inputs.forEach((input, idx) => {
        input.addEventListener('input', hitungUlangTabel);

        input.addEventListener('keydown', (e) => {
            const colCount = 2; // Laki-laki & Perempuan
            if (e.key === 'Enter' || e.key === 'ArrowDown') {
                e.preventDefault();
                const next = inputs[idx + colCount];
                if (next) { next.focus(); next.select(); }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                const prev = inputs[idx - colCount];
                if (prev) { prev.focus(); prev.select(); }
            }
        });

        // Mendukung paste multi-baris dari Excel
        input.addEventListener('paste', (e) => {
            const text = (e.clipboardData || window.clipboardData)?.getData('text') || '';
            const lines = text.split(/\r?\n/).map((l) => l.trim()).filter((l) => l !== '');
            if (lines.length > 1) {
                e.preventDefault();
                const colCount = 2;
                lines.forEach((line, offset) => {
                    const parts = line.split(/\t|;/);
                    const targetRowIdx = Math.floor(idx / colCount) + offset;
                    const tr = document.querySelector(`#gridIndikator tbody tr[data-row="${targetRowIdx}"]`);
                    if (!tr) return;

                    const currentCol = Number(input.dataset.col) || 0;
                    const lakiInput = tr.querySelector('.cell-laki');
                    const perempuanInput = tr.querySelector('.cell-perempuan');

                    if (parts.length >= 2) {
                        if (lakiInput) lakiInput.value = parseAngka(parts[0]);
                        if (perempuanInput) perempuanInput.value = parseAngka(parts[1]);
                    } else if (currentCol === 0 && lakiInput) {
                        lakiInput.value = parseAngka(parts[0]);
                    } else if (currentCol === 1 && perempuanInput) {
                        perempuanInput.value = parseAngka(parts[0]);
                    }
                });
                hitungUlangTabel();
            }
        });
    });

    function resetFormGrid() {
        const form = document.querySelector('#gridIndikator')?.closest('form') || document.querySelector('form');
        if (form) {
            form.reset();
        }
        sinkronJumlahPenduduk();
        hitungUlangTabel();
    }

    function toggleSidebar() {
        document.getElementById('sidebarMenu')?.classList.toggle('show');
        document.getElementById('sidebarBackdrop')?.classList.toggle('show');
    }

    document.getElementById('formSpmExcel')?.addEventListener('submit', sinkronJumlahPenduduk);

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            resetFormGrid();
        }
    });

    sinkronJumlahPenduduk();
    hitungUlangTabel();
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/binkesmas/spm.blade.php ENDPATH**/ ?>