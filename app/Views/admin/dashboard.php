<?php
$statusLabel = ['pending' => 'Menunggu Bayar', 'paid' => 'Perlu Verifikasi', 'success' => 'Berhasil', 'cancelled' => 'Dibatalkan'];
?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="adm-cards">
    <div class="adm-card"><span>Total Pesanan</span><strong><?= $stats['orders'] ?></strong></div>
    <div class="adm-card adm-card-warn"><span>Perlu Verifikasi</span><strong><?= $stats['paid'] ?></strong></div>
    <div class="adm-card"><span>Menunggu Bayar</span><strong><?= $stats['pending'] ?></strong></div>
    <div class="adm-card"><span>Pesanan Berhasil</span><strong><?= $stats['success'] ?></strong></div>
    <div class="adm-card"><span>Pendapatan</span><strong>Rp <?= number_format($stats['revenue'], 0, ',', '.') ?></strong></div>
    <div class="adm-card"><span>Pelanggan</span><strong><?= $stats['customers'] ?></strong></div>
    <div class="adm-card"><span>Jumlah Game</span><strong><?= $stats['games'] ?></strong></div>
</div>

<div class="adm-panel">
    <div class="adm-panel-head">
        <h6>Pesanan Terbaru</h6>
        <a href="<?= base_url('admin/orders') ?>">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Invoice</th><th>Pembeli</th><th>Produk</th><th class="text-end">Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (empty($latest)): ?>
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pesanan.</td></tr>
            <?php endif; ?>
            <?php foreach ($latest as $o): ?>
                <tr>
                    <td><?= esc($o['invoice_no']) ?></td>
                    <td><?= esc($o['buyer_name']) ?></td>
                    <td><?= esc($o['game_name']) ?> - <?= esc($o['product_name']) ?></td>
                    <td class="text-end">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                    <td><span class="adm-badge adm-<?= esc($o['status']) ?>"><?= esc($statusLabel[$o['status']] ?? $o['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>