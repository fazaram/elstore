<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? "EL's Store") ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="els-navbar">
    <a href="<?= base_url('/') ?>" class="els-brand">EL's Store <span class="els-brand-icon">🎮</span></a>

    <form action="<?= base_url('/') ?>" method="get" class="els-search">
        <span class="els-search-icon">🔍</span>
        <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" placeholder="Cari Produk Game Di El's Store">
        <?php if (!empty($keyword)): ?>
            <a href="<?= base_url('/') ?>" class="els-search-clear" title="Hapus pencarian">✕</a>
        <?php endif; ?>
    </form>

    <div class="els-nav-links">
        <div class="dropdown">
            <a href="#" class="dropdown-toggle els-dd" data-bs-toggle="dropdown" aria-expanded="false">Other</a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= base_url('bantuan#cara-order') ?>">Cara Top Up</a></li>
                <li><a class="dropdown-item" href="<?= base_url('bantuan#faq') ?>">FAQ</a></li>
                <li><a class="dropdown-item" href="<?= base_url('bantuan#kontak') ?>">Hubungi Kami</a></li>
            </ul>
        </div>

        <?php if (session()->get('isLoggedIn')): ?>
            <?php if (session()->get('user_role') === 'admin'): ?>
                <a href="<?= base_url('admin') ?>">Admin</a>
            <?php else: ?>
                <a href="<?= base_url('pesanan-saya') ?>">Pesanan Saya</a>
            <?php endif; ?>
            <span class="els-user">Hi, <?= esc(session()->get('user_name')) ?></span>
            <a href="<?= base_url('logout') ?>">Logout</a>
        <?php else: ?>
            <a href="<?= base_url('login') ?>">Sign In</a>
            <a href="<?= base_url('register') ?>">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="els-alert els-alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if ($errs = session()->getFlashdata('errors')): ?>
        <div class="els-alert els-alert-error">
            <?php foreach ($errs as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="els-footer">
    &copy; <?= date('Y') ?> EL's Store. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>