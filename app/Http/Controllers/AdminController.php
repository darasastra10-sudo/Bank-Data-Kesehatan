<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::orderBy('id', 'desc')->get();

        return view('admin.dashboard', [
            'users' => $users,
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

        $cleanUsername = trim($validated['username']);

        User::create([
            'name'                => $validated['name'] ?: $cleanUsername,
            'username'            => $cleanUsername,
            'password'            => $validated['password'],
            'role'                => strtoupper($validated['role']),
            'password_changed_at' => now(),
        ]);

        return back()->with('success', "Akun {$cleanUsername} berhasil ditambahkan.");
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
            'password'            => $validated['new_password'],
            'password_changed_at' => now(),
        ]);

        $notice = "Password untuk akun '{$user->username}' telah diubah oleh Admin. Password lama tidak berlaku lagi, silakan masuk dengan password terbaru.";
        Cache::put('login_notice:username:' . strtolower($user->username), $notice, now()->addDays(7));
        Cache::put("login_notice:user:{$user->id}", $notice, now()->addDays(7));

        return back()->with('success', "Password untuk akun {$user->username} berhasil diperbarui.");
    }

    public function destroyUser(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri yang sedang login.');
        }

        $username = $user->username;
        $userId = $user->id;

        $user->delete();

        $notice = "Akun '{$username}' telah dihapus oleh Admin dan tidak dapat digunakan lagi untuk masuk.";
        Cache::put('login_notice:username:' . strtolower($username), $notice, now()->addDays(7));
        Cache::put("login_notice:user:{$userId}", $notice, now()->addDays(7));

        return back()->with('success', "Akun {$username} berhasil dihapus.");
    }
}