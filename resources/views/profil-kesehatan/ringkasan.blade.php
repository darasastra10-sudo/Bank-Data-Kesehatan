<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Profil Kesehatan Kota Pontianak ({{ $tahun }})</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Ringkasan Profil Kesehatan Kota Pontianak</h1>
            <p class="text-muted mb-0">Tahun {{ $tahun }}</p>
        </div>

        <div class="row g-4">
            @forelse ($summaries as $item)
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h2 class="h5 fw-semibold card-title mb-3">{{ $item->kategori }}</h2>
                            <ul class="mb-0 ps-3">
                                @foreach ($item->poin_ringkasan as $poin)
                                    <li class="mb-2">{{ $poin }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        Belum ada data ringkasan untuk tahun {{ $tahun }}.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>