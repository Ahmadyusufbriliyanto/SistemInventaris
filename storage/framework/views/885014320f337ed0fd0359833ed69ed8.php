<?php $__env->startSection('title', 'Data Barang'); ?>
<?php $__env->startSection('page-title', 'Data Barang'); ?>
<?php $__env->startSection('page-subtitle', 'Kelola seluruh data inventaris'); ?>

<?php $__env->startSection('content'); ?>


<div class="row g-3 mb-4" id="stat-cards">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(37,99,235,.12);">
                <i class="fa fa-box" style="color:#2563eb;"></i>
            </div>
            <div class="stat-value" id="stat-total"><?php echo e($items->count()); ?></div>
            <div class="stat-label">Total Item</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(16,185,129,.12);">
                <i class="fa fa-circle-check" style="color:#10b981;"></i>
            </div>
            <div class="stat-value" id="stat-stok-ok"><?php echo e($items->where('stok', '>', 10)->count()); ?></div>
            <div class="stat-label">Stok Aman</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,158,11,.12);">
                <i class="fa fa-triangle-exclamation" style="color:#f59e0b;"></i>
            </div>
            <div class="stat-value" id="stat-stok-warn"><?php echo e($items->whereBetween('stok', [1, 10])->count()); ?></div>
            <div class="stat-label">Stok Rendah</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(239,68,68,.12);">
                <i class="fa fa-ban" style="color:#ef4444;"></i>
            </div>
            <div class="stat-value" id="stat-stok-empty"><?php echo e($items->where('stok', 0)->count()); ?></div>
            <div class="stat-label">Stok Habis</div>
        </div>
    </div>
</div>


<div class="page-grid">
    <div class="content-panel">
        <div class="table-card">
            <div class="table-card-header">
                <div>
                    <h2>Data Barang <span id="count-label">(<?php echo e($items->count()); ?> item)</span></h2>
                    <p class="table-subtitle">Kelola data barang, cari cepat, atau gunakan panel samping untuk menambahkan item baru.</p>
                </div>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <div class="search-box">
                        <i class="fa fa-magnifying-glass"></i>
                        <input type="text" id="search-input" placeholder="Cari nama, kode, kategori..." autocomplete="off">
                    </div>
                    <button class="btn-secondary-custom" id="btn-tambah-panel" type="button" data-bs-toggle="modal" data-bs-target="#itemModal">
                        <i class="fa fa-plus"></i> Tambah Item Baru
                    </button>
                </div>
            </div>

            <div style="overflow-x:auto;">
        <table class="inv-table" id="items-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th class="sortable" data-sort="kode">Kode</th>
                    <th class="sortable" data-sort="nama">Nama Item</th>
                    <th class="sortable" data-sort="kategori">Kategori</th>
                    <th class="sortable" data-sort="stok">Stok</th>
                    <th>Satuan</th>
                    <th>Keterangan</th>
                    <th style="text-align:center">QR</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody id="items-tbody">
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr id="row-<?php echo e($item->id); ?>">
                    <td style="color:#94a3b8; font-size:.8rem;"><?php echo e($i + 1); ?></td>
                    <td><span class="kode-badge"><?php echo e($item->kode); ?></span></td>
                    <td style="font-weight:600;"><?php echo e($item->nama); ?></td>
                    <td><span class="kategori-tag"><?php echo e($item->kategori ?? '-'); ?></span></td>
                    <td>
                        <span class="stok-badge <?php echo e($item->stok > 10 ? 'stok-ok' : ($item->stok > 0 ? 'stok-warn' : 'stok-empty')); ?>">
                            <?php echo e($item->stok); ?>

                        </span>
                    </td>
                    <td><?php echo e($item->satuan); ?></td>
                    <td style="color:#64748b; font-size:.82rem; white-space:normal; min-width:180px;">
                        <?php echo e($item->keterangan ?? '-'); ?>

                    </td>
                    <td style="text-align:center;">
                        <button class="btn-icon btn-qr" title="QR Code" onclick="showQr('<?php echo e($item->kode); ?>', '<?php echo e($item->nama); ?>')" style="background:rgba(56,189,248,.12);color:#38bdf8;">
                            <i class="fa fa-qrcode"></i>
                        </button>
                    </td>
                    <td style="text-align:center;">
                        <button class="btn-icon btn-edit me-1" title="Edit" onclick="editItem(<?php echo e($item->id); ?>)">
                            <i class="fa fa-pen-to-square"></i>
                        </button>
                        <button class="btn-icon btn-delete" title="Hapus" onclick="deleteItem(<?php echo e($item->id); ?>, '<?php echo e($item->nama); ?>')">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr id="empty-row">
                    <td colspan="10">
                        <div class="empty-state">
                            <i class="fa fa-box-open"></i>
                            <h3>Belum ada data</h3>
                            <p>Klik "Tambah Item" untuk menambahkan data inventaris</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

    <aside class="sidebar-panel">
        <div class="panel-card category-panel">
            <h3>Kelola Kategori</h3>
            <p>Tambah kategori baru lewat popup agar tetap cepat dan tidak menggeser halaman.</p>
            <button type="button" class="btn-primary-custom w-100" id="btn-tambah-kategori" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <i class="fa fa-plus"></i> Tambah Kategori
            </button>
            <div class="category-list mt-4" id="category-list"></div>
        </div>
    </aside>
