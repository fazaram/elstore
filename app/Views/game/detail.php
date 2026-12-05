<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="els-container els-detail">

    <form action="<?= base_url('checkout') ?>" method="post" id="orderForm">
        <?= csrf_field() ?>
        <input type="hidden" name="game_id" value="<?= $game['id'] ?>">

        <div class="els-detail-top">
            <!-- Deskripsi -->
            <div class="els-detail-desc">
                <h6>Deskripsi Produk:</h6>
                <div class="els-desc-box"><?= nl2br(esc($game['description'])) ?></div>
            </div>

            <!-- Poster -->
            <div class="els-detail-poster">
                <img src="<?= base_url('images/games/' . $game['image']) ?>" alt="<?= esc($game['name']) ?>">
            </div>

            <!-- Form -->
            <div class="els-detail-form">
                <h6><?= esc($game['name']) ?></h6>

                <label for="game_user_id"><?= esc($game['id_label']) ?></label>
                <input type="text" id="game_user_id" name="game_user_id" required
                       placeholder="Masukkan <?= esc($game['id_label']) ?>">

                <label for="game_server">Server / Zone ID <small>(opsional)</small></label>
                <input type="text" id="game_server" name="game_server" placeholder="Contoh: 2001">

                <div class="els-selected" id="selectedInfo">Pilih nominal di bawah</div>

                <button type="submit" class="els-btn els-btn-wide">Lanjut ke Pembayaran</button>
            </div>
        </div>

        <!-- Pilihan produk -->
        <h6 class="els-section-title">PILIHAN PRODUK</h6>

        <?php if (empty($products)): ?>
            <p class="text-center py-4">Belum ada produk untuk game ini.</p>
        <?php else: ?>
        <div class="els-products">
            <?php foreach ($products as $p): ?>
            <label class="els-product">
                <input type="radio" name="product_id" value="<?= $p['id'] ?>" required
                       data-name="<?= esc($p['name']) ?>"
                       data-price="<?= $p['price'] ?>">
                <div class="els-product-img">
                    <img src="<?= base_url('images/games/' . $game['image']) ?>" alt="">
                </div>
                <div class="els-product-name"><?= esc($p['name']) ?></div>
                <div class="els-product-price">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
            </label>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </form>

</section>

<script>
document.querySelectorAll('input[name="product_id"]').forEach(function (el) {
    el.addEventListener('change', function () {
        var price = parseInt(this.dataset.price, 10).toLocaleString('id-ID');
        document.getElementById('selectedInfo').textContent = this.dataset.name + ' - Rp ' + price;
    });
});
</script>
<?= $this->endSection() ?>