<?php
/**
 * Beranda Desadroid — desain v2 (profesional & humanis)
 * Style: src/css/home.css (di-scope dengan body.home-v2, semua class berawalan "hx-")
 */
include __DIR__ . '/../partials/icons.php';
?>

<!-- ============ HERO ============ -->
<section id="home" class="hx-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-hero-grid">
        <div class="hx-hero-copy">
            <span class="hx-eyebrow"><span class="hx-pulse"></span>Terbuka untuk proyek baru &middot; Bogor, Jawa Barat</span>
            <h1>Teknologi itu seharusnya terasa <span class="hx-mark">mudah</span>, bukan menakutkan.</h1>
            <p class="hx-lead">Halo, kami <strong>Desadroid</strong> &mdash; tim kecil dari Bogor yang senang <em>ngobrol dulu</em>. Kami dengarkan ceritamu, pahami bisnismu, lalu bangun website, aplikasi, sistem, hingga perangkat IoT yang benar-benar dipakai sehari-hari.</p>

            <div class="hx-cta-row">
                <a href="#contact" class="hx-btn hx-btn-primary">
                    <span>Ceritakan Kebutuhanmu</span><?= $i('arrow', 18) ?>
                </a>
                <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-ghost">
                    <?= $i('chat', 18) ?><span>Chat via WhatsApp</span>
                </a>
            </div>

            <ul class="hx-assure">
                <li><?= $i('check', 16) ?>Konsultasi awal gratis</li>
                <li><?= $i('check', 16) ?>Bahasa yang mudah dipahami</li>
                <li><?= $i('check', 16) ?>Didampingi setelah rilis</li>
            </ul>

            <dl class="hx-stats">
                <div><dt>15<sup>+</sup></dt><dd>Proyek terselesaikan</dd></div>
                <div><dt>100<sup>%</sup></dt><dd>Klien puas</dd></div>
                <div><dt>2025</dt><dd>Mulai berkarya</dd></div>
            </dl>
        </div>

        <div class="hx-hero-visual">
            <div class="hx-photo-frame">
                <img src="<?= $e($b . '/src/img/DESADROID.jpg') ?>" alt="Tim Desadroid sedang bekerja bersama di depan laptop" width="1200" height="1600" fetchpriority="high">
            </div>
            <div class="hx-note" aria-hidden="true">
                <span class="hx-note-quote">&ldquo;</span>
                Ngobrol dulu, ngoding kemudian.
            </div>
            <div class="hx-chip hx-chip-top">
                <span class="hx-chip-ico tone-3"><?= $i('check', 18) ?></span>
                <span><strong>15+ solusi berjalan</strong><small>Dipakai klien setiap hari</small></span>
            </div>
            <div class="hx-chip hx-chip-bottom">
                <span class="hx-chip-ico tone-1"><?= $i('heart', 18) ?></span>
                <span><strong>Kode bersih, desain intuitif</strong><small>Mudah dirawat ke depannya</small></span>
            </div>
        </div>
    </div>
</section>

<!-- ============ TECH MARQUEE ============ -->
<section class="hx-tech" aria-label="Teknologi yang kami gunakan">
    <p class="hx-tech-label">Alat yang kami pakai sehari-hari</p>
    <div class="hx-marquee">
        <div class="hx-marquee-track">
            <?php
            $techs = [['code','PHP 8 / Laravel'],['zap','React & Vue.js'],['phone-ui','Flutter / Mobile'],['database','MySQL & Database'],['pen','Figma & UI/UX'],['shield','Keamanan Web'],['server','Cloud & Hosting'],['cpu','IoT & Mikrokontroler'],['compass','Python & Integrasi AI']];
            for ($loop = 0; $loop < 2; $loop++):
                foreach ($techs as $t): ?>
                <span class="hx-tech-pill" <?= $loop ? 'aria-hidden="true"' : '' ?>><?= $i($t[0], 16) ?><?= $e($t[1]) ?></span>
            <?php endforeach; endfor; ?>
        </div>
    </div>
</section>

