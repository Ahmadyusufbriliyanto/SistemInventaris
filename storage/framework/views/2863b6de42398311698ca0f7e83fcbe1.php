<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="Tabibito Pockets - Sistem Manajemen Inventaris Modern dan Efisien">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> | Tabibito Pockets</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary:       #2563eb;
            --primary-dark:  #1d4ed8;
            --primary-light: #93c5fd;
            --accent:        #38bdf8;
            --success:       #10b981;
            --warning:       #f59e0b;
            --danger:        #ef4444;
            --sidebar-width: 260px;
            --sidebar-bg:    linear-gradient(135deg, #0f3d7a 0%, #1d4ed8 50%, #2563eb 100%);
            --topbar-h:      64px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, #f8fbff 0%, #eef6ff 100%);
            color: #0f172a;
            min-height: 100vh;
        }

        /* ---- SIDEBAR ---- */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand h1 {
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
        }

        .sidebar-brand h1 span {
            color: var(--primary-light);
        }

        .sidebar-brand p {
            font-size: .72rem;
            color: #dbeafe;
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .user-info {
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .user-avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: .9rem;
            flex-shrink: 0;
        }

        .user-detail small {
            display: block;
            font-size: .7rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .user-detail span {
            font-size: .85rem;
            color: #e2e8f0;
            font-weight: 500;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: .65rem;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: .75rem 1.5rem .25rem;
            font-weight: 600;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .85rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: .9rem;
            font-weight: 600;
            transition: all .2s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(148,163,184,.25);
            color: #fff;
            border-left-color: rgba(148,163,184,.9);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.08);
        }

        .sidebar-nav a i { width: 18px; text-align: center; }

        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .75rem 1rem;
            background: rgba(248,113,113,.14);
            color: #fee2e2;
            border: 1px solid rgba(248,113,113,.25);
            border-radius: 10px;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            text-decoration: none;
            transition: all .2s;
        }

        .logout-btn:hover {
            background: rgba(239,68,68,.25);
            color: #fecaca;
        }

        /* ---- MAIN CONTENT ---- */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* ---- TOPBAR ---- */
        .topbar {
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 900;
            gap: 1rem;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .topbar-logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, rgba(59,130,246,.95), rgba(56,189,248,.95));
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(15,23,42,.08);
        }

        .topbar-title span {
            font-size: .8rem;
            color: #64748b;
            font-weight: 400;
            display: block;
        }

        .topbar-actions { display: flex; align-items: center; gap: 1rem; }

        .badge-role {
            padding: .3rem .75rem;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .badge-admin {
            background: rgba(37,99,235,.12);
            color: var(--primary);
            border: 1px solid rgba(37,99,235,.25);
        }

        .badge-user {
            background: rgba(56,189,248,.12);
            color: var(--accent);
            border: 1px solid rgba(56,189,248,.25);
        }

        /* ---- PAGE CONTENT ---- */
        .page-content { padding: 2rem; background: transparent; }

        /* ---- CARDS ---- */
        .stat-card {
            background: #fff;
            border-radius: 18px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(37, 99, 235, 0.12);
        }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
        }

        .stat-label {
            font-size: .82rem;
            color: #64748b;
            margin-top: .25rem;
        }

        /* ---- TABLE CARD ---- */
        .table-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-card-header h2 {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .table-card-header h2 span {
            font-size: .75rem;
            color: #94a3b8;
            font-weight: 400;
        }

        /* ---- SEARCH ---- */
        .search-box {
            position: relative;
            min-width: 280px;
        }

        .search-box i {
            position: absolute;
            left: .9rem; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: .85rem;
        }

        .search-box input {
            padding: .5rem 1rem .5rem 2.25rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .875rem;
            width: 100%;
            transition: border-color .2s;
            font-family: 'Inter', sans-serif;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* ---- TABLE ---- */
        .inv-table { width: 100%; border-collapse: collapse; }

        .inv-table th {
            background: #f8fafc;
            padding: .875rem 1rem;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        .inv-table td {
            padding: .875rem 1rem;
            font-size: .875rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .inv-table tr:last-child td { border-bottom: none; }

        .inv-table tbody tr { transition: background .15s; }

        .inv-table tbody tr:hover { background: #f8fafc; }

        .kode-badge {
            font-family: monospace;
            font-size: .78rem;
            background: #f1f5f9;
            color: var(--primary);
            padding: .2rem .6rem;
            border-radius: 6px;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            white-space: nowrap;
            display: inline-block;
        }

        .kategori-tag {
            font-size: .72rem;
            padding: .2rem .6rem;
            border-radius: 20px;
            background: rgba(56,189,248,.1);
            color: var(--accent);
            font-weight: 600;
            border: 1px solid rgba(56,189,248,.2);
            white-space: nowrap;
            display: inline-block;
        }

        .stok-badge {
            font-weight: 700;
            font-size: .875rem;
        }

        .stok-ok    { color: var(--success); }
        .stok-warn  { color: var(--warning); }
        .stok-empty { color: var(--danger); }

        /* ---- BUTTONS ---- */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            border: none;
            padding: .6rem 1.25rem;
            border-radius: 10px;
            font-size: .875rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: all .2s;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37,99,235,.22);
            color: #fff;
        }

        .btn-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .9rem;
            transition: all .2s;
            box-shadow: 0 8px 20px rgba(15,23,42,.08);
        }

        .btn-edit  { background: rgba(245,158,11,.14); color: var(--warning); }
        .btn-delete { background: rgba(239,68,68,.14); color: var(--danger); }
        .btn-edit:hover  { background: var(--warning); color: #fff; }
        .btn-delete:hover { background: var(--danger); color: #fff; }

        .page-grid {
            display: grid;
            grid-template-columns: 1.75fr 0.9fr;
            gap: 1.75rem;
            align-items: start;
        }
        .content-panel { display: flex; flex-direction: column; gap: 1.5rem; }
        .category-panel {
            position: sticky;
            top: calc(var(--topbar-h) + 1rem);
        }
        .category-panel .panel-card {
            background: #fff;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            padding: 1.5rem;
            box-shadow: 0 22px 45px rgba(15,23,42,.07);
        }
        .category-panel .panel-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: .85rem;
            color: #0f172a;
        }
        .category-panel .panel-card p {
            color: #64748b;
            line-height: 1.65;
            margin-bottom: 1.25rem;
        }
        .category-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .65rem;
            margin-top: 1.25rem;
        }
        .category-chip {
            padding: .55rem .9rem;
            border-radius: 999px;
            background: rgba(56,189,248,.12);
            color: #0f172a;
            font-weight: 600;
            font-size: .82rem;
            border: 1px solid rgba(56,189,248,.2);
        }
        .category-panel .form-label { font-size: .85rem; font-weight: 700; color: #334155; }
        .category-panel .form-control { border-radius: 14px; }
        .category-panel .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(37,99,235,.12); }
        .category-panel .panel-footer {
            margin-top: 1rem;
            display: flex;
            gap: .75rem;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ---- MODERNIZED THEME ---- */
        body {
            background: radial-gradient(circle at top left, #e0f2fe 0%, #f8fafc 30%, #f1f5f9 100%);
        }
        .sidebar { background: linear-gradient(180deg, #082a45 0%, #103c66 100%); }
        .sidebar-brand p { color: #bfdbfe; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,.08); border-left-color: #22d3ee; }
        .sidebar-nav a { color: #cbd5e1; }
        .topbar { background: #ffffff; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        .welcome-banner { background: linear-gradient(135deg, rgba(56,189,248,.14), rgba(37,99,235,.14)); border-radius: 24px; box-shadow: 0 25px 55px rgba(15,23,42,.05); }

        /* ---- MODAL ---- */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0,0,0,.15);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            border-radius: 16px 16px 0 0;
            padding: 1.25rem 1.5rem;
            border-bottom: none;
        }

        .modal-header .modal-title { font-weight: 700; font-size: 1rem; }

        .modal-header .btn-close { filter: invert(1); }

        .modal-body { padding: 1.5rem; }
        .modal-footer { padding: 1rem 1.5rem; border-top: 1px solid #e2e8f0; }

        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: .35rem;
        }

        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .875rem;
            padding: .6rem .9rem;
            font-family: 'Inter', sans-serif;
            transition: border-color .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        /* ---- ALERTS ---- */
        #toast-container {
            position: fixed;
            top: 80px; right: 20px;
            z-index: 9999;
        }

        .toast-item {
            min-width: 300px;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: .5rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            font-size: .875rem;
            font-weight: 500;
            animation: slideIn .3s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
        }

        @keyframes slideIn {
            from { transform: translateX(110%); opacity: 0; }
            to   { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to   { transform: translateX(110%); opacity: 0; }
        }

        .toast-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .toast-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ---- EMPTY STATE ---- */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #94a3b8;
        }

        .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
        .empty-state h3 { font-size: 1rem; font-weight: 600; margin-bottom: .5rem; color: #64748b; }
        .empty-state p  { font-size: .875rem; }

        /* ---- LOADING ---- */
        .loading-row td {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<!-- Toast Notifications -->
<div id="toast-container"></div>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h1><i class="fa fa-star me-2" style="color:var(--primary-light)"></i>Tabibito<span>Pockets</span></h1>
        <p>Sistem Manajemen Inventaris</p>
    </div>

    <div class="user-info">
        <div class="user-avatar"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></div>
        <div class="user-detail">
            <small>Logged in as</small>
            <span><?php echo e(Auth::user()->name); ?></span>
        </div>
    </div>

    <div class="sidebar-nav">
        <?php if(Auth::user()->role === 'admin'): ?>
            <div class="nav-section-label">Menu Utama</div>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="fa fa-gauge-high"></i> Dashboard
            </a>

            <div class="nav-section-label" style="margin-top:.5rem;">Data Master</div>
            <a href="<?php echo e(route('admin.barang.index')); ?>" class="<?php echo e(request()->routeIs('admin.barang.index') ? 'active' : ''); ?>">
                <i class="fa fa-boxes-stacked"></i> Data Barang
            </a>

            <div class="nav-section-label" style="margin-top:.5rem;">Transaksi</div>
            <a href="<?php echo e(route('admin.transaksi.index')); ?>" class="<?php echo e(request()->routeIs('admin.transaksi.index') ? 'active' : ''); ?>">
                <i class="fa fa-arrow-right-arrow-left"></i> Riwayat Transaksi
            </a>
        <?php else: ?>
            <div class="nav-section-label">Menu Utama</div>
            <a href="<?php echo e(route('user.index')); ?>" class="<?php echo e(request()->routeIs('user.index') ? 'active' : ''); ?>">
                <i class="fa fa-list"></i> Daftar Inventaris
            </a>
        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                <i class="fa fa-right-from-bracket"></i> Keluar
            </button>
        </form>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <div class="topbar-logo">TP</div>
            <div class="topbar-title">
                <?php echo $__env->yieldContent('page-title', 'Dashboard'); ?>
                <span><?php echo $__env->yieldContent('page-subtitle', ''); ?></span>
            </div>
        </div>
        <div class="topbar-actions">
            <span class="badge-role <?php echo e(Auth::user()->role === 'admin' ? 'badge-admin' : 'badge-user'); ?>">
                <i class="fa <?php echo e(Auth::user()->role === 'admin' ? 'fa-shield-halved' : 'fa-user'); ?> me-1"></i>
                <?php echo e(ucfirst(Auth::user()->role)); ?>

            </span>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page-content">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Global Toast Notification
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast-item toast-${type}`;
        const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-xmark';
        toast.innerHTML = `<i class="fa ${icon}"></i> ${message}`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'slideOut .3s ease forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

    // Global CSRF token for AJAX
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\inventaris\resources\views/layouts/app.blade.php ENDPATH**/ ?>