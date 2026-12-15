<?php

namespace App\Http\Controllers;

use App\Models\PendudukTahun;
use App\Models\SpmSasaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperatorController extends Controller
{
    public function operatorSpm(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (method_exists($user, 'loadMissing')) {
            $user->loadMissing('bidang');
        }

        $tahun = (int) $request->get('tahun', now()->year);
        $bulan = max(1, min(4, (int) $request->get('bulan', ceil(now()->month / 3))));

        $jumlahPenduduk = null;
        if (class_exists(PendudukTahun::class)) {
            $recordPenduduk = PendudukTahun::where('tahun', $tahun)->first();
            if ($recordPenduduk && (int) $recordPenduduk->jumlah_penduduk > 0) {
                $jumlahPenduduk = (int) $recordPenduduk->jumlah_penduduk;
            }
        }

        $bidangData = (method_exists($user, 'relationLoaded') && $user->relationLoaded('bidang'))
            ? $user->getRelation('bidang')
            : ($user->getAttribute('bidang') ?? (method_exists($user, 'bidang') ? $user->bidang : null));

        $kodeBidang = strtolower(trim((string) (
            data_get($bidangData, 'kode')
            ?? data_get($bidangData, 'slug')
            ?? data_get($bidangData, 'nama_bidang')
            ?? data_get($bidangData, 'nama')
            ?? (is_string($bidangData) ? $bidangData : null)
            ?? $user->getRawOriginal('bidang')
            ?? $user->username
            ?? ''
        )));

        $semuaIndikator = [
            ['kode' => 'ibu_hamil', 'nama' => 'Ibu Hamil', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'ibu_bersalin', 'nama' => 'Ibu Bersalin', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'bayi_baru_lahir', 'nama' => 'Kelahiran Hidup/Bayi Baru Lahir', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'balita', 'nama' => 'Balita', 'formula' => '0 - 59 Bulan 29 Hari', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'anak_usia_dasar', 'nama' => 'Anak Usia Pendidikan Dasar', 'formula' => '7 - 15 tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'usia_produktif_ptm', 'nama' => 'Usia Produktif PTM', 'formula' => '15-59 tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'usia_lanjut', 'nama' => 'Usia Lanjut', 'formula' => '≥ 60 Tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'diabetes_melitus', 'nama' => 'Diabetes Melitus (DM)', 'formula' => '3,3*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'hipertensi', 'nama' => 'Hipertensi', 'formula' => '9,8*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'orang_dengan_risiko_terinfeksi_hiv', 'nama' => 'Orang dengan Risiko terinfeksi HIV', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'orang_terduga_tb', 'nama' => 'Orang Terduga TB', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'odgj', 'nama' => 'ODGJ', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ];

        if ($kodeBidang === 'binkesmas' || str_contains($kodeBidang, 'binkesmas')) {
            $indikatorList = array_slice($semuaIndikator, 0, 7);
            $targetView = view()->exists('operator.binkesmas.spm')
                ? 'operator.binkesmas.spm'
                : 'operator.spm';

            return view($targetView, compact(
                'user',
                'tahun',
                'bulan',
                'jumlahPenduduk',
                'indikatorList'
            ));
        }

        if ($kodeBidang === 'p3pl' || str_contains($kodeBidang, 'p3pl')) {
            $indikatorList = [
                ['kode' => 'usia_produktif_ptm', 'nama' => 'Usia Produktif PTM', 'formula' => '15-59 tahun', 'laki' => 0, 'perempuan' => 0],
                ['kode' => 'diabetes_melitus', 'nama' => 'Diabetes Melitus (DM)', 'formula' => '3,3*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
                ['kode' => 'hipertensi', 'nama' => 'Hipertensi', 'formula' => '9,8*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
                ['kode' => 'orang_dengan_risiko_terinfeksi_hiv', 'nama' => 'Orang dengan Risiko terinfeksi HIV', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
                ['kode' => 'orang_terduga_tb', 'nama' => 'Orang Terduga TB', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ];

            $targetView = view()->exists('operator.p3pl.spm')
                ? 'operator.p3pl.spm'
                : 'operator.spm';

            return view($targetView, compact(
                'user',
                'tahun',
                'bulan',
                'jumlahPenduduk',
                'indikatorList'
            ));
        }

        $indikatorList = $semuaIndikator;
        $targetView = view()->exists('operator.spm')
            ? 'operator.spm'
            : 'operator.p3pl.spm';

        return view($targetView, compact(
            'user',
            'tahun',
            'bulan',
            'jumlahPenduduk',
            'indikatorList'
        ));
    }

   public function editSpm(Request $request)
    {
        $user = Auth::user();
        if ($user && method_exists($user, 'loadMissing')) {
            $user->loadMissing('bidang');
        }

        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = max(1, min(4, (int) $request->input('bulan', ceil(now()->month / 3))));

        $jumlahPendudukInput = null;
        $jumlahPenduduk = null;

        if (class_exists(PendudukTahun::class)) {
            $recordPenduduk = PendudukTahun::where('tahun', $tahun)->first();
            if ($recordPenduduk && (int) $recordPenduduk->jumlah_penduduk > 0) {
                $jumlahPendudukInput = (int) $recordPenduduk->jumlah_penduduk;
                $jumlahPenduduk = (int) $recordPenduduk->jumlah_penduduk;
            }
        }

        $savedItems = SpmSasaran::query()
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->get();

        $bidangData = null;
        if ($user) {
            $bidangData = (method_exists($user, 'relationLoaded') && $user->relationLoaded('bidang'))
                ? $user->getRelation('bidang')
                : ($user->getAttribute('bidang') ?? (method_exists($user, 'bidang') ? $user->bidang : null));
        }

        $kodeBidang = strtolower(trim((string) (
            data_get($bidangData, 'kode')
            ?? data_get($bidangData, 'slug')
            ?? data_get($bidangData, 'nama_bidang')
            ?? data_get($bidangData, 'nama')
            ?? (is_string($bidangData) ? $bidangData : null)
            ?? ($user ? $user->getRawOriginal('bidang') : null)
            ?? ($user ? $user->username : null)
            ?? ''
        )));

        $binkesmasList = [
            ['kode' => 'ibu_hamil', 'nama' => 'Ibu Hamil', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'ibu_bersalin', 'nama' => 'Ibu Bersalin', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'bayi_baru_lahir', 'nama' => 'Kelahiran Hidup/Bayi Baru Lahir', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'balita', 'nama' => 'Balita', 'formula' => '0 - 59 Bulan 29 Hari', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'anak_usia_dasar', 'nama' => 'Anak Usia Pendidikan Dasar', 'formula' => '7 - 15 tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'usia_lanjut', 'nama' => 'Usia Lanjut', 'formula' => '≥ 60 Tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'odgj', 'nama' => 'ODGJ', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ];

        $p3plList = [
            ['kode' => 'usia_produktif_ptm', 'nama' => 'Usia Produktif PTM', 'formula' => '15-59 tahun', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'diabetes_melitus', 'nama' => 'Diabetes Melitus (DM)', 'formula' => '3,3*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'hipertensi', 'nama' => 'Hipertensi', 'formula' => '9,8*jumlah pddk >= 15 th / 100', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'orang_dengan_risiko_terinfeksi_hiv', 'nama' => 'Orang dengan Risiko terinfeksi HIV', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
            ['kode' => 'orang_terduga_tb', 'nama' => 'Orang Terduga TB', 'formula' => '-', 'laki' => 0, 'perempuan' => 0],
        ];

        $candidates = [];
        $indikatorList = array_merge($binkesmasList, $p3plList);

        if ($kodeBidang === 'binkesmas' || str_contains($kodeBidang, 'binkesmas')) {
            $indikatorList = $binkesmasList;
            $candidates[] = 'operator.binkesmas.spm-edit';
        } elseif ($kodeBidang === 'p3pl' || str_contains($kodeBidang, 'p3pl')) {
            $indikatorList = $p3plList;
            $candidates[] = 'operator.p3pl.spm-edit';
        }

        $candidates = array_merge($candidates, [
            'operator.spm-edit',
            'operator.binkesmas.spm',
            'operator.p3pl.spm',
            'operator.spm',
        ]);

        $targetView = collect($candidates)->first(fn ($v) => view()->exists($v));
        abort_unless($targetView, 404, 'View edit SPM belum ditemukan.');

        return view($targetView, [
            'user'                => $user,
            'tahun'               => $tahun,
            'bulan'               => $bulan,
            'tahunAktif'          => $tahun,
            'bulanAktif'          => $bulan,
            'jumlahPenduduk'      => $jumlahPenduduk,
            'jumlahPendudukInput' => $jumlahPendudukInput,
            'savedItems'          => $savedItems,
            'savedSpm'            => $savedItems,
            'indikatorList'       => $indikatorList,
            'isEditMode'          => true,
        ]);
    }

    public function updateOperatorSpm(Request $request)
    {
        return $this->simpanSpm($request, true);
    }

    private function simpanSpm(Request $request, bool $isEdit)
    {
        // Bersihkan leading zero / karakter non-angka sebelum validasi
        $items = $request->input('items', []);
        foreach ($items as $i => $item) {
            if (is_array($item)) {
                if (array_key_exists('laki', $item) && $item['laki'] !== null && $item['laki'] !== '') {
                    $items[$i]['laki'] = (int) preg_replace('/[^\d-]/', '', (string) $item['laki']);
                }
                if (array_key_exists('perempuan', $item) && $item['perempuan'] !== null && $item['perempuan'] !== '') {
                    $items[$i]['perempuan'] = (int) preg_replace('/[^\d-]/', '', (string) $item['perempuan']);
                }
            }
        }
        $request->merge(['items' => $items]);

        $validated = $request->validate([
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'jumlah_penduduk' => ['nullable', 'integer', 'min:0'],
            'items' => ['required', 'array'],
            'items.*.indikator' => ['required', 'string', 'max:255'],
            'items.*.formula' => ['nullable', 'string', 'max:255'],
            'items.*.laki' => ['nullable', 'integer', 'min:0'],
            'items.*.perempuan' => ['nullable', 'integer', 'min:0'],
        ]);

        $tahun = (int) $validated['tahun'];
        $bulan = (int) $validated['bulan'];
        $jumlahPendudukInput = $validated['jumlah_penduduk'] ?? null;

        if (!is_null($jumlahPendudukInput) && (int) $jumlahPendudukInput > 0 && class_exists(\App\Models\PendudukTahun::class)) {
            \App\Models\PendudukTahun::updateOrCreate(
                ['tahun' => $tahun],
                ['jumlah_penduduk' => (int) $jumlahPendudukInput]
            );
        }

        foreach ($validated['items'] as $row) {
            $laki = (int) ($row['laki'] ?? 0);
            $perempuan = (int) ($row['perempuan'] ?? 0);
            $jumlah = $laki + $perempuan;

            $payload = [
                'laki_laki' => $laki,
                'perempuan' => $perempuan,
                'jumlah'    => $jumlah,
            ];

            if (array_key_exists('formula', $row)) {
                $payload['formula'] = $row['formula'];
            }

            SpmSasaran::updateOrCreate(
                [
                    'tahun'     => $tahun,
                    'bulan'     => $bulan,
                    'indikator' => $row['indikator'],
                ],
                $payload
            );
        }

        $aksiTipe = $isEdit ? 'edit' : 'create';
        $aksiPesan = $isEdit ? 'diperbarui' : 'ditambahkan';

        return redirect()
            ->route('operator.data-kesehatan', ['tahun' => $tahun, 'bulan' => $bulan])
            ->with('success', "Data indikator bulan {$bulan} tahun {$tahun} berhasil {$aksiPesan}.")
            ->with('aksi_tipe', $aksiPesan === 'diperbarui' ? 'edit' : 'create');
    }

    public function storeOperatorSpm(Request $request)
    {
        $validatedPenduduk = $request->validate([
            'tahun'           => ['nullable', 'integer'],
            'jumlah_penduduk' => ['nullable', 'integer', 'min:0'],
        ]);

        $tahun = (int) ($validatedPenduduk['tahun'] ?? $request->get('tahun', now()->year));
        $jumlahPendudukInput = $validatedPenduduk['jumlah_penduduk'] ?? null;

        if (!is_null($jumlahPendudukInput) && (int) $jumlahPendudukInput > 0 && class_exists(\App\Models\PendudukTahun::class)) {
            \App\Models\PendudukTahun::updateOrCreate(
                ['tahun' => $tahun],
                ['jumlah_penduduk' => (int) $jumlahPendudukInput]
            );
        }

        return $this->simpanSpm($request, $request->boolean('is_edit'));
    }

    public function penyakitMenular(\Illuminate\Http\Request $request)
    {
        $jenisAktif = strtolower((string) $request->query('jenis', 'tbc'));
        $tahunAktif = (int) $request->query('tahun', date('Y'));
        $bulanAktif = str_pad((string) $request->query('bulan', date('m')), 2, '0', STR_PAD_LEFT);

        $user = auth()->user();
        $namaOperator = $user->name ?? 'Operator P3PL';
        $bidangOperator = $user->bidang ?? 'Bidang P3PL';

        $dashP3plUrl = url('/operator/dashboard?bidang=p3pl');
        $inputPmUrl = url('/operator/p3pl/penyakit-menular');
        $dataPmUrl = url('/operator/p3pl/penyakit-menular/data');
        $grafikPmUrl = url('/operator/p3pl/penyakit-menular/grafik');

        // Sesuaikan nama view dengan file Blade halaman Input kamu
        return view('operator.p3pl.penyakit-menular', compact(
            'jenisAktif',
            'tahunAktif',
            'bulanAktif',
            'namaOperator',
            'bidangOperator',
            'dashP3plUrl',
            'inputPmUrl',
            'dataPmUrl',
            'grafikPmUrl'
        ));
    }
}