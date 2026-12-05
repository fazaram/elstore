<?php
$statusLabel = ['pending' => 'Menunggu Bayar', 'paid' => 'Perlu Verifikasi', 'success' => 'Berhasil', 'cancelled' => 'Dibatalkan'];
$tabs = ['' => 'Semua', 'paid' => 'Perlu Verifikasi', 'pending' => 'Menunggu Bayar', 'success' => 'Berhasil', 'cancelled' => 'Dibatalkan'];
?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<ul class="nav nav-pills adm-tabs mb-3">
    <?php foreach ($tabs as $key => $label): ?>
    <li class="nav-item">
        <a class="nav-link <?= $status === (string) $key ? 'active' : '' ?>"
           href="<?= base_url('admin/orders' . ($key !== '' ? '?status=' . $key : '')) ?>"><?= $label ?></a>
    </li>
    <?php endforeach; ?>
</ul>

<div class="adm-panel">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>Invoice</th><th>Pembeli</th><th>Produk</th><th>ID Game</th>
                    <th>Metode</th><th class="text-end">Total</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada pesanan.</td></tr>
            <?php endif; ?>

            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>
                        <a href="<?= base_url('order/' . $o['invoice_no']) ?>" target="_blank"><?= esc($o['invoice_no']) ?></a><br>
                        <small class="text-muted"><?= date('d M Y H:i', strtotime($o['created_at'])) ?></small>
                    </td>
                    <td><?= esc($o['buyer_name']) ?><br><small class="text-muted"><?= esc($o['buyer_email']) ?></small></td>
                    <td><?= esc($o['game_name']) ?><br><small class="text-muted"><?= esc($o['product_name']) ?></small></td>
                    <td><?= esc($o['game_user_id']) ?><?= $o['game_server'] ? '<br><small class="text-muted">' . esc($o['game_server']) . '</small>' : '' ?></td>
                    <td><?= esc($o['payment_name']) ?></td>
                    <td class="text-end">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                    <td><span class="adm-badge adm-<?= esc($o['status']) ?>"><?= esc($statusLabel[$o['status']] ?? $o['status']) ?></span></td>
                    <td class="text-nowrap">
                        <?php if (in_array($o['status'], ['pending', 'paid'], true)): ?>
                            <form action="<?= base_url('admin/orders/' . $o['id'] . '/status') ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Tandai pesanan ini BERHASIL?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="success">
                                <button class="btn btn-sm btn-success">Konfirmasi</button>
                            </form>
                            <form action="<?= base_url('admin/orders/' . $o['id'] . '/status') ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Batalkan pesanan ini?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="cancelled">
                                <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3"><?= $pager->links() ?></div>

<?= $this->endSection() ?>