<!-- ============ EMPATI / MASALAH ============ -->
<section class="hx-section hx-empathy">
    <div class="hx-container hx-split">
        <div class="hx-sticky-head" data-reveal>
            <span class="hx-kicker">Kami paham rasanya</span>
            <h2>Mulai digitalisasi itu tidak selalu mudah &mdash; dan itu wajar.</h2>
            <p>Banyak pemilik bisnis yang kami temui punya semangat besar, tapi bingung harus mulai dari mana. Kalau kamu merasakan salah satu hal di bawah ini, kamu berada di tempat yang tepat.</p>
            <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-link">Ceritakan masalahmu ke kami <?= $i('arrow', 16) ?></a>
        </div>
        <div class="hx-pain-list">
            <?php
            $pains = [
                ['database', 'tone-2', 'Data tercecer di mana-mana', 'Stok, transaksi, dan data pelanggan dicatat di banyak tempat sehingga sering selisih dan memakan waktu.', 'Kami satukan dalam satu sistem yang rapi dan mudah dibaca.'],
                ['search',   'tone-1', 'Pelanggan sulit menemukan bisnismu', 'Tanpa website yang cepat dan tertata, calon pelanggan lebih dulu menemukan kompetitor.', 'Kami bangun website yang cepat, jelas, dan siap ditemukan di Google.'],
                ['chat',     'tone-0', 'Teknologi terasa seperti bahasa asing', 'Istilah teknis yang rumit membuat keputusan terasa berat dan penuh keraguan.', 'Kami jelaskan dengan bahasa sehari-hari, tanpa membuatmu merasa kecil.'],
            ];
            foreach ($pains as $p): ?>
            <article class="hx-pain" data-reveal>
                <span class="hx-tile <?= $p[1] ?>"><?= $i($p[0], 24) ?></span>
                <div>
                    <h3><?= $e($p[2]) ?></h3>
                    <p><?= $e($p[3]) ?></p>
                    <p class="hx-pain-fix"><?= $i('check', 16) ?><span><?= $e($p[4]) ?></span></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ LAYANAN ============ -->
<section id="services" class="hx-section hx-services">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Apa yang bisa kami bantu</span>
            <h2>Layanan yang dirancang untuk kebutuhan bisnismu</h2>
            <p>Dari website sederhana sampai sistem IoT yang terhubung &mdash; kami temani langkahnya satu per satu.</p>
        </div>

        <?php
        $svcIcons = ['monitor', 'phone-ui', 'pen', 'server', 'cart', 'compass'];
        $featurePills = [
            ['Responsif & cepat dibuka', 'SEO & analitik terpasang', 'Panel admin yang mudah dipakai'],
            ['Android & iOS', 'Performa mulus', 'Notifikasi & integrasi API'],
            ['Wireframe & prototipe', 'Design system khusus', 'Berfokus pada pengguna'],
            ['Database tertata kokoh', 'RESTful API aman', 'Siap tumbuh bersama bisnis'],
            ['Integrasi payment gateway', 'Manajemen stok & pesanan', 'Checkout aman'],
            ['Audit sistem & keamanan', 'Perencanaan arsitektur IT', 'Konsultasi solusi digital'],
        ];
        $iotFeatures = ['Pemantauan perangkat real-time', 'Dashboard & notifikasi otomatis', 'Integrasi sensor & mikrokontroler'];
        $fallbackServices = [
            ['name' => 'Pengembangan Web', 'description' => 'Website responsif, cepat, dan modern yang dirancang khusus untuk kebutuhan bisnismu.'],
            ['name' => 'Aplikasi Mobile', 'description' => 'Aplikasi Android dan iOS yang nyaman dipakai dan andal dalam keseharian.'],
            ['name' => 'Desain UI/UX', 'description' => 'Antarmuka yang intuitif dan enak dipandang, dibangun dari riset kebiasaan pengguna.'],
        ];
        $serviceList = !empty($services) ? array_values($services) : $fallbackServices;
        // Pastikan layanan IoT selalu tampil (meski belum ada di database)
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
        $gridClass = count($serviceList) === 4 ? ' hx-service-grid-4' : '';
        ?>
        <div class="hx-service-grid<?= $gridClass ?>">
            <?php
            foreach ($serviceList as $idx => $service):
                $isIot = !empty($service['_iot']) || stripos($service['name'] ?? '', 'iot') !== false;
                $tone = $isIot ? 'tone-5' : 'tone-' . ($idx % 5);
                $feats = $isIot ? $iotFeatures : $featurePills[$idx % count($featurePills)];
                $svcIcon = $isIot ? 'cpu' : $svcIcons[$idx % count($svcIcons)];
            ?>
            <article class="hx-service<?= $isIot ? ' hx-service-iot hx-service-wide' : '' ?>" data-reveal>
                <span class="hx-tile <?= $tone ?>"><?= $i($svcIcon, 26) ?></span>
                <?php if ($isIot): ?><span class="hx-new">Baru</span><?php endif; ?>
                <h3><?= $e($service['name']) ?></h3>
                <p><?= $e($service['description']) ?></p>
                <ul>
                    <?php foreach ($feats as $f): ?>
                    <li><?= $i('check', 15) ?><span><?= $e($f) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?= $e($b . '/kontak') ?>" class="hx-link hx-link-sm">Diskusikan layanan ini <?= $i('arrow', 14) ?></a>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ MENGAPA DESADROID ============ -->
