<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-subtitle', 'Ringkasan sistem inventaris'); ?>

<?php $__env->startSection('content'); ?>

<div class="dashboard-wrapper">
    
    <div class="dash-header mb-4">
        <div class="dash-greeting">
            <h2>Halo, <span><?php echo e(Auth::user()->name); ?></span> 👋</h2>
            <p><?php echo e(now()->translatedFormat('l, d F Y')); ?> &mdash; Ringkasan aktivitas inventaris Anda hari ini.</p>
        </div>
        <div class="dash-quick-actions">
            <a href="<?php echo e(route('admin.barang.index')); ?>" class="btn-action btn-outline">
                <i class="fa fa-qrcode"></i> QR Barang
            </a>
            <a href="<?php echo e(route('admin.transaksi.index')); ?>" class="btn-action btn-danger">
                <i class="fa fa-arrow-trend-down"></i> Catat Keluar
            </a>
            <a href="<?php echo e(route('admin.transaksi.index')); ?>" class="btn-action btn-success">
                <i class="fa fa-arrow-trend-up"></i> Catat Masuk
            </a>
            <a href="<?php echo e(route('admin.barang.index')); ?>" class="btn-action btn-primary">
                <i class="fa fa-plus"></i> Tambah Barang
            </a>
        </div>
    </div>

    <div class="dash-metrics mb-4">

        <div class="metric-card">
            <div class="metric-icon text-primary bg-primary-light"><i class="fa fa-box"></i></div>
            <div class="metric-info">
                <span>Total Item</span>
                <h3><?php echo e($totalBarang); ?></h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon text-success bg-success-light"><i class="fa fa-shield-check"></i></div>
            <div class="metric-info">
                <span>Stok Aman</span>
                <h3><?php echo e($stokAman); ?></h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon text-warning bg-warning-light"><i class="fa fa-triangle-exclamation"></i></div>
            <div class="metric-info">
                <span>Stok Rendah</span>
                <h3><?php echo e($stokRendah); ?></h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon text-danger bg-danger-light"><i class="fa fa-ban"></i></div>
            <div class="metric-info">
                <span>Stok Habis</span>
                <h3><?php echo e($stokHabis); ?></h3>
            </div>
        </div>
    </div>

    <div class="dash-trx-summary mb-4">
        <div class="trx-stat">
            <strong><?php echo e($totalTrx); ?></strong> <p>Total Transaksi Tercatat</p>
        </div>
        <div class="trx-stat">
            <strong class="text-success">+<?php echo e($totalMasuk); ?></strong> <p>Total Unit Masuk</p>
        </div>
        <div class="trx-stat">
            <strong class="text-danger">-<?php echo e($totalKeluar); ?></strong> <p>Total Unit Keluar</p>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-8">
            <div class="dash-panel">
                <div class="panel-head">
                    <div class="head-title">
                        <i class="fa fa-clock-rotate-left text-primary"></i>
                        <h3>Transaksi Terbaru</h3>
                    </div>
                    <a href="<?php echo e(route('admin.transaksi.index')); ?>" class="link-view-all">Lihat Semua</a>
                </div>
                
                <div class="panel-body">
                    <?php if($recentTrx->isEmpty()): ?>
                        <div class="empty-state">
                            <i class="fa fa-folder-open"></i>
                            <p>Belum ada transaksi dicatat.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table modern-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Barang</th>
                                        <th>Tipe</th>
                                        <th>Jml</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentTrx; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><span class="badge-subtle"><?php echo e($trx->item->kode ?? '-'); ?></span></td>
                                        <td class="fw-bold"><?php echo e($trx->item->nama ?? '-'); ?></td>
                                        <td>
                                            <?php if($trx->tipe === 'masuk'): ?>
                                                <span class="status-badge success"><i class="fa fa-arrow-down"></i> Masuk</span>
                                            <?php else: ?>
                                                <span class="status-badge danger"><i class="fa fa-arrow-up"></i> Keluar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold <?php echo e($trx->tipe === 'masuk' ? 'text-success' : 'text-danger'); ?>">
                                            <?php echo e($trx->tipe === 'masuk' ? '+' : '-'); ?><?php echo e($trx->jumlah); ?> <small class="text-muted"><?php echo e($trx->item->satuan ?? ''); ?></small>
                                        </td>
                                        <td class="text-muted small"><?php echo e($trx->created_at->format('d/m/Y H:i')); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="dash-panel border-warning-top">
                <div class="panel-head">
                    <div class="head-title">
                        <i class="fa fa-bell text-warning"></i>
                        <h3>Peringatan Stok</h3>
                    </div>
                    <a href="<?php echo e(route('admin.barang.index')); ?>" class="link-view-all">Kelola</a>
                </div>

                <div class="panel-body">
                    <?php if($stokRendahItems->isEmpty()): ?>
                        <div class="empty-state text-success">
                            <i class="fa fa-check-circle"></i>
                            <p>Semua stok dalam kondisi aman!</p>
                        </div>
                    <?php else: ?>
                        <ul class="alert-list">
                            <?php $__currentLoopData = $stokRendahItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="alert-item">
                                <div class="item-info">
                                    <strong><?php echo e($item->nama); ?></strong>
                                    <span><?php echo e($item->kode); ?></span>
                                </div>
                                <div class="item-stock <?php echo e($item->stok > 0 ? 'stock-low' : 'stock-out'); ?>">
                                    <?php echo e($item->stok); ?> <?php echo e($item->satuan); ?>

                                </div>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* VARIABLES & RESET */
    :root {
        --bg-panel: #ffffff;
        --border-color: #f1f5f9;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --primary: #3b82f6;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
    }

    .dashboard-wrapper {
        font-family: 'Inter', system-ui, sans-serif;
    }

    /* HEADER SECTION */
    .dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        background: var(--bg-panel);
        padding: 1.5rem 2rem;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .dash-greeting h2 { margin: 0 0 0.5rem 0; font-weight: 700; color: var(--text-main); font-size: 1.75rem; }
    .dash-greeting h2 span { color: var(--primary); }
    .dash-greeting p { margin: 0; color: var(--text-muted); font-size: 0.95rem; }
    
    .dash-quick-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .btn-action {
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
    }
    .btn-action:hover { transform: translateY(-2px); }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-success { background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16,185,129,0.2); }
    .btn-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid rgba(239,68,68,0.2); }
    .btn-outline { border: 1px solid #cbd5e1; color: var(--text-main); }
    .btn-outline:hover { background: #f8fafc; }

    /* METRICS GRID */
    .dash-metrics {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
    }
    .metric-card {
        background: var(--bg-panel);
        padding: 1.5rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
    }
    .metric-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .bg-primary-light { background: rgba(59, 130, 246, 0.1); }
    .bg-success-light { background: rgba(16, 185, 129, 0.1); }
    .bg-warning-light { background: rgba(245, 158, 11, 0.1); }
    .bg-danger-light { background: rgba(239, 68, 68, 0.1); }
    
    .metric-info span { font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }
    .metric-info h3 { margin: 0.25rem 0 0 0; font-size: 1.5rem; font-weight: 700; color: var(--text-main); }

    /* TRANSACTION SUMMARY ROW */
    .dash-trx-summary {
        display: flex;
        gap: 1rem;
        background: var(--bg-panel);
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        border: 1px solid var(--border-color);
    }
    .trx-stat {
        flex: 1;
        text-align: center;
        border-right: 1px solid var(--border-color);
    }
    .trx-stat:last-child { border-right: none; }
    .trx-stat strong { font-size: 1.25rem; font-weight: 700; display: block; }
    .trx-stat p { margin: 0; font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }

    /* PANELS & TABLES */
    .dash-panel {
        background: var(--bg-panel);
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
        height: 100%;
        overflow: hidden;
    }
    .border-warning-top { border-top: 4px solid var(--warning); }
    
    .panel-head {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .head-title { display: flex; align-items: center; gap: 0.75rem; }
    .head-title h3 { margin: 0; font-size: 1.1rem; font-weight: 600; color: var(--text-main); }
    .link-view-all { font-size: 0.85rem; color: var(--primary); font-weight: 600; text-decoration: none; }
    .link-view-all:hover { text-decoration: underline; }

    .panel-body { padding: 1.5rem; }
    
    /* Modern Table */
    .modern-table { width: 100%; border-collapse: collapse; margin: 0; }
    .modern-table th { 
        text-transform: uppercase; 
        font-size: 0.75rem; 
        color: var(--text-muted); 
        padding-bottom: 1rem; 
        border-bottom: 1px solid var(--border-color);
    }
    .modern-table td { padding: 1rem 0; vertical-align: middle; border-bottom: 1px solid #f8fafc; }
    .modern-table tbody tr:last-child td { border-bottom: none; }
    
    .badge-subtle { background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem; font-family: monospace; color: var(--text-muted); }
    .status-badge { padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.3rem; }
    .status-badge.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
    .status-badge.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

    /* Alert List */
    .alert-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 1rem; }
    .alert-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }
    .item-info { display: flex; flex-direction: column; }
    .item-info strong { color: var(--text-main); font-size: 0.95rem; }
    .item-info span { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem; }
    .item-stock { padding: 0.4rem 0.8rem; border-radius: 8px; font-weight: 700; font-size: 0.85rem; }
    .stock-low { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
    .stock-out { background: rgba(239, 68, 68, 0.15); color: var(--danger); }

    .empty-state { text-align: center; padding: 2rem 0; color: var(--text-muted); }
    .empty-state i { font-size: 2rem; margin-bottom: 1rem; opacity: 0.5; }
    
    @media (max-width: 768px) {
        .dash-header { flex-direction: column; align-items: flex-start; }
        .dash-trx-summary { flex-direction: column; gap: 0; }
        .trx-stat { border-right: none; border-bottom: 1px solid var(--border-color); padding: 1rem 0; }
        .trx-stat:last-child { border-bottom: none; }
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\inventaris\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>