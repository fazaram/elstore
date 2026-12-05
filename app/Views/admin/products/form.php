<?php
$isEdit = ! empty($product);
$action = $isEdit ? base_url('admin/products/' . $product['id']) : base_url('admin/products');
$hasOld = old('name') !== null;
$active = $hasOld ? (old('is_active') !== null) : ($isEdit ? (bool) $product['is_active'] : true);
$chosen = old('game_id', $product['game_id'] ?? ($selectedGame ?: ''));
?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel adm-form">
    <h6 class="mb-3"><?= $isEdit ? 'Ubah Produk' : 'Tambah Produk' ?></h6>

    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Game</label>
            <select name="game_id" class="form-select" required>
                <option value="">- pilih game -</option>
                <?php foreach ($games as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= (string) $chosen === (string) $g['id'] ? 'selected' : '' ?>><?= esc($g['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Nominal</label>
            <input type="text" name="name" class="form-control" required placeholder="Contoh: 86 Diamonds"
                   value="<?= old('name', $product['name'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="price" class="form-control" required min="1" step="1" placeholder="Contoh: 22000"
                   value="<?= old('price', $product['price'] ?? '') ?>">
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>>
            <label class="form-check-label" for="isActive">Tampilkan di situs</label>
        </div>

        <button type="submit" class="btn btn-pink">Simpan</button>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>