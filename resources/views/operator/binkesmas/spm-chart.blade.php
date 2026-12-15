<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik &amp; Statistik - Bank Data Kesehatan Kota Pontianak</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-bg: #0b2c5d;
            --sidebar-hover: rgba(255, 255, 255, 0.10);
            --sidebar-active: #1d6fe8;
            --page-bg: #f1f5fb;
            --card-border: #e3ebf6;
            --text-navy: #0b2c5d;
            --sidebar-width: 245px;
        }

        body {
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #0b2c5d 0%, #071e42 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, margin-left 0.25s ease;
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
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        .btn-menu-garis {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: #f8fafc;
            border: 1px solid #ced4da;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .btn-menu-garis:hover {
            background-color: #f1f5f9;
            color: var(--text-navy);
        }

        @media (min-width: 992px) {
            body.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-collapsed .main-wrapper {
                margin-left: 0;
            }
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
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    @php
        $tahunAktif = $tahun ?? now()->year;
        $jumlahPenduduk = $jumlahPenduduk ?? null;
        $namaOperator = $user->name ?? 'Operator Bidang 1';
        $bidangOperator = $user->bidang->nama ?? 'Bidang SPM';
        $persenVisual = min(100, max(0, (float) ($detailTerpilih['persen'] ?? 0)));
    @endphp

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebarMenu">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <img src="{{ asset('images/logo-dinkes.png') }}"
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
                <div class="fw-semibold small text-truncate">{{ $namaOperator }}</div>
                <div style="font-size: 0.73rem; color: rgba(255,255,255,0.72);" class="text-truncate">{{ $bidangOperator }}</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('operator.dashboard', ['tahun' => $tahunAktif]) }}" class="nav-side-link">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('operator.spm', ['tahun' => $tahunAktif]) }}" class="nav-side-link">
                <i class="bi bi-plus-square-fill"></i>
                <span>Input Data</span>
            </a>

            <a href="{{ route('operator.data-kesehatan', ['tahun' => $tahunAktif]) }}" class="nav-side-link">
                <i class="bi bi-database-fill"></i>
                <span>Data Kesehatan</span>
            </a>

            <a href="{{ route('operator.statistik', ['tahun' => $tahunAktif, 'indikator' => $detailTerpilih['indikator']]) }}" class="nav-side-link active">
                <i class="bi bi-bar-chart-line-fill"></i>
                <span>Grafik &amp; Statistik</span>
            </a>

            <div class="sidebar-divider"></div>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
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
                        class="btn-menu-garis"
                        onclick="toggleSidebar()"
                        aria-label="Buka atau tutup menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 fw-bold mb-0" style="color: var(--text-navy);">Grafik &amp; Statistik Data Kesehatan</h1>
                    <div class="small text-muted">
                        Kota Pontianak &bull; Penduduk : {{ number_format($jumlahPenduduk, 0, ',', '.') }} &bull; Tahun : {{ $tahunAktif }}
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET" action="{{ route('operator.statistik') }}" id="formFilterGrafik" class="d-flex flex-wrap align-items-center gap-2 m-0">
                    <select name="indikator" id="selectIndikator" class="form-select form-select-sm fw-semibold" style="min-width: 195px;" onchange="submitFilterKeGrafik(this.form)">
                        <option value="semua" {{ ($isPilihSemua ?? false) ? 'selected' : '' }}>Pilih Semua</option>
                        @foreach ($statistikRows as $row)
                            <option value="{{ $row['indikator'] }}" {{ !($isPilihSemua ?? false) && $detailTerpilih['indikator'] === $row['indikator'] ? 'selected' : '' }}>
                                {{ $row['indikator'] }}
                            </option>
                        @endforeach
                    </select>

                    <div class="input-group input-group-sm" style="width: auto;">
                        <span class="input-group-text bg-white text-muted">Dari</span>
                        <input type="date" name="tanggal_awal" id="tanggalAwal" value="{{ $tanggalAwal ?? '' }}" class="form-control form-control-sm">
                        <span class="input-group-text bg-white text-muted">s/d</span>
                        <input type="date" name="tanggal_akhir" id="tanggalAkhir" value="{{ $tanggalAkhir ?? '' }}" class="form-control form-control-sm">
                    </div>

                    <div class="btn-group btn-group-sm" role="group" aria-label="Preset Triwulan">
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulan(1)">TW I</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulan(2)">TW II</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulan(3)">TW III</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setTriwulan(4)">TW IV</button>
                    </div>

                    <button type="submit" class="btn btn-outline-primary btn-sm fw-semibold">
                        <i class="bi bi-funnel"></i> Terapkan
                    </button>

                    @if (!empty($tanggalAwal) || !empty($tanggalAkhir))
                        <a href="{{ route('operator.statistik', ['tahun' => $tahunAktif, 'indikator' => $detailTerpilih['indikator']]) }}#bagianGrafik"
                        class="btn btn-light border btn-sm">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </header>

        <main class="content-area">
            <div class="row g-3 mb-3">
                <div class="col-lg-4">
                    <div class="panel-card p-3 p-md-4 h-100 text-center d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">
                                Indikator Terpilih
                            </span>
                            <h2 class="h5 fw-bold mb-1" style="color: var(--text-navy);">{{ $detailTerpilih['indikator'] }}</h2>
                            <div class="small text-muted">Formula: {{ $detailTerpilih['formula'] ?: '-' }}</div>
                        </div>

                        <div class="ring-persen-box"
                             style="background: conic-gradient(#1d6fe8 {{ $persenVisual * 3.6 }}deg, #e2e8f0 0deg);">
                            <div class="ring-persen-inner shadow-sm">
                                <div class="h4 fw-bold mb-0" style="color: var(--text-navy);">
                                    {{ number_format($detailTerpilih['persen'], 2, ',', '.') }}%
                                </div>
                                <div style="font-size: 0.7rem;" class="text-muted">thd Penduduk</div>
                            </div>
                        </div>

                        <div class="row g-2 text-start border-top pt-3 mt-1 small">
                            <div class="col-4">
                                <div class="text-muted">Laki-laki</div>
                                <div class="fw-bold">{{ number_format($detailTerpilih['laki'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted">Perempuan</div>
                                <div class="fw-bold">{{ number_format($detailTerpilih['perempuan'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted">Jumlah</div>
                                <div class="fw-bold text-primary">{{ number_format($detailTerpilih['jumlah'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="panel-card p-3 p-md-4 h-100">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div>
                                <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);">
                                    Grafik Rincian {{ $detailTerpilih['indikator'] }} (Tahun {{ $tahunAktif }})
                                </h2>
                                <div class="small text-muted">
                                    Terakhir diperbarui: {{ $detailTerpilih['diperbarui'] }} &bull; Sumber data input terbaru
                                </div>
                            </div>
                            <span class="badge {{ $detailTerpilih['ada_data'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                {{ $detailTerpilih['ada_data'] ? 'Data Terisi' : 'Belum Ada Input' }}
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
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);">
                        Grafik Perkembangan {{ $detailTerpilih['indikator'] }} (Tahun {{ $tahunAktif }})
                    </h2>
                    <div class="small text-muted">Otomatis mengikuti pembaruan data yang tersimpan di sistem</div>
                </div>
                <div class="chart-box-tren">
                    <canvas id="chartTrenIndikator"></canvas>
                </div>
            </div>

            <div class="panel-card p-3 p-md-4 mb-3">
                <div class="mb-2">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);">
                        Perbandingan Antar Triwulan — {{ $detailTerpilih['indikator'] }} (Tahun {{ $tahunAktif }})
                    </h2>
                    <div class="small text-muted">Perbandingan capaian sasaran per triwulan (TW I s/d TW IV)</div>
                </div>
                <div class="chart-box-tren">
                    <canvas id="chartPerbandinganTw"></canvas>
                </div>
            </div>

            <div class="panel-card p-3 p-md-4">
                <div class="mb-2">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);">
                        Perbandingan Seluruh Indikator SPM (Tahun {{ $tahunAktif }})
                    </h2>
                    <div class="small text-muted">Total seluruh sasaran terinput: {{ number_format($totalJumlah, 0, ',', '.') }} ({{ number_format($totalPersen, 2, ',', '.') }}% thd penduduk)</div>
                </div>
                <div class="chart-box-semua">
                    <canvas id="chartSemuaIndikator"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        const detailTerpilih = @json($detailTerpilih);
        const trenLabels = @json($trenLabels);
        const trenJumlah = @json($trenJumlah);
        const perbandinganTw = @json($perbandinganTw ?? []);
        const semuaIndikator = @json($statistikRows->pluck('indikator'));
        const semuaJumlah = @json($statistikRows->pluck('jumlah'));

        const SIDEBAR_COLLAPSED_KEY = 'spm_chart_sidebar_collapsed';

        if (window.innerWidth >= 992 && sessionStorage.getItem(SIDEBAR_COLLAPSED_KEY) === '1') {
            document.body.classList.add('sidebar-collapsed');
        }

        const ctxKategori = document.getElementById('chartKategoriIndikator');
        if (ctxKategori) {
            new Chart(ctxKategori, {
                type: 'bar',
                data: {
                    labels: ['Laki-laki', 'Perempuan', 'Total Sasaran'],
                    datasets: [{
                        label: detailTerpilih.indikator,
                        data: [
                            Number(detailTerpilih.laki || 0),
                            Number(detailTerpilih.perempuan || 0),
                            Number(detailTerpilih.jumlah || 0)
                        ],
                        backgroundColor: ['#1d6fe8', '#ec4899', '#0ea5e9'],
                        borderRadius: 8,
                        maxBarThickness: 90
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.label}: ${Number(ctx.parsed.y ?? 0).toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (val) => Number(val).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        const ctxTren = document.getElementById('chartTrenIndikator');
        if (ctxTren) {
            new Chart(ctxTren, {
                type: 'line',
                data: {
                    labels: trenLabels,
                    datasets: [{
                        label: `Jumlah ${detailTerpilih.indikator}`,
                        data: trenJumlah,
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
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${Number(ctx.parsed.y ?? 0).toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (val) => Number(val).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        const ctxTw = document.getElementById('chartPerbandinganTw');
        if (ctxTw) {
            new Chart(ctxTw, {
                type: 'bar',
                data: {
                    labels: ['TW I', 'TW II', 'TW III', 'TW IV'],
                    datasets: [{
                        label: `Jumlah ${detailTerpilih.indikator}`,
                        data: [
                            Number(perbandinganTw['TW I'] ?? perbandinganTw[0] ?? 0),
                            Number(perbandinganTw['TW II'] ?? perbandinganTw[1] ?? 0),
                            Number(perbandinganTw['TW III'] ?? perbandinganTw[2] ?? 0),
                            Number(perbandinganTw['TW IV'] ?? perbandinganTw[3] ?? 0)
                        ],
                        backgroundColor: ['#0b2c5d', '#1d6fe8', '#0ea5e9', '#38bdf8'],
                        borderRadius: 8,
                        maxBarThickness: 85
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${Number(ctx.parsed.y ?? 0).toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (val) => Number(val).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        const ctxSemua = document.getElementById('chartSemuaIndikator');
        if (ctxSemua) {
            new Chart(ctxSemua, {
                type: 'bar',
                data: {
                    labels: semuaIndikator,
                    datasets: [{
                        label: 'Jumlah Sasaran',
                        data: semuaJumlah,
                        backgroundColor: '#0b2c5d',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `Jumlah: ${Number(ctx.parsed.y ?? 0).toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (val) => Number(val).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        function attachHashGrafik(form) {
            if (!form) return;
            const actionUrl = new URL(form.action, window.location.origin);
            actionUrl.hash = 'bagianGrafik';
            form.action = actionUrl.toString();
        }

        function submitFilterKeGrafik(form) {
            if (!form) return;
            attachHashGrafik(form);
            form.submit();
        }

        function setTriwulan(tw) {
            const awalInput = document.querySelector('[name="tanggal_awal"]');
            const akhirInput = document.querySelector('[name="tanggal_akhir"]');
            const tahunInput = document.querySelector('[name="tahun"]');
            const form = awalInput?.closest('form') || document.querySelector('form[action*="statistik"]');

            const tahun = tahunInput?.value || @json($tahun);

            const rentang = {
                1: { awal: `${tahun}-01-01`, akhir: `${tahun}-03-31` },
                2: { awal: `${tahun}-04-01`, akhir: `${tahun}-06-30` },
                3: { awal: `${tahun}-07-01`, akhir: `${tahun}-09-30` },
                4: { awal: `${tahun}-10-01`, akhir: `${tahun}-12-31` },
            };

            const target = rentang[tw];
            if (!target || !awalInput || !akhirInput) return;

            awalInput.value = target.awal;
            akhirInput.value = target.akhir;

            if (form) {
                submitFilterKeGrafik(form);
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarMenu');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (window.innerWidth >= 992) {
                const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                sessionStorage.setItem(SIDEBAR_COLLAPSED_KEY, isCollapsed ? '1' : '0');
            } else {
                sidebar?.classList.toggle('show');
                backdrop?.classList.toggle('show');
            }
        }

        function scrollKeGrafikPerkembangan(smooth = true) {
            const targetGrafik = document.getElementById('bagianGrafik');
            const topbar = document.querySelector('.topbar');
            if (!targetGrafik) return;

            const topbarHeight = topbar ? topbar.getBoundingClientRect().height : 84;
            const targetTop = targetGrafik.getBoundingClientRect().top + window.scrollY - topbarHeight - 16;

            window.scrollTo({
                top: Math.max(0, targetTop),
                behavior: smooth ? 'smooth' : 'auto'
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const formGrafik = document.getElementById('formFilterGrafik');

            if (formGrafik) {
                formGrafik.addEventListener('submit', function () {
                    attachHashGrafik(this);
                });
            }

            if (window.location.hash === '#bagianGrafik') {
                setTimeout(() => {
                    scrollKeGrafikPerkembangan(true);
                }, 180);
            }
        });
    </script>
</body>
</html>