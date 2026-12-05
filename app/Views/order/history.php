<?php
$statusLabel = [
    'pending'   => 'Menunggu Pembayaran',
    'paid'      => 'Menunggu Verifikasi',
    'success'   => 'Berhasil',
    'cancelled' => 'Dibatalkan',
];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="els-container">
    <h6 class="els-section-title">PESANAN SAYA</h6>

    <?php if (empty($orders)): ?>
        <div class="els-history text-center py-5">
            <p class="mb-3">Kamu belum punya pesanan.</p>
            <a href="<?= base_url('/') ?>" class="els-btn els-btn-wide" style="max-width:220px">Mulai Top Up</a>
        </div>
    <?php else: ?>
        <div class="els-history">
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr><th>Invoice</th><th>Produk</th><th class="text-end">Total</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>
                                <?= esc($o['invoice_no']) ?><br>
                                <small class="els-muted"><?= date('d M Y H:i', strtotime($o['created_at'])) ?></small>
                            </td>
                            <td><?= esc($o['game_name']) ?><br><small class="els-muted"><?= esc($o['product_name']) ?></small></td>
                            <td class="text-end">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                            <td><span class="els-status els-status-<?= esc($o['status']) ?>"><?= esc($statusLabel[$o['status']] ?? $o['status']) ?></span></td>
                            <td class="text-end"><a href="<?= base_url('order/' . $o['invoice_no']) ?>" class="els-link">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3"><?= $pager->links() ?></div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>