<section class="hx-section hx-why">
    <div class="hx-container">
        <div class="hx-head hx-head-center hx-head-light" data-reveal>
            <span class="hx-kicker hx-kicker-light">Cara kami bekerja</span>
            <h2>Bukan sekadar vendor. Kami ingin jadi rekan yang bisa kamu andalkan.</h2>
            <p>Empat prinsip yang kami pegang di setiap proyek, besar maupun kecil.</p>
        </div>

        <div class="hx-why-grid">
            <?php
            $why = [
                ['users',  'Mendengar dulu',        'Kami mulai dari memahami bisnis dan tujuanmu, bukan langsung menawarkan teknologi.'],
                ['eye',    'Transparan di setiap langkah', 'Progres bisa kamu pantau. Tidak ada kejutan biaya atau jadwal yang tiba-tiba bergeser.'],
                ['shield', 'Aman sejak awal',       'Perlindungan dari CSRF, XSS, dan SQL Injection kami terapkan sejak baris kode pertama.'],
                ['life',   'Ada setelah rilis',     'Garansi bug, pemeliharaan, dan konsultasi berkala. Kami tetap menemani setelah sistem live.'],
            ];
            foreach ($why as $n => $w): ?>
            <article class="hx-why-card" data-reveal>
                <span class="hx-why-num">0<?= $n + 1 ?></span>
                <span class="hx-why-ico"><?= $i($w[0], 24) ?></span>
                <h3><?= $e($w[1]) ?></h3>
                <p><?= $e($w[2]) ?></p>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="hx-center" data-reveal>
            <a href="<?= $e($b . '/tentang') ?>" class="hx-btn hx-btn-light"><span>Kenali Desadroid lebih dekat</span><?= $i('arrow', 18) ?></a>
        </div>
    </div>
</section>

<!-- ============ PROYEK ============ -->
<section id="projects" class="hx-section hx-projects">
    <div class="hx-container">
        <div class="hx-head hx-head-row" data-reveal>
            <div>
                <span class="hx-kicker">Hasil kerja kami</span>
                <h2>Proyek yang sudah berjalan dan memberi dampak</h2>
                <p>Beberapa karya nyata yang kami bangun bersama klien dengan sepenuh hati.</p>
            </div>
            <a href="<?= $e($b . '/proyek') ?>" class="hx-link">Lihat semua proyek <?= $i('arrow', 16) ?></a>
        </div>

        <?php if (!empty($projects)): ?>
        <div class="hx-project-grid<?= count($projects) === 1 ? ' hx-grid-single' : (count($projects) === 2 ? ' hx-grid-2' : '') ?>">
            <?php foreach ($projects as $pi => $project):
                $imgUrl   = !empty($project['image_url']) ? $assetUrl($project['image_url']) : '';
                $progress = isset($project['progress']) ? max(0, min(100, (int)$project['progress'])) : 0;
                $status   = $progress >= 100 ? ['Selesai', 'done'] : ($progress > 0 ? ['Berjalan', 'progress'] : ['Direncanakan', 'plan']);
                $detailUrl = $b . '/proyek/' . rawurlencode($project['slug']);
                $canDirect = \App\Models\Project::canShowDirectLink($project);
            ?>
            <article class="hx-project" data-reveal>
                <a href="<?= $e($detailUrl) ?>" class="hx-project-thumb tone-bg-<?= $pi % 3 ?>">
                    <span class="hx-thumb-mark" aria-hidden="true"><?= $i('monitor', 36) ?></span>
                    <?php if ($imgUrl): ?>
                    <img src="<?= $e($imgUrl) ?>" alt="<?= $e($project['title']) ?>" loading="lazy" onerror="this.remove()">
                    <?php endif; ?>
                    <span class="hx-badge"><?= $e($project['category']) ?></span>
                    <span class="hx-status hx-status-<?= $status[1] ?>"><?= $status[0] ?></span>
                </a>
                <div class="hx-project-body">
                    <h3><a href="<?= $e($detailUrl) ?>"><?= $e($project['title']) ?></a></h3>
                    <p><?= $e(mb_strimwidth(strip_tags($project['description'] ?? ''), 0, 110, '…')) ?></p>
                    <div class="hx-progress" role="img" aria-label="Progres pengerjaan <?= $progress ?> persen">
                        <div class="hx-progress-meta"><span>Progres pengerjaan</span><strong><?= $progress ?>%</strong></div>
                        <div class="hx-progress-bar"><span style="width:<?= $progress ?>%"></span></div>
                    </div>
                    <div class="hx-project-actions">
                        <a href="<?= $e($detailUrl) ?>" class="hx-link hx-link-sm">Lihat detail <?= $i('arrow', 14) ?></a>
                        <?php if ($canDirect): ?>
                        <a href="<?= $e($project['link']) ?>" target="_blank" rel="noopener" class="hx-icon-btn" title="Kunjungi website" aria-label="Kunjungi website proyek"><?= $i('external', 16) ?></a>
                        <?php else: ?>
                        <span class="hx-proj-priv-pill" title="Akses langsung bersifat privat (tanpa tautan direct)">
                            <?= $i('lock', 13) ?><span>Privat</span>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="hx-empty"><?= $i('clock', 22) ?><p>Portofolio proyek sedang kami perbarui. Segera hadir!</p></div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ KLIEN ============ -->
