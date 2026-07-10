<?php $__env->startSection('title', 'Daftar Inventaris'); ?>
<?php $__env->startSection('page-title', 'Daftar Inventaris'); ?>
<?php $__env->startSection('page-subtitle', 'Lihat data inventaris secara real-time'); ?>

<?php $__env->startSection('content'); ?>

<div class="dashboard-wrapper">
    <div class="dash-header mb-4">
        <div class="dash-greeting">
            <h2>Halo, <span><?php echo e(Auth::user()->name); ?></span> 👋</h2>
            <p><?php echo e(now()->translatedFormat('l, d F Y')); ?> &mdash; Anda login menggunakan akses <strong class="text-primary">User</strong>.</p>
        </div>
        <div class="dash-quick-actions">
            <div class="info-badge">
                <i class="fa fa-circle-info"></i> Mode Lihat Saja
            </div>
        </div>
    </div>

    <div class="dash-metrics mb-4">
        <div class="metric-card">
            <div class="metric-icon text-primary bg-primary-light"><i class="fa fa-box"></i></div>
            <div class="metric-info">
                <span>Total Item</span>
                <h3 id="stat-total"><?php echo e($items->count()); ?></h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon text-success bg-success-light"><i class="fa fa-shield-check"></i></div>
            <div class="metric-info">
                <span>Stok Aman</span>
                <h3 id="stat-stok-ok"><?php echo e($items->where('stok', '>', 10)->count()); ?></h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon text-warning bg-warning-light"><i class="fa fa-triangle-exclamation"></i></div>
            <div class="metric-info">
                <span>Stok Rendah</span>
                <h3 id="stat-stok-warn"><?php echo e($items->whereBetween('stok', [1, 10])->count()); ?></h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon text-danger bg-danger-light"><i class="fa fa-ban"></i></div>
            <div class="metric-info">
                <span>Stok Habis</span>
                <h3 id="stat-stok-empty"><?php echo e($items->where('stok', 0)->count()); ?></h3>
            </div>
        </div>
    </div>

    
    <div class="dash-panel">
        <div class="panel-head flex-wrap gap-3">
            <div class="head-title">
                <i class="fa fa-list text-primary"></i>
                <h3>Data Inventaris <span id="count-label" class="text-muted fw-normal ms-1" style="font-size:0.85rem;">(<?php echo e($items->count()); ?> item)</span></h3>
            </div>
            <div class="search-wrapper">
                <i class="fa fa-magnifying-glass"></i>
                <input type="text" id="search-input" class="search-input" placeholder="Cari nama, kode, atau kategori..." autocomplete="off">
            </div>
        </div>

        <div class="panel-body p-0">
            <div class="table-responsive">
                <table class="modern-table" id="items-table">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">#</th>
                            <th class="sortable" data-sort="kode">Kode</th>
                            <th class="sortable" data-sort="nama">Nama Item</th>
                            <th class="sortable" data-sort="kategori">Kategori</th>
                            <th class="sortable" data-sort="stok">Stok</th>
                            <th>Satuan</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="items-tbody">
                        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center text-muted small"><?php echo e($i + 1); ?></td>
                            <td><span class="badge-subtle"><?php echo e($item->kode); ?></span></td>
                            <td class="fw-bold"><?php echo e($item->nama); ?></td>
                            <td><span class="badge-outline"><?php echo e($item->kategori ?? '-'); ?></span></td>
                            <td>
                                <?php if($item->stok > 10): ?>
                                    <span class="status-badge success"><?php echo e($item->stok); ?></span>
                                <?php elseif($item->stok > 0): ?>
                                    <span class="status-badge warning"><?php echo e($item->stok); ?></span>
                                <?php else: ?>
                                    <span class="status-badge danger"><?php echo e($item->stok); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted"><?php echo e($item->satuan); ?></td>
                            <td class="text-muted small" style="max-width:250px; word-break:break-word;">
                                <?php echo e($item->keterangan ?? '-'); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fa fa-box-open"></i>
                                    <p>Belum ada data inventaris.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const USER_BASE = '<?php echo e(url("/user")); ?>';

let cachedItems = <?php echo json_encode($items, 15, 512) ?>;
let sortCol     = '';
let sortDir     = 'asc';

let searchTimer;
document.getElementById('search-input').addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchItems(this.value.trim()), 350);
});

async function fetchItems(search = '') {
    const tbody = document.getElementById('items-tbody');
    tbody.innerHTML = `<tr><td colspan="7" class="text-center py-5 text-muted"><i class="fa fa-spinner fa-spin me-2"></i>Memuat data...</td></tr>`;

    try {
        const url = `${USER_BASE}/inventaris?search=${encodeURIComponent(search)}`;
        const res  = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const json = await res.json();
        cachedItems = json.data;
        if (sortCol) applySort();
        renderTable(cachedItems);
    } catch (e) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger py-5">Gagal memuat data. Periksa koneksi Anda.</td></tr>`;
    }
}

