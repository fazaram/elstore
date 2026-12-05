<?php
$isEdit = ! empty($payment);
$action = $isEdit ? base_url('admin/payments/' . $payment['id']) : base_url('admin/payments');
$hasOld = old('name') !== null;
$active = $hasOld ? (old('is_active') !== null) : ($isEdit ? (bool) $payment['is_active'] : true);
$type   = old('type', $payment['type'] ?? 'bank');
?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="adm-panel adm-form">
    <h6 class="mb-3"><?= $isEdit ? 'Ubah Metode Pembayaran' : 'Tambah Metode Pembayaran' ?></h6>

    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>

        <div class="row">
            <div class="col-md-7 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" required placeholder="Contoh: BCA Transfer"
                       value="<?= old('name', $payment['name'] ?? '') ?>">
            </div>
            <div class="col-md-5 mb-3">
                <label class="form-label">Jenis</label>
                <select name="type" class="form-select">
                    <option value="bank"    <?= $type === 'bank' ? 'selected' : '' ?>>Transfer Bank</option>
                    <option value="ewallet" <?= $type === 'ewallet' ? 'selected' : '' ?>>E-Wallet</option>
                    <option value="qris"    <?= $type === 'qris' ? 'selected' : '' ?>>QRIS</option>
                    <option value="midtrans" <?= $type === 'midtrans' ? 'selected' : '' ?>>Midtrans (online)</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nomor Rekening / HP <small class="text-muted">(opsional)</small></label>
                <input type="text" name="account_number" class="form-control" value="<?= old('account_number', $payment['account_number'] ?? '') ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Atas Nama <small class="text-muted">(opsional)</small></label>
                <input type="text" name="account_name" class="form-control" value="<?= old('account_name', $payment['account_name'] ?? '') ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Biaya Metode Pembayaran (Rp)</label>
            <input type="number" name="fee" class="form-control" required min="0" step="1"
                   value="<?= old('fee', $payment['fee'] ?? 0) ?>">
            <div class="form-text">Isi 0 jika tanpa biaya.</div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>>
            <label class="form-check-label" for="isActive">Tampilkan saat checkout</label>
        </div>

        <button type="submit" class="btn btn-pink">Simpan</button>
        <a href="<?= base_url('admin/payments') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>