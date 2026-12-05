<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel">
    <div class="adm-panel-head">
        <h6>Banner Beranda (<?= count($banners) ?>)</h6>
        <a href="<?= base_url('admin/banners/new') ?>" class="btn btn-sm btn-pink">+ Tambah Banner</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr><th>Gambar</th><th>Teks</th><th>Game</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (empty($banners)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada banner.</td></tr>
            <?php endif; ?>
            <?php foreach ($banners as $b): ?>
                <tr>
                    <td><img src="<?= base_url('images/banners/' . $b['image']) ?>" class="adm-thumb-wide" alt=""></td>
                    <td><?= esc($b['title']) ?></td>
                    <td><?= esc($b['game_name'] ?? '-') ?></td>
                    <td><?= $b['sort_order'] ?></td>
                    <td>
                        <?php if ($b['is_active']): ?>
                            <span class="adm-badge adm-success">Aktif</span>
                        <?php else: ?>
                            <span class="adm-badge adm-cancelled">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="<?= base_url('admin/banners/' . $b['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="<?= base_url('admin/banners/' . $b['id'] . '/delete') ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Hapus banner ini?')">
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