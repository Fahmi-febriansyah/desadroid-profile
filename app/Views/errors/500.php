<?php include __DIR__ . '/../partials/icons.php'; ?>

<section class="hx-section hx-error-section">
    <div class="hx-container">
        <div class="hx-error-card">
            <span class="hx-error-code hx-error-danger">500</span>
            <span class="hx-kicker">Kendala sistem</span>
            <h1>Maaf, sedang ada kendala di server kami.</h1>
            <p>Server mengalami gangguan sementara saat memproses permintaanmu. Silakan muat ulang halaman atau hubungi kami jika masih berlanjut.</p>

            <div class="hx-cta-row hx-cta-center">
                <button type="button" onclick="window.location.reload();" class="hx-btn hx-btn-primary"><?= $i('refresh', 18) ?><span>Muat Ulang Halaman</span></button>
                <a href="<?= $e($b . '/') ?>" class="hx-btn hx-btn-ghost"><span>Kembali ke Beranda</span></a>
                <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-ghost"><?= $i('chat', 18) ?><span>Chat WhatsApp</span></a>
            </div>
        </div>
    </div>
</section>
