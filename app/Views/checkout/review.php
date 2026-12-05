<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="els-container">
    <form action="<?= base_url('checkout/process') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <input type="hidden" name="game_user_id" value="<?= esc($game_user_id, 'attr') ?>">
        <input type="hidden" name="game_server" value="<?= esc($game_server, 'attr') ?>">

        <div class="els-checkout">
            <!-- Informasi pesanan -->
            <div class="els-box">
                <h6 class="els-box-title">Informasi Pesanan</h6>
                <div class="els-order-info">
                    <img src="<?= base_url('images/games/' . $game['image']) ?>" alt="<?= esc($game['name']) ?>">
                    <div>
                        <strong><?= esc($game['name']) ?></strong>
                        <div><?= esc($product['name']) ?></div>
                        <div class="els-muted"><?= esc($game['id_label']) ?>: <?= esc($game_user_id) ?></div>
                        <?php if (!empty($game_server)): ?>
                            <div class="els-muted">Server: <?= esc($game_server) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Pembayaran -->
            <div class="els-box">
                <h6 class="els-box-title">Metode Pembayaran</h6>

                <?php foreach ($payments as $i => $pm): ?>
                <label class="els-pay-option">
                    <input type="radio" name="payment_method_id" value="<?= $pm['id'] ?>"
                           data-fee="<?= (int) $pm['fee'] ?>" <?= $i === 0 ? 'checked' : '' ?>>
                    <span><?= esc($pm['name']) ?></span>
                    <small>+ Rp <?= number_format($pm['fee'], 0, ',', '.') ?></small>
                </label>
                <?php endforeach; ?>

                <table class="els-summary">
                    <tr><td>Harga Produk</td><td id="sumPrice"></td></tr>
                    <tr><td>Biaya Layanan</td><td id="sumService"></td></tr>
                    <tr><td>Biaya Metode Pembayaran</td><td id="sumFee"></td></tr>
                    <tr class="els-total"><td>Total Pembayaran</td><td id="sumTotal"></td></tr>
                </table>

                <button type="submit" class="els-btn els-btn-wide">Buat Pesanan</button>
                <a href="<?= base_url('game/' . $game['slug']) ?>" class="els-btn els-btn-link els-btn-wide">Kembali</a>
            </div>
        </div>
    </form>
</section>

<script>
var price   = <?= (int) $product['price'] ?>;
var service = <?= (int) $service_fee ?>;

function rp(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

function updateSummary() {
    var checked = document.querySelector('input[name="payment_method_id"]:checked');
    var fee = checked ? parseInt(checked.dataset.fee, 10) : 0;
    document.getElementById('sumPrice').textContent   = rp(price);
    document.getElementById('sumService').textContent = rp(service);
    document.getElementById('sumFee').textContent     = rp(fee);
    document.getElementById('sumTotal').textContent   = rp(price + service + fee);
}

document.querySelectorAll('input[name="payment_method_id"]').forEach(function (el) {
    el.addEventListener('change', updateSummary);
});
updateSummary();
</script>
<?= $this->endSection() ?>