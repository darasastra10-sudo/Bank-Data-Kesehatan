<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Dinas Kesehatan Kota Pontianak</title>
    <link href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background-color: #f3f5fa;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
            overflow-x: hidden;
        }

        /* Topbar */
        .admin-topbar {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 24px;
            background:
                repeating-linear-gradient(
                    -58deg,
                    rgba(255, 255, 255, 0.34) 0px,
                    rgba(255, 255, 255, 0.34) 18px,
                    rgba(147, 197, 253, 0.14) 18px,
                    rgba(147, 197, 253, 0.14) 36px
                ),
                linear-gradient(
                    90deg,
                    #eef4ff 0%,
                    #e3efff 55%,
                    #bdd8ff 100%
                );
            border-bottom: 1px solid #d5e3f7;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            z-index: 20;
        }

        .admin-topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .btn-admin-toggle {
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #0b2966;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            padding: 0;
            transition: background-color 0.16s ease;
        }

        .btn-admin-toggle:hover,
        .btn-admin-toggle:focus {
            background: rgba(255, 255, 255, 0.65);
            color: #071e4d;
        }

        .admin-topbar-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0b2966;
            letter-spacing: -0.015em;
            line-height: 1.15;
        }

        .admin-topbar-sub {
            font-size: 0.78rem;
            font-weight: 500;
            color: #334e7a;
            line-height: 1.25;
            margin-top: 1px;
        }

        .btn-admin-menu {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 4px 10px;
            border: 0;
            background: transparent;
            border-radius: 999px;
            color: #0b2966;
            font-size: 0.88rem;
            font-weight: 700;
            transition: background-color 0.18s ease;
        }

        .btn-admin-menu:hover,
        .btn-admin-menu:focus {
            background: rgba(255, 255, 255, 0.65);
            color: #071e4d;
        }

        .btn-admin-menu::after {
            display: none !important;
        }

        .admin-avatar-circle {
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

        .admin-dropdown-menu {
            min-width: 220px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 6px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .admin-dropdown-header {
            padding: 6px 10px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 4px;
        }

        .admin-dropdown-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .admin-dropdown-sub {
            font-size: 0.72rem;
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

        /* Kartu Manajemen User */
        .user-mgmt-card {
            background: #ffffff;
            border: 1px solid #e4e9f2;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .user-mgmt-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 18px 22px;
            border-bottom: 1px solid #edf2f7;
        }

        .user-mgmt-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #e8f0fe;
            color: #1a68e8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .user-mgmt-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            margin: 0;
        }

        .user-mgmt-sub {
            font-size: 0.78rem;
            color: #64748b;
            margin: 2px 0 0 0;
        }

        .user-search-box {
            position: relative;
            min-width: 240px;
        }

        .user-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.85rem;
            pointer-events: none;
        }

        .user-search-input {
            padding-left: 34px;
            border-radius: 10px;
            border: 1px solid #dbe3ef;
            font-size: 0.82rem;
            height: 36px;
        }

        .user-search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        .user-table thead th {
            background-color: #f8faff;
            color: #0f172a;
            font-size: 0.8rem;
            font-weight: 700;
            border-top: 0;
            border-bottom: 1px solid #e6ecf5;
            padding: 11px 14px;
            white-space: nowrap;
        }

        .user-table tbody td {
            padding: 11px 14px;
            font-size: 0.84rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .user-table tbody tr:hover {
            background-color: #f9fbff;
        }

        .badge-role-pill {
            display: inline-block;
            background: #e8f0fe;
            color: #1d5fd6;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .badge-status-aktif {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #dcfce7;
            color: #15803d;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .badge-status-nonaktif {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: currentColor;
        }

        .btn-icon-action {
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            border: 1.5px solid;
            background: #ffffff;
            transition: all 0.15s ease;
        }

        .btn-icon-view {
            border-color: #38bdf8;
            color: #0284c7;
        }
        .btn-icon-view:hover {
            background: #7cd6fd;
            border-color: #48b0e3;
            color: #0369a1;
        }

        .btn-icon-edit {
            border-color: #f59e0b;
            color: #d97706;
        }
        .btn-icon-edit:hover {
            background: #fef08a;
            border-color: #eab308;
            color: #92400e;
        }

        .btn-icon-delete {
            border-color: #f87171;
            color: #dc2626;
        }
        .btn-icon-delete:hover:not(:disabled) {
            background: #fca5a5;
            border-color: #f72323;
            color: #b91c1c;
        }
    </style>
</head>
<body>
<?php
    $currentUser = auth()->user();
    $adminLabel = $currentUser->name ?? $currentUser->username ?? 'Superadmin';
?>


<header class="admin-topbar">
    <div class="admin-topbar-left">
        <div>
            <div class="admin-topbar-title">Dashboard Admin</div>
            <div class="admin-topbar-sub">Dinas Kesehatan Kota Pontianak</div>
        </div>
    </div>

    <div class="dropdown">
        <button type="button"
                class="btn-admin-menu dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
            <span class="admin-avatar-circle">
                <i class="bi bi-person-fill"></i>
            </span>
            <span><?php echo e($adminLabel); ?></span>
            <i class="bi bi-chevron-down small"></i>
        </button>

        <div class="dropdown-menu dropdown-menu-end admin-dropdown-menu">
            <div class="admin-dropdown-header">
                <div class="admin-dropdown-name"><?php echo e($adminLabel); ?></div>
                <div class="admin-dropdown-sub">Manajemen User</div>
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


<div class="offcanvas offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title fw-bold mb-0" id="adminSidebarLabel" style="color: #0b2966;">
            Menu Admin
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
        <div class="small text-secondary mb-2">Dinas Kesehatan Kota Pontianak</div>
        <div class="list-group list-group-flush">
            <a href="<?php echo e(url()->current()); ?>" class="list-group-item list-group-item-action active rounded-2">
                <i class="bi bi-people-fill me-2"></i> Manajemen User
            </a>
        </div>
    </div>
</div>

<div class="container-fluid py-4 px-lg-4">

    
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <ul class="mb-0 small">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <div class="user-mgmt-card">
        <div class="user-mgmt-header">
            <div class="d-flex align-items-center gap-3">
                <div class="user-mgmt-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h1 class="user-mgmt-title">Manajemen User</h1>
                    <p class="user-mgmt-sub">Daftar akun pengguna sistem</p>
                </div>
            </div>

            <div class="user-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="searchUserInput"
                       class="form-control user-search-input"
                       placeholder="Cari nama atau username...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table user-table mb-0" id="tableManajemenUser">
                <thead>
                    <tr>
                        <th style="width: 65px;">No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Terakhir Login</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $isAktif = !empty($u->last_login_at);
                        ?>
                        <tr class="user-row" data-search="<?php echo e(strtolower(($u->name ?? '') . ' ' . ($u->username ?? ''))); ?>">
                            <td class="text-muted"><?php echo e($index + 1); ?></td>
                            <td class="fw-semibold text-dark"><?php echo e($u->username); ?></td>
                            <td>
                                <span class="badge-role-pill"><?php echo e(strtoupper($u->role ?? '-')); ?></span>
                            </td>
                            <td class="text-secondary small">
                                <?php echo e(optional($u->last_login_at)->format('d M Y H:i') ?? 'Belum pernah login'); ?>

                            </td>
                            <td>
                                <?php if($isAktif): ?>
                                    <span class="badge-status-aktif">
                                        <span class="status-dot"></span> Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="badge-status-nonaktif">
                                        <span class="status-dot"></span> Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                    
                                    <button type="button"
                                            class="btn-icon-action btn-icon-view btn-detail-akun"
                                            title="Lihat detail"
                                            data-username="<?php echo e($u->username); ?>"
                                            data-password="•••••••• (Terenkripsi / Hash)"
                                            data-created="<?php echo e(optional($u->created_at)->format('d M Y H:i') ?? '-'); ?>"
                                            data-last-login="<?php echo e(optional($u->last_login_at)->format('d M Y H:i') ?? 'Belum pernah login'); ?>"
                                            data-action="<?php echo e(route('admin.users.password', $u)); ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    
                                    <button type="button"
                                            class="btn-icon-action btn-icon-edit btn-ubah-password"
                                            title="Ubah password"
                                            data-username="<?php echo e($u->username); ?>"
                                            data-action="<?php echo e(route('admin.users.password', $u)); ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    
                                    <?php if(auth()->id() !== $u->id): ?>
                                        <form method="POST"
                                              action="<?php echo e(route('admin.users.destroy', $u)); ?>"
                                              class="d-inline-flex m-0"
                                              onsubmit="return confirm('Hapus akun <?php echo e($u->username); ?>?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                    class="btn-icon-action btn-icon-delete"
                                                    title="Hapus akun">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button"
                                                class="btn-icon-action btn-icon-delete opacity-50"
                                                title="Tidak dapat menghapus akun sendiri"
                                                disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data akun.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>


<div class="modal fade" id="modalDetailAkun" tabindex="-1" aria-labelledby="modalDetailAkunLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalDetailAkunLabel">
                    <i class="bi bi-person-badge me-1 text-info"></i> Detail Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Username</dt>
                    <dd class="col-sm-8 fw-semibold" id="detailUsername">-</dd>

                    <dt class="col-sm-4 text-muted">Password</dt>
                    <dd class="col-sm-8 text-muted" id="detailPassword">-</dd>

                    <dt class="col-sm-4 text-muted">Tanggal Dibuat</dt>
                    <dd class="col-sm-8" id="detailCreated">-</dd>

                    <dt class="col-sm-4 text-muted">Terakhir Login</dt>
                    <dd class="col-sm-8" id="detailLastLogin">-</dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-sm btn-warning" id="btnUbahDariDetail">
                    <i class="bi bi-pencil-square me-1"></i> Ubah
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalUbahPassword" tabindex="-1" aria-labelledby="modalUbahPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="formUbahPassword" method="POST" action="">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalUbahPasswordLabel">
                        <i class="bi bi-key me-1 text-warning"></i> Ubah Password
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Username</label>
                        <input type="text" class="form-control form-control-sm" id="ubahPasswordUsername" readonly>
                    </div>
                    <div class="mb-0">
                        <label for="inputNewPassword" class="form-label small">Password Baru <span class="text-danger">*</span></label>
                        <input type="password"
                               id="inputNewPassword"
                               name="new_password"
                               class="form-control form-control-sm"
                               placeholder="Password baru (min 8)"
                               minlength="8"
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-warning">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/sweetalert2/sweetalert2.all.min.js')); ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        <?php if(session('success')): ?>
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: <?php echo json_encode(session('success'), 15, 512) ?>,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#f59e0b'
                });
            }
        <?php endif; ?>

        // Pencarian real-time di tabel
        const searchInput = document.getElementById('searchUserInput');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const keyword = this.value.trim().toLowerCase();
                document.querySelectorAll('#tableManajemenUser tbody tr.user-row').forEach(function (row) {
                    const haystack = row.dataset.search || '';
                    row.style.display = (!keyword || haystack.includes(keyword)) ? '' : 'none';
                });
            });
        }

        if (typeof bootstrap === 'undefined') return;

        const detailModalEl = document.getElementById('modalDetailAkun');
        const ubahModalEl = document.getElementById('modalUbahPassword');
        const formUbahPassword = document.getElementById('formUbahPassword');
        const btnUbahDariDetail = document.getElementById('btnUbahDariDetail');

        const detailModal = detailModalEl ? new bootstrap.Modal(detailModalEl) : null;
        const ubahModal = (ubahModalEl && formUbahPassword) ? new bootstrap.Modal(ubahModalEl) : null;

        let activeUserData = {
            username: '',
            action: ''
        };

        function bukaModalUbahPassword(username, actionUrl) {
            if (!ubahModal) return;
            document.getElementById('ubahPasswordUsername').value = username || '';
            document.getElementById('inputNewPassword').value = '';
            formUbahPassword.action = actionUrl || '';
            ubahModal.show();
        }

        if (detailModal) {
            document.querySelectorAll('.btn-detail-akun').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeUserData = {
                        username: this.dataset.username || '',
                        action: this.dataset.action || ''
                    };

                    document.getElementById('detailUsername').textContent = this.dataset.username || '-';
                    document.getElementById('detailPassword').textContent = this.dataset.password || '-';
                    document.getElementById('detailCreated').textContent = this.dataset.created || '-';
                    document.getElementById('detailLastLogin').textContent = this.dataset.lastLogin || '-';

                    detailModal.show();
                });
            });
        }

        if (btnUbahDariDetail && detailModal && ubahModal) {
            btnUbahDariDetail.addEventListener('click', function () {
                const targetUsername = activeUserData.username;
                const targetAction = activeUserData.action;
                detailModalEl.addEventListener('hidden.bs.modal', function onHidden() {
                    detailModalEl.removeEventListener('hidden.bs.modal', onHidden);
                    bukaModalUbahPassword(targetUsername, targetAction);
                });

                detailModal.hide();
            });
        }

        if (ubahModal) {
            document.querySelectorAll('.btn-ubah-password').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    bukaModalUbahPassword(this.dataset.username || '', this.dataset.action || '');
                });
            });
        }
    });
</script>
</body>
</html><?php /**PATH D:\laragon\www\yankes\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>