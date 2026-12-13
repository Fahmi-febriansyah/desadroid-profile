<?php include __DIR__ . '/../partials/icons.php'; ?>

<!-- ============ HERO HALAMAN ============ -->
<section class="hx-page-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-page-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb"><a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?><span>Tentang</span></nav>
        <span class="hx-kicker">Tentang Desadroid</span>
        <h1>Kami percaya teknologi terbaik adalah yang <span class="hx-mark">dekat dengan manusia</span>.</h1>
        <p class="hx-lead">Berbasis di Bogor, kami memadukan keahlian teknis dan kepekaan desain untuk membantu bisnis mewujudkan produk digital &mdash; dari website, aplikasi, hingga perangkat IoT &mdash; yang andal, aman, dan mudah dipakai.</p>
    </div>
</section>

<!-- ============ KISAH ============ -->
<section class="hx-section hx-story">
    <div class="hx-container hx-story-grid">
        <div class="hx-story-visual" data-reveal>
            <div class="hx-photo-frame hx-photo-frame-sm">
                <img src="<?= $e($b . '/src/img/DESADROID.jpg') ?>" alt="Tim Desadroid IT Consultant Bogor sedang bekerja" loading="lazy" width="1200" height="1600">
            </div>
            <div class="hx-chip hx-chip-story">
                <span class="hx-chip-ico tone-0"><?= $i('heart', 18) ?></span>
                <span><strong>Dikerjakan sepenuh hati</strong><small>Kode bersih &amp; desain intuitif</small></span>
            </div>
        </div>

        <div class="hx-story-text" data-reveal>
            <span class="hx-kicker">Kisah perjalanan kami</span>
            <h2>Berawal dari keinginan sederhana: membantu bisnis nyata lewat teknologi tepat guna.</h2>
            <p>Desadroid lahir dari semangat menyelesaikan tantangan bisnis sehari-hari. Di tengah cepatnya perubahan digital, kami hadir sebagai jembatan antara visi bisnismu dan eksekusi teknis yang presisi.</p>
            <p>Kami yakin produk digital yang hebat bukan hanya soal tampilan yang indah, melainkan juga fondasi yang kuat, performa yang cepat, dan rasa aman bagi setiap penggunanya &mdash; baik di layar maupun pada perangkat yang terhubung.</p>

            <dl class="hx-stats hx-stats-light">
                <div><dt>15<sup>+</sup></dt><dd>Proyek terselesaikan</dd></div>
                <div><dt>100<sup>%</sup></dt><dd>Klien puas</dd></div>
                <div><dt>2025</dt><dd>Mulai berkarya</dd></div>
            </dl>
        </div>
    </div>
</section>

<!-- ============ KEAHLIAN ============ -->
<section class="hx-expertise">
    <div class="hx-container">
        <p class="hx-tech-label">Bidang yang kami kuasai</p>
        <div class="hx-pill-row">
            <?php foreach ([['monitor','Website & Web App'],['phone-ui','Aplikasi Mobile'],['cpu','IoT & Monitoring'],['pen','UI/UX Design'],['database','Backend & API'],['compass','Konsultasi IT']] as $x): ?>
            <span class="hx-tech-pill"><?= $i($x[0], 16) ?><?= $e($x[1]) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ VISI & MISI ============ -->
<section class="hx-section hx-vision">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Arah kami</span>
            <h2>Ke mana kami melangkah, dan bagaimana kami sampai ke sana</h2>
        </div>
        <div class="hx-vision-grid">
            <article class="hx-vision-card hx-vision-main" data-reveal>
                <span class="hx-tile tone-0"><?= $i('globe', 26) ?></span>
                <h3>Visi kami</h3>
                <p>Menjadi mitra transformasi teknologi andalan bagi pelaku bisnis di Bogor dan seluruh Indonesia &mdash; menciptakan ekosistem digital yang modern, andal, dan mampu bersaing di panggung yang lebih luas.</p>
            </article>
            <article class="hx-vision-card" data-reveal>
                <span class="hx-tile tone-3"><?= $i('target', 26) ?></span>
                <h3>Misi kami</h3>
                <ul class="hx-checklist">
                    <li><?= $i('check', 16) ?><span>Konsultasi IT yang transparan dan mudah dipahami.</span></li>
                    <li><?= $i('check', 16) ?><span>Menerapkan <em>clean code</em> dengan keamanan tingkat tinggi.</span></li>
                    <li><?= $i('check', 16) ?><span>Mendampingi secara berkelanjutan agar nilai bisnis klien terus tumbuh.</span></li>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- ============ NILAI ============ -->
<section class="hx-section hx-values">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Nilai kami</span>
            <h2>Prinsip yang memandu setiap proyek</h2>
            <p>Bukan sekadar slogan &mdash; ini cara kami mengambil keputusan setiap hari.</p>
        </div>
        <div class="hx-card-grid">
            <?php foreach ([
                ['zap',    'tone-1', 'Inovasi berkelanjutan',   'Kami terus mengeksplorasi teknologi dan metode yang terbukti efisien agar produkmu selalu satu langkah di depan.'],
                ['shield', 'tone-0', 'Kualitas tanpa kompromi', 'Dari arsitektur database, keamanan data, hingga detail tampilan, semuanya dikerjakan dengan standar tertinggi.'],
                ['heart',  'tone-2', 'Kemitraan jangka panjang', 'Kami hadir bukan hanya untuk satu proyek, tetapi menjadi rekan teknologi yang menemani bisnismu bertumbuh.'],
            ] as $v): ?>
            <article class="hx-card" data-reveal>
                <span class="hx-tile <?= $v[1] ?>"><?= $i($v[0], 26) ?></span>
                <h3><?= $e($v[2]) ?></h3>
                <p><?= $e($v[3]) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $ctaBand('Siap mewujudkan visi digitalmu bersama kami?', 'Ceritakan kebutuhanmu, kami dengarkan dengan santai dan beri arahan terbaik. Konsultasi awal gratis, tanpa kewajiban.', 'Konsultasi Proyek Sekarang') ?>
