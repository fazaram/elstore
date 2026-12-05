<?php
$isEdit = ! empty($game);
$action = $isEdit ? base_url('admin/games/' . $game['id']) : base_url('admin/games');
$hasOld = old('name') !== null;
$active = $hasOld ? (old('is_active') !== null) : ($isEdit ? (bool) $game['is_active'] : true);
?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel adm-form">
    <h6 class="mb-3"><?= $isEdit ? 'Ubah Game' : 'Tambah Game' ?></h6>

    <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama Game</label>
            <input type="text" name="name" class="form-control" required value="<?= old('name', $game['name'] ?? '') ?>">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Label ID Pemain</label>
                <input type="text" name="id_label" class="form-control" required value="<?= old('id_label', $game['id_label'] ?? 'User ID') ?>">
                <div class="form-text">Contoh: User ID, Riot ID, Player ID</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Mata Uang</label>
                <input type="text" name="currency_name" class="form-control" required value="<?= old('currency_name', $game['currency_name'] ?? '') ?>">
                <div class="form-text">Contoh: Diamond, Robux, UC</div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Produk</label>
            <textarea name="description" rows="5" class="form-control"><?= old('description', $game['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Poster Game <?= $isEdit ? '<small class="text-muted">(kosongkan jika tidak diganti)</small>' : '' ?></label>
            <?php if ($isEdit): ?>
                <div class="mb-2"><img src="<?= base_url('images/games/' . $game['image']) ?>" class="adm-thumb-lg" alt=""></div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp" <?= $isEdit ? '' : 'required' ?>>
            <div class="form-text">PNG, JPG, atau WEBP, maksimal 2 MB. Ukuran ideal berbentuk tegak (3:4).</div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>>
            <label class="form-check-label" for="isActive">Tampilkan di situs</label>
        </div>

        <button type="submit" class="btn btn-pink">Simpan</button>
        <a href="<?= base_url('admin/games') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>