<?php
$statusLabel = [
    'pending'   => 'Menunggu Pembayaran',
    'paid'      => 'Menunggu Verifikasi Admin',
    'success'   => 'Berhasil',
    'cancelled' => 'Dibatalkan',
];
$deadline = strtotime($order['created_at']) + 24 * 3600;
$isOnline = $order['payment_type'] === 'midtrans';
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="els-container">
    <div class="els-invoice">

        <div class="els-invoice-head">
            <div>
                <h5>INVOICE</h5>
                <div class="els-muted">No. <?= esc($order['invoice_no']) ?></div>
                <div class="els-muted"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></div>
            </div>
            <span class="els-status els-status-<?= esc($order['status']) ?>">
                <?= esc($statusLabel[$order['status']] ?? $order['status']) ?>
            </span>
        </div>

        <div class="els-invoice-parties">
            <div>
                <strong>Pembeli</strong>
                <div><?= esc($order['buyer_name']) ?></div>
                <div class="els-muted"><?= esc($order['buyer_email']) ?></div>
            </div>
            <div>
                <strong>Penjual</strong>
                <div>EL's Store</div>
                <div class="els-muted">Toko Top Up Game</div>
            </div>
        </div>

        <table class="els-invoice-table">
            <thead>
                <tr><th>Detail Pembelian</th><th class="text-end">Subtotal</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong><?= esc($order['game_name']) ?></strong> - <?= esc($order['product_name']) ?><br>
                        <small class="els-muted">
                            <?= esc($order['id_label']) ?>: <?= esc($order['game_user_id']) ?>
                            <?= $order['game_server'] ? ' | Server: ' . esc($order['game_server']) : '' ?>
                        </small>
                    </td>
                    <td class="text-end">Rp <?= number_format($order['price'], 0, ',', '.') ?></td>
                </tr>
                <tr><td>Biaya Layanan</td><td class="text-end">Rp <?= number_format($order['service_fee'], 0, ',', '.') ?></td></tr>
                <tr><td>Biaya Metode Pembayaran (<?= esc($order['payment_name']) ?>)</td><td class="text-end">Rp <?= number_format($order['payment_fee'], 0, ',', '.') ?></td></tr>
                <tr class="els-total"><td>Total Pembayaran</td><td class="text-end">Rp <?= number_format($order['total'], 0, ',', '.') ?></td></tr>
            </tbody>
        </table>

        <?php if ($order['status'] === 'pending'): ?>

            <?php if ($isOnline): ?>
            <div class="els-pay-box">
                <h6>Pembayaran Online</h6>
                <p class="els-muted">Bayar lewat Virtual Account, QRIS, e-wallet, atau kartu. Selesaikan sebelum <strong><?= date('d M Y H:i', $deadline) ?></strong>.</p>
                <div class="els-pay-line"><span>Jumlah Pembayaran</span><strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong></div>
                <button type="button" id="payBtn" class="els-btn els-btn-wide">Bayar Sekarang</button>
                <p class="els-muted text-center mt-2 mb-0" id="payMsg"></p>
            </div>

            <?php else: ?>
            <div class="els-pay-box">
                <h6>Instruksi Pembayaran</h6>
                <p class="els-muted">Selesaikan pembayaran sebelum <strong><?= date('d M Y H:i', $deadline) ?></strong>.</p>

                <div class="els-pay-line"><span>Metode</span><strong><?= esc($order['payment_name']) ?></strong></div>
                <?php if ($order['account_number']): ?>
                    <div class="els-pay-line"><span>Nomor Tujuan</span><strong><?= esc($order['account_number']) ?></strong></div>
                    <div class="els-pay-line"><span>Atas Nama</span><strong><?= esc($order['account_name']) ?></strong></div>
                <?php else: ?>
                    <div class="els-pay-line"><span>Cara Bayar</span><strong>Scan kode QRIS yang diberikan admin</strong></div>
                <?php endif; ?>
                <div class="els-pay-line"><span>Jumlah Transfer</span><strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong></div>

                <form action="<?= base_url('order/' . $order['invoice_no'] . '/paid') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="els-btn els-btn-wide">Saya Sudah Bayar</button>
                </form>
            </div>
            <?php endif; ?>

        <?php endif; ?>

        <a href="<?= base_url('pesanan-saya') ?>" class="els-btn els-btn-link els-btn-wide">Lihat Semua Pesanan</a>
        <a href="<?= base_url('/') ?>" class="els-btn els-btn-link els-btn-wide">Kembali ke Beranda</a>
    </div>
</section>

<?php if ($order['status'] === 'pending' && $isOnline): ?>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc($clientKey, 'attr') ?>"></script>
<script>
(function () {
    var base = '<?= base_url('order/' . $order['invoice_no']) ?>';
    var btn  = document.getElementById('payBtn');
    var msg  = document.getElementById('payMsg');

    function syncAndReload() {
        fetch(base + '/check').catch(function () {}).then(function () { location.reload(); });
    }

    btn.addEventListener('click', function () {
        btn.disabled = true;
        msg.textContent = 'Menyiapkan pembayaran...';

        fetch(base + '/snap-token')
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.token) {
                    msg.textContent = d.error || 'Gagal menyiapkan pembayaran.';
                    btn.disabled = false;
                    return;
                }
                msg.textContent = '';
                window.snap.pay(d.token, {
                    onSuccess: syncAndReload,
                    onPending: syncAndReload,
                    onError: function () { msg.textContent = 'Pembayaran gagal, silakan coba lagi.'; btn.disabled = false; },
                    onClose: function () { btn.disabled = false; }
                });
            })
            .catch(function () {
                msg.textContent = 'Terjadi kesalahan jaringan.';
                btn.disabled = false;
            });
    });
})();
</script>
<?php endif; ?>

<?= $this->endSection() ?>