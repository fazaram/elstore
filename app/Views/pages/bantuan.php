<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="els-container els-help">

    <h6 class="els-section-title" id="cara-order">CARA TOP UP</h6>
    <ol class="els-steps">
        <li>Sign In atau Sign Up terlebih dahulu.</li>
        <li>Pilih game di beranda, lalu klik <strong>TOPUP NOW</strong>.</li>
        <li>Masukkan User ID (dan Server ID jika ada), lalu pilih nominal.</li>
        <li>Pilih metode pembayaran, periksa ringkasan, lalu klik <strong>Buat Pesanan</strong>.</li>
        <li>Selesaikan pembayaran. Pesanan akan berstatus <strong>Berhasil</strong> setelah pembayaran terverifikasi.</li>
    </ol>

    <h6 class="els-section-title" id="faq">FAQ</h6>
    <div class="accordion els-accordion" id="faqList">
        <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">Apakah ini transaksi sungguhan?</button></h2>
            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqList"><div class="accordion-body">Situs ini adalah proyek tugas akhir. Pembayaran online berjalan di lingkungan uji (sandbox), sehingga tidak ada uang asli yang berpindah.</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">Berapa lama pesanan diproses?</button></h2>
            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqList"><div class="accordion-body">Pembayaran online diverifikasi otomatis. Untuk transfer manual, status berubah setelah admin memeriksa pembayaranmu.</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3">Di mana saya melihat riwayat pesanan?</button></h2>
            <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqList"><div class="accordion-body">Klik <strong>Pesanan Saya</strong> di menu atas setelah Sign In.</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f4">Saya lupa password, bagaimana?</button></h2>
            <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqList"><div class="accordion-body">Di halaman Sign In, klik <strong>Forgot Password</strong>. Link untuk membuat password baru akan dikirim ke emailmu.</div></div>
        </div>
    </div>

    <h6 class="els-section-title" id="kontak">HUBUNGI KAMI</h6>
    <div class="els-contact">
        <div>📧 support@elstore.test</div>
        <div>💬 WhatsApp: 0812-0000-0000</div>
        <div>🕘 Setiap hari, 09.00 - 21.00 WIB</div>
    </div>
</section>
<?= $this->endSection() ?>