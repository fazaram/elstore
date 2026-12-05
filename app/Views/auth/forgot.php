<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="els-auth-bg">
    <div class="els-auth-card">
        <h5 class="els-auth-brand">Lupa Password</h5>
        <p class="els-muted text-center">Masukkan email akunmu. Kami kirim link untuk membuat password baru.</p>

        <?php if ($devLink = session()->getFlashdata('dev_link')): ?>
            <div class="els-alert els-alert-error" style="margin:0 0 12px;word-break:break-all">
                <strong>[Mode pengembangan]</strong> Email gagal terkirim (SMTP belum diatur). Link reset:<br>
                <a href="<?= esc($devLink, 'attr') ?>"><?= esc($devLink) ?></a>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('forgot-password') ?>" method="post">
            <?= csrf_field() ?>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>

            <button type="submit" class="els-btn">Kirim Link Reset</button>
        </form>

        <p class="els-auth-switch"><a href="<?= base_url('login') ?>">Kembali ke Sign In</a></p>
    </div>
</div>
<?= $this->endSection() ?>