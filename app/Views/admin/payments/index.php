<?php $typeLabel = ['bank' => 'Transfer Bank', 'ewallet' => 'E-Wallet', 'qris' => 'QRIS', 'midtrans' => 'Online (Midtrans)'];?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel">
    <div class="adm-panel-head">
        <h6>Metode Pembayaran (<?= count($payments) ?>)</h6>
        <a href="<?= base_url('admin/payments/new') ?>" class="btn btn-sm btn-pink">+ Tambah Metode</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr><th>Nama</th><th>Jenis</th><th>Nomor Tujuan</th><th class="text-end">Biaya</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (empty($payments)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada metode pembayaran.</td></tr>
            <?php endif; ?>
            <?php foreach ($payments as $p): ?>
                <tr>
                    <td><strong><?= esc($p['name']) ?></strong></td>
                    <td><?= esc($typeLabel[$p['type']] ?? $p['type']) ?></td>
                    <td>
                        <?= $p['account_number'] ? esc($p['account_number']) : '<span class="text-muted">-</span>' ?>
                        <?= $p['account_name'] ? '<br><small class="text-muted">a.n. ' . esc($p['account_name']) . '</small>' : '' ?>
                    </td>
                    <td class="text-end">Rp <?= number_format($p['fee'], 0, ',', '.') ?></td>
                    <td>
                        <?php if ($p['is_active']): ?>
                            <span class="adm-badge adm-success">Aktif</span>
                        <?php else: ?>
                            <span class="adm-badge adm-cancelled">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="<?= base_url('admin/payments/' . $p['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="<?= base_url('admin/payments/' . $p['id'] . '/delete') ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Hapus metode <?= esc($p['name'], 'js') ?>?')">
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