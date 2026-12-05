<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="els-auth-bg">
    <div class="els-auth-card">
        <h5 class="els-auth-brand">EL's Store 🎮</h5>

        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>

            <label for="password">Password :</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="els-btn">Continue</button>
            <a href="<?= base_url('forgot-password') ?>" class="els-btn els-btn-link">Forgot Password</a>
        </form>

        <p class="els-auth-switch">Belum punya akun? <a href="<?= base_url('register') ?>">Sign Up</a></p>
    </div>
</div>
<?= $this->endSection() ?>