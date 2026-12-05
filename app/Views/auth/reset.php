<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="els-auth-bg">
    <div class="els-auth-card">
        <h5 class="els-auth-brand">Password Baru</h5>

        <form action="<?= base_url('reset-password') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token, 'attr') ?>">

            <label for="password">Password baru :</label>
            <input type="password" id="password" name="password" minlength="6" required>

            <label for="password_confirm">Ulangi password :</label>
            <input type="password" id="password_confirm" name="password_confirm" minlength="6" required>

            <button type="submit" class="els-btn">Simpan Password</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>