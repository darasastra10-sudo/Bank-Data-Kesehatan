@php
    $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));
    $bulanAktif = max(1, min(4, (int) ($bulan ?? request('bulan', ceil(now()->month / 3)))));
    $jumlahPenduduk = (float) ($jumlahPenduduk ?? null);
    $namaWilayah = $namaWilayah ?? 'KOTA PONTIANAK';
    $namaOperator = $user->name ?? auth()->user()->name ?? 'Operator Bidang 1';
    $bidangOperator = $user->bidang->nama ?? auth()->user()->bidang->nama ?? 'Bidang SPM';

    $daftarTriwulan = [
        1 => 'TW 1',
        2 => 'TW 2',
        3 => 'TW 3',
        4 => 'TW 4',
    ];
    $labelPeriodeAktif = $daftarTriwulan[$bulanAktif] ?? ('TW ' . $bulanAktif);

    $baseRows = $indikatorList ?? [
        ['kode' => 'ibu_hamil', 'nama' => 'Ibu Hamil', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ['kode' => 'ibu_bersalin', 'nama' => 'Ibu Bersalin', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ['kode' => 'bayi_baru_lahir', 'nama' => 'Kelahiran Hidup/Bayi Baru Lahir', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ['kode' => 'balita', 'nama' => 'Balita', 'formula' => '0 - 59 Bulan 29 Hari', 'laki' => 0, 'perempuan' => 0],
        ['kode' => 'anak_usia_dasar', 'nama' => 'Anak Usia Pendidikan Dasar', 'formula' => '7 - 15 tahun', 'laki' => 0, 'perempuan' => 0],
        ['kode' => 'usia_lanjut', 'nama' => 'Usia Lanjut', 'formula' => '≥ 60 Tahun', 'laki' => 0, 'perempuan' => 0],
        ['kode' => 'odgj', 'nama' => 'ODGJ', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
    ];

    $normalizeKey = fn ($val) => mb_strtolower(trim((string) $val));

    $rawItems = isset($savedItems)
        ? collect($savedItems)
        : \App\Models\SpmSasaran::query()
            ->where('tahun', $tahunAktif)
            ->where('bulan', $bulanAktif)
            ->get();

    $existingByNama = $rawItems->keyBy(function ($item) use ($normalizeKey) {
        $namaIndikator = is_array($item) ? ($item['indikator'] ?? '') : ($item->indikator ?? '');
        return $normalizeKey($namaIndikator);
    });

    $rows = collect($baseRows)->map(function ($item) use ($existingByNama, $normalizeKey) {
        $nama = is_array($item) ? ($item['nama'] ?? '') : ($item->nama ?? '');
        $saved = $existingByNama->get($normalizeKey($nama));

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
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kesehatan / SPM - Bank Data Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            color: #1e293b;
            font-size: 0.92rem;
        }
        .topbar-spm {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.5rem;
        }
        .btn-menu-garis {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .btn-menu-garis:hover {
            background-color: #f1f5f9;
            color: #0b2c5d;
        }
        .spm-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .spm-table th {
            background-color: #0b2c5d;
            color: #ffffff;
            font-weight: 600;
            vertical-align: middle;
            white-space: nowrap;
        }
        .spm-table td {
            vertical-align: middle;
        }
        .excel-input {
            width: 100%;
            min-width: 105px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0.38rem 0.55rem;
            text-align: right;
            font-variant-numeric: tabular-nums;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .excel-input.text-start {
            text-align: left;
        }
        .excel-input:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        }
        .excel-calc {
            text-align: right;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .total-row td {
            background-color: #f8fafc;
            font-weight: 700;
            border-top: 2px solid #94a3b8;
        }
    </style>
</head>
<body>
<div class="container-fluid py-4 px-3 px-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div class="d-flex align-items-center gap-3">
            <div>
                <h4 class="fw-bold mb-1">Edit Data Penduduk Sasaran / Indikator SPM</h4>
                <div class="text-muted small">
                    Wilayah: <strong>{{ $namaWilayah }}</strong> &bull;
                    Periode: <strong>{{ $daftarTriwulan[$bulanAktif] ?? $labelPeriodeAktif ?? ('TW ' . $bulanAktif) }} {{ $tahunAktif }}</strong> &bull;
                    Operator: <strong>{{ $namaOperator }}</strong> ({{ $bidangOperator }})
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan validasi:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <form id="spmEditForm"
          action="{{ \Illuminate\Support\Facades\Route::has('operator.spm.store') ? route('operator.spm.store') : url('/operator/spm') }}"
          method="POST"
          data-jumlah-penduduk="{{ $jumlahPenduduk }}">
        @csrf
        <input type="hidden" name="is_edit" value="1">
        <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
        <input type="hidden" name="bulan" value="{{ $bulanAktif }}">
        <input type="hidden" name="jumlah_penduduk" id="editJumlahPendudukForm" value="{{ old('jumlah_penduduk', $jumlahPendudukInput ?? '') }}">

        <div class="spm-card p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="text-muted small">
                        Tip: Ubah angka pada kolom <strong>Laki-laki</strong> atau <strong>Perempuan</strong>, gunakan tombol panah/Enter untuk pindah sel, atau <em>paste</em> kolom angka dari Excel.
                    </span>
                </div>

                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-floppy"></i>
                    <span>Perbarui Data</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover spm-table align-middle mb-0" id="spmGridTable">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 55px;">No</th>
                            <th style="min-width: 240px;">Sasaran Program / Indikator</th>
                            <th style="min-width: 210px;">Formula</th>
                            <th class="text-end" style="width: 145px;">Laki-laki</th>
                            <th class="text-end" style="width: 145px;">Perempuan</th>
                            <th class="text-end" style="width: 130px;">Jumlah</th>
                            <th class="text-end" style="width: 130px;">% thd Pddk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $index => $row)
                            @php
                                $kode = $row['kode'] ?? ('indikator_' . $index);
                                $formulaVal = old("items.$index.formula", $row['formula'] ?? '');
                                $lakiVal = old("items.$index.laki", $row['laki'] ?? 0);
                                $perempuanVal = old("items.$index.perempuan", $row['perempuan'] ?? 0);
                            @endphp
                            <tr data-row="{{ $index }}">
                                <td class="text-center text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-semibold">
                                    {{ $row['nama'] }}
                                    <input type="hidden" name="items[{{ $index }}][kode]" value="{{ $kode }}">
                                    <input type="hidden" name="items[{{ $index }}][indikator]" value="{{ $row['nama'] }}">
                                </td>
                                <td>
                                    <input type="text"
                                        name="items[{{ $index }}][formula]"
                                        value="{{ $formulaVal }}"
                                        placeholder="Input formula..."
                                        class="excel-input text-start"
                                        style="min-width: 185px;"
                                        data-col="0"
                                        aria-label="Formula {{ $row['nama'] }}">
                                </td>
                                <td>
                                    <input type="number"
                                        min="0"
                                        step="1"
                                        name="items[{{ $index }}][laki]"
                                        value="{{ $lakiVal }}"
                                        class="excel-input cell-laki"
                                        data-col="1"
                                        aria-label="Laki-laki {{ $row['nama'] }}">
                                </td>
                                <td>
                                    <input type="number"
                                        min="0"
                                        step="1"
                                        name="items[{{ $index }}][perempuan]"
                                        value="{{ $perempuanVal }}"
                                        class="excel-input cell-perempuan"
                                        data-col="2"
                                        aria-label="Perempuan {{ $row['nama'] }}">
                                </td>
                                <td class="excel-calc cell-jumlah">0</td>
                                <td class="excel-calc cell-persen">0,00</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="3" class="text-end">Total Keseluruhan</td>
                            <td class="excel-calc" id="totalLaki">0</td>
                            <td class="excel-calc" id="totalPerempuan">0</td>
                            <td class="excel-calc" id="totalJumlah">0</td>
                            <td class="excel-calc" id="totalPersen">0,00</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('spmEditForm');
    const table = document.getElementById('spmGridTable');
    const jumlahPenduduk = parseFloat(form?.dataset.jumlahPenduduk || '689581') || 689581;

    const formatInteger = (num) => new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0
    }).format(Math.round(num));

    const formatDecimalId = (num) => new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(num);

    function recalculateAll() {
        let sumLaki = 0;
        let sumPerempuan = 0;
        let sumJumlah = 0;

        table.querySelectorAll('tbody tr').forEach((tr) => {
            const lakiInput = tr.querySelector('.cell-laki');
            const perempuanInput = tr.querySelector('.cell-perempuan');
            const jumlahCell = tr.querySelector('.cell-jumlah');
            const persenCell = tr.querySelector('.cell-persen');

            const laki = Math.max(0, parseInt(lakiInput?.value || '0', 10) || 0);
            const perempuan = Math.max(0, parseInt(perempuanInput?.value || '0', 10) || 0);
            const jumlah = laki + perempuan;
            const persen = jumlahPenduduk > 0 ? (jumlah / jumlahPenduduk) * 100 : 0;

            sumLaki += laki;
            sumPerempuan += perempuan;
            sumJumlah += jumlah;

            if (jumlahCell) jumlahCell.textContent = formatInteger(jumlah);
            if (persenCell) persenCell.textContent = formatDecimalId(persen);
        });

        const totalPersen = jumlahPenduduk > 0 ? (sumJumlah / jumlahPenduduk) * 100 : 0;

        document.getElementById('totalLaki').textContent = formatInteger(sumLaki);
        document.getElementById('totalPerempuan').textContent = formatInteger(sumPerempuan);
        document.getElementById('totalJumlah').textContent = formatInteger(sumJumlah);
        document.getElementById('totalPersen').textContent = formatDecimalId(totalPersen);
    }

    table.addEventListener('input', function (e) {
        if (e.target.matches('.cell-laki, .cell-perempuan')) {
            recalculateAll();
        }
    });

    // Dukungan paste kolom dari Excel pada kolom Laki-laki atau Perempuan
    table.addEventListener('paste', function (e) {
        const target = e.target;
        if (!target.matches('.cell-laki, .cell-perempuan')) return;

        const text = (e.clipboardData || window.clipboardData)?.getData('text') || '';
        const lines = text.split(/\r?\n/).map(line => line.trim()).filter(line => line !== '');
        if (lines.length <= 1) return;

        e.preventDefault();
        const currentTr = target.closest('tr');
        const allRows = Array.from(table.querySelectorAll('tbody tr'));
        const startRowIdx = allRows.indexOf(currentTr);
        const selector = target.classList.contains('cell-laki') ? '.cell-laki' : '.cell-perempuan';

        lines.forEach((line, offset) => {
            const targetRow = allRows[startRowIdx + offset];
            if (!targetRow) return;
            const cleaned = line.replace(/[^\d-]/g, '');
            const num = Math.max(0, parseInt(cleaned, 10) || 0);
            const inputEl = targetRow.querySelector(selector);
            if (inputEl) inputEl.value = num;
        });

        recalculateAll();
    });

    // Navigasi Enter / panah atas-bawah antar baris pada kolom yang sama
    table.addEventListener('keydown', function (e) {
        const target = e.target;
        if (!target.matches('.excel-input')) return;

        const col = target.dataset.col;
        const currentTr = target.closest('tr');
        const allRows = Array.from(table.querySelectorAll('tbody tr'));
        const rowIdx = allRows.indexOf(currentTr);

        let nextRowIdx = null;
        if (e.key === 'Enter' || e.key === 'ArrowDown') {
            nextRowIdx = rowIdx + 1;
        } else if (e.key === 'ArrowUp') {
            nextRowIdx = rowIdx - 1;
        }

        if (nextRowIdx !== null && nextRowIdx >= 0 && nextRowIdx < allRows.length) {
            const nextInput = allRows[nextRowIdx].querySelector(`.excel-input[data-col="${col}"]`);
            if (nextInput) {
                e.preventDefault();
                nextInput.focus();
                if (typeof nextInput.select === 'function') nextInput.select();
            }
        }
    });

    // Hitung ulang segera saat halaman edit pertama kali dimuat
    recalculateAll();
});
</script>
</body>
</html>