</div>


<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel"><i class="fa fa-tags me-2"></i>Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="f-kategori-baru" class="form-label">Nama Kategori</label>
                <input type="text" id="f-kategori-baru" class="form-control" placeholder="Misal: Peralatan Kantor">
                <div class="text-danger mt-2" id="err-kategori-baru" style="font-size:.85rem;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn-primary-custom" id="btn-simpan-kategori-baru">
                    <i class="fa fa-plus"></i> Simpan Kategori
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="itemModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="itemModalLabel"><i class="fa fa-plus me-2"></i>Tambah Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="item-form">
                <div class="modal-body">
                    <input type="hidden" id="item-id">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="f-kode" class="form-label">Kode Item <span style="color:#ef4444">*</span></label>
                            <input type="text" id="f-kode" class="form-control" placeholder="ITM-001" required>
                            <div class="invalid-feedback" id="err-kode"></div>
                        </div>
                        <div class="col-md-8">
                            <label for="f-nama" class="form-label">Nama Item <span style="color:#ef4444">*</span></label>
                            <input type="text" id="f-nama" class="form-control" placeholder="Nama lengkap item" required>
                            <div class="invalid-feedback" id="err-nama"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="f-kategori" class="form-label">Kategori</label>
                            <select id="f-kategori" class="form-select">
                                <option value="">Pilih Kategori</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="f-stok" class="form-label">Stok <span style="color:#ef4444">*</span></label>
                            <input type="number" id="f-stok" class="form-control" placeholder="0" min="0" required>
                            <div class="invalid-feedback" id="err-stok"></div>
                        </div>
                        <div class="col-md-3">
                            <label for="f-satuan" class="form-label">Satuan <span style="color:#ef4444">*</span></label>
                            <select id="f-satuan" class="form-select">
                                <option value="pcs">pcs</option>
                                <option value="unit">unit</option>
                                <option value="buah">buah</option>
                                <option value="rim">rim</option>
                                <option value="dus">dus</option>
                                <option value="lusin">lusin</option>
                                <option value="set">set</option>
                                <option value="lembar">lembar</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="f-keterangan" class="form-label">Keterangan</label>
                            <textarea id="f-keterangan" class="form-control" rows="3" placeholder="Deskripsi atau keterangan tambahan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom" id="btn-save">
                        <i class="fa fa-floppy-disk me-1"></i> Simpan Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