<section id="clients" class="hx-section hx-clients">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Klien kami</span>
            <h2>Dipercaya berbagai bisnis, dari UMKM hingga perusahaan</h2>
            <p>Setiap klien punya cerita dan kebutuhan yang berbeda. Inilah sebagian rekan yang sudah berjalan bersama kami.</p>
        </div>

        <?php
        $clients = [
            ['home',   'tone-1', 'Intime Furniture', 'UMKM Furniture',      'Website katalog dan etalase produk yang membantu bisnis tampil profesional di dunia digital.'],
            ['truck',  'tone-0', 'PT. Warna Logistic', 'Logistik & Pengiriman', 'Website perusahaan, panel admin, dan pelacakan pengiriman yang dapat dipantau.'],
            ['ticket', 'tone-2', 'Event Organizer', 'Konser & Tiket',        'Aplikasi tiket untuk pengunjung dan panel admin untuk mengelola acara dengan rapi.'],
            ['cpu',    'tone-5', 'Proyek IoT', 'Perangkat & Monitoring',     'Solusi perangkat terhubung untuk memantau dan mengendalikan kondisi secara real-time.'],
        ];
        ?>
        <div class="hx-client-grid">
            <?php foreach ($clients as $c): ?>
            <article class="hx-client" data-reveal>
                <span class="hx-tile <?= $c[1] ?>"><?= $i($c[0], 26) ?></span>
                <h3><?= $e($c[2]) ?></h3>
                <span class="hx-client-sector"><?= $e($c[3]) ?></span>
                <p><?= $e($c[4]) ?></p>
            </article>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($testimonials)): ?>
        <div class="hx-quotes">
            <?php foreach ($testimonials as $t):
                $rating = max(1, min(5, (int)($t['rating'] ?? 5)));
                $logo = !empty($t['image_url']) ? $assetUrl($t['image_url']) : '';
            ?>
            <figure class="hx-quote" data-reveal>
                <div class="hx-stars" aria-label="Rating <?= $rating ?> dari 5">
                    <?php for ($s = 0; $s < $rating; $s++) echo $i('star', 16); ?>
                </div>
                <blockquote>&ldquo;<?= $e($t['message']) ?>&rdquo;</blockquote>
                <figcaption>
                    <?php if ($logo): ?><img src="<?= $e($logo) ?>" alt="" width="40" height="40" loading="lazy" onerror="this.remove()"><?php endif; ?>
                    <span><strong><?= $e($t['client_name']) ?></strong><small><?= $e($t['company']) ?></small></span>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <p class="hx-client-cta" data-reveal>Ingin bisnismu jadi cerita berikutnya? <a href="#contact" class="hx-link">Yuk, ngobrol dulu <?= $i('arrow', 16) ?></a></p>
    </div>
</section>

