<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="els-auth-bg">
    <div class="els-auth-card">
        <h5 class="els-auth-brand">EL's Store 🎮</h5>

        <form action="<?= base_url('register') ?>" method="post">
            <?= csrf_field() ?>

            <label for="name">Nama :</label>
            <input type="text" id="name" name="name" value="<?= esc(old('name')) ?>" required>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>

            <label for="password">Password :</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="els-btn">Register</button>
        </form>

        <p class="els-auth-switch">Sudah punya akun? <a href="<?= base_url('login') ?>">Sign In</a></p>
    </div>
</div>
<?= $this->endSection() ?>