<?php
$isEdit = ! empty($banner);
$action = $isEdit ? base_url('admin/banners/' . $banner['id']) : base_url('admin/banners');
$hasOld = old('title') !== null;
$active = $hasOld ? (old('is_active') !== null) : ($isEdit ? (bool) $banner['is_active'] : true);
$chosen = old('game_id', $banner['game_id'] ?? '');
?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel adm-form">
    <h6 class="mb-3"><?= $isEdit ? 'Ubah Banner' : 'Tambah Banner' ?></h6>

    <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Teks Banner</label>
            <input type="text" name="title" class="form-control" required value="<?= old('title', $banner['title'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Banner <?= $isEdit ? '<small class="text-muted">(kosongkan jika tidak diganti)</small>' : '' ?></label>
            <?php if ($isEdit): ?>
                <div class="mb-2"><img src="<?= base_url('images/banners/' . $banner['image']) ?>" class="adm-thumb-wide" alt=""></div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp" <?= $isEdit ? '' : 'required' ?>>
            <div class="form-text">Cukup fotonya saja (tanpa kotak pink dan teks), PNG/JPG/WEBP maksimal 2 MB.</div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label">Game terkait <small class="text-muted">(opsional)</small></label>
                <select name="game_id" class="form-select">
                    <option value="">- tanpa game -</option>
                    <?php foreach ($games as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= (string) $chosen === (string) $g['id'] ? 'selected' : '' ?>><?= esc($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Urutan</label>
                <input type="number" name="sort_order" class="form-control" min="0" value="<?= old('sort_order', $banner['sort_order'] ?? 0) ?>">
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>>
            <label class="form-check-label" for="isActive">Tampilkan di beranda</label>
        </div>

        <button type="submit" class="btn btn-pink">Simpan</button>
        <a href="<?= base_url('admin/banners') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>