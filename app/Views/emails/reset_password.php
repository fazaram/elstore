<div style="font-family:Arial,sans-serif;max-width:480px;margin:auto;border:1px solid #f2d4d7">
    <div style="background:#d673b4;color:#fff;padding:16px 20px;font-size:18px;font-weight:bold">EL's Store</div>
    <div style="padding:20px;color:#333;font-size:14px;line-height:1.6">
        <p>Halo <?= esc($name) ?>,</p>
        <p>Kami menerima permintaan untuk mengatur ulang password akunmu. Klik tombol di bawah untuk membuat password baru. Link ini berlaku <strong>1 jam</strong>.</p>
        <p style="text-align:center;margin:24px 0">
            <a href="<?= esc($link, 'attr') ?>" style="background:#d673b4;color:#fff;padding:10px 24px;text-decoration:none;font-weight:bold">Reset Password</a>
        </p>
        <p style="font-size:12px;color:#777">Jika tombol tidak berfungsi, salin link ini ke browser:<br><?= esc($link) ?></p>
        <p style="font-size:12px;color:#777">Jika kamu tidak meminta ini, abaikan saja email ini. Passwordmu tidak berubah.</p>
    </div>
</div>