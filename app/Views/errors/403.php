<?php include __DIR__ . '/../partials/icons.php'; ?>

<section class="hx-section hx-error-section">
    <div class="hx-container">
        <div class="hx-error-card">
            <span class="hx-error-code hx-error-warn">403</span>
            <span class="hx-kicker">Akses dibatasi</span>
            <h1>Maaf, halaman ini tidak dapat diakses.</h1>
            <p>Direktori atau halaman yang kamu buka dilindungi oleh pengaturan keamanan sistem Desadroid.</p>

            <div class="hx-cta-row hx-cta-center">
                <a href="<?= $e($b . '/') ?>" class="hx-btn hx-btn-primary"><?= $i('home', 18) ?><span>Kembali ke Beranda</span></a>
                <a href="<?= $e($b . '/kontak') ?>" class="hx-btn hx-btn-ghost"><span>Hubungi Kami</span></a>
            </div>
        </div>
    </div>
</section>
