<?php

namespace App\Http\Controllers;

use App\Models\SpmSasaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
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

    public function dashboard(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $spmChart = $this->buildSpmChartData($tahun, 'KOTA PONTIANAK');
        $users = User::orderBy('id', 'desc')->get();

        return view('admin.dashboard', [
            'tahun'          => $tahun,
            'dataSpm'        => $spmChart['dataSpm'],
            'chartLabels'    => $spmChart['labels'],
            'chartJumlah'    => $spmChart['jumlah'],
            'chartLaki'      => $spmChart['laki'],
            'chartPerempuan' => $spmChart['perempuan'],
            'users'          => $users,
        ]);
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['nullable', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', Rule::in(['ADMIN', 'OPERATOR', 'VIEWER'])],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'role.required'     => 'Role wajib dipilih.',
        ]);

        User::create([
            'name'                => $validated['name'] ?: $validated['username'],
            'username'            => trim($validated['username']),
            'password'            => Hash::make($validated['password']),
            'role'                => strtoupper($validated['role']),
            'password_changed_at' => now(),
        ]);

        return back()->with('success', "Akun {$validated['username']} berhasil ditambahkan.");
    }

    public function updatePassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min'      => 'Password baru minimal 8 karakter.',
        ]);

        $user->update([
            'password'            => Hash::make($validated['new_password']),
            'password_changed_at' => now(),
        ]);

        return back()->with('success', "Password untuk akun {$user->username} berhasil diperbarui.");
    }

    public function destroyUser(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri yang sedang login.');
        }

        $username = $user->username;
        $user->delete();

        return back()->with('success', "Akun {$username} berhasil dihapus.");
    }
}