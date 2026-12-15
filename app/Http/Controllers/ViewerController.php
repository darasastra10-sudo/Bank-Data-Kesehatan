<?php

namespace App\Http\Controllers;

use App\Models\PendudukTahun;
use App\Models\SpmSasaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewerController extends Controller
{
    public function dataVersion(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);

        return response()->json([
            'tahun'   => $tahun,
            'version' => $this->buildSpmDataVersion($tahun),
        ]);
    }

    /**
     * Halaman utama Viewer: menampilkan portal 6 card kategori.
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        if ($user && method_exists($user, 'bidang')) {
            $user->load('bidang');
        }

        return view('viewer.dashboard', compact('user'));
    }

    /**
     * Halaman kategori SPM: menampilkan grafik & statistik SPM yang sudah ada.
     */
    public function spm(Request $request)
    {
        $user = Auth::user();
        if ($user && method_exists($user, 'bidang')) {
            $user->load('bidang');
        }

        $tahun = (int) $request->get('tahun', now()->year);

        $jumlahPenduduk = null;
        if (class_exists(PendudukTahun::class)) {
            $recordPenduduk = PendudukTahun::where('tahun', $tahun)->first();
            if ($recordPenduduk && (int) $recordPenduduk->jumlah_penduduk > 0) {
                $jumlahPenduduk = (int) $recordPenduduk->jumlah_penduduk;
            }
        }

        $tanggalAwal  = $request->get('tanggal_awal');
        $tanggalAkhir = $request->get('tanggal_akhir');

        $masterIndikator = [
            ['kode' => 'ibu_hamil', 'nama' => 'Ibu Hamil', 'formula' => '-'],
            ['kode' => 'ibu_bersalin', 'nama' => 'Ibu Bersalin', 'formula' => '-'],
            ['kode' => 'bayi_baru_lahir', 'nama' => 'Kelahiran Hidup/Bayi Baru Lahir', 'formula' => '-'],
            ['kode' => 'balita', 'nama' => 'Balita', 'formula' => '0 - 59 Bulan 29 Hari'],
            ['kode' => 'anak_usia_dasar', 'nama' => 'Anak Usia Pendidikan Dasar', 'formula' => '7 - 15 tahun'],
            ['kode' => 'usia_produktif_ptm', 'nama' => 'Usia Produktif PTM', 'formula' => '15-59 tahun'],
            ['kode' => 'usia_lanjut', 'nama' => 'Usia Lanjut', 'formula' => '≥ 60 Tahun'],
            ['kode' => 'diabetes_melitus', 'nama' => 'Diabetes Melitus (DM)', 'formula' => '3,3*jumlah pddk >= 15 th / 100'],
            ['kode' => 'hipertensi', 'nama' => 'Hipertensi', 'formula' => '9,8*jumlah pddk >= 15 th / 100'],
            ['kode' => 'orang_dengan_risiko_terinfeksi_hiv', 'nama' => 'Orang dengan Risiko terinfeksi HIV', 'formula' => '-'],
            ['kode' => 'orang_terduga_tb', 'nama' => 'Orang Terduga TB', 'formula' => '-'],
            ['kode' => 'odgj', 'nama' => 'ODGJ', 'formula' => '-'],
        ];

        $bulanAwal = !empty($tanggalAwal)
            ? max(1, min(12, (int) Carbon::parse($tanggalAwal)->month))
            : 1;

        $bulanAkhir = !empty($tanggalAkhir)
            ? max(1, min(12, (int) Carbon::parse($tanggalAkhir)->month))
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
                    ? Carbon::parse($lastUpdated)->format('d M Y H:i')
                    : '-',
            ];
        });

        $totalLaki = $statistikRows->sum('laki');
        $totalPerempuan = $statistikRows->sum('perempuan');
        $totalJumlah = $statistikRows->sum('jumlah');
        $totalPersen = $jumlahPenduduk > 0 ? round((($totalJumlah / $jumlahPenduduk) * 100), 2) : 0;

        $indikatorDipilih = (string) $request->get('indikator', 'Ibu Hamil');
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
                    ? Carbon::parse($activeRecords->max('updated_at'))->format('d M Y H:i')
                    : '-',
            ]
            : ($statistikRows->firstWhere('indikator', $indikatorDipilih) ?? $statistikRows->first());

        $trenLabels = collect();
        $trenJumlah = collect();
        $trenPersen = collect();

        for ($b = $bulanAwal; $b <= $bulanAkhir; $b++) {
            $labelBulan = Carbon::create()->month($b)->locale('id')->translatedFormat('M') . ' ' . $tahun;
            $trenLabels->push($labelBulan);

            $bulanRows = $activeRecords->where('bulan', $b);
            if (!$isPilihSemua) {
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

        $dataVersion = $this->buildSpmDataVersion($tahun);

        return view('viewer.spm', compact(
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
            'totalLaki',
            'totalPerempuan',
            'totalJumlah',
            'totalPersen',
            'dataVersion'
        ));
    }

    private function buildSpmDataVersion(int $tahun): string
    {
        if (!class_exists(SpmSasaran::class)) {
            return md5((string) $tahun);
        }

        $query = SpmSasaran::query()->where('tahun', $tahun);

        $totalRows = (int) (clone $query)->count();
        $maxId     = (int) ((clone $query)->max('id') ?? 0);
        $maxUpdate = (string) ((clone $query)->max('updated_at') ?? '');

        return md5($tahun . '|' . $totalRows . '|' . $maxId . '|' . $maxUpdate);
    }
}