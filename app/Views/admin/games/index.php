<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel">
    <div class="adm-panel-head">
        <h6>Daftar Game (<?= count($games) ?>)</h6>
        <a href="<?= base_url('admin/games/new') ?>" class="btn btn-sm btn-pink">+ Tambah Game</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr><th>Poster</th><th>Nama</th><th>Mata Uang</th><th>Produk</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (empty($games)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada game.</td></tr>
            <?php endif; ?>
            <?php foreach ($games as $g): ?>
                <tr>
                    <td><img src="<?= base_url('images/games/' . $g['image']) ?>" class="adm-thumb" alt=""></td>
                    <td><strong><?= esc($g['name']) ?></strong><br><small class="text-muted">/game/<?= esc($g['slug']) ?></small></td>
                    <td><?= esc($g['currency_name']) ?></td>
                    <td><a href="<?= base_url('admin/products?game=' . $g['id']) ?>"><?= $g['product_count'] ?> nominal</a></td>
                    <td>
                        <?php if ($g['is_active']): ?>
                            <span class="adm-badge adm-success">Aktif</span>
                        <?php else: ?>
                            <span class="adm-badge adm-cancelled">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="<?= base_url('admin/games/' . $g['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="<?= base_url('admin/games/' . $g['id'] . '/delete') ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Hapus game <?= esc($g['name'], 'js') ?> beserta semua nominalnya?')">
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