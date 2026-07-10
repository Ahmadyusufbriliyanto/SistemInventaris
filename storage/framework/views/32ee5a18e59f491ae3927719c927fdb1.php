<?php $__env->startSection('title', 'Transaksi Barang'); ?>
<?php $__env->startSection('page-title', 'Transaksi Barang'); ?>
<?php $__env->startSection('page-subtitle', 'Kelola riwayat masuk & keluar barang'); ?>

<?php $__env->startSection('content'); ?>


<style>
.trx-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.trx-summary-card {
    border-radius: 24px;
    padding: 1.5rem;
    overflow: hidden;
    position: relative;
    background: #ffffff;
    border: 1px solid rgba(37,99,235,.14);
    box-shadow: 0 18px 45px rgba(15,23,42,.06);
}

.trx-summary-card::after {
    content: '';
    position: absolute;
    right: -30px;
    top: -25px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: rgba(37,99,235,.08);
    pointer-events: none;
}

.trx-summary-card .summary-icon {
    width: 50px;
    height: 50px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    position: relative;
    z-index: 1;
}

.trx-summary-card .summary-value {
    margin-top: 1rem;
    font-size: 2.4rem;
    font-weight: 800;
    line-height: 1;
    color: #0f172a;
    position: relative;
    z-index: 1;
}

.trx-summary-card .summary-label {
    margin-top: .35rem;
    font-size: .85rem;
    color: #64748b;
    position: relative;
    z-index: 1;
}

.trx-summary-card .summary-badge {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    margin-top: 1rem;
    padding: .45rem .85rem;
    border-radius: 999px;
    font-size: .78rem;
    font-weight: 700;
    background: rgba(15,23,42,.06);
    color: #0f172a;
    position: relative;
    z-index: 1;
}

.trx-summary-card.summary-masuk .summary-icon {
    background: rgba(16,185,129,.12);
    color: #10b981;
}

.trx-summary-card.summary-keluar .summary-icon {
    background: rgba(239,68,68,.12);
    color: #ef4444;
}

