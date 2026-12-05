<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin') ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('css/admin.css') ?>" rel="stylesheet">
</head>
<body class="adm-body">

<aside class="adm-sidebar">
    <div class="adm-brand">EL's Store <small>Admin</small></div>
    <nav>
    <a href="<?= base_url('admin') ?>" class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="<?= base_url('admin/orders') ?>" class="<?= ($active ?? '') === 'orders' ? 'active' : '' ?>">🧾 Pesanan</a>
    <a href="<?= base_url('admin/games') ?>" class="<?= ($active ?? '') === 'games' ? 'active' : '' ?>">🎮 Game</a>
    <a href="<?= base_url('admin/products') ?>" class="<?= ($active ?? '') === 'products' ? 'active' : '' ?>">💎 Produk</a>
    <a href="<?= base_url('admin/banners') ?>" class="<?= ($active ?? '') === 'banners' ? 'active' : '' ?>">🖼️ Banner</a>
    <a href="<?= base_url('admin/payments') ?>" class="<?= ($active ?? '') === 'payments' ? 'active' : '' ?>">💳 Pembayaran</a>
</nav>
    <div class="adm-side-bottom">
        <a href="<?= base_url('/') ?>" target="_blank">🌐 Lihat Situs</a>
        <a href="<?= base_url('logout') ?>">🚪 Logout</a>
    </div>
</aside>

<div class="adm-main">
    <header class="adm-topbar">
        <strong><?= esc($title ?? '') ?></strong>
        <span>Halo, <?= esc(session()->get('user_name')) ?></span>
    </header>

    <div class="adm-content">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if ($errs = session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach ($errs as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>