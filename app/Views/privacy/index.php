<?php include __DIR__ . '/../partials/icons.php'; ?>

<!-- ============ HERO HALAMAN ============ -->
<section class="hx-page-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-page-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb"><a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?><span>Kebijakan Privasi</span></nav>
        <span class="hx-kicker">Privasi &amp; keamanan</span>
        <h1>Kebijakan <span class="hx-mark">privasi</span> data</h1>
        <p class="hx-lead">Komitmen Desadroid dalam menjaga kerahasiaan dan keamanan informasi yang kamu bagikan bersama kami.</p>
    </div>
</section>

<!-- ============ ISI KEBIJAKAN ============ -->
<section class="hx-section hx-privacy-sec">
    <div class="hx-container">
        <article class="hx-prose-card hx-prose" data-reveal>
            <h2>1. Pendahuluan</h2>
            <p>Privasi kamu adalah prioritas bagi Desadroid (&ldquo;kami&rdquo;). Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, melindungi, dan mengelola informasi pribadi yang kamu berikan saat mengakses situs web ini maupun saat berkonsultasi dengan tim kami.</p>

            <h2>2. Informasi yang Kami Kumpulkan</h2>
            <ul>
                <li><strong>Data Formulir Kontak:</strong> Nama lengkap, alamat email, nomor telepon/WhatsApp, dan rincian kebutuhan proyek yang kamu kirimkan secara sukarela.</li>
                <li><strong>Data Teknis &amp; Analitik:</strong> Informasi peramban (browser), sistem operasi, dan halaman yang diakses untuk keperluan keandalan dan optimalisasi situs.</li>
            </ul>

            <h2>3. Penggunaan Informasi</h2>
            <p>Informasi yang dikumpulkan digunakan semata-mata untuk:</p>
            <ul>
                <li>Merespons pertanyaan konsultasi dan menyiapkan rancangan solusi teknis.</li>
                <li>Menghubungi kamu terkait perkembangan proyek dan koordinasi tim.</li>
                <li>Meningkatkan kualitas layanan, kecepatan akses, dan keamanan situs.</li>
                <li>Mencegah aktivitas spam atau penyalahgunaan sistem.</li>
            </ul>

            <h2>4. Perlindungan &amp; Keamanan Data</h2>
            <p>Kami menerapkan enkripsi SSL/TLS, proteksi CSRF, sanitasi input, serta konfigurasi server yang ketat. Kami tidak pernah menjual, menyewakan, atau membagikan data pribadimu kepada pihak ketiga di luar kebutuhan komunikasi proyekmu.</p>

            <h2>5. Kontak Pertanyaan Privasi</h2>
            <p>Jika ada pertanyaan atau permintaan pembaruan data, silakan hubungi kami lewat email di <a href="mailto:consulting@desadroid.shop">consulting@desadroid.shop</a> atau WhatsApp di <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener">+62 896 6970 9021</a>.</p>
        </article>
    </div>
</section>