.trx-summary-card.summary-total {
    background: linear-gradient(135deg, #2563eb 0%, #38bdf8 100%);
    color: #ffffff;
    border-color: transparent;
}

.trx-summary-card.summary-total::after {
    background: rgba(255,255,255,.16);
}

.trx-summary-card.summary-total .summary-icon {
    background: rgba(255,255,255,.18);
    color: #fff;
}

.trx-summary-card.summary-total .summary-value {
    color: #ffffff;
    font-size: 3rem;
}

.trx-summary-card.summary-total .summary-label,
.trx-summary-card.summary-total .summary-badge {
    color: rgba(255,255,255,.85);
    background: rgba(255,255,255,.12);
}

.trx-layout {
    display: grid;
    grid-template-columns: 1.35fr 0.75fr;
    gap: 1.5rem;
    align-items: start;
}

.trx-sidebar {
    position: sticky;
    top: calc(var(--topbar-h) + 1rem);
}

.trx-sidebar-card {
    background: #fff;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    padding: 1.5rem;
    box-shadow: 0 20px 45px rgba(15,23,42,.07);
}

.trx-sidebar-card h3 {
    margin-top: 0;
    font-size: 1.05rem;
    margin-bottom: .7rem;
}

.trx-sidebar-card p {
    color: #64748b;
    line-height: 1.75;
    margin-bottom: 1.4rem;
}

.trx-sidebar-stats {
    display: grid;
    gap: .75rem;
}

.trx-sidebar-stats div {
    padding: 1rem 1.1rem;
    border-radius: 18px;
    background: rgba(56,189,248,.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 700;
}

.trx-sidebar-stats span {
    font-size: .85rem;
    color: #475569;
}

.trx-sidebar-note {
    margin-top: 1rem;
    color: #64748b;
    font-size: .92rem;
    line-height: 1.7;
}

.filter-btn {
    padding: .55rem .9rem;
    border-radius: 999px;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #475569;
    font-weight: 700;
    transition: all .2s;
}

.filter-btn.active,
.filter-btn:hover {
    background: rgba(37,99,235,.12);
    color: #2563eb;
    border-color: rgba(37,99,235,.3);
}

.filter-masuk { color: #10b981; border-color: rgba(16,185,129,.35); }
.filter-keluar { color: #ef4444; border-color: rgba(239,68,68,.35); }

@media (max-width: 1024px) {
    .trx-layout { grid-template-columns: 1fr; }
    .trx-sidebar { position: static; top: auto; }
}
</style>
<div class="trx-summary-grid">
    <div class="trx-summary-card summary-masuk">
        <div class="summary-icon"><i class="fa fa-arrow-up"></i></div>
        <div class="summary-value" id="stat-masuk"><?php echo e($totalMasuk); ?></div>
        <div class="summary-label">Unit Masuk</div>
        <div class="summary-badge"><i class="fa fa-plus"></i> Stok bertambah</div>
    </div>
    <div class="trx-summary-card summary-total">
        <div class="summary-icon"><i class="fa fa-list-check"></i></div>
        <div class="summary-value" id="stat-total-trx"><?php echo e($totalTrx); ?></div>
        <div class="summary-label">Total Transaksi</div>
        <div class="summary-badge"><i class="fa fa-clock"></i> Riwayat lengkap</div>
    </div>
    <div class="trx-summary-card summary-keluar">
        <div class="summary-icon"><i class="fa fa-arrow-down"></i></div>
        <div class="summary-value" id="stat-keluar"><?php echo e($totalKeluar); ?></div>
        <div class="summary-label">Unit Keluar</div>
        <div class="summary-badge"><i class="fa fa-minus"></i> Stok berkurang</div>
    </div>
</div>


<div class="trx-layout">
    <div class="trx-main">
        <div class="table-card">
            <div class="table-card-header" style="flex-direction: column; align-items: stretch; gap: 1rem;">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Riwayat Transaksi <span id="count-label">(<?php echo e(count($transactions)); ?> data)</span></h2>
                    <button class="btn-primary-custom" id="btn-tambah-trx" data-bs-toggle="modal" data-bs-target="#trxModal">
                        <i class="fa fa-plus"></i> Tambah Transaksi
                    </button>
                </div>
                <div class="d-flex gap-2 align-items-center justify-content-between flex-wrap pt-2" style="border-top: 1px solid #f1f5f9;">
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <div class="d-flex gap-1">
                            <button class="filter-btn active" data-tipe="">Semua</button>
                            <button class="filter-btn filter-masuk" data-tipe="masuk">Masuk</button>
                            <button class="filter-btn filter-keluar" data-tipe="keluar">Keluar</button>
                        </div>
                        <div class="search-box" style="margin: 0;">
                            <i class="fa fa-magnifying-glass"></i>
                            <input type="text" id="search-input" placeholder="Cari nama/kode barang..." autocomplete="off">
                        </div>
                    </div>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="inv-table" id="trx-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Dicatat oleh</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="trx-tbody">
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr id="trx-row-<?php echo e($trx->id); ?>">
                            <td style="color:#94a3b8; font-size:.8rem;"><?php echo e($i + 1); ?></td>
                            <td style="font-size:.82rem; color:#64748b; white-space:nowrap;">
                                <?php echo e($trx->created_at->format('d/m/Y H:i')); ?>

                            </td>
                            <td><span class="kode-badge"><?php echo e($trx->item->kode ?? '-'); ?></span></td>
                            <td style="font-weight:600;"><?php echo e($trx->item->nama ?? '-'); ?></td>
                            <td>
                                <?php if($trx->tipe === 'masuk'): ?>
                                    <span class="tipe-badge tipe-masuk"><i class="fa fa-arrow-up me-1"></i>Masuk</span>
                                <?php else: ?>
                                    <span class="tipe-badge tipe-keluar"><i class="fa fa-arrow-down me-1"></i>Keluar</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight:700;">
                                <span style="color:<?php echo e($trx->tipe === 'masuk' ? '#10b981' : '#ef4444'); ?>">
                                    <?php echo e($trx->tipe === 'masuk' ? '+' : '-'); ?><?php echo e($trx->jumlah); ?>

                                </span>
                                <small style="color:#94a3b8; font-size:.75rem;"><?php echo e($trx->item->satuan ?? ''); ?></small>
                            </td>
                            <td style="color:#64748b; font-size:.82rem; max-width:200px;"><?php echo e($trx->keterangan ?? '-'); ?></td>
                            <td style="font-size:.82rem; color:#64748b;"><?php echo e($trx->user->name ?? '-'); ?></td>
                            <td style="text-align:center;">
                                <button class="btn-icon btn-delete" title="Hapus" onclick="deleteTrx(<?php echo e($trx->id); ?>, '<?php echo e($trx->item->nama ?? ''); ?>', '<?php echo e($trx->tipe); ?>', <?php echo e($trx->jumlah); ?>)">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr id="empty-row">
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fa fa-receipt"></i>
                                    <h3>Belum ada transaksi</h3>
                                    <p>Klik "Tambah Transaksi" untuk mencatat pergerakan barang</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <aside class="trx-sidebar">
        <div class="trx-sidebar-card">
            <h3>Kontrol Transaksi</h3>
            <p>Filter dan lihat ringkasan transaksi paling penting secara cepat.</p>
            <div class="trx-sidebar-stats">
                <div>
                    <strong><?php echo e($totalTrx); ?></strong>
                    <span>Total Transaksi</span>
                </div>
                <div>
                    <strong><?php echo e($totalMasuk); ?></strong>
                    <span>Unit Masuk</span>
                </div>
                <div>
                    <strong><?php echo e($totalKeluar); ?></strong>
                    <span>Unit Keluar</span>
                </div>
            </div>
            <div class="trx-sidebar-note">
                <p>Gunakan tombol filter di atas untuk melihat data hanya masuk atau keluar. Klik tambah untuk mencatat transaksi baru.</p>
            </div>
        </div>
    </aside>
</div>


<div class="modal fade" id="trxModal" tabindex="-1" aria-labelledby="trxModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="trxModalLabel"><i class="fa fa-plus me-2"></i>Tambah Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="trx-form">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="t-item" class="form-label">Nama Barang <span style="color:#ef4444">*</span></label>
                            <select id="t-item" class="form-select" required>
                                <option value="">Pilih Barang</option>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>" data-stok="<?php echo e($item->stok); ?>" data-satuan="<?php echo e($item->satuan); ?>" data-kode="<?php echo e($item->kode); ?>">
                                        [<?php echo e($item->kode); ?>] <?php echo e($item->nama); ?> — Stok: <?php echo e($item->stok); ?> <?php echo e($item->satuan); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div id="stok-info" class="mt-1" style="font-size:.8rem; color:#64748b; display:none;"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="t-tipe" class="form-label">Tipe Transaksi <span style="color:#ef4444">*</span></label>
                            <select id="t-tipe" class="form-select" required>
                                <option value="">Pilih Tipe</option>
                                <option value="masuk">📦 Barang Masuk (Stok Bertambah)</option>
                                <option value="keluar">📤 Barang Keluar (Stok Berkurang)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="t-jumlah" class="form-label">Jumlah <span style="color:#ef4444">*</span></label>
                            <input type="number" id="t-jumlah" class="form-control" placeholder="0" min="1" required>
                            <div class="invalid-feedback" id="err-jumlah"></div>
                        </div>
                        <div class="col-12">
                            <label for="t-keterangan" class="form-label">Keterangan</label>
                            <textarea id="t-keterangan" class="form-control" rows="2" placeholder="Contoh: Pengadaan dari supplier, Digunakan untuk proyek X..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom" id="btn-save-trx">
                        <i class="fa fa-floppy-disk"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteTrxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#ef4444,#b91c1c);">
                <h5 class="modal-title"><i class="fa fa-trash me-2"></i>Konfirmasi Hapus Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" style="padding:2rem">
                <i class="fa fa-circle-exclamation" style="font-size:3rem; color:#ef4444; margin-bottom:1rem; display:block;"></i>
                <p style="font-size:1rem; color:#334155; font-weight:500;">Hapus transaksi ini?</p>
                <p id="delete-trx-info" style="font-size:.9rem; font-weight:700; color:#0f172a;"></p>
                <p style="font-size:.82rem; color:#f59e0b; margin-top:.5rem;"><i class="fa fa-triangle-exclamation me-1"></i>Stok barang akan dikembalikan ke kondisi sebelumnya.</p>
            </div>
            <div class="modal-footer justify-content-center" style="gap:.75rem">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btn-confirm-delete-trx" class="btn-primary-custom" style="background:linear-gradient(135deg,#ef4444,#b91c1c);">
                    <i class="fa fa-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const ADMIN_BASE   = '<?php echo e(url("/admin")); ?>';
const trxModal     = new bootstrap.Modal(document.getElementById('trxModal'));
const deleteTrxModal = new bootstrap.Modal(document.getElementById('deleteTrxModal'));
let deleteTrxId    = null;
let currentTipe    = '';
let cachedTrx      = <?php echo json_encode($trxJson, 15, 512) ?>;

// ---- FILTER TIPE BUTTONS ----
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        currentTipe = this.dataset.tipe;
        fetchTrx(document.getElementById('search-input').value);
    });
});

// ---- LIVE SEARCH ----
let searchTimer;
document.getElementById('search-input').addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchTrx(this.value.trim()), 350);
});

