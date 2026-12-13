<?php include __DIR__ . '/../partials/icons.php'; ?>

<!-- ============ HERO HALAMAN ============ -->
<section class="hx-page-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-page-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb"><a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?><span>Kontak</span></nav>
        <span class="hx-kicker">Konsultasi &amp; kolaborasi</span>
        <h1>Mari ngobrol tentang <span class="hx-mark">ide digital</span> bisnismu.</h1>
        <p class="hx-lead">Tidak perlu menyiapkan dokumen teknis yang rumit. Ceritakan saja kondisi dan tujuanmu sekarang &mdash; konsultasi awal gratis dan tanpa kewajiban.</p>
    </div>
</section>

<!-- ============ KONTAK & FORM ============ -->
<section id="contact" class="hx-section hx-contact hx-contact-page">
    <div class="hx-container">
        <div class="hx-contact-card" data-reveal>
            <div class="hx-contact-info">
                <span class="hx-kicker hx-kicker-light">Saluran langsung</span>
                <h2>Informasi kontak resmi Desadroid</h2>
                <p>Pilih cara yang paling nyaman untukmu: chat cepat via WhatsApp, kirim email, atau isi formulir di samping.</p>

                <ul class="hx-contact-list">
                    <li>
                        <span class="hx-contact-ico"><?= $i('mail', 20) ?></span>
                        <span><small>Email resmi</small><a href="mailto:consulting@desadroid.shop">consulting@desadroid.shop</a></span>
                    </li>
                    <li>
                        <span class="hx-contact-ico"><?= $i('phone', 20) ?></span>
                        <span><small>Telepon / WhatsApp (respon cepat)</small><a href="<?= $e($waLink) ?>" target="_blank" rel="noopener">+62 896 6970 9021</a></span>
                    </li>
                    <li>
                        <span class="hx-contact-ico"><?= $i('pin', 20) ?></span>
                        <span><small>Kantor</small><b>Cikeas Udik, Kabupaten Bogor, Jawa Barat 16966</b></span>
                    </li>
                    <li>
                        <span class="hx-contact-ico"><?= $i('clock', 20) ?></span>
                        <span><small>Jam kerja</small><b>Senin &ndash; Jumat: 09.00 &ndash; 18.00 WIB</b></span>
                    </li>
                </ul>

                <div class="hx-contact-socials">
                    <small>Kanal lainnya</small>
                    <div>
                        <a href="https://github.com/Fahmi-febriansyah" target="_blank" rel="noopener">GitHub</a>
                        <a href="https://www.linkedin.com/in/fahmifebriansyah/" target="_blank" rel="noopener">LinkedIn</a>
                        <a href="https://www.instagram.com/desadroiditconsultant/" target="_blank" rel="noopener">Instagram</a>
                    </div>
                </div>
            </div>

            <div class="hx-contact-form">
                <?php if (!empty($form_flash)): ?>
                <div class="hx-alert <?= $form_flash['type'] === 'success' ? 'hx-alert-success' : 'hx-alert-error' ?>" role="status">
                    <?= $i($form_flash['type'] === 'success' ? 'check' : 'alert', 20) ?>
                    <div>
                        <strong><?= $e($form_flash['title'] ?? '') ?></strong>
                        <p><?= $e($form_flash['message'] ?? '') ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <h3>Kirim pesan konsultasi</h3>
                <form method="post" action="<?= $e($b . '/send-message') ?>">
                    <input type="hidden" name="csrf_token" value="<?= $e($csrf_token) ?>">
                    <input type="hidden" name="form_load_time" value="<?= time() ?>">
                    <div style="position:absolute;left:-9999px;top:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                        <label for="website_hp_page">Website Security</label>
                        <input type="text" id="website_hp_page" name="website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="hx-field-row">
                        <div class="hx-field">
                            <label for="name">Nama lengkap</label>
                            <input type="text" id="name" name="name" placeholder="Contoh: Budi Santoso" required maxlength="100" autocomplete="name">
                        </div>
                        <div class="hx-field">
                            <label for="email">Alamat email</label>
                            <input type="email" id="email" name="email" placeholder="nama@perusahaan.com" required maxlength="100" autocomplete="email">
                        </div>
                    </div>
                    <div class="hx-field">
                        <label for="phone">WhatsApp / Telepon <span>(opsional)</span></label>
                        <input type="text" id="phone" name="phone" placeholder="Contoh: 081234567890" maxlength="25" autocomplete="tel">
                    </div>
                    <div class="hx-field">
                        <label for="message">Ceritakan kebutuhan proyekmu</label>
                        <textarea id="message" name="message" rows="5" placeholder="Ceritakan ide website, aplikasi mobile, sistem IoT, atau kendala yang ingin diselesaikan..." required maxlength="3000"></textarea>
                    </div>

                    <p class="hx-privacy"><?= $i('shield', 15) ?>Enkripsi SSL &amp; proteksi anti-spam aktif. Datamu aman bersama kami.</p>

                    <button type="submit" class="hx-btn hx-btn-primary hx-btn-block">
                        <span>Kirim Pesan Konsultasi</span><?= $i('send', 18) ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Peta Lokasi -->
        <div class="hx-map-card" data-reveal>
            <div class="hx-map-head">
                <?= $i('pin', 18) ?>
                <strong>Kantor Desadroid &mdash; Cikeas Udik, Kabupaten Bogor, Jawa Barat</strong>
            </div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d991.2628275958328!2d106.9363426!3d-6.3873803!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699592e27d4a99%3A0xd951adc24903faa!2sPojok%20cell!5e0!3m2!1sid!2sid!4v1773116030996!5m2!1sid!2sid"
                width="100%" height="400" loading="lazy" title="Lokasi Kantor Desadroid di Bogor" allowfullscreen></iframe>
        </div>
    </div>
</section>
