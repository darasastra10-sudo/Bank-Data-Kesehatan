<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\ViewerController;
use App\Http\Controllers\YankesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route publik
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'processLogin'])
    ->name('login.process');

Route::get('/captcha-image', [LoginController::class, 'captchaImage'])
    ->name('captcha.image');

// Route yang wajib login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Manajemen akun (Admin)
    Route::post('/admin/users', [AdminController::class, 'storeUser'])
        ->name('admin.users.store');

    Route::post('/admin/users/{user}/password', [AdminController::class, 'updatePassword'])
        ->name('admin.users.password');

    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])
        ->name('admin.users.destroy');
});

// Route yang wajib login dan menggunakan prevent.back
Route::middleware(['auth', 'prevent.back'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/operator/dashboard', [YankesController::class, 'operatorDashboard'])
        ->name('operator.dashboard');

    Route::get('/operator/yankesfar/timker/{timker}', [YankesController::class, 'yankesfarTimker'])
        ->name('operator.yankesfar.timker');

    Route::get('/operator/binkesmas/timker/gizi', function (Request $request) {
        return view('operator.binkesmas.gizi', [
            'timker' => 'gizi',
            'activeTab' => 'gizi',
            'tahun' => (int) $request->query('tahun', now()->year),
            'bulan' => (int) $request->query('bulan', now()->month),
        ]);
    })->name('operator.binkesmas.timker.gizi');

    Route::get('/operator/binkesmas/timker/{timker}', [YankesController::class, 'binkesmasTimker'])
        ->name('operator.binkesmas.timker');

    Route::get('/operator/p3pl/timker/{timker}', [YankesController::class, 'p3plTimker'])
        ->name('operator.p3pl.timker');

    // Portal 6 card viewer
    Route::get('/viewer/dashboard', [ViewerController::class, 'dashboard'])
        ->name('viewer.dashboard');

    // Tampilan grafik & statistik ketika card "SPM" diklik
    Route::get('/viewer/spm', [ViewerController::class, 'spm'])
        ->name('viewer.spm');

    Route::get('/viewer/data-version', [ViewerController::class, 'dataVersion'])
        ->name('viewer.data-version');

    Route::get('/operator/p3pl/penyakit-menular', [OperatorController::class, 'penyakitMenular'])
        ->name('operator.p3pl.penyakit-menular');

    // Input Data Penyakit Menular (TBC / DBD)
    Route::get('/operator/p3pl/penyakit-menular/input/{jenis}', function (string $jenis) {
        $jenis = strtolower($jenis);
        if (!in_array($jenis, ['tbc', 'dbd'], true)) {
            abort(404);
        }

        return view('operator.p3pl.penyakit-menular-input', [
            'jenis' => $jenis,
            'activeTab' => 'penyakit-menular',
        ]);
    })->name('operator.p3pl.penyakit-menular.input');

    Route::post('/operator/p3pl/penyakit-menular/input/{jenis}/simpan', function (string $jenis) {
        $jenis = strtolower($jenis);
        if (!in_array($jenis, ['tbc', 'dbd'], true)) {
            abort(404);
        }

        return back()->with('success', 'Data indikator ' . strtoupper($jenis) . ' berhasil diproses.');
    })->name('operator.p3pl.penyakit-menular.input.simpan');

    // Halaman Data Rekap Penyakit Menular (TBC / DBD)
    Route::get('/operator/p3pl/penyakit-menular/data', function (Request $request) {
        $jenis = strtolower((string) $request->query('jenis', 'tbc'));
        if (!in_array($jenis, ['tbc', 'dbd'], true)) {
            $jenis = 'tbc';
        }
        $tahun = (int) $request->query('tahun', now()->year);

        return view('operator.p3pl.penyakit-menular-data', [
            'jenis' => $jenis,
            'jenisAktif' => $jenis,
            'tahunAktif' => $tahun,
            'activeTab' => 'penyakit-menular',
        ]);
    })->name('operator.p3pl.penyakit-menular.data');

    // Halaman Grafik Penyakit Menular (TBC / DBD)
    Route::get('/operator/p3pl/penyakit-menular/grafik', function (Request $request) {
        $jenis = strtolower((string) $request->query('jenis', 'tbc'));
        if (!in_array($jenis, ['tbc', 'dbd'], true)) {
            $jenis = 'tbc';
        }
        $tahun = (int) $request->query('tahun', now()->year);

        return view('operator.p3pl.penyakit-menular-grafik', [
            'jenis' => $jenis,
            'jenisAktif' => $jenis,
            'tahunAktif' => $tahun,
            'activeTab' => 'penyakit-menular',
        ]);
    })->name('operator.p3pl.penyakit-menular.grafik');

    // Tampilan grafik & statistik ketika card "P3PL" diklik
    Route::get('/viewer/p3pl', function (Request $request) {
        $jenis = strtolower((string) $request->query('jenis', 'tbc'));
        if (!in_array($jenis, ['tbc', 'dbd'], true)) {
            $jenis = 'tbc';
        }
        $tahun = (int) $request->query('tahun', now()->year);
        $timker = (string) $request->query('timker', 'penyakit_menular');

        return view('viewer.p3pl', [
            'jenisAktif' => $jenis,
            'tahunAktif' => $tahun,
            'timkerAktif' => $timker,
        ]);
    })->name('viewer.p3pl');

    // Modul Gizi (Binkesmas)
    Route::get('/operator/binkesmas/gizi', function (Request $request) {
        return view('operator.binkesmas.gizi', [
            'activeTab' => 'gizi',
            'tahun' => (int) $request->query('tahun', now()->year),
            'bulan' => (int) $request->query('bulan', now()->month),
        ]);
    })->name('operator.binkesmas.gizi.menu');

    Route::get('/operator/binkesmas/gizi/data', function (Request $request) {
        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = (int) $request->query('bulan', now()->month);
        $sheet = strtolower((string) $request->query('sheet', 'status-gizi-balita'));
        if ($sheet === 'balita') {
            $sheet = 'balita-ditimbang';
        }

        $balitaRecords = session("gizi_store.balita-ditimbang.{$tahun}.{$bulan}", []);
        $statusRecords = session("gizi_store.status-gizi-balita.{$tahun}.{$bulan}", []);

        $ditimbangMap = [];
        foreach ($balitaRecords as $r) {
            $pusKey = strtolower(trim((string) ($r['puskesmas'] ?? '')));
            if ($pusKey !== '') {
                $ditimbangMap[$pusKey] = (int) ($r['ditimbang_lp'] ?? 0);
            }
        }

        return view('operator.binkesmas.gizi-data', [
            'activeTab' => 'data',
            'sheet' => $sheet,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'records' => $sheet === 'balita-ditimbang' ? $balitaRecords : $statusRecords,
            'balitaDitimbangRecords' => $balitaRecords,
            'ditimbangMap' => $ditimbangMap,
        ]);
    })->name('operator.binkesmas.gizi.index');

    Route::get('/operator/binkesmas/gizi/grafik', function (Request $request) {
        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = (int) $request->query('bulan', now()->month);
        $sheet = strtolower((string) $request->query('sheet', 'status-gizi-balita'));
        if ($sheet === 'balita') {
            $sheet = 'balita-ditimbang';
        }

        $balitaRecords = session("gizi_store.balita-ditimbang.{$tahun}.{$bulan}", []);
        $statusRecords = session("gizi_store.status-gizi-balita.{$tahun}.{$bulan}", []);

        $ditimbangMap = [];
        foreach ($balitaRecords as $r) {
            $pusKey = strtolower(trim((string) ($r['puskesmas'] ?? '')));
            if ($pusKey !== '') {
                $ditimbangMap[$pusKey] = (int) ($r['ditimbang_lp'] ?? 0);
            }
        }

        return view('operator.binkesmas.gizi-grafik', [
            'activeTab' => 'grafik',
            'sheet' => $sheet,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'records' => $sheet === 'balita-ditimbang' ? $balitaRecords : $statusRecords,
            'balitaDitimbangRecords' => $balitaRecords,
            'ditimbangMap' => $ditimbangMap,
        ]);
    })->name('operator.binkesmas.gizi.grafik');

    Route::get('/operator/binkesmas/gizi/input', function (Request $request) {
        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = (int) $request->query('bulan', now()->month);
        $sheet = strtolower((string) $request->query('sheet', 'status-gizi-balita'));

        $balitaRecords = session("gizi_store.balita-ditimbang.{$tahun}.{$bulan}", []);
        $statusRecords = session("gizi_store.status-gizi-balita.{$tahun}.{$bulan}", []);

        $ditimbangMap = [];
        foreach ($balitaRecords as $r) {
            $pusKey = strtolower(trim((string) ($r['puskesmas'] ?? '')));
            if ($pusKey !== '') {
                $ditimbangMap[$pusKey] = (int) ($r['ditimbang_lp'] ?? 0);
            }
        }

        $isBalita = in_array($sheet, ['balita-ditimbang', 'balita'], true);
        $view = $isBalita
            ? 'operator.binkesmas.gizi-input-balita'
            : 'operator.binkesmas.gizi-input';

        return view($view, [
            'activeTab' => 'input',
            'sheet' => $sheet,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'existingData' => $isBalita ? $balitaRecords : $statusRecords,
            'balitaDitimbangRecords' => $balitaRecords,
            'ditimbangMap' => $ditimbangMap,
        ]);
    })->name('operator.binkesmas.gizi.create');

    Route::post('/operator/binkesmas/gizi/input/simpan', function (Request $request) {
        $sheet = strtolower((string) $request->input('sheet', 'status-gizi-balita'));
        if ($sheet === 'balita') {
            $sheet = 'balita-ditimbang';
        }

        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = (int) $request->input('bulan', now()->month);
        $rows = array_values((array) $request->input('rows', []));

        session()->put("gizi_store.{$sheet}.{$tahun}.{$bulan}", $rows);

        return redirect()->route('operator.binkesmas.gizi.create', [
            'sheet' => $sheet,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ])->with('success', 'Data Gizi berhasil disimpan untuk periode ' . $bulan . '/' . $tahun . '.');
    })->name('operator.binkesmas.gizi.store');

    // Input Data SPM
    Route::get('/operator/spm', [OperatorController::class, 'operatorSpm'])
        ->name('operator.spm');

    // Proses penyimpanan data SPM
    Route::post('/operator/spm', [OperatorController::class, 'storeOperatorSpm'])
        ->name('operator.spm.store');

    Route::get('/operator/data-kesehatan', [YankesController::class, 'operatorDataKesehatan'])
        ->name('operator.data-kesehatan');

    Route::get('/operator/statistik', [YankesController::class, 'operatorStatistik'])
        ->name('operator.statistik');

    Route::get('/operator/spm/edit', [OperatorController::class, 'editSpm'])
        ->name('operator.spm.edit');

});