async function fetchTrx(search = '') {
    const tbody = document.getElementById('trx-tbody');
    tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4"><i class="fa fa-spinner fa-spin me-2"></i>Memuat data...</td></tr>`;
    try {
        let url = `${ADMIN_BASE}/transaksi?search=${encodeURIComponent(search)}`;
        if (currentTipe) url += `&tipe=${currentTipe}`;
        const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
        const json = await res.json();
        if (json.success) {
            cachedTrx = json.data;
            renderTrx(json.data);
            updateStats(json.stats);
        }
    } catch (e) {
        showToast('Gagal memuat data.', 'error');
        tbody.innerHTML = `<tr><td colspan="9" class="text-center text-danger py-4">Gagal memuat data.</td></tr>`;
    }
}

function updateStats(stats) {
    if (!stats) return;
    document.getElementById('stat-masuk').textContent   = stats.total_masuk;
    document.getElementById('stat-keluar').textContent  = stats.total_keluar;
    document.getElementById('stat-total-trx').textContent = stats.total_trx;
}

function renderTrx(data) {
    const tbody = document.getElementById('trx-tbody');
    document.getElementById('count-label').textContent = `(${data.length} data)`;
    if (!data || data.length === 0) {
        tbody.innerHTML = `<tr id="empty-row"><td colspan="9">
            <div class="empty-state"><i class="fa fa-receipt"></i>
            <h3>Tidak ada data transaksi</h3><p>Coba ubah filter atau kata kunci pencarian</p></div>
        </td></tr>`;
        return;
    }
    tbody.innerHTML = data.map((t, i) => {
        const tipeHtml = t.tipe === 'masuk'
            ? `<span class="tipe-badge tipe-masuk"><i class="fa fa-arrow-up me-1"></i>Masuk</span>`
            : `<span class="tipe-badge tipe-keluar"><i class="fa fa-arrow-down me-1"></i>Keluar</span>`;
        const color  = t.tipe === 'masuk' ? '#10b981' : '#ef4444';
        const prefix = t.tipe === 'masuk' ? '+' : '-';
        return `<tr id="trx-row-${t.id}" style="animation:fadeIn .3s ease ${i*20}ms both">
            <td style="color:#94a3b8;font-size:.8rem;">${i + 1}</td>
            <td style="font-size:.82rem;color:#64748b;white-space:nowrap;">${t.created_at}</td>
            <td><span class="kode-badge">${escHtml(t.item_kode)}</span></td>
            <td style="font-weight:600;">${escHtml(t.item_nama)}</td>
            <td>${tipeHtml}</td>
            <td style="font-weight:700;">
                <span style="color:${color}">${prefix}${t.jumlah}</span>
                <small style="color:#94a3b8;font-size:.75rem;"> ${escHtml(t.item_satuan)}</small>
            </td>
            <td style="color:#64748b;font-size:.82rem;max-width:200px;">${escHtml(t.keterangan || '-')}</td>
            <td style="font-size:.82rem;color:#64748b;">${escHtml(t.user_name)}</td>
            <td style="text-align:center;">
                <button class="btn-icon btn-delete" title="Hapus"
                    onclick="deleteTrx(${t.id}, '${escHtml(t.item_nama)}', '${t.tipe}', ${t.jumlah})">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>`;
    }).join('');
}

