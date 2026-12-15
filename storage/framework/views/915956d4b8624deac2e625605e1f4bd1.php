<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator - Sekretariat (Perencanaan &amp; Keuangan)</title>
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

        .sek-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sek-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 28px;
            background: linear-gradient(105deg, rgba(226, 237, 255, 0.92) 0%, rgba(241, 246, 255, 0.96) 52%, rgba(219, 233, 255, 0.92) 100%);
            border-bottom: 1px solid #dce6f7;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .sek-topbar-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0b2966;
            letter-spacing: -0.01em;
        }

        .sek-topbar-tagline {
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
            min-width: 215px;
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

        .sek-content {
            padding: 18px 24px 28px;
            flex: 1;
        }

        .sek-hero {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        min-height: clamp(215px, 24vw, 265px);
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #07285e 0%, #0f4396 60%, #1658b8 100%);
        box-shadow: 0 10px 24px rgba(10, 42, 99, 0.14);
        margin-bottom: 22px;
    }

    .sek-hero-img {
        position: absolute;
        top: 0;
        right: 0;
        width: 72%;
        height: 112%;
        object-fit: cover;
        object-position: right bottom;
        transform: translateY(-6%);
        z-index: 0;
    }

    .sek-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            #07285e 0%,
            #07285e 38%,
            rgba(7, 40, 94, 0.88) 54%,
            rgba(11, 55, 128, 0.35) 74%,
            rgba(15, 70, 158, 0.05) 100%
        );
        z-index: 1;
    }

    .sek-hero-body {
        position: relative;
        z-index: 2;
        padding: 24px 34px;
        max-width: 540px;
        color: #ffffff;
    }

    @media (max-width: 991.98px) {
        .sek-hero-img {
            width: 100%;
            object-position: 85% center;
        }

        .sek-hero-overlay {
            background: linear-gradient(
                90deg,
                rgba(7, 40, 94, 0.94) 0%,
                rgba(7, 40, 94, 0.82) 62%,
                rgba(11, 55, 128, 0.45) 100%
            );
        }

        .sek-hero-body {
            padding: 20px 22px;
            max-width: 100%;
        }

        .sek-hero-body .hero-operator-name {
            font-size: 1.65rem;
        }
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
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 8px;
        }

        .menu-section-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
        }

        .menu-vertical-bar {
            width: 3.5px;
            height: 32px;
            border-radius: 999px;
            background: #1c6cf0;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .menu-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.25;
        }

        .menu-section-sub {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin: 0;
        }

        .sek-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            color: inherit;
            border-radius: 14px;
            padding: 22px 18px 18px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .sek-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 22px -6px rgba(15, 23, 42, 0.14);
            color: inherit;
        }

        .sek-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
        }

        .sek-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 6px 0;
        }

        .sek-card-desc {
            font-size: 0.78rem;
            line-height: 1.45;
            color: var(--text-muted);
            margin: 0 0 14px 0;
            flex: 1;
        }

        .sek-card-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 7px;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .sek-perencanaan {
            background: linear-gradient(180deg, #ffffff 42%, #dceaff 100%);
            border: 1px solid #d7e5fb;
        }
        .sek-perencanaan .sek-icon-box {
            background: #e1eeff;
            color: #1a68e8;
        }
        .sek-perencanaan .sek-card-btn {
            background: linear-gradient(135deg, #2575f0 0%, #165ad1 100%);
        }

        .sek-keuangan {
            background: linear-gradient(180deg, #ffffff 42%, #d8f6e5 100%);
            border: 1px solid #d4efe0;
        }
        .sek-keuangan .sek-icon-box {
            background: #dcf6e7;
            color: #10945d;
        }
        .sek-keuangan .sek-card-btn {
            background: linear-gradient(135deg, #17a86b 0%, #0f8754 100%);
        }
    </style>
</head>
<body>
<?php
    $currentUser = $user ?? auth()->user();
    $displayName = $currentUser->name ?? $currentUser->username ?? 'Rekan Perancanaan & Keuangan';
    $operatorLabel = $currentUser->name ?? $currentUser->username ?? 'Rekan Perancanaan & Keuangan';

    $timkerUrl = fn (string $slug) => \Illuminate\Support\Facades\Route::has('operator.sekretariat.timker')
        ? route('operator.sekretariat.timker', ['timker' => $slug])
        : url('/operator/sekretariat/timker/' . $slug);
?>

<div class="sek-wrapper">
    <header class="sek-topbar">
        <div>
            <div class="sek-topbar-title">Dinas Kesehatan Kota Pontianak</div>
            <div class="sek-topbar-tagline">Sehat Bersama, Pontianak Maju</div>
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
                    <div class="operator-dropdown-sub">Sekretariat (Perencanaan &amp; Keuangan)</div>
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

    <main class="sek-content">
        <section class="sek-hero">
            <img src="<?php echo e(asset('images/perencanaan&keuangan.png')); ?>"
                 alt="Sekretariat Perencanaan dan Keuangan"
                 class="sek-hero-img"
                 onerror="this.style.display='none'">
            <div class="sek-hero-overlay"></div>

            <div class="sek-hero-body">
                <p class="hero-greeting-small">Selamat Datang,</p>
                <h2 class="hero-operator-name"><?php echo e($displayName); ?></h2>
                <p class="hero-sub-intro">Anda masuk sebagai Operator pada</p>
                <div class="hero-bidang-pill">
                    <i class="bi bi-briefcase-fill"></i>
                    <span>Sekretariat (Perencanaan &amp; Keuangan)</span>
                </div>
            </div>
        </section>

        

        <section>
            <div class="menu-section-header">
                <span class="menu-vertical-bar"></span>
                <div>
                    <h3 class="menu-section-title">Menu Utama</h3>
                    <p class="menu-section-sub">Pilih tim kerja Sekretariat (Perencanaan &amp; Keuangan)</p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 g-3">
                
                <div class="col">
                    <a href="<?php echo e($timkerUrl('perencanaan')); ?>" class="sek-card sek-perencanaan">
                        <div class="sek-icon-box">
                            <i class="bi bi-clipboard-check fs-4"></i>
                        </div>
                        <h4 class="sek-card-title">Perencanaan</h4>
                        <p class="sek-card-desc">
                            Kelola dokumen perencanaan program, rencana kerja, dan penyusunan anggaran.
                        </p>
                        <span class="sek-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                
                <div class="col">
                    <a href="<?php echo e($timkerUrl('keuangan')); ?>" class="sek-card sek-keuangan">
                        <div class="sek-icon-box">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                        <h4 class="sek-card-title">Keuangan</h4>
                        <p class="sek-card-desc">
                            Kelola penatausahaan keuangan, realisasi anggaran, dan pelaporan keuangan.
                        </p>
                        <span class="sek-card-btn">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/operator/sekretariat/dashboard.blade.php ENDPATH**/ ?>