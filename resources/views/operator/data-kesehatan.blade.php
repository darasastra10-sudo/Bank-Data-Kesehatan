<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kesehatan - Bank Data Kesehatan Kota Pontianak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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

        /* Toggle collapse sidebar di layar desktop (>= 992px) */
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

        .data-table th {
            background-color: #0b2c5d;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.82rem;
            vertical-align: middle;
            white-space: nowrap;
        }

        .data-table td {
            vertical-align: middle;
            font-size: 0.85rem;
            font-variant-numeric: tabular-nums;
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

        .search-data-group {
            border-radius: 0.375rem;
        }

        .search-data-group .form-control,
        .search-data-group .btn {
            border-color: #ced4da;
        }

        .search-data-group .form-control:focus {
            border-color: #86b7fe;
            box-shadow: none;
        }

        .search-data-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.18);
        }

        .search-data-group:focus-within .form-control,
        .search-data-group:focus-within .btn {
            border-color: #86b7fe;
        }
    </style>
</head>
<body>
    @php
        $tahunAktif = (int) ($tahun ?? now()->year);
        $bulanAktif = max(1, min(4, (int) ($bulan ?? ceil(now()->month / 3))));
        $jumlahPenduduk = $jumlahPenduduk ?? null;
        $namaOperator = $user->name ?? 'Operator Bidang 1';
        $bidangOperator = $user->bidang->nama ?? 'Bidang SPM';

        $daftarTriwulan = [
            1 => 'TW 1',
            2 => 'TW 2',
            3 => 'TW 3',
            4 => 'TW 4',
        ];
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

            <a href="{{ route('operator.data-kesehatan', ['tahun' => $tahunAktif]) }}" class="nav-side-link active">
                <i class="bi bi-database-fill"></i>
                <span>Data Kesehatan</span>
            </a>

            <a href="{{ route('operator.statistik', ['tahun' => $tahunAktif ?? now()->year]) }}"
               class="nav-side-link {{ request()->routeIs('operator.statistik') ? 'active' : '' }}">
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
                    <h1 class="h5 fw-bold mb-0" style="color: var(--text-navy);">Data Kesehatan Sudah Diinput</h1>
                    <div class="small text-muted">
                        Kota : KOTA PONTIANAK &bull; Jumlah Penduduk : {{ number_format($jumlahPenduduk, 0, ',', '.') }} &bull; Tahun : {{ $tahunAktif }}
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('operator.spm.edit', ['tahun' => $tahunAktif, 'bulan' => $bulanAktif]) }}"
                   class="btn btn-outline-primary btn-sm fw-semibold d-inline-flex align-items-center gap-1">
                    <i class="bi bi-pencil-square"></i>
                    <span>Edit Data</span>
                </a>

                <a href="{{ route('operator.spm', ['tahun' => $tahunAktif, 'bulan' => $bulanAktif]) }}"
                   class="btn btn-primary btn-sm fw-semibold d-inline-flex align-items-center gap-1">
                    <i class="bi bi-plus-circle"></i>
                    <span>Input Data</span>
                </a>
            </div>
        </header>

        <main class="content-area">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <div class="panel-card p-3 p-md-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0" style="color: var(--text-navy);">
                            Rekap Data Indikator SPM — {{ $daftarTriwulan[$bulanAktif] ?? ('TW ' . $bulanAktif) }} {{ $tahunAktif }}
                        </h2>
                        <div class="small text-muted" id="infoJumlahIndikator">
                            Menampilkan {{ $dataKesehatan->count() }} indikator terinput
                        </div>
                    </div>

                    <form method="GET" action="{{ route('operator.data-kesehatan') }}" class="d-flex flex-wrap align-items-center gap-2 m-0">
                        <select name="bulan" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                            @foreach (($daftarTriwulan ?? [1 => 'TW 1', 2 => 'TW 2', 3 => 'TW 3', 4 => 'TW 4']) as $angkaTw => $labelTw)
                                <option value="{{ $angkaTw }}" {{ (int) ($bulanAktif ?? $bulan ?? 1) === (int) $angkaTw ? 'selected' : '' }}>
                                    {{ $labelTw }}
                                </option>
                            @endforeach
                        </select>

                        <input type="number"
                               name="tahun"
                               value="{{ $tahunAktif }}"
                               step="1"
                               class="form-control form-control-sm"
                               style="width: 92px;"
                               aria-label="Filter Tahun"
                               onchange="if(this.value) this.form.submit()"
                               onkeydown="if(event.key === 'Enter'){ event.preventDefault(); if(this.value) this.form.submit(); }">

                        <div class="input-group input-group-sm" style="width: 245px;">
                            <input type="text"
                                   id="inputCariData"
                                   name="cari"
                                   value="{{ $cari ?? '' }}"
                                   class="form-control shadow-none"
                                   placeholder="Cari indikator / formula..."
                                   autoComplete="off">
                            <button type="submit" class="btn btn-outline-secondary" aria-label="Cari">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover data-table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 52px;">No</th>
                                <th>Sasaran Program / Indikator</th>
                                <th>Formula</th>
                                <th class="text-end">Laki-laki</th>
                                <th class="text-end">Perempuan</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">% thd Pddk</th>
                                <th class="text-nowrap">Waktu Input / Update</th>
                            </tr>
                        </thead>
                        <tbody id="bodyDataKesehatan">
                            @forelse ($dataKesehatan as $i => $row)
                                @php
                                    $indikator  = is_array($row) ? ($row['indikator'] ?? '-') : ($row->indikator ?? '-');
                                    $formula    = is_array($row) ? ($row['formula'] ?? '') : ($row->formula ?? '');

                                    $rawLaki    = is_array($row) ? ($row['laki'] ?? null) : ($row->laki ?? $row->laki_laki ?? null);
                                    $rawPeremp  = is_array($row) ? ($row['perempuan'] ?? null) : ($row->perempuan ?? null);
                                    $rawJumlah  = is_array($row) ? ($row['jumlah'] ?? null) : ($row->jumlah ?? null);
                                    $rawPersen  = is_array($row) ? ($row['persen'] ?? null) : ($row->persen ?? null);
                                    $diperbarui = is_array($row) ? ($row['diperbarui'] ?? '') : ($row->diperbarui ?? '');

                                    $hasAngka   = !is_null($rawLaki) || !is_null($rawPeremp) || !is_null($rawJumlah);
                                    $laki       = $hasAngka ? (int) ($rawLaki ?? 0) : null;
                                    $perempuan  = $hasAngka ? (int) ($rawPeremp ?? 0) : null;
                                    $jumlah     = $hasAngka ? (int) ($rawJumlah ?? (($laki ?? 0) + ($perempuan ?? 0))) : null;
                                    $persen     = (!is_null($jumlah) && !is_null($rawPersen)) ? (float) $rawPersen : null;

                                    $attrLaki   = $laki ?? 0;
                                    $attrPeremp = $perempuan ?? 0;
                                    $attrJumlah = $jumlah ?? 0;
                                @endphp
                                <tr class="row-data-kesehatan"
                                    data-laki="{{ $attrLaki }}"
                                    data-perempuan="{{ $attrPeremp }}"
                                    data-jumlah="{{ $attrJumlah }}">
                                    <td class="text-center text-muted fw-semibold col-no">{{ $i + 1 }}</td>
                                    <td class="fw-semibold col-indikator">{{ $indikator }}</td>
                                    <td class="col-formula">{{ $formula }}</td>
                                    <td class="text-end">{{ !is_null($laki) ? number_format($laki, 0, ',', '.') : '' }}</td>
                                    <td class="text-end">{{ !is_null($perempuan) ? number_format($perempuan, 0, ',', '.') : '' }}</td>
                                    <td class="text-end fw-semibold">{{ !is_null($jumlah) ? number_format($jumlah, 0, ',', '.') : '' }}</td>
                                    <td class="text-end">{{ !is_null($persen) ? number_format($persen, 2, ',', '.') : '' }}</td>
                                    <td class="small text-muted text-nowrap">{{ $diperbarui }}</td>
                                </tr>
                            @empty
                                <tr id="rowKosongAwal">
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada data indikator SPM yang diinput untuk periode <strong>{{ $daftarTriwulan[$bulanAktif] ?? ('TW ' . $bulanAktif) }} {{ $tahunAktif }}</strong>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($dataKesehatan->isNotEmpty())
                            <tfoot id="footDataKesehatan">
                                <tr class="table-light fw-bold">
                                    <td colspan="3" class="text-end">Total Keseluruhan</td>
                                    <td class="text-end">{{ number_format($totalLaki ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($totalPerempuan ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($totalJumlah ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($totalPersen ?? 0, 2, ',', '.') }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarMenu');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (window.innerWidth >= 992) {
                document.body.classList.toggle('sidebar-collapsed');
            } else {
                sidebar?.classList.toggle('show');
                backdrop?.classList.toggle('show');
            }
        }
    </script>
    <script>
    (function () {
        const inputCari = document.getElementById('inputCariData');
        const tbody = document.getElementById('bodyDataKesehatan');
        const tfoot = document.getElementById('footDataKesehatan');
        const infoJumlah = document.getElementById('infoJumlahIndikator');
        const jumlahPenduduk = {{ (int) ($jumlahPenduduk ?? 0) }};

        if (!inputCari || !tbody) return;

        const formatRibuan = (num) => new Intl.NumberFormat('id-ID').format(num);
        const formatDesimal = (num) => new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(num);

        inputCari.closest('form')?.addEventListener('submit', function (e) {
            e.preventDefault();
            filterTabel();
        });

        function filterTabel() {
            const keyword = inputCari.value.trim().toLowerCase();
            const rows = Array.from(tbody.querySelectorAll('tr.row-data-kesehatan'));

            if (rows.length === 0) return;

            let visibleCount = 0;
            let totalLaki = 0;
            let totalPerempuan = 0;
            let totalJumlah = 0;

            rows.forEach((tr) => {
                const indikator = (tr.querySelector('.col-indikator')?.textContent || '').toLowerCase();
                const formula = (tr.querySelector('.col-formula')?.textContent || '').toLowerCase();
                const cocok = keyword === '' || indikator.includes(keyword) || formula.includes(keyword);

                tr.style.display = cocok ? '' : 'none';

                if (cocok) {
                    visibleCount++;
                    const colNo = tr.querySelector('.col-no');
                    if (colNo) colNo.textContent = visibleCount;

                    totalLaki += Number(tr.dataset.laki || 0);
                    totalPerempuan += Number(tr.dataset.perempuan || 0);
                    totalJumlah += Number(tr.dataset.jumlah || 0);
                }
            });

            let rowTidakCocok = document.getElementById('rowTidakCocok');
            if (visibleCount === 0) {
                if (!rowTidakCocok) {
                    rowTidakCocok = document.createElement('tr');
                    rowTidakCocok.id = 'rowTidakCocok';
                    rowTidakCocok.innerHTML = `<td colspan="8" class="text-center text-muted py-4">Tidak ada indikator yang cocok dengan kata kunci pencarian.</td>`;
                    tbody.appendChild(rowTidakCocok);
                }
                rowTidakCocok.style.display = '';
            } else if (rowTidakCocok) {
                rowTidakCocok.style.display = 'none';
            }

            if (infoJumlah) {
                infoJumlah.textContent = `Menampilkan ${visibleCount} indikator terinput`;
            }

            if (tfoot) {
                tfoot.style.display = visibleCount > 0 ? '' : 'none';
                const cells = tfoot.querySelectorAll('td');
                if (cells.length >= 5) {
                    const totalPersen = jumlahPenduduk > 0 ? ((totalJumlah / jumlahPenduduk) * 100) : 0;
                    cells[1].textContent = formatRibuan(totalLaki);
                    cells[2].textContent = formatRibuan(totalPerempuan);
                    cells[3].textContent = formatRibuan(totalJumlah);
                    cells[4].textContent = formatDesimal(totalPersen);
                }
            }
        }

        inputCari.addEventListener('input', filterTabel);

        if (inputCari.value.trim() !== '') {
            filterTabel();
        }
    })();
    </script>
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    @if (session('success'))
        @php
            $isEditAlert = session('aksi_tipe') === 'edit';
        @endphp
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: @json($isEditAlert ? 'Data Berhasil Diperbarui' : 'Data Berhasil Ditambahkan'),
                    text: @json(session('success')),
                    confirmButtonText: 'OK',
                    confirmButtonColor: @json($isEditAlert ? '#0d6efd' : '#198754')
                });
            });
        </script>
    @endif
</body>
</html>