.table-card { border-radius: 24px; border: 1px solid #e2e8f0; box-shadow: 0 20px 50px rgba(15,23,42,.06); }
.table-card-header { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.35rem 1.5rem; background: #fff; border-bottom: 1px solid #e2e8f0; }
.table-card-header h2 { margin: 0; font-size: 1.05rem; }
.table-subtitle { margin: .35rem 0 0; color: #64748b; font-size: .92rem; }
.btn-secondary-custom { display: inline-flex; align-items: center; gap: .5rem; padding: .65rem 1rem; border-radius: 16px; background: #eef2ff; border: 1px solid #c7d2fe; color: #3730a3; font-weight: 700; transition: all .2s; }
.btn-secondary-custom:hover { background: #e0e7ff; }
.page-grid { display: grid; grid-template-columns: 1.6fr 0.95fr; gap: 1.5rem; }
.content-panel { display: flex; flex-direction: column; gap: 1.5rem; }
.sidebar-panel { display: grid; gap: 1.5rem; }
.item-panel, .category-panel { background: #fff; border-radius: 24px; border: 1px solid #e2e8f0; padding: 1.5rem; box-shadow: 0 16px 40px rgba(15,23,42,.06); }
.item-panel { position: sticky; top: calc(var(--topbar-h) + 1.2rem); }
.panel-title { margin-bottom: 1rem; }
.panel-title h3 { margin: 0; font-size: 1.05rem; }
.badge-soft { display: inline-flex; align-items: center; padding: .35rem .75rem; border-radius: 999px; background: rgba(37,99,235,.08); color: #2563eb; font-weight: 700; }
.panel-note { margin: 0 0 1.3rem; color: #64748b; line-height: 1.7; }
.category-panel h3 { margin-top: 0; margin-bottom: .85rem; font-size: 1.05rem; }
.category-panel p { margin-bottom: 1rem; color: #64748b; line-height: 1.7; }
.category-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .65rem; margin-top: 1rem; }
.category-chip { padding: .55rem .9rem; border-radius: 999px; background: rgba(56,189,248,.12); color: #0f172a; font-weight: 600; font-size: .82rem; border: 1px solid rgba(56,189,248,.2); }
.panel-card .form-control, .panel-card .form-select { border-radius: 14px; }
.panel-card .form-control:focus, .panel-card .form-select:focus { box-shadow: 0 0 0 4px rgba(59,130,246,.12); border-color: #2563eb; }
.btn-primary-custom.w-100 { justify-content: center; }
@media (max-width: 992px) { .page-grid { grid-template-columns: 1fr; } .item-panel, .category-panel { position: static; top: auto; } }
</style>
<?php $__env->stopPush(); ?>


<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:380px">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">
                <h5 class="modal-title"><i class="fa fa-qrcode me-2"></i>QR Code Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" style="padding:2rem">
                <p id="qr-item-nama" style="font-weight:700; color:#0f172a; margin-bottom:1rem; font-size:.95rem;"></p>
                <div id="qr-loading" style="padding:2rem; color:#94a3b8;">
                    <i class="fa fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2" style="font-size:.85rem;">Memuat QR Code dari API...</p>
                </div>
                <img id="qr-image" src="" alt="QR Code" style="display:none; border-radius:12px; border:4px solid #e2e8f0; max-width:220px; width:100%;">
                <p id="qr-kode" style="margin-top:1rem; font-family:monospace; font-size:.85rem; background:#f1f5f9; padding:.4rem 1rem; border-radius:8px; color:#2563eb; display:none;"></p>
                <p style="font-size:.72rem; color:#94a3b8; margin-top:.75rem;">
                    <i class="fa fa-globe me-1"></i>Generate via <strong>api.qrserver.com</strong> (Public API)
                </p>
            </div>
            <div class="modal-footer justify-content-center">
                <a id="qr-download" href="#" download class="btn-primary-custom" style="background:linear-gradient(135deg,#2563eb,#1d4ed8); display:none;">
                    <i class="fa fa-download"></i> Unduh QR
                </a>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">
                <h5 class="modal-title"><i class="fa fa-trash me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" style="padding:2rem">
                <i class="fa fa-circle-exclamation" style="font-size:3rem; color:#ef4444; margin-bottom:1rem; display:block;"></i>
                <p style="font-size:1rem; color:#334155; font-weight:500;">Anda yakin ingin menghapus item:</p>
                <p style="font-size:1.1rem; font-weight:700; color:#0f172a; margin-top:.5rem;" id="delete-item-name"></p>
                <p style="font-size:.82rem; color:#94a3b8; margin-top:.5rem;">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer justify-content-center" style="gap:.75rem; padding-top:1rem; border-top:1px solid #e2e8f0;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:999px; padding:.7rem 1.1rem; font-weight:600;">
                    <i class="fa fa-xmark me-2"></i>Batal
                </button>
                <button type="button" id="btn-confirm-delete" class="btn btn-danger" style="border-radius:999px; padding:.7rem 1.1rem; font-weight:600; box-shadow:0 10px 25px rgba(239,68,68,.18);">
                    <i class="fa fa-trash me-2"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const ADMIN_BASE    = '<?php echo e(url("/admin")); ?>';
const itemModal     = new bootstrap.Modal(document.getElementById('itemModal'));
const deleteModal   = new bootstrap.Modal(document.getElementById('deleteModal'));
const qrModal       = new bootstrap.Modal(document.getElementById('qrModal'));
let   deleteItemId  = null;
let   cachedItems   = <?php echo json_encode($items, 15, 512) ?>;
let   sortCol       = '';
let   sortDir       = 'asc';

function showQr(kode, nama) {
    document.getElementById('qr-item-nama').textContent = nama;
    document.getElementById('qr-loading').style.display = 'block';
    document.getElementById('qr-image').style.display   = 'none';
    document.getElementById('qr-kode').style.display    = 'none';
    document.getElementById('qr-download').style.display = 'none';
    qrModal.show();
    const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=${encodeURIComponent(kode)}&margin=10`;
    const img   = document.getElementById('qr-image');
    img.onload = function () {
        document.getElementById('qr-loading').style.display = 'none';
        img.style.display = 'block';
        const kodeEl = document.getElementById('qr-kode');
        kodeEl.textContent = kode;
        kodeEl.style.display = 'block';
        const dl = document.getElementById('qr-download');
        dl.href = qrUrl;
        dl.setAttribute('download', `QR_${kode}.png`);
        dl.style.display = 'inline-flex';
    };
    img.onerror = function () {
        document.getElementById('qr-loading').innerHTML = '<i class="fa fa-circle-xmark fa-2x" style="color:#ef4444;"></i><p class="mt-2" style="font-size:.85rem;">Gagal memuat QR Code.</p>';
    };
    img.src = qrUrl;
}

let searchTimer;
document.getElementById('search-input').addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchItems(this.value.trim()), 350);
});

async function fetchItems(search = '') {
    const tbody = document.getElementById('items-tbody');
    tbody.innerHTML = `<tr class="loading-row"><td colspan="10"><i class="fa fa-spinner fa-spin me-2"></i>Memuat data...</td></tr>`;
    try {
        const url = `${ADMIN_BASE}/barang?search=${encodeURIComponent(search)}`;
        const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
        const json = await res.json();
        cachedItems = json.data;
        if (sortCol) applySort();
        renderTable(cachedItems);
    } catch (e) {
        showToast('Gagal memuat data.', 'error');
        tbody.innerHTML = `<tr><td colspan="10" class="text-center text-danger py-4">Gagal memuat data.</td></tr>`;
    }
}

function renderTable(items) {
    const tbody = document.getElementById('items-tbody');
    updateStats(items);
    if (!items || items.length === 0) {
        tbody.innerHTML = `<tr id="empty-row"><td colspan="10"><div class="empty-state"><i class="fa fa-box-open"></i><h3>Tidak ada data ditemukan</h3><p>Coba ubah kata kunci pencarian</p></div></td></tr>`;
        document.getElementById('count-label').textContent = '(0 item)';
        return;
    }
    document.getElementById('count-label').textContent = `(${items.length} item)`;
    tbody.innerHTML = items.map((item, i) => {
        const stokClass = item.stok > 10 ? 'stok-ok' : item.stok > 0 ? 'stok-warn' : 'stok-empty';
        const ket = item.keterangan || '-';
        return `
        <tr id="row-${item.id}" style="animation: fadeIn .3s ease ${i * 30}ms both">
            <td style="color:#94a3b8;font-size:.8rem;">${i + 1}</td>
            <td><span class="kode-badge">${escHtml(item.kode)}</span></td>
            <td style="font-weight:600;">${escHtml(item.nama)}</td>
            <td><span class="kategori-tag">${escHtml(item.kategori || '-')}</span></td>
            <td><span class="stok-badge ${stokClass}">${item.stok}</span></td>
            <td>${escHtml(item.satuan)}</td>
            <td style="color:#64748b;font-size:.82rem;white-space:normal;min-width:180px;">${escHtml(ket)}</td>
            <td style="text-align:center;">
                <button class="btn-icon" title="QR Code" onclick="showQr('${escHtml(item.kode)}', '${escHtml(item.nama)}')" style="background:rgba(56,189,248,.12);color:#38bdf8;">
                    <i class="fa fa-qrcode"></i>
                </button>
            </td>
            <td style="text-align:center;">
                <button class="btn-icon btn-edit me-1" title="Edit" onclick="editItem(${item.id})"><i class="fa fa-pen-to-square"></i></button>
                <button class="btn-icon btn-delete" title="Hapus" onclick="deleteItem(${item.id}, '${escHtml(item.nama)}')"><i class="fa fa-trash"></i></button>
            </td>
        </tr>`;
    }).join('');
}

function updateStats(items) {
    if (!items) return;
    animateValue('stat-total',      parseInt(document.getElementById('stat-total').textContent),      items.length, 400);
    animateValue('stat-stok-ok',    parseInt(document.getElementById('stat-stok-ok').textContent),    items.filter(i => i.stok > 10).length, 400);
    animateValue('stat-stok-warn',  parseInt(document.getElementById('stat-stok-warn').textContent),  items.filter(i => i.stok > 0 && i.stok <= 10).length, 400);
    animateValue('stat-stok-empty', parseInt(document.getElementById('stat-stok-empty').textContent), items.filter(i => i.stok === 0).length, 400);
}

function animateValue(id, start, end, duration) {
    const el = document.getElementById(id);
    const range = end - start;
    const startTime = performance.now();
    function update(t) {
        const p = Math.min((t - startTime) / duration, 1);
        el.textContent = Math.round(start + range * p);
        if (p < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
}

document.getElementById('btn-tambah-panel').addEventListener('click', async () => {
    resetForm();
    document.getElementById('itemModalLabel').innerHTML = '<i class="fa fa-plus me-2"></i>Tambah Item';
    document.getElementById('btn-save').innerHTML = '<i class="fa fa-floppy-disk me-1"></i> Simpan Item';
    const inputKode = document.getElementById('f-kode');
    inputKode.placeholder = 'Memuat kode otomatis...';
    itemModal.show();
    try {
        const res = await fetch(`${ADMIN_BASE}/items/next-code`, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
        const json = await res.json();
        if (json.success) inputKode.value = json.next_code;
    } catch (e) {} finally { inputKode.placeholder = 'ITM-001'; }
});

async function editItem(id) {
    try {
        const res  = await fetch(`${ADMIN_BASE}/items/${id}`, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
        const json = await res.json();
        const item = json.data;
        await loadCategories(item.kategori);
        document.getElementById('item-id').value      = item.id;
        document.getElementById('f-kode').value       = item.kode;
        document.getElementById('f-nama').value       = item.nama;
        document.getElementById('f-stok').value       = item.stok;
        document.getElementById('f-satuan').value     = item.satuan;
        document.getElementById('f-keterangan').value = item.keterangan || '';
        document.getElementById('itemModalLabel').innerHTML = '<i class="fa fa-pen-to-square me-2"></i>Edit Item';
        document.getElementById('btn-save').innerHTML = '<i class="fa fa-floppy-disk me-1"></i> Update Item';
        itemModal.show();
    } catch (e) { showToast('Gagal memuat data item.', 'error'); }
}

document.getElementById('item-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    clearErrors();
    const id     = document.getElementById('item-id').value;
    const isEdit = !!id;
    const url    = isEdit ? `${ADMIN_BASE}/items/${id}` : `${ADMIN_BASE}/items`;
    const method = isEdit ? 'PUT' : 'POST';
    const body   = {
        kode: document.getElementById('f-kode').value, nama: document.getElementById('f-nama').value,
        kategori: document.getElementById('f-kategori').value, stok: document.getElementById('f-stok').value,
        satuan: document.getElementById('f-satuan').value, keterangan: document.getElementById('f-keterangan').value,
    };
    const btn = document.getElementById('btn-save');
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    btn.disabled = true;
    try {
        const res  = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body) });
        const json = await res.json();
        if (!res.ok) {
            if (res.status === 422 && json.errors) {
                Object.keys(json.errors).forEach(f => {
                    const e = document.getElementById(`err-${f}`); const i = document.getElementById(`f-${f}`);
                    if (e) e.textContent = json.errors[f][0]; if (i) i.classList.add('is-invalid');
                });
            }
            showToast(json.message || 'Terjadi kesalahan.', 'error');
        } else {
            showToast(json.message, 'success');
            itemModal.hide();
            resetForm();
            await fetchItems(document.getElementById('search-input').value);
        }
    } catch (err) { showToast('Gagal terhubung ke server.', 'error'); }
    finally { btn.innerHTML = isEdit ? '<i class="fa fa-floppy-disk"></i> Update' : '<i class="fa fa-floppy-disk"></i> Simpan'; btn.disabled = false; }
});

function deleteItem(id, name) {
    deleteItemId = id;
    document.getElementById('delete-item-name').textContent = name;
    deleteModal.show();
}

document.getElementById('btn-confirm-delete').addEventListener('click', async () => {
    if (!deleteItemId) return;
    const btn = document.getElementById('btn-confirm-delete');
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menghapus...';
    btn.disabled = true;
    try {
        const res  = await fetch(`${ADMIN_BASE}/items/${deleteItemId}`, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'X-Requested-With': 'XMLHttpRequest' } });
        const json = await res.json();
        if (res.ok) {
            const row = document.getElementById(`row-${deleteItemId}`);
            if (row) { row.style.transition = 'opacity .3s, transform .3s'; row.style.opacity = '0'; row.style.transform = 'translateX(-20px)'; setTimeout(() => row.remove(), 300); }
            showToast(json.message, 'success');
            deleteModal.hide();
            setTimeout(() => fetchItems(document.getElementById('search-input').value), 400);
        } else { showToast(json.message || 'Gagal menghapus.', 'error'); }
    } catch (err) { showToast('Gagal terhubung ke server.', 'error'); }
    finally { btn.innerHTML = '<i class="fa fa-trash"></i> Ya, Hapus'; btn.disabled = false; deleteItemId = null; }
});

function resetForm() {
    ['item-id','f-kode','f-nama','f-stok','f-keterangan'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('f-satuan').value = 'pcs';
    const newKategoriWrapper = document.getElementById('new-kategori-wrapper');
    if (newKategoriWrapper) newKategoriWrapper.classList.add('d-none');
    const kategoriBaru = document.getElementById('f-kategori-baru');
    if (kategoriBaru) kategoriBaru.value = '';
    const errKategori = document.getElementById('err-kategori-baru');
    if (errKategori) errKategori.textContent = '';
    clearErrors();
}
function clearErrors() {
    document.querySelectorAll('.form-control.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('[id^="err-"]').forEach(el => el.textContent = '');
}
function escHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

async function loadCategories(selectedVal = '') {
    const select = document.getElementById('f-kategori');
    try {
        const res = await fetch(`${ADMIN_BASE}/categories`, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
        const json = await res.json();
        if (json.success) {
            let opts = '<option value="">Pilih Kategori</option>';
            json.data.forEach(cat => { opts += `<option value="${escHtml(cat.nama)}" ${cat.nama === selectedVal ? 'selected' : ''}>${escHtml(cat.nama)}</option>`; });
            select.innerHTML = opts;
            renderCategoryChips(json.data);
        }
    } catch (e) {
        console.error('Gagal memuat kategori:', e);
    }
}

function renderCategoryChips(categories) {
    const list = document.getElementById('category-list');
    if (!list) return;
    if (!categories || categories.length === 0) {
        list.innerHTML = '<p style="color:#64748b; font-size:.9rem;">Belum ada kategori.</p>';
        return;
    }
    list.innerHTML = categories.map(cat => `<div class="category-chip">${escHtml(cat.nama)}</div>`).join('');
}

document.getElementById('btn-simpan-kategori-baru').addEventListener('click', async () => {
    const input = document.getElementById('f-kategori-baru');
    const errEl = document.getElementById('err-kategori-baru');
    const nama  = input.value.trim();
    errEl.textContent = '';
    if (!nama) { errEl.textContent = 'Nama kategori tidak boleh kosong.'; return; }
    const btn = document.getElementById('btn-simpan-kategori-baru');
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    try {
        const res  = await fetch(`${ADMIN_BASE}/categories`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify({ nama }) });
        const json = await res.json();
        if (res.ok) {
            showToast(json.message, 'success');
            input.value = '';
            const categoryModal = bootstrap.Modal.getInstance(document.getElementById('categoryModal'));
            categoryModal?.hide();
            await loadCategories(nama);
        } else {
            errEl.textContent = json.errors?.nama?.[0] || json.message || 'Gagal.';
        }
    } catch (e) {
        errEl.textContent = 'Gagal terhubung ke server.';
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-plus"></i> Simpan Kategori';
    }
});

window.addEventListener('DOMContentLoaded', () => loadCategories());

function applySort() {
    cachedItems.sort((a, b) => {
        let vA = a[sortCol] ?? '', vB = b[sortCol] ?? '';
        if (sortCol === 'stok') { vA = parseInt(vA)||0; vB = parseInt(vB)||0; }
        else { vA = String(vA).toLowerCase(); vB = String(vB).toLowerCase(); }
        if (vA < vB) return sortDir === 'asc' ? -1 : 1;
        if (vA > vB) return sortDir === 'asc' ? 1 : -1;
        return 0;
    });
}

function sortItems(col) {
    sortDir = (sortCol === col) ? (sortDir === 'asc' ? 'desc' : 'asc') : 'asc';
    sortCol = col;
    document.querySelectorAll('th.sortable').forEach(th => { th.classList.remove('asc','desc'); if (th.dataset.sort === col) th.classList.add(sortDir); });
    applySort();
    renderTable(cachedItems);
}

document.querySelectorAll('th.sortable').forEach(th => th.addEventListener('click', () => sortItems(th.dataset.sort)));
</script>

<style>
@keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
th.sortable { cursor:pointer; user-select:none; position:relative; padding-right:25px !important; transition:background-color .2s; }
th.sortable:hover { background-color:#f1f5f9; color:#0f172a; }
th.sortable::after { content:"\f0dc"; font-family:"Font Awesome 6 Free"; font-weight:900; font-size:.72rem; color:#94a3b8; position:absolute; right:8px; top:50%; transform:translateY(-50%); opacity:.6; }
th.sortable.asc::after  { content:"\f0de"; color:#2563eb; opacity:1; }
th.sortable.desc::after { content:"\f0dd"; color:#2563eb; opacity:1; }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\inventaris\resources\views/admin/barang.blade.php ENDPATH**/ ?>