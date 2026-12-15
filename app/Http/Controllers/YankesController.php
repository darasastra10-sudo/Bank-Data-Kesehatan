<?php

namespace App\Http\Controllers;

use App\Models\SpmSasaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class YankesController extends Controller
{
    private function daftarIndikatorSpm(): array
    {
        return [
            'Ibu Hamil',
            'Ibu Bersalin',
            'Kelahiran Hidup/Bayi Baru Lahir',
            'Balita',
            'Anak Usia Pendidikan Dasar',
            'Usia Produktif PTM',
            'Usia Lanjut',
            'Diabetes Melitus (DM)',
            'Hipertensi',
            'Orang dengan Risiko terinfeksi HIV',
            'Orang Terduga TB',
            'ODGJ',
        ];
    }

    private function buildSpmChartData(?int $tahun = null, string $wilayah = 'KOTA PONTIANAK'): array
    {
        $indikatorSpm = $this->daftarIndikatorSpm();

        $dataSpm = SpmSasaran::where('tahun', $tahun ?? now()->year)
            ->where('wilayah', $wilayah)
            ->get()
            ->keyBy('indikator');

        $labels = [];
        $jumlah = [];
        $laki = [];
        $perempuan = [];

        foreach ($indikatorSpm as $item) {
            $row = $dataSpm->get($item);
            $labels[] = $item;
            $jumlah[] = (int) ($row->jumlah ?? 0);
            $laki[] = (int) ($row->laki_laki ?? 0);
            $perempuan[] = (int) ($row->perempuan ?? 0);
        }

        return [
            'labels'    => $labels,
            'jumlah'    => $jumlah,
            'laki'      => $laki,
            'perempuan' => $perempuan,
            'dataSpm'   => $dataSpm,
        ];
    }

    public function adminDashboard(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $spmChart = $this->buildSpmChartData($tahun, 'KOTA PONTIANAK');

        return view('admin.dashboard', [
            'tahun'          => $tahun,
            'dataSpm'        => $spmChart['dataSpm'],
            'chartLabels'    => $spmChart['labels'],
            'chartJumlah'    => $spmChart['jumlah'],
            'chartLaki'      => $spmChart['laki'],
            'chartPerempuan' => $spmChart['perempuan'],
        ]);
    }

    public function operatorDashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (strtoupper((string) ($user->role ?? '')) === 'VIEWER') {
            return redirect()->route('viewer.dashboard');
        }

        if (strtoupper((string) ($user->role ?? '')) === 'ADMIN') {
            return redirect()->route('admin.dashboard');
        }

        if (method_exists($user, 'loadMissing')) {
            $user->loadMissing('bidang');
        }

        return $this->renderOperatorDashboard($request, $user);
    }

    private function resolveKodeBidang($user): string
    {
        $bidangRelation = method_exists($user, 'bidang') ? $user->bidang : null;

        $raw = data_get($bidangRelation, 'slug')
            ?? data_get($bidangRelation, 'kode')
            ?? data_get($bidangRelation, 'kode_bidang')
            ?? data_get($bidangRelation, 'nama_bidang')
            ?? data_get($bidangRelation, 'nama')
            ?? (is_string($bidangRelation) ? $bidangRelation : null)
            ?? (is_string($user->bidang ?? null) ? $user->bidang : null)
            ?? $user->getRawOriginal('bidang')
            ?? $user->username
            ?? '';

        return strtolower(trim((string) $raw));
    }

    private function renderOperatorDashboard(Request $request, $user)
    {
        $queryBidang = strtolower(trim((string) $request->query('bidang', '')));
        $kodeBidang = $queryBidang !== '' ? $queryBidang : $this->resolveKodeBidang($user);

        // 1. Sekretariat (Umum Aparatur) -> cek paling spesifik lebih dulu
        if (
            in_array($kodeBidang, ['sekretariat_umum', 'sekretariat-umum', 'sekretariat umum aparatur', 'operator_sekretariat_umum'], true)
            || str_contains($kodeBidang, 'sekretariat_umum')
            || str_contains($kodeBidang, 'sekretariat-umum')
            || str_contains($kodeBidang, 'umum aparatur')
            || str_contains($kodeBidang, 'umum_aparatur')
        ) {
            return view('operator.sekretariat-umum.dashboard', compact('user'));
        }

        // 2. Sekretariat (Perencanaan & Keuangan)
        if (
            in_array($kodeBidang, ['sekretariat', 'sekretariat_perencanaan_keuangan', 'sekretariat-perencanaan-keuangan', 'operator_sekretariat'], true)
            || str_contains($kodeBidang, 'sekretariat')
            || str_contains($kodeBidang, 'perencanaan')
            || str_contains($kodeBidang, 'keuangan')
        ) {
            return view('operator.sekretariat.dashboard', compact('user'));
        }

        // 3. Bidang dengan modul SPM: Binkesmas & P3PL
        if ($kodeBidang === 'binkesmas' || str_contains($kodeBidang, 'binkesmas')) {
            $spmData = $this->buildOperatorSpmData($request);

            return view('operator.binkesmas.dashboard', array_merge(compact('user'), $spmData));
        }

        if ($kodeBidang === 'p3pl' || str_contains($kodeBidang, 'p3pl')) {
            $spmData = $this->buildOperatorSpmData($request);
            $rawName = (string) ($user->name ?? $user->username ?? 'Rekan P3PL');
            $namaTampil = str_contains(strtolower($rawName), 'binkesmas')
                ? 'Rekan P3PL'
                : $rawName;

            return view('operator.p3pl.dashboard', array_merge(
                compact('user', 'namaTampil'),
                $spmData
            ));
        }

        // 4. Bidang non-SPM lainnya: Yankesfar
        if ($kodeBidang === 'yankesfar' || str_contains($kodeBidang, 'yankesfar')) {
            return view('operator.yankesfar.dashboard', compact('user'));
        }

        abort(404, 'Bidang operator tidak dikenali.');
    }

    public function viewerDashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (method_exists($user, 'loadMissing')) {
            $user->loadMissing('bidang');
        }

        // Mengambil data SPM (hasil input Binkesmas & P3PL) agar terhubung ke halaman Viewer
        $spmData = $this->buildOperatorSpmData($request);

        $tahun = $spmData['tahun'];
        $jumlahPenduduk = null;
        if (class_exists(\App\Models\PendudukTahun::class)) {
            $recordPenduduk = \App\Models\PendudukTahun::where('tahun', $tahun)->first();
            if ($recordPenduduk && (int) $recordPenduduk->jumlah_penduduk > 0) {
                $jumlahPenduduk = (int) $recordPenduduk->jumlah_penduduk;
            }
        }

        $viewName = collect([
            'viewer.dashboard',
            'operator.spm-chart',
        ])->first(fn ($v) => view()->exists($v));

        abort_unless($viewName, 404, 'Halaman viewer belum tersedia.');

        return view($viewName, array_merge(compact('user', 'jumlahPenduduk'), $spmData));
    }

    private function buildOperatorSpmData(Request $request): array
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $spmChart = $this->buildSpmChartData($tahun, 'KOTA PONTIANAK');

        $indikatorSpm = $this->daftarIndikatorSpm();
        $totalIndikator = count($indikatorSpm);
        $sudahDiinput = $spmChart['dataSpm']->filter(fn ($row) => ($row->jumlah ?? 0) > 0)->count();
        $belumDiinput = max(0, $totalIndikator - $sudahDiinput);
        $totalLaporan = $spmChart['dataSpm']->count();

        $triwulanPerIndikator = [];
        foreach ($indikatorSpm as $namaIndikator) {
            $triwulanPerIndikator[$namaIndikator] = [
                'laki'      => [0, 0, 0, 0],
                'perempuan' => [0, 0, 0, 0],
            ];
        }

        $dataTerbaru = $spmChart['dataSpm']
            ->filter(function ($row) {
                $laki = (int) ($row->laki_laki ?? 0);
                $perempuan = (int) ($row->perempuan ?? 0);
                $jumlah = (int) ($row->jumlah ?? ($laki + $perempuan));

                return $laki > 0 || $perempuan > 0 || $jumlah > 0;
            })
            ->sortByDesc(function ($row) {
                return optional($row->updated_at)->timestamp ?? 0;
            })
            ->take(3)
            ->map(function ($row) use ($tahun) {
                return [
                    'tanggal'   => optional($row->updated_at)->format('d M Y') ?? '-',
                    'indikator' => $row->indikator,
                    'periode'   => $row->periode ?? 'Triwulan IV',
                    'tahun'     => $row->tahun ?? $tahun,
                    'status'    => 'Tersimpan',
                ];
            })
            ->values()
            ->all();

        return compact(
            'tahun',
            'spmChart',
            'totalIndikator',
            'sudahDiinput',
            'belumDiinput',
            'totalLaporan',
            'triwulanPerIndikator',
            'dataTerbaru'
        );
    }


    public function updateUserPassword(Request $request, User $user)
    {
        $request->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ]);

        $user->update([
            'password' => $request->new_password,
            'password_changed_at' => now(),
        ]);

        return back()->with('success', "Password untuk akun {$user->username} berhasil diperbarui.");
    }

    public function operatorDataKesehatan(Request $request)
    {
        if (strtoupper((string) (Auth::user()->role ?? '')) === 'VIEWER') {
            return redirect()->route('viewer.dashboard');
        }

        $user = Auth::user()->load('bidang');
        $tahun = (int) $request->get('tahun', now()->year);
        $bulan = max(1, min(12, (int) $request->get('bulan', now()->month)));

        $recordPenduduk = class_exists(\App\Models\PendudukTahun::class)
            ? \App\Models\PendudukTahun::where('tahun', $tahun)->first()
            : null;

        $jumlahPenduduk = ($recordPenduduk && (int) $recordPenduduk->jumlah_penduduk > 0)
            ? (int) $recordPenduduk->jumlah_penduduk
            : null;

        $cari = trim((string) $request->get('cari', ''));
        $daftarIndikator = $this->indikatorByBidangUser($user);
        $rows = collect($daftarIndikator);

        if (class_exists(SpmSasaran::class)) {
            $records = SpmSasaran::query()
                ->where('tahun', $tahun)
                ->where('bulan', $bulan)
                ->get()
                ->keyBy('indikator');

            $rows = $rows->map(function ($namaIndikator) use ($records, $jumlahPenduduk) {
                $item = $records->get($namaIndikator);

                $hasInput = $item && (
                    !is_null($item->laki_laki) ||
                    !is_null($item->perempuan) ||
                    !is_null($item->jumlah) ||
                    (!empty($item->formula) && $item->formula !== '-')
                );

                $laki = $hasInput ? (int) ($item->laki_laki ?? 0) : null;
                $perempuan = $hasInput ? (int) ($item->perempuan ?? 0) : null;
                $jumlah = $hasInput ? (int) ($item->jumlah ?? (($laki ?? 0) + ($perempuan ?? 0))) : null;
                $persen = (!is_null($jumlah) && !is_null($jumlahPenduduk) && $jumlahPenduduk > 0)
                    ? (($jumlah / $jumlahPenduduk) * 100)
                    : null;

                return [
                    'indikator'  => $namaIndikator,
                    'formula'    => $hasInput ? ($item->formula ?? '') : '',
                    'laki'       => $laki,
                    'perempuan'  => $perempuan,
                    'jumlah'     => $jumlah,
                    'persen'     => $persen,
                    'diperbarui' => ($hasInput && $item->updated_at)
                        ? $item->updated_at->format('d M Y H:i')
                        : '',
                ];
            });
        } else {
            $rows = $rows->map(function ($namaIndikator) {
                return [
                    'indikator'  => $namaIndikator,
                    'formula'    => '',
                    'laki'       => null,
                    'perempuan'  => null,
                    'jumlah'     => null,
                    'persen'     => null,
                    'diperbarui' => '',
                ];
            });
        }

        if ($cari !== '') {
            $rows = $rows->filter(function ($row) use ($cari) {
                return str_contains(mb_strtolower($row['indikator']), mb_strtolower($cari))
                    || str_contains(mb_strtolower($row['formula']), mb_strtolower($cari));
            });
        }

        $dataKesehatan = $rows->values();
        $totalLaki = $dataKesehatan->sum(fn ($r) => $r['laki'] ?? 0);
        $totalPerempuan = $dataKesehatan->sum(fn ($r) => $r['perempuan'] ?? 0);
        $totalJumlah = $dataKesehatan->sum(fn ($r) => $r['jumlah'] ?? 0);
        $totalPersen = (!is_null($jumlahPenduduk) && $jumlahPenduduk > 0)
            ? (($totalJumlah / $jumlahPenduduk) * 100)
            : null;

        return view('operator.data-kesehatan', compact(
            'user',
            'tahun',
            'bulan',
            'jumlahPenduduk',
            'cari',
            'dataKesehatan',
            'totalLaki',
            'totalPerempuan',
            'totalJumlah',
            'totalPersen'
        ));
    }

   public function operatorStatistik(Request $request)
    {
        if (strtoupper((string) (Auth::user()->role ?? '')) === 'VIEWER') {
            return redirect()->route('viewer.dashboard');
        }

        $user = Auth::user()->load('bidang');
        $tahun = (int) $request->get('tahun', now()->year);
        $bulan = max(1, min(12, (int) $request->get('bulan', now()->month)));
        $jumlahPenduduk = null;

        if (class_exists(\App\Models\PendudukTahun::class)) {
            $recordPenduduk = \App\Models\PendudukTahun::where('tahun', $tahun)->first();
            if ($recordPenduduk && (int) $recordPenduduk->jumlah_penduduk > 0) {
                $jumlahPenduduk = (int) $recordPenduduk->jumlah_penduduk;
            }
        }

        $tanggalAwal = $request->get('tanggal_awal');
        $tanggalAkhir = $request->get('tanggal_akhir');

        $kodeBidang = method_exists($this, 'resolveKodeBidang')
            ? $this->resolveKodeBidang($user)
            : strtolower((string) (
                data_get($user, 'bidang.slug')
                ?? data_get($user, 'bidang.kode')
                ?? data_get($user, 'bidang.nama')
                ?? $user->getRawOriginal('bidang')
                ?? ''
            ));

        if ($kodeBidang === 'binkesmas' || str_contains($kodeBidang, 'binkesmas')) {
            $masterIndikator = $this->indikatorSpmBinkesmas();
        } elseif ($kodeBidang === 'p3pl' || str_contains($kodeBidang, 'p3pl')) {
            $masterIndikator = $this->indikatorSpmP3pl();
        } else {
            $masterIndikator = [
                ['kode' => 'ibu_hamil', 'nama' => 'Ibu Hamil', 'formula' => '-'],
                ['kode' => 'ibu_bersalin', 'nama' => 'Ibu Bersalin', 'formula' => '-'],
                ['kode' => 'bayi_baru_lahir', 'nama' => 'Kelahiran Hidup/Bayi Baru Lahir', 'formula' => '-'],
                ['kode' => 'balita', 'nama' => 'Balita', 'formula' => '0 - 59 Bulan 29 Hari'],
                ['kode' => 'anak_usia_dasar', 'nama' => 'Anak Usia Pendidikan Dasar', 'formula' => '7 - 15 tahun'],
                ['kode' => 'usia_lanjut', 'nama' => 'Usia Lanjut', 'formula' => '≥ 60 Tahun'],
                ['kode' => 'odgj', 'nama' => 'ODGJ', 'formula' => '-'],
                ['kode' => 'usia_produktif_ptm', 'nama' => 'Usia Produktif PTM', 'formula' => '15-59 tahun'],
                ['kode' => 'diabetes_melitus', 'nama' => 'Diabetes Melitus (DM)', 'formula' => '3,3*jumlah pddk >= 15 th / 100'],
                ['kode' => 'hipertensi', 'nama' => 'Hipertensi', 'formula' => '9,8*jumlah pddk >= 15 th / 100'],
                ['kode' => 'orang_dengan_risiko_terinfeksi_hiv', 'nama' => 'Orang dengan Risiko terinfeksi HIV', 'formula' => '-'],
                ['kode' => 'orang_terduga_tb', 'nama' => 'Orang Terduga TB', 'formula' => '-'],
            ];
        }

        $bulanAwal = !empty($tanggalAwal)
            ? max(1, min(12, (int) \Carbon\Carbon::parse($tanggalAwal)->month))
            : 1;

        $bulanAkhir = !empty($tanggalAkhir)
            ? max(1, min(12, (int) \Carbon\Carbon::parse($tanggalAkhir)->month))
            : 12;

        if ($bulanAwal > $bulanAkhir) {
            [$bulanAwal, $bulanAkhir] = [$bulanAkhir, $bulanAwal];
        }

        $activeRecords = collect();

        if (class_exists(SpmSasaran::class)) {
            $activeRecords = SpmSasaran::where('tahun', $tahun)
                ->whereBetween('bulan', [$bulanAwal, $bulanAkhir])
                ->orderBy('bulan', 'asc')
                ->orderBy('updated_at', 'asc')
                ->get();
        }

        $groupedByIndikator = $activeRecords->groupBy('indikator');

        $statistikRows = collect($masterIndikator)->map(function ($item) use ($groupedByIndikator, $jumlahPenduduk) {
            $nama = $item['nama'];
            $rows = $groupedByIndikator->get($nama, collect());

            $laki = (int) $rows->sum(fn ($rec) => (int) ($rec->laki_laki ?? $rec->laki ?? 0));
            $perempuan = (int) $rows->sum(fn ($rec) => (int) ($rec->perempuan ?? 0));
            $jumlah = (int) $rows->sum(function ($rec) {
                $l = (int) ($rec->laki_laki ?? $rec->laki ?? 0);
                $p = (int) ($rec->perempuan ?? 0);
                return (int) ($rec->jumlah ?? ($l + $p));
            });

            $persen = $jumlahPenduduk > 0 ? round((($jumlah / $jumlahPenduduk) * 100), 2) : 0;
            $adaData = $rows->isNotEmpty() && ($laki > 0 || $perempuan > 0 || $jumlah > 0);
            $lastUpdated = $rows->max('updated_at');

            return [
                'kode'       => $item['kode'],
                'indikator'  => $nama,
                'formula'    => $rows->last()->formula ?? $item['formula'],
                'laki'       => $laki,
                'perempuan'  => $perempuan,
                'jumlah'     => $jumlah,
                'persen'     => $persen,
                'ada_data'   => $adaData,
                'diperbarui' => $lastUpdated
                    ? \Carbon\Carbon::parse($lastUpdated)->format('d M Y H:i')
                    : '-',
            ];
        });

        $totalLaki = $statistikRows->sum('laki');
        $totalPerempuan = $statistikRows->sum('perempuan');
        $totalJumlah = $statistikRows->sum('jumlah');
        $totalPersen = $jumlahPenduduk > 0 ? round((($totalJumlah / $jumlahPenduduk) * 100), 2) : 0;

        $defaultIndikator = $masterIndikator[0]['nama'] ?? 'Ibu Hamil';
        $indikatorDipilih = (string) $request->get('indikator', $defaultIndikator);
        $isPilihSemua = ($indikatorDipilih === 'semua');

        $detailTerpilih = $isPilihSemua
            ? [
                'kode'       => 'semua',
                'indikator'  => 'Semua Indikator',
                'formula'    => 'Akumulasi seluruh indikator SPM',
                'laki'       => $totalLaki,
                'perempuan'  => $totalPerempuan,
                'jumlah'     => $totalJumlah,
                'persen'     => $totalPersen,
                'ada_data'   => $totalJumlah > 0,
                'diperbarui' => $activeRecords->max('updated_at')
                    ? \Carbon\Carbon::parse($activeRecords->max('updated_at'))->format('d M Y H:i')
                    : '-',
            ]
            : ($statistikRows->firstWhere('indikator', $indikatorDipilih) ?? $statistikRows->first());

        $trenLabels = collect();
        $trenJumlah = collect();
        $trenPersen = collect();

        for ($b = $bulanAwal; $b <= $bulanAkhir; $b++) {
            $labelBulan = \Carbon\Carbon::create()->month($b)->locale('id')->translatedFormat('M') . ' ' . $tahun;
            $trenLabels->push($labelBulan);

            $bulanRows = $activeRecords->where('bulan', $b);
            if (!$isPilihSemua && $detailTerpilih) {
                $bulanRows = $bulanRows->where('indikator', $detailTerpilih['indikator']);
            }

            $nilaiBulan = (int) $bulanRows->sum(function ($rec) {
                $l = (int) ($rec->laki_laki ?? $rec->laki ?? 0);
                $p = (int) ($rec->perempuan ?? 0);
                return (int) ($rec->jumlah ?? ($l + $p));
            });

            $trenJumlah->push($nilaiBulan);
            $trenPersen->push($jumlahPenduduk > 0 ? round((($nilaiBulan / $jumlahPenduduk) * 100), 2) : 0);
        }

        // Hitung perbandingan antar triwulan (TW I - TW IV) untuk tahun aktif
        $allYearRecords = class_exists(SpmSasaran::class)
            ? SpmSasaran::where('tahun', $tahun)->get()
            : collect();

        $twRanges = [
            'TW I'   => [1, 2, 3],
            'TW II'  => [4, 5, 6],
            'TW III' => [7, 8, 9],
            'TW IV'  => [10, 11, 12],
        ];

        $perbandinganTw = collect($twRanges)->map(function ($months) use ($allYearRecords, $isPilihSemua, $detailTerpilih) {
            $rowsTw = $allYearRecords->whereIn('bulan', $months);

            if (!$isPilihSemua && $detailTerpilih) {
                $rowsTw = $rowsTw->where('indikator', $detailTerpilih['indikator']);
            }

            return (int) $rowsTw->sum(function ($rec) {
                $l = (int) ($rec->laki_laki ?? $rec->laki ?? 0);
                $p = (int) ($rec->perempuan ?? 0);
                return (int) ($rec->jumlah ?? ($l + $p));
            });
        });

        $candidates = [];
        if ($kodeBidang === 'binkesmas' || str_contains($kodeBidang, 'binkesmas')) {
            $candidates[] = 'operator.binkesmas.spm-chart';
        } elseif ($kodeBidang === 'p3pl' || str_contains($kodeBidang, 'p3pl')) {
            $candidates[] = 'operator.p3pl.spm-chart';
        }

        $candidates = array_merge($candidates, [
            'operator.spm-chart',
            'operator.binkesmas.spm-chart',
            'operator.p3pl.spm-chart',
        ]);

        $viewChart = collect($candidates)->first(fn ($v) => view()->exists($v));
        abort_unless($viewChart, 404, 'Halaman grafik SPM belum tersedia.');

        return view($viewChart, compact(
            'user',
            'tahun',
            'bulanAwal',
            'bulanAkhir',
            'tanggalAwal',
            'tanggalAkhir',
            'jumlahPenduduk',
            'statistikRows',
            'isPilihSemua',
            'detailTerpilih',
            'trenLabels',
            'trenJumlah',
            'trenPersen',
            'perbandinganTw',
            'totalLaki',
            'totalPerempuan',
            'totalJumlah',
            'totalPersen'
        ));
    }

    public function sekretariatTimker(Request $request, string $timker)
    {
        if (strtoupper((string) (Auth::user()->role ?? '')) === 'VIEWER') {
            return redirect()->route('viewer.dashboard');
        }

        $user = Auth::user();
        if (method_exists($user, 'loadMissing')) {
            $user->loadMissing('bidang');
        }

        $daftarTimker = [
            'perencanaan' => [
                'nama' => 'Perencanaan',
                'deskripsi' => 'Kelola dokumen perencanaan program, rencana kerja, dan penyusunan anggaran.',
            ],
            'keuangan' => [
                'nama' => 'Keuangan',
                'deskripsi' => 'Kelola penatausahaan keuangan, realisasi anggaran, dan pelaporan keuangan.',
            ],
        ];

        abort_unless(array_key_exists($timker, $daftarTimker), 404);

        if ($timker === 'keuangan') {
            abort(404, 'Halaman Keuangan belum tersedia.');
        }

        $infoTimker = $daftarTimker[$timker];

        $viewName = collect([
            "operator.sekretariat.{$timker}",
            "operator.sekretariat.timker.{$timker}",
            'operator.sekretariat.timker',
        ])->first(fn ($v) => view()->exists($v));

        abort_unless($viewName, 404, 'Halaman tim kerja Sekretariat belum tersedia.');

        return view($viewName, compact('user', 'timker', 'infoTimker'));
    }

    public function sekretariatUmumTimker(Request $request, string $timker)
    {
        if (strtoupper((string) (Auth::user()->role ?? '')) === 'VIEWER') {
            return redirect()->route('viewer.dashboard');
        }

        $daftarTimker = [];

        abort_unless(array_key_exists($timker, $daftarTimker), 404, 'Tim kerja belum tersedia.');
    }

    private function buildSpmViewData(Request $request): array
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $spmChart = $this->buildSpmChartData($tahun, 'KOTA PONTIANAK');

        $indikatorSpm = $this->daftarIndikatorSpm();
        $totalIndikator = count($indikatorSpm);
        $sudahDiinput = $spmChart['dataSpm']->filter(fn ($row) => ($row->jumlah ?? 0) > 0)->count();
        $belumDiinput = max(0, $totalIndikator - $sudahDiinput);
        $totalLaporan = $spmChart['dataSpm']->count();

        $triwulanPerIndikator = [];
        foreach ($indikatorSpm as $namaIndikator) {
            $triwulanPerIndikator[$namaIndikator] = [
                'laki'      => [0, 0, 0, 0],
                'perempuan' => [0, 0, 0, 0],
            ];
        }

        $dataTerbaru = $spmChart['dataSpm']
            ->filter(function ($row) {
                $laki = (int) ($row->laki_laki ?? 0);
                $perempuan = (int) ($row->perempuan ?? 0);
                $jumlah = (int) ($row->jumlah ?? ($laki + $perempuan));

                return $laki > 0 || $perempuan > 0 || $jumlah > 0;
            })
            ->sortByDesc(fn ($row) => optional($row->updated_at)->timestamp ?? 0)
            ->take(3)
            ->map(fn ($row) => [
                'tanggal'   => optional($row->updated_at)->format('d M Y') ?? '-',
                'indikator' => $row->indikator,
                'periode'   => $row->periode ?? 'Triwulan IV',
                'tahun'     => $row->tahun ?? $tahun,
                'status'    => 'Tersimpan',
            ])
            ->values()
            ->all();

        return compact(
            'tahun',
            'spmChart',
            'totalIndikator',
            'sudahDiinput',
            'belumDiinput',
            'totalLaporan',
            'triwulanPerIndikator',
            'dataTerbaru'
        );
    }

    private function indikatorSpmBinkesmas(): array
    {
        return [
            ['kode' => 'ibu_hamil', 'nama' => 'Ibu Hamil', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'ibu_bersalin', 'nama' => 'Ibu Bersalin', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'bayi_baru_lahir', 'nama' => 'Kelahiran Hidup/Bayi Baru Lahir', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'balita', 'nama' => 'Balita', 'formula' => '0 - 59 Bulan 29 Hari', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'anak_usia_dasar', 'nama' => 'Anak Usia Pendidikan Dasar', 'formula' => '7 - 15 tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'usia_lanjut', 'nama' => 'Usia Lanjut', 'formula' => '≥ 60 Tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'odgj', 'nama' => 'ODGJ', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ];
    }

    private function indikatorSpmP3pl(): array
    {
        return [
            ['kode' => 'usia_produktif_ptm', 'nama' => 'Usia Produktif PTM', 'formula' => '15-59 tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'diabetes_melitus', 'nama' => 'Diabetes Melitus (DM)', 'formula' => '3,3*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'hipertensi', 'nama' => 'Hipertensi', 'formula' => '9,8*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'orang_dengan_risiko_terinfeksi_hiv', 'nama' => 'Orang dengan Risiko terinfeksi HIV', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'orang_terduga_tb', 'nama' => 'Orang Terduga TB', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ];
    }

    private function indikatorByBidangUser($user): array
    {
        $kodeBidang = $this->resolveKodeBidang($user);

        if ($kodeBidang === 'binkesmas' || str_contains($kodeBidang, 'binkesmas')) {
            return array_column($this->indikatorSpmBinkesmas(), 'nama');
        }

        if ($kodeBidang === 'p3pl' || str_contains($kodeBidang, 'p3pl')) {
            return array_column($this->indikatorSpmP3pl(), 'nama');
        }

        return $this->daftarIndikatorSpm();
    }
    
    public function binkesmasTimker(Request $request, string $timker)
{
    if (strtoupper((string) (Auth::user()->role ?? '')) === 'VIEWER') {
        return redirect()->route('viewer.dashboard');
    }

    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login');
    }

    if (method_exists($user, 'loadMissing')) {
        $user->loadMissing('bidang');
    }

    abort_unless($timker === 'spm', 404, 'Tim kerja Binkesmas tidak ditemukan.');

    $tahun = (int) $request->get('tahun', now()->year);
    $bulan = max(1, min(4, (int) $request->get('bulan', ceil(now()->month / 3))));

    $recordPenduduk = class_exists(\App\Models\PendudukTahun::class)
        ? \App\Models\PendudukTahun::where('tahun', $tahun)->first()
        : null;

    $jumlahPenduduk = ($recordPenduduk && (int) $recordPenduduk->jumlah_penduduk > 0)
        ? (int) $recordPenduduk->jumlah_penduduk
        : null;

    $indikatorList = $this->indikatorSpmBinkesmas();
    $savedItems = SpmSasaran::query()
        ->where('tahun', $tahun)
        ->where('bulan', $bulan)
        ->get();

    $viewName = collect([
        'operator.binkesmas.timker.spm',
        'operator.binkesmas.spm',
        'operator.binkesmas.spm-input',
        'operator.spm',
        'operator.spm-input',
        'operator.spm-edit',
    ])->first(fn ($v) => view()->exists($v));

    if (!$viewName) {
        abort(404, 'View SPM tidak ditemukan. Cek nama file di resources/views/operator/.');
    }

    return view($viewName, [
        'user'           => $user,
        'timker'         => $timker,
        'tahun'          => $tahun,
        'bulan'          => $bulan,
        'jumlahPenduduk' => $jumlahPenduduk,
        'namaWilayah'    => 'KOTA PONTIANAK',
        'indikatorList'  => $indikatorList,
        'savedItems'     => $savedItems,
    ]);
}

public function p3plTimker(Request $request, string $timker)
{
    $slug = strtolower(trim($timker));

    if ($slug === 'penyakit-menular') {
        $viewName = view()->exists('operator.p3pl.penyakit-menular')
            ? 'operator.p3pl.penyakit-menular'
            : 'operator.p3pl.spm';

        return view($viewName, [
            'user'   => $request->user(),
            'timker' => $timker,
            'tahun'  => (int) $request->get('tahun', now()->year),
        ]);
    }

    if (view()->exists("operator.p3pl.timker.{$slug}")) {
        return view("operator.p3pl.timker.{$slug}", [
            'user'   => $request->user(),
            'timker' => $timker,
            'tahun'  => (int) $request->get('tahun', now()->year),
        ]);
    }

    return view('operator.p3pl.penyakit-menular', [
        'user'   => $request->user(),
        'timker' => $timker,
        'tahun'  => (int) $request->get('tahun', now()->year),
    ]);
}

}