// ---- ITEM SELECT INFO ----
document.getElementById('t-item').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    const info = document.getElementById('stok-info');
    if (this.value) {
        info.style.display = 'block';
        info.innerHTML = `<i class="fa fa-circle-info me-1"></i> Stok saat ini: <strong>${opt.dataset.stok} ${opt.dataset.satuan}</strong>`;
    } else {
        info.style.display = 'none';
    }
});

// ---- SIMPAN TRANSAKSI ----
document.getElementById('trx-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    document.getElementById('err-jumlah').textContent = '';
    document.getElementById('t-jumlah').classList.remove('is-invalid');

    const body = {
        item_id:    document.getElementById('t-item').value,
        tipe:       document.getElementById('t-tipe').value,
        jumlah:     document.getElementById('t-jumlah').value,
        keterangan: document.getElementById('t-keterangan').value,
    };

    const btn = document.getElementById('btn-save-trx');
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    btn.disabled = true;

    try {
        const res  = await fetch(`${ADMIN_BASE}/transaksi`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                       'X-CSRF-TOKEN': CSRF_TOKEN, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(body),
        });
        const json = await res.json();

        if (res.ok) {
            showToast(json.message, 'success');
            trxModal.hide();
            resetTrxForm();
            await fetchTrx(document.getElementById('search-input').value);
        } else {
            if (res.status === 422) {
                if (json.errors?.jumlah) {
                    document.getElementById('err-jumlah').textContent = json.errors.jumlah[0];
                    document.getElementById('t-jumlah').classList.add('is-invalid');
                }
                showToast(json.message || 'Validasi gagal.', 'error');
            } else {
                showToast(json.message || 'Terjadi kesalahan.', 'error');
            }
        }
    } catch (err) {
        showToast('Gagal terhubung ke server.', 'error');
    } finally {
        btn.innerHTML = '<i class="fa fa-floppy-disk"></i> Simpan Transaksi';
        btn.disabled = false;
    }
});