<!-- ============ ALUR KERJA ============ -->
<section class="hx-section hx-process">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Alur kerja</span>
            <h2>Empat langkah sederhana, tanpa drama</h2>
            <p>Kamu selalu tahu sedang di mana proyekmu berada dan apa langkah selanjutnya.</p>
        </div>

        <ol class="hx-steps">
            <?php
            $steps = [
                ['Ngobrol & Memahami', 'Kita bicara santai soal tujuan, kendala, dan mimpi bisnismu. Dari sini kami susun rencana yang tepat sasaran.'],
                ['Merancang Bersama',  'Alur pengguna, tampilan, dan struktur data kami gambar dulu. Kamu bisa melihat dan memberi masukan sebelum dibangun.'],
                ['Membangun & Menguji','Dikerjakan bertahap dengan progres yang bisa dipantau, lalu diuji dari sisi fungsi, kecepatan, dan keamanan.'],
                ['Meluncur & Menemani','Sistem diluncurkan, tim kamu dilatih, dan kami tetap siap membantu lewat garansi serta pemeliharaan.'],
            ];
            foreach ($steps as $n => $s): ?>
            <li class="hx-step" data-reveal>
                <span class="hx-step-num"><?= $n + 1 ?></span>
                <h3><?= $e($s[0]) ?></h3>
                <p><?= $e($s[1]) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- ============ ARTIKEL ============ -->
<section id="articles" class="hx-section hx-articles">
    <div class="hx-container">
        <div class="hx-head hx-head-row" data-reveal>
            <div>
                <span class="hx-kicker">Catatan &amp; wawasan</span>
                <h2>Belajar bareng seputar teknologi dan bisnis digital</h2>
                <p>Tulisan ringan yang kami harap membantumu mengambil keputusan lebih percaya diri.</p>
            </div>
            <a href="<?= $e($b . '/artikel') ?>" class="hx-link">Semua artikel <?= $i('arrow', 16) ?></a>
        </div>

        <?php if (!empty($articles)): ?>
        <div class="hx-article-grid<?= count($articles) === 1 ? ' hx-grid-single' : (count($articles) === 2 ? ' hx-grid-2' : '') ?>">
            <?php foreach ($articles as $ai => $article):
                $articleUrl = $b . '/artikel/' . rawurlencode($article['slug']);
                $aImg = !empty($article['featured_image']) ? $assetUrl($article['featured_image']) : '';
            ?>
            <article class="hx-article" data-reveal>
                <a href="<?= $e($articleUrl) ?>" class="hx-article-thumb tone-bg-<?= ($ai + 1) % 3 ?>">
                    <span class="hx-thumb-mark" aria-hidden="true"><?= $i('book', 36) ?></span>
                    <?php if ($aImg): ?>
                    <img src="<?= $e($aImg) ?>" alt="<?= $e($article['title']) ?>" loading="lazy" onerror="this.remove()">
                    <?php endif; ?>
                    <span class="hx-badge"><?= $e($article['category']) ?></span>
                </a>
                <div class="hx-article-body">
                    <div class="hx-meta">
                        <span><?= date('d M Y', strtotime($article['published_date'])) ?></span>
                        <span class="hx-dot"></span>
                        <span><?= $e($article['read_time'] ?? '5') ?> menit baca</span>
                    </div>
                    <h3><a href="<?= $e($articleUrl) ?>"><?= $e($article['title']) ?></a></h3>
                    <p><?= $e(mb_strimwidth($article['excerpt'] ?? '', 0, 110, '…')) ?></p>
                    <a href="<?= $e($articleUrl) ?>" class="hx-link hx-link-sm">Baca selengkapnya <?= $i('arrow', 14) ?></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="hx-empty"><?= $i('clock', 22) ?><p>Artikel dan wawasan teknologi segera hadir.</p></div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ FAQ ============ -->
