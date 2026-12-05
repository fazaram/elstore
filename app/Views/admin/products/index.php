<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel">
    <div class="adm-panel-head">
        <form method="get" action="<?= base_url('admin/products') ?>" class="d-flex gap-2 align-items-center">
            <label class="mb-0 small">Game:</label>
            <select name="game" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="0">Semua game</option>
                <?php foreach ($games as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= (int) $gameId === (int) $g['id'] ? 'selected' : '' ?>><?= esc($g['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <a href="<?= base_url('admin/products/new' . ($gameId ? '?game=' . $gameId : '')) ?>" class="btn btn-sm btn-pink">+ Tambah Produk</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr><th>Game</th><th>Nominal</th><th class="text-end">Harga</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada produk.</td></tr>
            <?php endif; ?>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= esc($p['game_name']) ?></td>
                    <td><?= esc($p['name']) ?></td>
                    <td class="text-end">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                    <td>
                        <?php if ($p['is_active']): ?>
                            <span class="adm-badge adm-success">Aktif</span>
                        <?php else: ?>
                            <span class="adm-badge adm-cancelled">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="<?= base_url('admin/products/' . $p['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="<?= base_url('admin/products/' . $p['id'] . '/delete') ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Hapus produk <?= esc($p['name'], 'js') ?>?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>