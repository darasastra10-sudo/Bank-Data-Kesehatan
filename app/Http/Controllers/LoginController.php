<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin(Request $request)
    {
        $showCaptcha = (bool) $request->session()->get('login_requires_captcha', false);

        return view('auth.login', compact('showCaptcha'));
    }

    public function processLogin(Request $request)
    {
        $requiresCaptcha = (bool) $request->session()->get('login_requires_captcha', false)
            || $request->filled('captcha');

        $rules = [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];

        if ($requiresCaptcha) {
            $rules['captcha'] = [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($request) {
                    $expected = (string) $request->session()->get('login_captcha_code', '');
                    $request->session()->forget('login_captcha_code');

                    if ($expected === '' || strtoupper(trim($value)) !== strtoupper($expected)) {
                        $fail('Kode CAPTCHA yang dimasukkan tidak sesuai.');
                    }
                },
            ];
        }

        $validated = $request->validate($rules, [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'captcha.required'  => 'Kode CAPTCHA wajib diisi.',
        ]);

        $usernameClean = trim($validated['username']);
        $usernameKey = strtolower($usernameClean);

        $user = User::where('username', $usernameClean)->first();
        $passwordValid = $user && Hash::check($validated['password'], $user->password);

        // Tahap 1: Munculkan CAPTCHA setelah tombol login ditekan
        if (! $requiresCaptcha) {
            $request->session()->put('login_requires_captcha', true);

            if ($passwordValid) {
                $request->session()->put('login_pending_user_id', $user->id);

                return back()
                    ->with('swal_info', 'Silakan masukkan kode CAPTCHA untuk melanjutkan login.')
                    ->onlyInput('username');
            }

            $request->session()->forget('login_pending_user_id');

            // Ambil pesan cache jika akun ini baru saja diubah password-nya atau dihapus admin (1 pesan saja)
            $notice = Cache::pull("login_notice:username:{$usernameKey}");
            if ($notice) {
                return back()
                    ->with('swal_warning', $notice)
                    ->onlyInput('username');
            }

            return back()
                ->withErrors(['username' => 'Username atau password tidak sesuai.'])
                ->onlyInput('username');
        }

        // Tahap 2: CAPTCHA sudah lolos divalidasi -> verifikasi kredensial dan login
        $request->session()->put('login_requires_captcha', true);

        $pendingUserId = $request->session()->pull('login_pending_user_id');
        $targetUser = ($pendingUserId && $user && (int) $user->id === (int) $pendingUserId && $passwordValid)
            ? $user
            : ($passwordValid ? $user : null);

        if (! $targetUser) {
            $notice = Cache::pull("login_notice:username:{$usernameKey}");
            if ($notice) {
                return back()
                    ->with('swal_warning', $notice)
                    ->onlyInput('username');
            }

            return back()
                ->withErrors(['username' => 'Username atau password tidak sesuai.'])
                ->onlyInput('username');
        }

        // Ambil & bersihkan notice jika ada, lalu langsung loginkan user
        $userNotice = Cache::pull("login_notice:user:{$targetUser->id}");
        Cache::forget("login_notice:username:{$usernameKey}");

        $request->session()->forget(['login_requires_captcha', 'login_pending_user_id', 'url.intended']);
        $targetUser->forceFill([
            'last_login_at' => now(),
        ])->save();

        Auth::login($targetUser);
        $request->session()->regenerate();

        $role = strtoupper(trim((string) ($targetUser->role ?? '')));

        $redirect = match ($role) {
            'ADMIN'    => redirect()->route('admin.dashboard'),
            'OPERATOR' => redirect()->route('operator.dashboard'),
            'VIEWER'   => redirect()->route('viewer.dashboard'),
            default    => redirect()->route('viewer.dashboard'),
        };

        return $userNotice ? $redirect->with('swal_info', $userNotice) : $redirect;
    }

    public function captchaImage(Request $request)
    {
        $pool = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $pool[random_int(0, strlen($pool) - 1)];
        }

        $request->session()->put('login_captcha_code', $code);

        $width  = 165;
        $height = 46;
        $image  = imagecreatetruecolor($width, $height);

        $bgColor    = imagecolorallocate($image, 238, 244, 251);
        $textColor  = imagecolorallocate($image, 10, 58, 118);
        $accentText = imagecolorallocate($image, 18, 92, 168);
        $lineColor  = imagecolorallocate($image, 148, 180, 214);
        $dotColor   = imagecolorallocate($image, 165, 192, 222);

        imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

        for ($i = 0; $i < 45; $i++) {
            imagesetpixel(
                $image,
                random_int(6, $width - 6),
                random_int(6, $height - 6),
                $dotColor
            );
        }

        imagesetthickness($image, 1);
        for ($g = 0; $g < 2; $g++) {
            $x1 = random_int(5, 30);
            $y1 = random_int(10, $height - 10);
            $x2 = random_int($width - 35, $width - 5);
            $y2 = random_int(10, $height - 10);
            imageline($image, $x1, $y1, $x2, $y2, $lineColor);
        }

        $font       = 5;
        $charHeight = imagefontheight($font);
        $spacing    = 26;
        $startX     = 18;
        $baseY      = (int) (($height - $charHeight) / 2);

        for ($i = 0; $i < strlen($code); $i++) {
            $x     = $startX + ($i * $spacing) + random_int(-2, 2);
            $y     = $baseY + random_int(-4, 4);
            $color = ($i % 2 === 0) ? $textColor : $accentText;

            imagechar($image, $font, $x, $y, $code[$i], $color);
        }

        ob_start();
        imagepng($image);
        $pngData = ob_get_clean();
        imagedestroy($image);

        return response($pngData, 200, [
            'Content-Type'  => 'image/png',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'        => 'no-cache',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah berhasil logout.');
    }
}