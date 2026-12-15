<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator - Sekretariat (Umum Aparatur)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #f3f5fa;
            --text-main: #0f172a;
            --text-muted: #5a677b;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--page-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
        }

        .sek-umum-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .sek-umum-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 28px;
            background: linear-gradient(
                105deg,
                rgba(226, 237, 255, 0.92) 0%,
                rgba(241, 246, 255, 0.96) 52%,
                rgba(219, 233, 255, 0.92) 100%
            );
            border-bottom: 1px solid #dce6f7;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .sek-umum-topbar-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0b2966;
            letter-spacing: -0.01em;
        }

        .sek-umum-topbar-tagline {
            font-size: 0.72rem;
            font-style: italic;
            color: #475569;
            margin-top: 1px;
        }

        .btn-operator-menu {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 4px 10px;
            border: 0;
            background: transparent;
            border-radius: 999px;
            color: #0b2966;
            font-size: 0.84rem;
            font-weight: 700;
            transition: background-color 0.18s ease;
        }

        .btn-operator-menu:hover,
        .btn-operator-menu:focus {
            background: rgba(255, 255, 255, 0.75);
            color: #092152;
        }

        .btn-operator-menu::after {
            display: none !important;
        }

        .operator-avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1d6ef2 0%, #0d47a1 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(13, 71, 161, 0.25);
        }

        .operator-dropdown-menu {
            min-width: 230px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 6px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .operator-dropdown-header {
            padding: 6px 10px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 4px;
        }

        .operator-dropdown-name {
            font-size: 0.8rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .operator-dropdown-sub {
            font-size: 0.7rem;
            color: #64748b;
        }

        .btn-dropdown-logout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #b91c1c;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: left;
            transition: background-color 0.16s ease;
        }

        .btn-dropdown-logout:hover {
            background: #fef2f2;
            color: #991b1b;
        }

        .sek-umum-content {
            padding: 18px 24px 28px;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .sek-umum-hero {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            min-height: clamp(200px, 22vw, 245px);
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #07285e 0%, #0f4396 60%, #1658b8 100%);
            box-shadow: 0 10px 24px rgba(10, 42, 99, 0.14);
        }

        .sek-umum-hero-body {
            position: relative;
            z-index: 2;
            padding: 24px 34px;
            max-width: 660px;
            color: #ffffff;
        }

        .hero-greeting-small {
            font-size: 1rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.92);
            margin: 0 0 2px 0;
        }

        .hero-operator-name {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.15;
            margin: 0 0 9px 0;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(4, 20, 48, 0.25);
        }

        .hero-sub-intro {
            font-size: 0.84rem;
            color: rgba(255, 255, 255, 0.88);
            margin: 0 0 8px 0;
        }

        .hero-bidang-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(7, 28, 66, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(5px);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 8px;
        }

        .hero-bottom-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 62px;
            pointer-events: none;
            z-index: 1;
        }

        @media (max-width: 991.98px) {
            .sek-umum-topbar {
                padding: 10px 16px;
            }
            .sek-umum-topbar-title {
                font-size: 0.9rem;
            }
            .sek-umum-content {
                padding: 14px 16px 22px;
            }
            .hero-operator-name {
                font-size: 1.65rem;
            }
        }
    </style>
</head>
<body>
<?php
    $currentUser = $user ?? auth()->user();
    $displayName = $currentUser->name ?? $currentUser->username ?? 'Operator Sekretariat (Umum Aparatur)';
    $operatorLabel = $currentUser->name ?? $currentUser->username ?? 'Operator Dinkes';
?>

<div class="sek-umum-wrapper">
    <header class="sek-umum-topbar">
        <div>
            <div class="sek-umum-topbar-title">Dinas Kesehatan Kota Pontianak</div>
            <div class="sek-umum-topbar-tagline">Sehat Bersama, Pontianak Maju</div>
        </div>

        <div class="dropdown">
            <button type="button"
                    class="btn-operator-menu dropdown-toggle"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <span class="operator-avatar-circle">
                    <i class="bi bi-person-fill"></i>
                </span>
                <span><?php echo e($operatorLabel); ?></span>
                <i class="bi bi-chevron-down small"></i>
            </button>

            <div class="dropdown-menu dropdown-menu-end operator-dropdown-menu">
                <div class="operator-dropdown-header">
                    <div class="operator-dropdown-name"><?php echo e($displayName); ?></div>
                    <div class="operator-dropdown-sub">Sekretariat (Umum Aparatur)</div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-dropdown-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="sek-umum-content">
        <section class="sek-umum-hero">
            <div class="sek-umum-hero-body">
                <p class="hero-greeting-small">Selamat Datang,</p>
                <h2 class="hero-operator-name"><?php echo e($displayName); ?></h2>
                <p class="hero-sub-intro">Anda masuk sebagai Operator pada</p>
                <div class="hero-bidang-pill">
                    <i class="bi bi-people-fill"></i>
                    <span>Sekretariat (Umum Aparatur)</span>
                </div>
            </div>

            <svg class="hero-bottom-wave" viewBox="0 0 1000 70" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M430 70C585 52 765 44 1000 10V70H430Z" fill="rgba(13, 61, 140, 0.45)"/>
                <path d="M560 70C705 56 845 48 1000 22V70H560Z" fill="rgba(16, 76, 173, 0.65)"/>
            </svg>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/sekretariat-umum/dashboard.blade.php ENDPATH**/ ?>