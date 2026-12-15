<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Pelayanan Kesehatan</title>
    <link href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <style>
        :root {
            --navy-dark: #06244f;
            --navy-mid: #0c478a;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: var(--navy-dark);
            position: relative;
            overflow-x: hidden;
        }

        /* Foto gedung tampil bersih dengan gradasi lembut hanya di sisi kiri agar teks mudah dibaca */
        .bg-building {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(
                    90deg,
                    rgba(5, 31, 68, 0.86) 0%,
                    rgba(5, 31, 68, 0.58) 42%,
                    rgba(5, 31, 68, 0.14) 100%
                ),
                url('<?php echo e(asset('images/gedung-dinkes.png')); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.92;
            z-index: 0;
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .hero-copy {
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
        }

        .brand-title {
            font-size: clamp(1.8rem, 3.2vw, 2.5rem);
            font-weight: 700;
            line-height: 1.18;
            color: #ffffff;
        }

        .brand-accent {
            width: 44px;
            height: 4px;
            background: #20c997;
            border-radius: 4px;
            margin: 0.9rem 0 1rem;
        }

        .logo-badge {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            backdrop-filter: blur(4px);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .logo-badge--card {
            width: 64px;
            height: 64px;
            background: #f4f7fb;
            backdrop-filter: none;
            margin: 0 auto 0.5rem;
        }

        .logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 14px;
            box-shadow: 0 18px 40px rgba(3, 18, 42, 0.28);
            padding: 1.75rem 2rem;
        }

        .form-control {
            border-color: #dce3ec;
            padding: 0.62rem 0.85rem;
            font-size: 0.92rem;
        }

        .form-control:focus {
            border-color: var(--navy-mid);
            box-shadow: 0 0 0 0.2rem rgba(12, 71, 138, 0.15);
        }

        .password-box {
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #dce3ec;
            border-radius: 8px;
            overflow: hidden;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .password-box:focus-within {
            border-color: var(--navy-mid);
            box-shadow: 0 0 0 0.2rem rgba(12, 71, 138, 0.15);
        }

        .password-box .form-control {
            border: 0 !important;
            box-shadow: none !important;
            background: transparent;
            flex: 1 1 auto;
            padding: 0.62rem 0.85rem;
        }

        /* Sembunyikan ikon reveal & clear bawaan Edge/IE */
        .password-box input::-ms-reveal,
        .password-box input::-ms-clear {
            display: none !important;
            width: 0;
            height: 0;
        }

        .btn-toggle-password {
            border: 0;
            background: transparent;
            color: #6c757d;
            padding: 0 0.75rem;
            align-self: stretch;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .btn-toggle-password:hover {
            color: #212529;
        }

        .captcha-box {
            background: #eef4fb;
            border: 1px solid #d4e2f2;
            border-radius: 8px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .captcha-box img {
            max-height: 100%;
            width: auto;
            object-fit: contain;
        }

        .btn-masuk {
            background: #072857;
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.68rem 1rem;
            border-radius: 8px;
        }

        .btn-masuk:hover,
        .btn-masuk:focus {
            background: #0b3b7d;
            color: #fff;
        }

        .footer-copy {
            position: relative;
            z-index: 1;
            color: #ffffff;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.65);
            font-size: 0.78rem;
            text-align: center;
            padding-bottom: 1rem;
        }
    </style>
</head>
<body class="d-flex flex-column justify-content-between">
    <div class="bg-building"></div>

    <div class="container login-wrapper d-flex align-items-center">
        <div class="row w-100 align-items-center g-4">
            
            <div class="col-lg-6 text-white hero-copy pe-lg-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="logo-badge">
                        <img src="<?php echo e(asset('images/logo-dinkes.png')); ?>"
                             alt="Logo Dinas Kesehatan"
                             onload="this.nextElementSibling.style.display='none'"
                             onerror="this.style.display='none'">
                        <i class="bi bi-hospital-fill text-white fs-4"></i>
                    </div>
                    <div class="border-start border-white border-opacity-50 ps-3">
                        <div class="fw-bold" style="font-size: 0.95rem; letter-spacing: 0.4px;">DINAS KESEHATAN</div>
                        <div class="small" style="color: rgba(255,255,255,0.85);">KOTA PONTIANAK</div>
                    </div>
                </div>

                <h1 class="brand-title">
                    Sistem Informasi<br>Pelayanan Kesehatan
                </h1>
                <div class="brand-accent"></div>
                <p class="mb-0" style="max-width: 390px; color: rgba(255,255,255,0.92);">
                    Bersama untuk mewujudkan masyarakat yang sehat dan sejahtera.
                </p>
            </div>

            
            <div class="col-lg-6 d-flex justify-content-center justify-content-lg-end">
                <div class="login-card">
                    <div class="text-center mb-3">
                        <div class="logo-badge logo-badge--card">
                            <img src="<?php echo e(asset('images/logo-dinkes.png')); ?>"
                                 alt="Logo"
                                 onload="this.nextElementSibling.style.display='none'"
                                 onerror="this.style.display='none'">
                            <i class="bi bi-shield-plus-fill fs-4" style="color: #0c478a;"></i>
                        </div>
                        <h2 class="h5 fw-bold text-dark mb-1">Selamat Datang</h2>
                        <p class="text-muted small mb-0">Silakan masuk untuk melanjutkan</p>
                    </div>

                    <form method="POST" action="<?php echo e(route('login.process')); ?>">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold text-secondary mb-1">
                                <i class="bi bi-person-fill me-1 text-dark"></i> Username
                            </label>
                            <input type="text"
                                   id="username"
                                   name="username"
                                   value="<?php echo e(old('username')); ?>"
                                   class="form-control <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   placeholder="Masukkan username"
                                   autocomplete="username"
                                   required
                                   autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold text-secondary mb-1">
                                <i class="bi bi-lock-fill me-1 text-dark"></i> Password
                            </label>
                            <div class="password-box <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-danger <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Masukkan password"
                                       autocomplete="current-password"
                                       required>
                                <button type="button"
                                        class="btn-toggle-password"
                                        id="togglePassword"
                                        aria-label="Tampilkan atau sembunyikan password">
                                    <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <?php
                            $tampilCaptchaAwal = ($showCaptcha ?? false) || $errors->has('captcha') || session()->has('swal_info');
                        ?>

                        <div class="mb-3 <?php echo e($tampilCaptchaAwal ? '' : 'd-none'); ?>" id="captchaSection">
                            <label for="captcha" class="form-label small fw-semibold text-secondary mb-1">
                                <i class="bi bi-shield-check me-1 text-dark"></i> Kode CAPTCHA
                            </label>
                            <div class="row g-2 align-items-center mb-2">
                                <div class="col-7">
                                    <div class="captcha-box">
                                        <img src="<?php echo e($tampilCaptchaAwal ? route('captcha.image') . '?t=' . time() : ''); ?>"
                                            alt="Kode CAPTCHA"
                                            id="captchaImage">
                                    </div>
                                </div>
                                <div class="col-5">
                                    <button type="button"
                                            id="refreshCaptcha"
                                            class="btn btn-outline-secondary w-100 py-2 small fw-medium">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                                    </button>
                                </div>
                            </div>
                            <input type="text"
                                id="captcha"
                                name="captcha"
                                class="form-control"
                                placeholder="Ketik kode CAPTCHA di atas"
                                autocomplete="off"
                                <?php echo e($tampilCaptchaAwal ? 'required' : ''); ?>>
                            <?php $__errorArgs = ['captcha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block small mt-1">
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit" class="btn btn-masuk w-100 mt-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-copy">
        &copy; <?php echo e(date('Y')); ?> Dinas Kesehatan. Semua Hak Dilindungi.
    </footer>

    <script src="<?php echo e(asset('vendor/sweetalert2/sweetalert2.all.min.js')); ?>"></script>
    <script>
        const captchaBaseUrl = <?php echo json_encode(route('captcha.image'), 15, 512) ?>;

        function muatUlangCaptcha() {
            const img = document.getElementById('captchaImage');
            if (!img) return;
            img.src = `${captchaBaseUrl}?t=${Date.now()}`;
        }

        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            if (!input || !icon) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'bi bi-eye' : 'bi bi-eye-slash';
        });

        document.getElementById('refreshCaptcha')?.addEventListener('click', function () {
            muatUlangCaptcha();
        });

        document.addEventListener('DOMContentLoaded', function () {
            <?php if($errors->any()): ?>
                const captchaInput = document.getElementById('captcha');
                if (captchaInput) {
                    captchaInput.value = '';
                }
                muatUlangCaptcha();
            <?php endif; ?>

            if (typeof Swal === 'undefined') return;

            const loginToast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });

            <?php if(session('swal_warning')): ?>
                loginToast.fire({
                    icon: 'warning',
                    title: <?php echo json_encode(session('swal_warning'), 15, 512) ?>
                });
            <?php elseif(session('swal_info')): ?>
                loginToast.fire({
                    icon: 'info',
                    title: <?php echo json_encode(session('swal_info'), 15, 512) ?>
                });
            <?php elseif(session('status')): ?>
                loginToast.fire({
                    icon: 'success',
                    title: <?php echo json_encode(session('status'), 15, 512) ?>
                });
            <?php elseif($errors->any()): ?>
                loginToast.fire({
                    icon: 'error',
                    title: <?php echo json_encode($errors->first(), 15, 512) ?>
                });
            <?php endif; ?>
        });
    </script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/auth/login.blade.php ENDPATH**/ ?>