<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Kesehatan P3PL - Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        body {
            background-color: #f4f7fb;
            color: #0f172a;
        }
        .card-soft {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .ring-persen {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            background: conic-gradient(#1d6fe8 0deg, #e2e8f0 0deg);
        }
        .ring-inner {
            width: 114px;
            height: 114px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .chart-box {
            position: relative;
            height: 290px;
        }
        .chart-box-sm {
            position: relative;
            height: 250px;
        }

        @media (max-width: 767.98px) {
        .container.py-4 {
            padding-top: 1rem !important;
            padding-bottom: 1.5rem !important;
        }
        .card-soft {
            padding: 1rem !important;
            border-radius: 12px;
        }
        .ring-persen {
            width: 128px;
            height: 128px;
        }
        .ring-inner {
            width: 96px;
            height: 96px;
        }
        .ring-inner .fs-4 {
            font-size: 1.15rem !important;
        }
        .chart-box {
            height: 230px;
        }
        .chart-box-sm {
            height: 210px;
        }
        .filter-periode-wrap {
            flex-direction: column;
            align-items: stretch !important;
        }
        .filter-periode-wrap input[type="date"] {
            width: 100% !important;
        }
        .filter-periode-wrap .btn-group {
            width: 100%;
        }
        .filter-periode-wrap .btn-group .btn {
            flex: 1;
        }
        .filter-periode-wrap .aksi-periode {
            display: flex;
            gap: 0.5rem;
        }
        .filter-periode-wrap .aksi-periode .btn {
            flex: 1;
        }
    }
    </style>
</head>
<body>
    @php
        $tahunDefault = (int) ($tahunAktif ?? now()->year);
        $jenisDefault = strtolower((string) ($jenisAktif ?? 'tbc'));
        $timkerDefault = (string) ($timkerAktif ?? 'penyakit_menular');
        $dashboardViewerUrl = $dashboardUrl ?? (\Illuminate\Support\Facades\Route::has('viewer.dashboard') ? route('viewer.dashboard') : url('/viewer/dashboard'));
        $logoutAction = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
    @endphp

    <div class="container py-4">
        {{-- Header --}}
        <div class="card-soft p-3 p-md-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-1">Grafik Data Kesehatan P3PL</h4>
                    <div class="text-muted small">Kota Pontianak &bull; Tahun {{ $tahunDefault }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ $dashboardViewerUrl }}" class="btn btn-outline-primary btn-sm px-3">&larr; Dashboard</a>
                    <form method="POST" action="{{ $logoutAction }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm px-3">Logout</button>
                    </form>
                </div>
            </div>

            {{-- Filter Timker, Penyakit Menular, Wilayah, Indikator, Mode Tampilan --}}
            <form id="formFilterP3pl" class="row g-2 align-items-end">
                <div class="col-12 col-md-4 col-lg-2">
                    <label for="selectTimker" class="form-label small fw-semibold mb-1">Timker</label>
                    <select id="selectTimker" class="form-select form-select-sm">
                        <option value="penyakit_menular" {{ $timkerDefault === 'penyakit_menular' ? 'selected' : '' }}>Penyakit Menular</option>
                        <option value="surveilans_imunisasi" {{ $timkerDefault === 'surveilans_imunisasi' ? 'selected' : '' }}>Surveilans dan Imunisasi</option>
                        <option value="pengembangan_inovasi_ttg" {{ $timkerDefault === 'pengembangan_inovasi_ttg' ? 'selected' : '' }}>Pengembangan Inovasi/Teknologi Tepat Guna</option>
                        <option value="penyehatan_lingkungan" {{ $timkerDefault === 'penyehatan_lingkungan' ? 'selected' : '' }}>Penyehatan Lingkungan</option>
                        <option value="penyakit_tidak_menular" {{ $timkerDefault === 'penyakit_tidak_menular' ? 'selected' : '' }}>Penyakit Tidak Menular</option>
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-2" id="wrapPenyakitMenular">
                    <label for="selectPenyakitMenular" class="form-label small fw-semibold mb-1">Penyakit Menular</label>
                    <select id="selectPenyakitMenular" class="form-select form-select-sm">
                        <option value="tbc">TBC</option>
                        <option value="dbd">DBD</option>
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <label for="selectWilayahP3pl" class="form-label small fw-semibold mb-1">Cakupan Wilayah</label>
                    <select id="selectWilayahP3pl" class="form-select form-select-sm">
                        <option value="ALL">Pontianak Kota (Semua Fasyankes)</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <label for="selectIndikatorP3pl" class="form-label small fw-semibold mb-1">Indikator</label>
                    <select id="selectIndikatorP3pl" class="form-select form-select-sm">
                        <option value="pelayanan_standar">% Pelayanan Sesuai Standar</option>
                        <option value="penemuan_kasus">Cakupan Penemuan Kasus (%)</option>
                        <option value="pengobatan_so">Rasio Pengobatan Mulai Obati</option>
                        <option value="cakupan_tpt">Rasio TPT / Kontak</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 col-lg-2">
                    <label for="selectModeTampilan" class="form-label small fw-semibold mb-1">Tampilan Nilai</label>
                    <select id="selectModeTampilan" class="form-select form-select-sm">
                        <option value="persen">Persentase / Rasio</option>
                        <option value="total">Jumlah / Total</option>
                    </select>
                </div>

                {{-- Rentang Tanggal & Triwulan per 3 Bulan --}}
                <div class="col-12 pt-2">
                    <div class="d-flex flex-wrap align-items-center gap-2 filter-periode-wrap">
                        <span class="small text-muted">Dari</span>
                        <input type="date" id="tanggalAwal" class="form-control form-control-sm" style="width: auto;">
                        <span class="small text-muted">s/d</span>
                        <input type="date" id="tanggalAkhir" class="form-control form-control-sm" style="width: auto;">

                        <div class="btn-group btn-group-sm" role="group" aria-label="Triwulan">
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanP3pl(1)">TW I</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanP3pl(2)">TW II</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanP3pl(3)">TW III</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setTriwulanP3pl(4)">TW IV</button>
                        </div>

                        <div class="aksi-periode d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm px-3">Terapkan</button>
                            <button type="button" id="btnResetRentangP3pl" class="btn btn-light border btn-sm px-3">Reset</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Ringkasan & Rincian --}}
        <div class="row g-3 mb-3">
            <div class="col-12 col-lg-4">
                <div class="card-soft p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <h6 class="fw-bold mb-1" id="judulIndikatorKartu">% Pelayanan Sesuai Standar</h6>
                            <span id="badgeStatusData" class="badge bg-secondary-subtle text-secondary border">Belum Ada Input</span>
                        </div>
                        <div class="small text-muted mb-3" id="formulaIndikatorKartu">Formula: -</div>
                    </div>

                    <div class="ring-persen my-2" id="ringPersenBox">
                        <div class="ring-inner">
                            <div class="fs-4 fw-bold" id="nilaiUtamaGrafik">0,0%</div>
                            <div class="small text-muted" id="subNilaiGrafik">standar</div>
                        </div>
                    </div>

                    <div class="row text-center g-2 mt-3 pt-2 border-top small">
                        <div class="col-4">
                            <div class="text-muted" id="labelStat1">Stat 1</div>
                            <div class="fw-bold" id="valStat1">0</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted" id="labelStat2">Stat 2</div>
                            <div class="fw-bold" id="valStat2">0</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted" id="labelStat3">Stat 3</div>
                            <div class="fw-bold" id="valStat3">0</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                <div class="card-soft p-4 h-100">
                    <h6 class="fw-bold mb-3" id="judulRincianGrafik">Grafik Rincian Indikator</h6>
                    <div class="chart-box">
                        <canvas id="chartKategoriIndikator"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tren Bulanan & Perbandingan Triwulan (3 Bulan) --}}
        <div class="row g-3 mb-3">
            <div class="col-12 col-lg-7">
                <div class="card-soft p-4 h-100">
                    <h6 class="fw-bold mb-3" id="judulTrenGrafik">Grafik Perkembangan Bulanan</h6>
                    <div class="chart-box-sm">
                        <canvas id="chartTrenIndikator"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="card-soft p-4 h-100">
                    <h6 class="fw-bold mb-3" id="judulTwGrafik">Perbandingan Antar Triwulan (3 Bulan)</h6>
                    <div class="chart-box-sm">
                        <canvas id="chartPerbandinganTw"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Akumulasi Seluruh Komponen --}}
        <div class="card-soft p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Akumulasi Komponen Data</h6>
                    <div class="small text-muted" id="subSemuaIndikator">-</div>
                </div>
                <div class="small text-muted" id="infoUpdateGrafik">-</div>
            </div>
            <div class="chart-box-sm">
                <canvas id="chartSemuaIndikator"></canvas>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const urlParams = new URLSearchParams(window.location.search);
            const tahun = parseInt(urlParams.get('tahun') || '{{ $tahunDefault }}', 10) || {{ $tahunDefault }};

            const elTimker = document.getElementById('selectTimker');
            const elPenyakit = document.getElementById('selectPenyakitMenular');
            const wrapPenyakit = document.getElementById('wrapPenyakitMenular');
            const elWilayah = document.getElementById('selectWilayahP3pl');
            const elIndikator = document.getElementById('selectIndikatorP3pl');
            const elMode = document.getElementById('selectModeTampilan');
            const elAwal = document.getElementById('tanggalAwal');
            const elAkhir = document.getElementById('tanggalAkhir');
            const formFilter = document.getElementById('formFilterP3pl');
            const btnReset = document.getElementById('btnResetRentangP3pl');

            const initialJenis = (urlParams.get('jenis') || '{{ $jenisDefault }}').toLowerCase();
            if (elPenyakit && ['tbc', 'dbd'].includes(initialJenis)) {
                elPenyakit.value = initialJenis;
            }

            const namaBulan = {
                '01': 'Jan', '02': 'Feb', '03': 'Mar', '04': 'Apr',
                '05': 'Mei', '06': 'Jun', '07': 'Jul', '08': 'Ags',
                '09': 'Sep', '10': 'Okt', '11': 'Nov', '12': 'Des'
            };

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

            function getActiveDatasetKey() {
                const timker = elTimker?.value || 'penyakit_menular';
                if (timker === 'penyakit_menular') {
                    return (elPenyakit?.value || 'tbc').toLowerCase();
                }
                return `${timker}`;
            }

            function sinkronVisibilitasPenyakit() {
                const isPm = (elTimker?.value || 'penyakit_menular') === 'penyakit_menular';
                wrapPenyakit?.classList.toggle('d-none', !isPm);
            }

            function ambilRentangTanggal() {
                const awalVal = elAwal?.value || `${tahun}-01-01`;
                const akhirVal = elAkhir?.value || `${tahun}-12-31`;

                let tglAwal = new Date(awalVal + 'T00:00:00');
                let tglAkhir = new Date(akhirVal + 'T23:59:59');

                if (tglAwal > tglAkhir) {
                    const tmp = tglAwal;
                    tglAwal = new Date(akhirVal + 'T00:00:00');
                    tglAkhir = new Date(awalVal + 'T23:59:59');
                }

                const bulanDalamRentang = [];
                for (let m = 1; m <= 12; m++) {
                    const mm = String(m).padStart(2, '0');
                    const awalBulan = new Date(`${tahun}-${mm}-01T00:00:00`);
                    const akhirBulan = new Date(tahun, m, 0, 23, 59, 59);
                    if (akhirBulan >= tglAwal && awalBulan <= tglAkhir) {
                        bulanDalamRentang.push(mm);
                    }
                }

                return { tglAwal, tglAkhir, bulanDalamRentang };
            }

            function bacaRawBulan(datasetKey, mm) {
                const mInt = String(parseInt(mm, 10)); // contoh: '12' atau '1'
                const kandidatBulan = [...new Set([String(mm).padStart(2, '0'), mInt])];

                for (const bKey of kandidatBulan) {
                    const rekapKey = `p3pl_pm_rekap_${datasetKey}_${tahun}_${bKey}`;
                    const inputKey = `p3pl_pm_input_${datasetKey}_${tahun}_${bKey}`;

                    try {
                        const rawRekap = localStorage.getItem(rekapKey);
                        if (rawRekap) {
                            const parsed = JSON.parse(rawRekap);
                            if (parsed && Array.isArray(parsed.rows) && parsed.rows.length > 0) {
                                return {
                                    rows: parsed.rows,
                                    summaries: parsed.summaries || {},
                                    updatedAt: parsed.updated_at || '',
                                    adaData: true,
                                };
                            }
                        }
                        const rawInput = localStorage.getItem(inputKey);
                        if (rawInput) {
                            const rows = JSON.parse(rawInput);
                            if (Array.isArray(rows) && rows.length > 0) {
                                return {
                                    rows,
                                    summaries: {},
                                    updatedAt: 'Dari input lokal',
                                    adaData: true,
                                };
                            }
                        }
                    } catch (e) {}
                }

                return { rows: [], summaries: {}, updatedAt: '', adaData: false };
            }

            function refreshPilihanWilayah(datasetKey, bulanList) {
                if (!elWilayah) return;
                const prevVal = elWilayah.value || 'ALL';
                const faskesSet = new Set();

                bulanList.forEach((mm) => {
                    const raw = bacaRawBulan(datasetKey, mm);
                    raw.rows.forEach((r) => {
                        const nama = (r.fasyankes || '').trim();
                        if (nama) faskesSet.add(nama);
                    });
                });

                elWilayah.innerHTML = '';
                const optKota = document.createElement('option');
                optKota.value = 'ALL';
                optKota.textContent = 'Pontianak Kota (Semua Fasyankes)';
                elWilayah.appendChild(optKota);

                [...faskesSet].sort((a, b) => a.localeCompare(b, 'id')).forEach((nama) => {
                    const opt = document.createElement('option');
                    opt.value = nama;
                    opt.textContent = nama;
                    elWilayah.appendChild(opt);
                });

                if ([...elWilayah.options].some((o) => o.value === prevVal)) {
                    elWilayah.value = prevVal;
                } else {
                    elWilayah.value = 'ALL';
                }
            }

            function ambilDataBulanP3pl(datasetKey, mm, wilayahVal) {
                const raw = bacaRawBulan(datasetKey, mm);
                const targetWilayah = (wilayahVal || 'ALL').trim().toLowerCase();

                const rowsFiltered = targetWilayah === 'all'
                    ? raw.rows
                    : raw.rows.filter((r) => (r.fasyankes || '').trim().toLowerCase() === targetWilayah);

                let k1 = 0, k2_l = 0, k2_p = 0, k2_lp = 0, k3 = 0, k4 = 0;
                rowsFiltered.forEach((r) => {
                    const v1 = toInt(r.k1);
                    const v2l = toInt(r.k2_l);
                    const v2p = toInt(r.k2_p);
                    const v2lp = v2l + v2p;
                    const v3 = toInt(r.k3);
                    const v4 = toInt(r.k4);

                    k1 += v1;
                    k2_l += v2l;
                    k2_p += v2p;
                    k2_lp += v2lp;
                    k3 += v3;
                    k4 += v4;
                });

                const sasaranTerduga = targetWilayah === 'all' ? toInt(raw.summaries.sasaran_terduga) : 0;
                const insiden = targetWilayah === 'all' ? toInt(raw.summaries.insiden) : 0;
                const kasusSo = targetWilayah === 'all' ? toInt(raw.summaries.kasus_so) : 0;
                const kontakTpt = targetWilayah === 'all' ? toInt(raw.summaries.kontak_tpt) : 0;

                return {
                    bulan: mm,
                    label: `${namaBulan[mm]} ${tahun}`,
                    adaData: raw.adaData && rowsFiltered.length > 0,
                    updatedAt: raw.updatedAt,
                    k1, k2_l, k2_p, k2_lp, k3, k4,
                    sasaranTerduga,
                    insiden,
                    kasusSo,
                    kontakTpt,
                };
            }

            function hitungNilaiIndikator(indikator, mode, agg) {
                const isTotal = mode === 'total';

                if (indikator === 'penemuan_kasus') {
                    return {
                        judul: isTotal ? 'Jumlah Penemuan Kasus (L+P)' : 'Cakupan Penemuan Kasus (%)',
                        formula: isTotal
                            ? 'Akumulasi Kasus Laki-laki + Perempuan pada rentang terpilih'
                            : '(Total Laki-laki + Perempuan / Perkiraan Insiden) x 100',
                        tampilanUtama: isTotal ? String(agg.k2_lp) : formatPersen(agg.k2_lp, agg.insiden),
                        persenVisual: isTotal
                            ? Math.min(100, agg.k2_lp > 0 ? 100 : 0)
                            : (agg.insiden > 0 ? Math.min(100, Math.max(0, (agg.k2_lp / agg.insiden) * 100)) : 0),
                        subRing: isTotal ? 'total kasus' : 'thd insiden',
                        stat1: ['Laki-laki', agg.k2_l],
                        stat2: ['Perempuan', agg.k2_p],
                        stat3: ['Total L+P', agg.k2_lp],
                        rincianLabel: ['Laki-laki', 'Perempuan', 'Total L+P', 'Perkiraan Insiden'],
                        rincianNilai: [agg.k2_l, agg.k2_p, agg.k2_lp, agg.insiden],
                        rincianWarna: ['#1d6fe8', '#ec4899', '#0ea5e9', '#64748b'],
                        trenNilai: (d) => d.k2_lp,
                        labelTren: 'Total Kasus (L+P)',
                    };
                }

                if (indikator === 'pengobatan_so') {
                    const rasio = agg.kasusSo > 0 ? agg.k3 / agg.kasusSo : 0;
                    return {
                        judul: isTotal ? 'Jumlah Mulai Pengobatan' : 'Rasio Pengobatan Mulai Obati',
                        formula: isTotal
                            ? 'Akumulasi kasus memulai pengobatan pada rentang terpilih'
                            : 'Kasus Mulai Pengobatan / Sasaran Kasus',
                        tampilanUtama: isTotal ? String(agg.k3) : formatRasio(agg.k3, agg.kasusSo),
                        persenVisual: isTotal
                            ? Math.min(100, agg.k3 > 0 ? 100 : 0)
                            : Math.min(100, Math.max(0, rasio * 100)),
                        subRing: isTotal ? 'total obati' : 'rasio',
                        stat1: ['Mulai Obati', agg.k3],
                        stat2: ['Sasaran', agg.kasusSo],
                        stat3: ['Rasio', formatRasio(agg.k3, agg.kasusSo)],
                        rincianLabel: ['Mulai Obati', 'Sasaran'],
                        rincianNilai: [agg.k3, agg.kasusSo],
                        rincianWarna: ['#1d6fe8', '#0b2c5d'],
                        trenNilai: (d) => d.k3,
                        labelTren: 'Jumlah Mulai Pengobatan',
                    };
                }

                if (indikator === 'cakupan_tpt') {
                    const rasio = agg.kontakTpt > 0 ? agg.k4 / agg.kontakTpt : 0;
                    return {
                        judul: isTotal ? 'Jumlah Kontak Dapat TPT' : 'Rasio Cakupan TPT',
                        formula: isTotal
                            ? 'Akumulasi kontak mendapat TPT pada rentang terpilih'
                            : 'Kontak Mendapat TPT / Perkiraan Kontak',
                        tampilanUtama: isTotal ? String(agg.k4) : formatRasio(agg.k4, agg.kontakTpt),
                        persenVisual: isTotal
                            ? Math.min(100, agg.k4 > 0 ? 100 : 0)
                            : Math.min(100, Math.max(0, rasio * 100)),
                        subRing: isTotal ? 'total TPT' : 'rasio TPT',
                        stat1: ['Dapat TPT', agg.k4],
                        stat2: ['Perkiraan', agg.kontakTpt],
                        stat3: ['Rasio', formatRasio(agg.k4, agg.kontakTpt)],
                        rincianLabel: ['Dapat TPT', 'Perkiraan'],
                        rincianNilai: [agg.k4, agg.kontakTpt],
                        rincianWarna: ['#0ea5e9', '#0b2c5d'],
                        trenNilai: (d) => d.k4,
                        labelTren: 'Jumlah Kontak Dapat TPT',
                    };
                }

                const pembagiStandar = agg.sasaranTerduga > 0 ? agg.sasaranTerduga : agg.k1;
                return {
                    judul: isTotal ? 'Jumlah Terduga Sesuai Standar' : '% Pelayanan Sesuai Standar',
                    formula: isTotal
                        ? 'Akumulasi jumlah terduga sesuai standar pada rentang terpilih'
                        : '(Total Terduga Sesuai Standar / Sasaran Terduga) x 100',
                    tampilanUtama: isTotal ? String(agg.k1) : formatPersen(agg.k1, pembagiStandar),
                    persenVisual: isTotal
                        ? Math.min(100, agg.k1 > 0 ? 100 : 0)
                        : (pembagiStandar > 0 ? Math.min(100, Math.max(0, (agg.k1 / pembagiStandar) * 100)) : 0),
                    subRing: isTotal ? 'total terduga' : 'standar',
                    stat1: ['Terduga Standar', agg.k1],
                    stat2: ['Sasaran / Baris', pembagiStandar],
                    stat3: ['Kasus L+P', agg.k2_lp],
                    rincianLabel: ['Terduga Standar', 'Sasaran / Baris', 'Kasus Laki-laki', 'Kasus Perempuan'],
                    rincianNilai: [agg.k1, pembagiStandar, agg.k2_l, agg.k2_p],
                    rincianWarna: ['#1d6fe8', '#0ea5e9', '#38bdf8', '#ec4899'],
                    trenNilai: (d) => d.k1,
                    labelTren: 'Jumlah Terduga Sesuai Standar',
                };
            }

            let chartKategori = null;
            let chartTren = null;
            let chartTw = null;
            let chartSemua = null;

            function renderSemuaGrafikP3pl() {
                sinkronVisibilitasPenyakit();
                const isMobile = window.innerWidth < 768;
                const datasetKey = getActiveDatasetKey();
                const indikator = elIndikator?.value || 'pelayanan_standar';
                const mode = elMode?.value || 'persen';
                const { tglAwal, tglAkhir, bulanDalamRentang } = ambilRentangTanggal();
                const listBulan = bulanDalamRentang.length > 0 ? bulanDalamRentang : ['01'];

                const semuaBulanTahunAngka = Array.from({ length: 12 }, (_, i) => String(i + 1).padStart(2, '0'));
                refreshPilihanWilayah(datasetKey, semuaBulanTahunAngka);
                const wilayahVal = elWilayah?.value || 'ALL';

                const semuaBulanTahun = semuaBulanTahunAngka.map((mm) =>
                    ambilDataBulanP3pl(datasetKey, mm, wilayahVal)
                );
                const dataRentang = listBulan.map((mm) =>
                    ambilDataBulanP3pl(datasetKey, mm, wilayahVal)
                );

                const agg = dataRentang.reduce((acc, item) => {
                    acc.k1 += item.k1;
                    acc.k2_l += item.k2_l;
                    acc.k2_p += item.k2_p;
                    acc.k2_lp += item.k2_lp;
                    acc.k3 += item.k3;
                    acc.k4 += item.k4;
                    acc.sasaranTerduga += item.sasaranTerduga;
                    acc.insiden += item.insiden;
                    acc.kasusSo += item.kasusSo;
                    acc.kontakTpt += item.kontakTpt;
                    if (item.adaData) acc.adaData = true;
                    if (item.updatedAt) acc.lastUpdate = item.updatedAt;
                    return acc;
                }, {
                    k1: 0, k2_l: 0, k2_p: 0, k2_lp: 0, k3: 0, k4: 0,
                    sasaranTerduga: 0, insiden: 0, kasusSo: 0, kontakTpt: 0,
                    adaData: false, lastUpdate: 'Belum ada data tersimpan'
                });

                const info = hitungNilaiIndikator(indikator, mode, agg);
                const labelWilayah = wilayahVal === 'ALL' ? 'Pontianak Kota' : wilayahVal;

                document.getElementById('judulIndikatorKartu').textContent = info.judul;
                document.getElementById('formulaIndikatorKartu').textContent = `Formula: ${info.formula}`;
                document.getElementById('nilaiUtamaGrafik').textContent = info.tampilanUtama;
                document.getElementById('subNilaiGrafik').textContent = info.subRing;

                const ringBox = document.getElementById('ringPersenBox');
                if (ringBox) {
                    ringBox.style.background = `conic-gradient(#1d6fe8 ${info.persenVisual * 3.6}deg, #e2e8f0 0deg)`;
                }

                document.getElementById('labelStat1').textContent = info.stat1[0];
                document.getElementById('valStat1').textContent = info.stat1[1];
                document.getElementById('labelStat2').textContent = info.stat2[0];
                document.getElementById('valStat2').textContent = info.stat2[1];
                document.getElementById('labelStat3').textContent = info.stat3[0];
                document.getElementById('valStat3').textContent = info.stat3[1];

                document.getElementById('judulRincianGrafik').textContent = `Grafik Rincian ${info.judul} — ${labelWilayah} (${tahun})`;
                document.getElementById('judulTrenGrafik').textContent = `Grafik Perkembangan ${info.judul} — ${labelWilayah} (${tahun})`;
                document.getElementById('judulTwGrafik').textContent = `Perbandingan Antar Triwulan (3 Bulan) — ${info.judul} (${tahun})`;

                document.getElementById('infoUpdateGrafik').textContent =
                    `Sumber: ${datasetKey.toUpperCase()} • Wilayah: ${labelWilayah} • Rentang: ${tglAwal.toLocaleDateString('id-ID')} s/d ${tglAkhir.toLocaleDateString('id-ID')} • Update: ${agg.lastUpdate}`;

                const badge = document.getElementById('badgeStatusData');
                if (badge) {
                    badge.textContent = agg.adaData ? 'Data Terisi' : 'Belum Ada Input';
                    badge.className = agg.adaData
                        ? 'badge bg-success-subtle text-success border border-success-subtle'
                        : 'badge bg-secondary-subtle text-secondary border border-secondary-subtle';
                }

                document.getElementById('subSemuaIndikator').textContent =
                    `Terduga Standar: ${agg.k1} • Kasus L+P: ${agg.k2_lp} • Mulai Obati: ${agg.k3} • Kontak Dapat TPT: ${agg.k4}`;

                const twValues = [0, 1, 2, 3].map((twIdx) => {
                    const start = twIdx * 3;
                    return semuaBulanTahun.slice(start, start + 3).reduce((s, item) => s + info.trenNilai(item), 0);
                });

                const commonScales = {
                    x: {
                        ticks: {
                            autoSkip: true,
                            maxRotation: isMobile ? 35 : 0,
                            minRotation: 0,
                            font: { size: isMobile ? 10 : 12 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { font: { size: isMobile ? 10 : 12 } }
                    }
                };

                chartKategori?.destroy();
                chartKategori = new Chart(document.getElementById('chartKategoriIndikator'), {
                    type: 'bar',
                    data: {
                        labels: info.rincianLabel,
                        datasets: [{
                            label: info.judul,
                            data: info.rincianNilai,
                            backgroundColor: info.rincianWarna,
                            borderRadius: 8,
                            maxBarThickness: isMobile ? 44 : 90
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: commonScales
                    }
                });

                chartTren?.destroy();
                chartTren = new Chart(document.getElementById('chartTrenIndikator'), {
                    type: 'line',
                    data: {
                        labels: dataRentang.map((d) => d.label),
                        datasets: [{
                            label: info.labelTren,
                            data: dataRentang.map((d) => info.trenNilai(d)),
                            borderColor: '#1d6fe8',
                            backgroundColor: 'rgba(29, 111, 232, 0.14)',
                            borderWidth: 2.5,
                            pointRadius: isMobile ? 3.5 : 5,
                            pointBackgroundColor: '#1d6fe8',
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: commonScales
                    }
                });

                chartTw?.destroy();
                chartTw = new Chart(document.getElementById('chartPerbandinganTw'), {
                    type: 'bar',
                    data: {
                        labels: ['TW I (Jan-Mar)', 'TW II (Apr-Jun)', 'TW III (Jul-Sep)', 'TW IV (Okt-Des)'],
                        datasets: [{
                            label: info.labelTren,
                            data: twValues,
                            backgroundColor: ['#0b2c5d', '#1d6fe8', '#0ea5e9', '#38bdf8'],
                            borderRadius: 8,
                            maxBarThickness: isMobile ? 44 : 85
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: commonScales
                    }
                });

                chartSemua?.destroy();
                chartSemua = new Chart(document.getElementById('chartSemuaIndikator'), {
                    type: 'bar',
                    data: {
                        labels: [
                            'Terduga Standar',
                            'Kasus Laki-laki',
                            'Kasus Perempuan',
                            'Total Kasus L+P',
                            'Mulai Obati',
                            'Kontak Dapat TPT'
                        ],
                        datasets: [{
                            label: 'Akumulasi pada Rentang Tanggal',
                            data: [agg.k1, agg.k2_l, agg.k2_p, agg.k2_lp, agg.k3, agg.k4],
                            backgroundColor: '#0b2c5d',
                            borderRadius: 6,
                            maxBarThickness: isMobile ? 44 : 85
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: commonScales
                    }
                });
            }

            window.setTriwulanP3pl = function (tw) {
                const peta = {
                    1: [`${tahun}-01-01`, `${tahun}-03-31`],
                    2: [`${tahun}-04-01`, `${tahun}-06-30`],
                    3: [`${tahun}-07-01`, `${tahun}-09-30`],
                    4: [`${tahun}-10-01`, `${tahun}-12-31`],
                };
                if (!peta[tw] || !elAwal || !elAkhir) return;
                elAwal.value = peta[tw][0];
                elAkhir.value = peta[tw][1];
                renderSemuaGrafikP3pl();
            };

            formFilter?.addEventListener('submit', function (e) {
                e.preventDefault();
                renderSemuaGrafikP3pl();
            });

            [elTimker, elPenyakit, elWilayah, elIndikator, elMode].forEach((el) => {
                el?.addEventListener('change', renderSemuaGrafikP3pl);
            });

            btnReset?.addEventListener('click', function () {
                if (elAwal) elAwal.value = `${tahun}-01-01`;
                if (elAkhir) elAkhir.value = `${tahun}-12-31`;
                if (elWilayah) elWilayah.value = 'ALL';
                if (elMode) elMode.value = 'persen';
                renderSemuaGrafikP3pl();
            });

            if (elAwal && !elAwal.value) elAwal.value = `${tahun}-01-01`;
            if (elAkhir && !elAkhir.value) elAkhir.value = `${tahun}-12-31`;

            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    renderSemuaGrafikP3pl();
                }, 200);
            });

            renderSemuaGrafikP3pl();
        })();
    </script>   
</body>
</html>