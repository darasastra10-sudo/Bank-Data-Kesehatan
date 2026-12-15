<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Kesehatan SPM - Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        body {
            background-color: #f4f7fb;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
        }
        .chart-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body>
<?php
    $dashboardUrl = \Illuminate\Support\Facades\Route::has('viewer.dashboard')
        ? route('viewer.dashboard')
        : url('/viewer/dashboard');

    $spmFilterAction = \Illuminate\Support\Facades\Route::has('viewer.spm')
        ? route('viewer.spm')
        : url('/viewer/spm');
?>

<div class="container-fluid py-4 px-lg-4">

    
    <div class="chart-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h1 class="h4 fw-bold mb-1">Grafik Data Kesehatan</h1>
                <div class="text-muted small">
                    Kota Pontianak &bull; Tahun <?php echo e($tahun); ?>

                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="<?php echo e($dashboardUrl); ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i> Dashboard
                </a>

                <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="<?php echo e($spmFilterAction); ?>" id="viewerFilterForm" class="row g-2 align-items-center">
            <div class="col-lg-6">
                <select name="indikator" id="indikatorSelect" class="form-select">
                    <?php $__currentLoopData = $statistikRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($row['indikator']); ?>"
                            <?php echo e(($detailTerpilih['indikator'] ?? '') === $row['indikator'] ? 'selected' : ''); ?>>
                            <?php echo e($row['indikator']); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <option value="semua" <?php echo e(($isPilihSemua ?? false) ? 'selected' : ''); ?>>
                        Semua Indikator
                    </option>
                </select>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap align-items-center gap-2 justify-content-lg-end">
                    <div class="input-group input-group-sm" style="width: auto;">
                        <span class="input-group-text bg-white">Dari</span>
                        <input type="date" name="tanggal_awal" value="<?php echo e($tanggalAwal ?? ''); ?>" class="form-control">
                        <span class="input-group-text bg-white">s/d</span>
                        <input type="date" name="tanggal_akhir" value="<?php echo e($tanggalAkhir ?? ''); ?>" class="form-control">
                    </div>

                    <div class="btn-group btn-group-sm" role="group" aria-label="Triwulan">
                        <button type="button" class="btn btn-outline-secondary btn-tw" data-months="1,3">TW I</button>
                        <button type="button" class="btn btn-outline-secondary btn-tw" data-months="4,6">TW II</button>
                        <button type="button" class="btn btn-outline-secondary btn-tw" data-months="7,9">TW III</button>
                        <button type="button" class="btn btn-outline-secondary btn-tw" data-months="10,12">TW IV</button>
                    </div>

                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-funnel me-1"></i> Terapkan
                    </button>
                </div>
            </div>
        </form>
    </div>

    
    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="chart-card p-4 h-100 d-flex flex-column justify-content-center align-items-center">
                <div class="fw-bold small text-muted mb-2">
                    Persentase <?php echo e($detailTerpilih['indikator'] ?? 'Ibu Hamil'); ?>

                </div>
                <div class="position-relative" style="width: 190px; height: 190px;">
                    <canvas id="donutChart"></canvas>
                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                        <div class="fw-bold fs-4">
                            <?php echo e(number_format((float) ($detailTerpilih['persen'] ?? 0), 2, ',', '.')); ?>%
                        </div>
                        <div class="text-muted" style="font-size: 0.75rem;">thd Penduduk</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="chart-card p-4 h-100">
                <h2 class="h6 fw-bold mb-3">
                    Grafik Sasaran <?php echo e($detailTerpilih['indikator'] ?? 'Ibu Hamil'); ?> (Tahun <?php echo e($tahun); ?>)
                </h2>
                <div style="height: 260px;">
                    <canvas id="barSasaranChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="chart-card p-4 mb-4">
        <h2 class="h6 fw-bold mb-3">
            Grafik Perkembangan <?php echo e($detailTerpilih['indikator'] ?? 'Ibu Hamil'); ?> (Tahun <?php echo e($tahun); ?>)
        </h2>
        <div style="height: 260px;">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    
    <div class="chart-card p-4">
        <h2 class="h6 fw-bold mb-3">Perbandingan Seluruh Indikator SPM (Tahun <?php echo e($tahun); ?>)</h2>
        <div style="height: 300px;">
            <canvas id="allIndicatorsChart"></canvas>
        </div>
    </div>

</div>

<script>
    const persenData = <?php echo json_encode((float) ($detailTerpilih['persen'] ?? 0), 15, 512) ?>;
    const lakiVal = <?php echo json_encode((int) ($detailTerpilih['laki'] ?? 0), 15, 512) ?>;
    const perempuanVal = <?php echo json_encode((int) ($detailTerpilih['perempuan'] ?? 0), 15, 512) ?>;
    const jumlahVal = <?php echo json_encode((int) ($detailTerpilih['jumlah'] ?? 0), 15, 512) ?>;
    const trenLabels = <?php echo json_encode($trenLabels ?? [], 15, 512) ?>;
    const trenJumlah = <?php echo json_encode($trenJumlah ?? [], 15, 512) ?>;
    const allLabels = <?php echo json_encode($statistikRows->pluck('indikator')->values(), 15, 512) ?>;
    const allJumlah = <?php echo json_encode($statistikRows->pluck('jumlah')->values(), 15, 512) ?>;
    const tahunAktif = <?php echo json_encode((int) $tahun, 15, 512) ?>;

    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Persentase', 'Sisa'],
            datasets: [{
                data: [Math.min(100, Math.max(0, persenData)), Math.max(0, 100 - Math.min(100, Math.max(0, persenData)))],
                backgroundColor: ['#0d6efd', '#e2e8f0'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '76%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('barSasaranChart'), {
        type: 'bar',
        data: {
            labels: ['Laki-laki', 'Perempuan', 'Total Sasaran'],
            datasets: [{
                label: 'Jumlah Sasaran',
                data: [lakiVal, perempuanVal, jumlahVal],
                backgroundColor: ['#0d6efd', '#ec4899', '#0ea5e9'],
                borderRadius: 6,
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

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trenLabels,
            datasets: [{
                label: <?php echo json_encode('Jumlah ' . ($detailTerpilih['indikator'] ?? 'Ibu Hamil'), 15, 512) ?>,
                data: trenJumlah,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.12)',
                fill: true,
                tension: 0.25,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('allIndicatorsChart'), {
        type: 'bar',
        data: {
            labels: allLabels,
            datasets: [{
                label: 'Total Sasaran',
                data: allJumlah,
                backgroundColor: '#072857',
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

    document.getElementById('indikatorSelect')?.addEventListener('change', function () {
        document.getElementById('viewerFilterForm')?.submit();
    });

    document.querySelectorAll('.btn-tw').forEach(btn => {
        btn.addEventListener('click', function () {
            const [mStart, mEnd] = this.dataset.months.split(',').map(Number);
            const lastDay = new Date(tahunAktif, mEnd, 0).getDate();
            const pad = n => String(n).padStart(2, '0');
            const form = document.getElementById('viewerFilterForm');
            form.querySelector('input[name="tanggal_awal"]').value = `${tahunAktif}-${pad(mStart)}-01`;
            form.querySelector('input[name="tanggal_akhir"]').value = `${tahunAktif}-${pad(mEnd)}-${pad(lastDay)}`;
            form.submit();
        });
    });
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/viewer/spm.blade.php ENDPATH**/ ?>