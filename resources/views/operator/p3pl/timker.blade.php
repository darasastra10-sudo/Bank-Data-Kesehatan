<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $infoTimker['nama'] ?? 'Tim Kerja' }} - Bidang P3PL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="badge text-bg-primary mb-1">Bidang P3PL</span>
            <h1 class="h4 fw-bold mb-0">{{ $infoTimker['nama'] }}</h1>
            <p class="text-muted small mb-0">{{ $infoTimker['deskripsi'] }}</p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard P3PL
        </a>
    </div>

    @if ($timker === 'spm' && !empty($spmData))
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Ringkasan SPM Tahun {{ $spmData['tahun'] }} ({{ $spmData['wilayah'] }})</h2>
                        <div class="small text-muted">
                            Indikator terisi: <strong>{{ $spmData['sudahDiinput'] }}</strong> / {{ $spmData['totalIndikator'] }} |
                            Total sasaran: <strong>{{ number_format($spmData['totalJumlah']) }}</strong>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        @if (\Illuminate\Support\Facades\Route::has('operator.spm'))
                            <a href="{{ route('operator.spm') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Input Data SPM
                            </a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('operator.spm.edit'))
                            <a href="{{ route('operator.spm.edit') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil-square me-1"></i>Edit SPM
                            </a>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Indikator</th>
                                <th class="text-end">Laki-laki</th>
                                <th class="text-end">Perempuan</th>
                                <th class="text-end">Jumlah</th>
                                <th>Terakhir Diperbarui</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($spmData['rows'] as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row['indikator'] }}</td>
                                    <td class="text-end">{{ number_format($row['laki']) }}</td>
                                    <td class="text-end">{{ number_format($row['perempuan']) }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($row['jumlah']) }}</td>
                                    <td class="text-muted small">{{ $row['diperbarui'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2">Workspace {{ $infoTimker['nama'] }}</h2>
                <p class="text-muted small mb-0">
                    Modul untuk <strong>{{ $infoTimker['nama'] }}</strong> pada Bidang P3PL siap dikembangkan lebih lanjut sesuai kebutuhan pendataan tim kerja.
                </p>
            </div>
        </div>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>