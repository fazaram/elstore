<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php if (!empty($banners) && empty($keyword)): ?>
<div id="bannerSlider" class="carousel slide els-banner-wrap" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php foreach ($banners as $i => $b): ?>
        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
            <div class="els-banner">
                <p class="els-banner-text"><?= esc($b['title']) ?></p>
                <img src="<?= base_url('images/banners/' . $b['image']) ?>" alt="<?= esc($b['title']) ?>" class="els-banner-img">
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="carousel-indicators els-dots">
        <?php foreach ($banners as $i => $b): ?>
        <button type="button" data-bs-target="#bannerSlider" data-bs-slide-to="<?= $i ?>"
                class="<?= $i === 0 ? 'active' : '' ?>"></button>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<section class="els-container">
    <?php if (!empty($keyword)): ?>
        <p class="els-result-info">Hasil pencarian untuk "<strong><?= esc($keyword) ?></strong>"</p>
    <?php endif; ?>

    <?php if (empty($games)): ?>
        <p class="text-center py-5">Game tidak ditemukan.</p>
    <?php else: ?>
    <div class="els-grid">
        <?php foreach ($games as $g): ?>
        <a href="<?= base_url('game/' . $g['slug']) ?>" class="els-card">
            <div class="els-card-img">
                <img src="<?= base_url('images/games/' . $g['image']) ?>" alt="<?= esc($g['name']) ?>">
            </div>
            <div class="els-card-label">TOPUP NOW</div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>