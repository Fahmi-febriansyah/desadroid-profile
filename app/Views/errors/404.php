<?php include __DIR__ . '/../partials/icons.php'; ?>

<section class="hx-section hx-error-section">
    <div class="hx-container">
        <div class="hx-error-card">
            <span class="hx-error-code">404</span>
            <span class="hx-kicker">Halaman tidak ditemukan</span>
            <h1>Ups! Halaman yang kamu tuju tidak tersedia.</h1>
            <p>Halaman yang kamu cari mungkin sudah dipindahkan, diubah namanya, atau tautannya keliru. Tenang, kamu bisa kembali lewat pintasan di bawah ini.</p>

            <div class="hx-cta-row hx-cta-center">
                <a href="<?= $e($b . '/') ?>" class="hx-btn hx-btn-primary"><?= $i('home', 18) ?><span>Kembali ke Beranda</span></a>
                <a href="<?= $e($b . '/layanan') ?>" class="hx-btn hx-btn-ghost"><span>Lihat Layanan</span></a>
                <a href="<?= $e($b . '/kontak') ?>" class="hx-btn hx-btn-ghost"><span>Hubungi Kami</span></a>
            </div>

            <div class="hx-error-pills">
                <span>Mungkin kamu sedang mencari:</span>
                <div>
                    <a href="<?= $e($b . '/tentang') ?>" class="hx-pill-link">Tentang Kami</a>
                    <a href="https://project.desadroid.shop" target="_blank" rel="noopener" class="hx-pill-link">Portofolio Proyek</a>
                    <a href="<?= $e($b . '/artikel') ?>" class="hx-pill-link">Blog &amp; Artikel</a>
                    <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-pill-link">Chat WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>