<section class="hx-section hx-faq">
    <div class="hx-container hx-split hx-split-faq">
        <div class="hx-sticky-head" data-reveal>
            <span class="hx-kicker">Masih ragu?</span>
            <h2>Pertanyaan yang sering kami dengar</h2>
            <p>Belum menemukan jawabannya? Tanyakan langsung &mdash; kami senang membantu, tanpa kewajiban apa pun.</p>
            <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-primary hx-btn-sm"><?= $i('chat', 16) ?><span>Tanya lewat WhatsApp</span></a>
        </div>

        <div class="hx-faq-list" data-reveal>
            <?php
            $faqs = [
                ['Berapa lama proyek biasanya selesai?', 'Tergantung kompleksitasnya. Website profil bisnis umumnya 1–2 minggu, sedangkan sistem informasi atau aplikasi kustom sekitar 3–8 minggu, lengkap dengan laporan progres berkala agar kamu tahu perkembangannya.'],
                ['Apakah sistemnya bisa disesuaikan dengan cara kerja bisnis kami?', 'Tentu. Kami fokus pada solusi kustom. Alur kerja, struktur data, dan tampilan kami sesuaikan dengan operasional dan tujuan bisnismu, bukan sebaliknya.'],
                ['Seaman apa aplikasi yang dibuat Desadroid?', 'Keamanan jadi prioritas sejak awal: standar OWASP, proteksi CSRF & XSS, sanitasi query untuk mencegah SQL Injection, enkripsi data sensitif, serta konfigurasi server yang kokoh.'],
                ['Apakah ada garansi dan pendampingan setelah rilis?', 'Ada. Kami memberi garansi perbaikan bug dan pendampingan teknis setelah peluncuran, serta opsi pemeliharaan berkala untuk pembaruan fitur dan pemantauan sistem.'],
                ['Saya belum paham teknis, apakah tidak apa-apa?', 'Sangat tidak apa-apa. Justru itu alasan kami ada. Ceritakan saja kebutuhanmu dengan bahasa sehari-hari, urusan teknisnya kami yang terjemahkan.'],
            ];
            foreach ($faqs as $fi => $f): ?>
            <details class="hx-faq-item" <?= $fi === 0 ? 'open' : '' ?>>
                <summary><span><?= $e($f[0]) ?></span><span class="hx-faq-plus" aria-hidden="true"></span></summary>
                <p><?= $e($f[1]) ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ KONTAK ============ -->
<section id="contact" class="hx-section hx-contact">
    <div class="hx-container">
        <div class="hx-contact-card">
            <div class="hx-contact-info">
                <span class="hx-kicker hx-kicker-light">Mari berkenalan</span>
                <h2>Punya ide atau masalah yang ingin dipecahkan?</h2>
                <p>Ceritakan saja apa adanya. Tidak perlu istilah teknis &mdash; kami akan membantu menerjemahkannya menjadi rencana yang jelas.</p>

                <ul class="hx-contact-list">
                    <li>
                        <span class="hx-contact-ico"><?= $i('mail', 20) ?></span>
                        <span><small>Email</small><a href="mailto:consulting@desadroid.com">consulting@desadroid.com</a></span>
                    </li>
                    <li>
                        <span class="hx-contact-ico"><?= $i('phone', 20) ?></span>
                        <span><small>WhatsApp</small><a href="<?= $e($waLink) ?>" target="_blank" rel="noopener">+62 851 8325 2240</a></span>
                    </li>
                    <li>
                        <span class="hx-contact-ico"><?= $i('pin', 20) ?></span>
                        <span><small>Kantor</small><b>Cikeas Udik, Kabupaten Bogor, Jawa Barat</b></span>
                    </li>
                    <li>
                        <span class="hx-contact-ico"><?= $i('clock', 20) ?></span>
                        <span><small>Jam kerja</small><b>Senin &ndash; Jumat, 09.00 &ndash; 18.00 WIB</b></span>
                    </li>
                </ul>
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

                <h3>Kirim pesan singkat</h3>
                <form method="post" action="<?= $e($b . '/send-message') ?>">
                    <input type="hidden" name="csrf_token" value="<?= $e($csrf_token) ?>">
                    <input type="hidden" name="form_load_time" value="<?= time() ?>">
                    <div style="position:absolute;left:-9999px;top:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                        <label for="website_hp">Security Check</label>
                        <input type="text" id="website_hp" name="website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="hx-field-row">
                        <div class="hx-field">
                            <label for="name">Nama lengkap</label>
                            <input type="text" id="name" name="name" placeholder="Nama kamu" required maxlength="100" autocomplete="name">
                        </div>
                        <div class="hx-field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="nama@email.com" required maxlength="100" autocomplete="email">
                        </div>
                    </div>
                    <div class="hx-field">
                        <label for="phone">WhatsApp / Telepon <span>(opsional)</span></label>
                        <input type="text" id="phone" name="phone" placeholder="Contoh: 081234567890" maxlength="25" autocomplete="tel">
                    </div>
                    <div class="hx-field">
                        <label for="message">Ceritakan kebutuhanmu</label>
                        <textarea id="message" name="message" rows="4" placeholder="Contoh: Saya punya toko dan ingin pencatatan stoknya lebih rapi…" required maxlength="3000"></textarea>
                    </div>

                    <p class="hx-privacy"><?= $i('shield', 15) ?>Datamu aman bersama kami dan hanya dipakai untuk menghubungimu kembali.</p>

                    <button type="submit" class="hx-btn hx-btn-primary hx-btn-block">
                        <span>Kirim Pesan</span><?= $i('send', 18) ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