// ---- HAPUS TRANSAKSI ----
function deleteTrx(id, nama, tipe, jumlah) {
    deleteTrxId = id;
    const tipeLabel = tipe === 'masuk' ? 'Masuk' : 'Keluar';
    document.getElementById('delete-trx-info').textContent = `${tipeLabel}: ${jumlah} unit "${nama}"`;
    deleteTrxModal.show();
}

document.getElementById('btn-confirm-delete-trx').addEventListener('click', async () => {
    if (!deleteTrxId) return;
    const btn = document.getElementById('btn-confirm-delete-trx');
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menghapus...';
    btn.disabled = true;

    try {
        const res  = await fetch(`${ADMIN_BASE}/transaksi/${deleteTrxId}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await res.json();
        if (res.ok) {
            const row = document.getElementById(`trx-row-${deleteTrxId}`);
            if (row) {
                row.style.transition = 'opacity .3s, transform .3s';
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                setTimeout(() => row.remove(), 300);
            }
            showToast(json.message, 'success');
            deleteTrxModal.hide();
            setTimeout(() => fetchTrx(document.getElementById('search-input').value), 400);
        } else {
            showToast(json.message || 'Gagal menghapus.', 'error');
        }
    } catch (err) {
        showToast('Gagal terhubung ke server.', 'error');
    } finally {
        btn.innerHTML = '<i class="fa fa-trash"></i> Ya, Hapus';
        btn.disabled = false;
        deleteTrxId = null;
    }
});

function resetTrxForm() {
    document.getElementById('t-item').value = '';
    document.getElementById('t-tipe').value = '';
    document.getElementById('t-jumlah').value = '';
    document.getElementById('t-keterangan').value = '';
    document.getElementById('stok-info').style.display = 'none';
    document.getElementById('err-jumlah').textContent = '';
    document.getElementById('t-jumlah').classList.remove('is-invalid');
}

function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

document.getElementById('trxModal').addEventListener('hidden.bs.modal', resetTrxForm);
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.tipe-badge {
    display: inline-flex;
    align-items: center;
    padding: .25rem .65rem;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
}
.tipe-masuk  { background: rgba(16,185,129,.12); color: #10b981; border: 1px solid rgba(16,185,129,.25); }
.tipe-keluar { background: rgba(239,68,68,.12);  color: #ef4444; border: 1px solid rgba(239,68,68,.25);  }

.filter-btn {
    padding: .35rem .85rem;
    border-radius: 20px;
    border: 1.5px solid #e2e8f0;
    background: #fff;
    font-size: .8rem;
    font-weight: 600;
    cursor: pointer;
    color: #64748b;
    transition: all .2s;
    font-family: 'Inter', sans-serif;
}
.filter-btn:hover  { background: #f1f5f9; }
.filter-btn.active { background: #2563eb; color: #fff; border-color: #2563eb; }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\inventaris\resources\views/admin/transaksi.blade.php ENDPATH**/ ?>