function renderTable(items) {
    const tbody = document.getElementById('items-tbody');

    if (items) {
        document.getElementById('stat-total').textContent     = items.length;
        document.getElementById('stat-stok-ok').textContent   = items.filter(i => i.stok > 10).length;
        document.getElementById('stat-stok-warn').textContent = items.filter(i => i.stok > 0 && i.stok <= 10).length;
        document.getElementById('stat-stok-empty').textContent = items.filter(i => i.stok === 0).length;
    }

    if (!items || items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <i class="fa fa-magnifying-glass"></i>
                        <p>Tidak ada hasil untuk pencarian tersebut.</p>
                    </div>
                </td>
            </tr>`;
        document.getElementById('count-label').textContent = '(0 item)';
        return;
    }

    document.getElementById('count-label').textContent = `(${items.length} item)`;
    tbody.innerHTML = items.map((item, i) => {
        let stokClass = 'danger';
        if(item.stok > 10) stokClass = 'success';
        else if (item.stok > 0) stokClass = 'warning';

        return `
        <tr style="animation:fadeIn .3s ease ${i*30}ms both">
            <td class="text-center text-muted small">${i + 1}</td>
            <td><span class="badge-subtle">${escHtml(item.kode)}</span></td>
            <td class="fw-bold">${escHtml(item.nama)}</td>
            <td><span class="badge-outline">${escHtml(item.kategori || '-')}</span></td>
            <td><span class="status-badge ${stokClass}">${item.stok}</span></td>
            <td class="text-muted">${escHtml(item.satuan)}</td>
            <td class="text-muted small" style="max-width:250px; word-break:break-word;">
                ${escHtml(item.keterangan || '-')}
            </td>
        </tr>`;
    }).join('');
}

function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function applySort() {
    cachedItems.sort((a, b) => {
        let valA = a[sortCol] ?? '';
        let valB = b[sortCol] ?? '';

        if (sortCol === 'stok') {
            valA = parseInt(valA) || 0;
            valB = parseInt(valB) || 0;
        } else {
            valA = String(valA).toLowerCase();
            valB = String(valB).toLowerCase();
        }

        if (valA < valB) return sortDir === 'asc' ? -1 : 1;
        if (valA > valB) return sortDir === 'asc' ? 1 : -1;
        return 0;
    });
}

function sortItems(col) {
    if (sortCol === col) sortDir = sortDir === 'asc' ? 'desc' : 'asc';
    else { sortCol = col; sortDir = 'asc'; }

    document.querySelectorAll('th.sortable').forEach(th => {
        th.classList.remove('asc', 'desc');
        if (th.dataset.sort === col) th.classList.add(sortDir);
    });

    applySort();
    renderTable(cachedItems);
}

document.querySelectorAll('th.sortable').forEach(th => {
    th.addEventListener('click', () => sortItems(th.dataset.sort));
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>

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
    
    .info-badge {
        background: rgba(59, 130, 246, 0.1);
        color: var(--primary);
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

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
    .metric-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
    .bg-primary-light { background: rgba(59, 130, 246, 0.1); }
    .bg-success-light { background: rgba(16, 185, 129, 0.1); }
    .bg-warning-light { background: rgba(245, 158, 11, 0.1); }
    .bg-danger-light { background: rgba(239, 68, 68, 0.1); }
    
    .metric-info span { font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }
    .metric-info h3 { margin: 0.25rem 0 0 0; font-size: 1.5rem; font-weight: 700; color: var(--text-main); }

    .dash-panel {
        background: var(--bg-panel);
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }
    .panel-head {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .head-title { display: flex; align-items: center; gap: 0.75rem; }
    .head-title h3 { margin: 0; font-size: 1.1rem; font-weight: 600; color: var(--text-main); }

    .search-wrapper { position: relative; width: 100%; max-width: 320px; }
    .search-wrapper i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.85rem; }
    .search-input {
        width: 100%; padding: 0.55rem 1rem 0.55rem 2.5rem; border-radius: 8px;
        border: 1px solid #cbd5e1; background: #f8fafc; font-size: 0.85rem; transition: all 0.2s;
    }
    .search-input:focus { outline: none; border-color: var(--primary); background: #fff; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }

    .table-responsive { width: 100%; overflow-x: auto; }
    .modern-table { width: 100%; border-collapse: collapse; min-width: 700px; }
    .modern-table thead { background: #f8fafc; }
    .modern-table th { 
        text-transform: uppercase; font-size: 0.75rem; font-weight: 600; color: var(--text-muted); 
        padding: 1rem 1.5rem; border-bottom: 1px solid var(--border-color); text-align: left;
    }
    .modern-table td { padding: 1rem 1.5rem; vertical-align: middle; border-bottom: 1px solid #f8fafc; font-size: 0.9rem; }
    .modern-table tbody tr:hover { background: #f8fafc; }
    .modern-table tbody tr:last-child td { border-bottom: none; }
    
    .badge-subtle { background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem; font-family: monospace; color: var(--text-muted); }
    .badge-outline { border: 1px solid #cbd5e1; padding: 0.25rem 0.6rem; border-radius: 20px; font-size: 0.75rem; color: var(--text-muted); }
    .status-badge { padding: 0.3rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; min-width: 2.5rem; }
    .status-badge.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
    .status-badge.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
    .status-badge.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

    .empty-state { text-align: center; padding: 3rem 0; color: var(--text-muted); }
    .empty-state i { font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.3; }
    .empty-state p { margin: 0; font-size: 0.9rem; }

    th.sortable { cursor: pointer; user-select: none; position: relative; padding-right: 1.5rem !important; transition: background 0.2s; }
    th.sortable:hover { background: #f1f5f9; color: var(--text-main); }
    th.sortable::after {
        content: "\f0dc"; font-family: "Font Awesome 6 Free"; font-weight: 900; font-size: 0.7rem;
        color: #cbd5e1; position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%);
    }
    th.sortable.asc::after { content: "\f0de"; color: var(--primary); }
    th.sortable.desc::after { content: "\f0dd"; color: var(--primary); }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 768px) {
        .dash-header { flex-direction: column; align-items: flex-start; }
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\inventaris\resources\views/user/index.blade.php ENDPATH**/ ?>