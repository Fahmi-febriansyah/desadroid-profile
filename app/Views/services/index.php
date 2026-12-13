<?php include __DIR__ . '/../partials/icons.php'; ?>

<!-- ============ HERO HALAMAN ============ -->
<section class="hx-page-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-page-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb"><a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?><span>Layanan</span></nav>
        <span class="hx-kicker">Layanan Desadroid</span>
        <h1>Solusi digital yang <span class="hx-mark">menyatu</span> dengan cara kerja bisnismu.</h1>
        <p class="hx-lead">Kami menggabungkan ketelitian rekayasa perangkat lunak, desain yang enak dipakai, dan teknologi IoT untuk menghasilkan produk yang cepat, aman, dan benar-benar memberi manfaat.</p>
        <div class="hx-cta-row">
            <a href="<?= $e($b . '/kontak') ?>" class="hx-btn hx-btn-primary"><span>Diskusikan Kebutuhanmu</span><?= $i('arrow', 18) ?></a>
            <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-ghost"><?= $i('chat', 18) ?><span>Chat via WhatsApp</span></a>
        </div>
    </div>
</section>

<!-- ============ DAFTAR LAYANAN ============ -->
<section class="hx-section hx-services hx-services-page">
    <div class="hx-container">
        <?php
        $svcIcons = ['monitor', 'phone-ui', 'pen', 'server', 'cart', 'compass'];
        $iotFeatures = ['Pemantauan perangkat real-time', 'Dashboard & notifikasi otomatis', 'Integrasi sensor & mikrokontroler'];
        $serviceList = !empty($services) ? array_values($services) : [];

        $hasIot = false;
        foreach ($serviceList as $sv) {
            if (stripos($sv['name'] ?? '', 'iot') !== false) { $hasIot = true; break; }
        }
        if (!$hasIot) {
            $serviceList[] = [
                'name' => 'Solusi IoT',
                'description' => 'Hubungkan perangkat dan sensor ke dunia digital: pantau kondisi, kendalikan jarak jauh, dan ambil keputusan dari data nyata.',
                '_iot' => true,
            ];
        }
        $wide = (count($serviceList) % 3) === 1;
        ?>
        <div class="hx-service-grid">
            <?php foreach ($serviceList as $idx => $service):
                $isIot = !empty($service['_iot']) || stripos($service['name'] ?? '', 'iot') !== false;
                $tone = $isIot ? 'tone-5' : 'tone-' . ($idx % 5);
                $feats = $isIot ? $iotFeatures : ($serviceFeatures[$idx] ?? ['Kualitas kode teruji', 'Dukungan berkelanjutan', 'Konsultasi intensif']);
                $svcIcon = $isIot ? 'cpu' : $svcIcons[$idx % count($svcIcons)];
                $cls = 'hx-service' . ($isIot ? ' hx-service-iot' : '') . ($isIot && $wide ? ' hx-service-wide' : '');
            ?>
            <article class="<?= $cls ?>" data-reveal>
                <span class="hx-tile <?= $tone ?>"><?= $i($svcIcon, 26) ?></span>
                <?php if ($isIot): ?><span class="hx-new">Baru</span><?php endif; ?>
                <h3><?= $e($service['name']) ?></h3>
                <p><?= $e($service['description']) ?></p>
                <ul>
                    <?php foreach ($feats as $f): ?>
                    <li><?= $i('check', 15) ?><span><?= $e($f) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?= $e($b . '/kontak') ?>" class="hx-link hx-link-sm">Konsultasikan kebutuhan ini <?= $i('arrow', 14) ?></a>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ KENAPA KAMI ============ -->
<section class="hx-section hx-bonus">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Yang kamu dapatkan</span>
            <h2>Lebih dari sekadar hasil akhir</h2>
            <p>Setiap layanan kami sertai hal-hal kecil yang membuat perjalananmu lebih tenang.</p>
        </div>
        <div class="hx-card-grid hx-card-grid-4">
            <?php foreach ([
                ['chat',   'tone-0', 'Komunikasi jelas',      'Update berkala dengan bahasa sehari-hari, tanpa istilah yang membingungkan.'],
                ['shield', 'tone-3', 'Keamanan terjaga',      'Standar OWASP, proteksi CSRF/XSS, dan perlindungan data sejak awal.'],
                ['zap',    'tone-1', 'Cepat & responsif',     'Dioptimasi agar ringan dibuka di berbagai perangkat dan koneksi.'],
                ['life',   'tone-2', 'Garansi & pendampingan', 'Perbaikan bug dan dukungan teknis setelah sistem diluncurkan.'],
            ] as $v): ?>
            <article class="hx-card" data-reveal>
                <span class="hx-tile <?= $v[1] ?>"><?= $i($v[0], 24) ?></span>
                <h3><?= $e($v[2]) ?></h3>
                <p><?= $e($v[3]) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ ALUR KERJA ============ -->
<section class="hx-section hx-process">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Alur kerja</span>
            <h2>Empat langkah sederhana, tanpa drama</h2>
            <p>Transparan dari awal hingga akhir, supaya kamu selalu tahu sedang di mana proyekmu.</p>
        </div>
        <ol class="hx-steps">
            <?php foreach ([
                ['Ngobrol & Memahami', 'Kami bedah tujuan, audiens, dan kendala bisnismu, lalu susun rencana yang efisien.'],
                ['Merancang Bersama',  'Wireframe, desain, dan arsitektur sistem disusun dan disetujui sebelum kode ditulis.'],
                ['Membangun & Menguji','Pengembangan bertahap dengan pengujian berkala demi performa dan keamanan.'],
                ['Meluncur & Menemani','Peluncuran ke server produksi, panduan penggunaan, serta garansi pemeliharaan.'],
            ] as $n => $s): ?>
            <li class="hx-step" data-reveal>
                <span class="hx-step-num"><?= $n + 1 ?></span>
                <h3><?= $e($s[0]) ?></h3>
                <p><?= $e($s[1]) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?= $ctaBand('Belum yakin layanan mana yang kamu butuhkan?', 'Tidak masalah. Ceritakan kondisi bisnismu, kami bantu pilihkan solusi yang paling pas dan hemat.', 'Minta Rekomendasi Gratis') ?>
