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
            <span class="hx-eyebrow"><span class="hx-pulse"></span>IT Consultant &amp; Jasa Pembuatan Web &middot; Bogor, Jawa Barat</span>
            <h1>Teknologi itu seharusnya terasa <span class="hx-mark">mudah</span>, bukan menakutkan.</h1>
            <p class="hx-lead">Halo, kami <strong>Desadroid</strong> &mdash; <strong>IT Consultant</strong> dan partner <strong>jasa pembuatan website di Bogor</strong> yang senang <em>ngobrol dulu</em>. Kami dengarkan ceritamu, pahami bisnismu, lalu bangun website, aplikasi mobile, sistem custom, hingga perangkat IoT yang benar-benar dipakai sehari-hari.</p>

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
                <div><dt data-count="15" data-suffix="+">15<sup>+</sup></dt><dd>Proyek terselesaikan</dd></div>
                <div><dt data-count="100" data-suffix="%">100<sup>%</sup></dt><dd>Klien puas</dd></div>
                <div><dt>2025</dt><dd>Mulai berkarya</dd></div>
            </dl>
        </div>

        <div class="hx-hero-visual">
            <div class="hx-photo-frame">
                <img src="<?= $e($b . '/src/img/DESADROID.jpg') ?>" alt="Tim Desadroid IT Consultant dan Jasa Pembuatan Website di Bogor" width="1200" height="1600" fetchpriority="high">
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

<!-- ============ EMPATI & SIMULASI TRANSFORMASI ============ -->
<section class="hx-section hx-empathy">
    <div class="hx-container hx-split">
        <div class="hx-sticky-head" data-reveal>
            <span class="hx-kicker">Kami paham rasanya</span>
            <h2>Mulai digitalisasi itu tidak selalu mudah &mdash; dan itu wajar.</h2>
            <p>Banyak pemilik bisnis yang kami temui punya semangat besar, tapi bingung harus mulai dari mana. Klik salah satu kendala di sebelah untuk melihat perbandingan sebelum dan sesudah dibantu Desadroid.</p>
            <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-link">Ceritakan masalahmu ke kami <?= $i('arrow', 16) ?></a>
        </div>
        <div class="hx-empathy-right">
            <!-- Panel Interaktif Sebelum vs Sesudah (gaya dashboard modern) -->
            <div class="hx-compare-box" id="hxCompareBox" data-mode="after" data-case="0" data-reveal>
                <div class="hx-compare-head">
                    <span class="hx-compare-badge"><span class="hx-dot-live"></span><span id="hxCompareTag">SIMULASI SISTEM</span></span>
                    <div class="hx-compare-switch" role="tablist" aria-label="Bandingkan sebelum dan sesudah">
                        <button type="button" class="hx-sw-btn" data-compare-mode="before" role="tab" aria-selected="false">Sebelum</button>
                        <button type="button" class="hx-sw-btn is-active" data-compare-mode="after" role="tab" aria-selected="true">Sesudah Desadroid</button>
                    </div>
                </div>
                <div class="hx-compare-body">
                    <div class="hx-compare-visual">
                        <div class="hx-compare-metric">
                            <small id="hxMetricLabel">ESTIMASI WAKTU PROSES</small>
                            <strong id="hxMetricVal">Real-time (&lt; 2 detik)</strong>
                        </div>
                        <span class="hx-compare-pill" id="hxCompareState">TERINTEGRASI</span>
                    </div>
                    <h4 id="hxCompareTitle">Satu dashboard untuk stok, transaksi, dan pelanggan</h4>
                    <p id="hxCompareDesc">Semua data tercatat otomatis di satu tempat, minim human-error, dan bisa dipantau kapan saja dari laptop maupun HP.</p>
                </div>
            </div>

            <div class="hx-pain-list">
                <?php
                $pains = [
                    ['01', 'Data tercecer di mana-mana', 'Stok, transaksi, dan data pelanggan dicatat di banyak tempat sehingga sering selisih dan memakan waktu.', 'Kami satukan dalam satu sistem yang rapi dan mudah dibaca.'],
                    ['02', 'Pelanggan sulit menemukan bisnismu', 'Tanpa website yang cepat dan tertata, calon pelanggan lebih dulu menemukan kompetitor.', 'Kami bangun website yang cepat, jelas, dan siap ditemukan di Google.'],
                    ['03', 'Teknologi terasa seperti bahasa asing', 'Istilah teknis yang rumit membuat keputusan terasa berat dan penuh keraguan.', 'Kami jelaskan dengan bahasa sehari-hari, tanpa membuatmu merasa kecil.'],
                ];
                foreach ($pains as $pi => $p): ?>
                <article class="hx-pain<?= $pi === 0 ? ' is-selected' : '' ?>" data-pain-index="<?= $pi ?>" tabindex="0" data-reveal>
                    <span class="hx-pain-num"><?= $e($p[0]) ?></span>
                    <div>
                        <h3><?= $e($p[1]) ?></h3>
                        <p><?= $e($p[2]) ?></p>
                        <p class="hx-pain-fix"><?= $i('check', 16) ?><span><?= $e($p[3]) ?></span></p>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ============ LAYANAN (Interactive Studio Stage) ============ -->
<section id="services" class="hx-section hx-services">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Apa yang bisa kami bantu</span>
            <h2>Layanan yang dirancang untuk kebutuhan bisnismu</h2>
            <p>Sebagai IT Consultant dan penyedia jasa pembuatan website di Bogor, kami membangun website bisnis, aplikasi mobile, hingga sistem IoT terhubung &mdash; pilih layanan di bawah untuk detailnya.</p>
        </div>

        <?php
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

        $detectPhotoMeta = static function (string $name, int $idx): array {
            $l = strtolower($name);
            if (strpos($l, 'iot') !== false || strpos($l, 'sensor') !== false || strpos($l, 'perangkat') !== false) {
                return ['iot.jpg', 'HARDWARE · TELEMETRY', 'Integrasi sensor, mikrokontroler, & monitoring real-time'];
            }
            if (strpos($l, 'mobile') !== false || strpos($l, 'android') !== false || strpos($l, 'ios') !== false || strpos($l, 'aplikasi') !== false) {
                return ['mobile.jpg', 'MOBILE · IOS & ANDROID', 'Antarmuka aplikasi ringan dan nyaman dipakai setiap hari'];
            }
            if (strpos($l, 'ui') !== false || strpos($l, 'ux') !== false || strpos($l, 'desain') !== false || strpos($l, 'design') !== false) {
                return ['uiux.jpg', 'STUDIO · RESEARCH & UI/UX', 'Riset alur pengguna sebelum masuk tahap pengembangan'];
            }
            if (strpos($l, 'commerce') !== false || strpos($l, 'toko') !== false || strpos($l, 'jualan') !== false) {
                return ['ecommerce.jpg', 'COMMERCE · KATALOG & ORDER', 'Pengalaman belanja cepat dari produk hingga pembayaran'];
            }
            if (strpos($l, 'backend') !== false || strpos($l, 'api') !== false || strpos($l, 'sistem') !== false || strpos($l, 'konsultasi') !== false) {
                return ['system.jpg', 'ARCHITECTURE · CLOUD & API', 'Infrastruktur database rapi, aman, dan mudah dikembangkan'];
            }
            return ['web.jpg', 'WEB · FAST & SCALABLE', 'Website modern dengan kode bersih dan fondasi SEO kuat'];
        };
        ?>

        <div class="hx-svc-showcase" id="hxServiceShowcase" data-reveal>
            <!-- Navigasi Tab Layanan (Minimal tanpa ikon berlebih) -->
            <div class="hx-svc-tabs" role="tablist" aria-label="Pilih layanan Desadroid">
                <?php foreach ($serviceList as $idx => $service):
                    $isIot = !empty($service['_iot']) || stripos($service['name'] ?? '', 'iot') !== false;
                    $numStr = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
                ?>
                <button type="button"
                        class="hx-svc-tab<?= $idx === 0 ? ' is-active' : '' ?>"
                        role="tab"
                        aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                        data-svc-index="<?= $idx ?>">
                    <span class="hx-svc-num"><?= $numStr ?></span>
                    <span class="hx-svc-tab-txt">
                        <strong><?= $e($service['name']) ?></strong>
                        <?php if ($isIot): ?><span class="hx-svc-pill-new">Baru</span><?php endif; ?>
                    </span>
                    <span class="hx-svc-tab-arrow" aria-hidden="true">&rarr;</span>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Panggung Preview Foto Editorial -->
            <div class="hx-svc-stage">
                <?php foreach ($serviceList as $idx => $service):
                    $isIot  = !empty($service['_iot']) || stripos($service['name'] ?? '', 'iot') !== false;
                    $feats  = $isIot ? $iotFeatures : $featurePills[$idx % count($featurePills)];
                    $photo  = $detectPhotoMeta((string)($service['name'] ?? ''), $idx);
                    $numStr = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
                ?>
                <article class="hx-svc-panel<?= $idx === 0 ? ' is-active' : '' ?>" data-svc-panel="<?= $idx ?>" role="tabpanel">
                    <div class="hx-svc-info">
                        <div class="hx-svc-panel-top">
                            <span class="hx-svc-tag"><?= $numStr ?> &middot; <?= $e($photo[1]) ?></span>
                            <?php if ($isIot): ?><span class="hx-new hx-new-inline">Baru</span><?php endif; ?>
                        </div>
                        <h3><?= $e($service['name']) ?></h3>
                        <p class="hx-svc-desc"><?= $e($service['description']) ?></p>

                        <ul class="hx-svc-feats">
                            <?php foreach ($feats as $f): ?>
                            <li><?= $i('check', 16) ?><span><?= $e($f) ?></span></li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="hx-svc-actions">
                            <a href="<?= $e($b . '/kontak') ?>" class="hx-btn hx-btn-primary hx-btn-sm">
                                <span>Diskusikan layanan ini</span><?= $i('arrow', 16) ?>
                            </a>
                            <a href="<?= $e($b . '/proyek') ?>" class="hx-link hx-link-sm">Lihat portofolio <?= $i('arrow', 14) ?></a>
                        </div>
                    </div>

                    <div class="hx-svc-photo-frame">
                        <img src="<?= $e($b . '/src/img/showcase/' . $photo[0]) ?>" alt="<?= $e($service['name']) ?>" loading="lazy">
                        <div class="hx-svc-photo-cap">
                            <span class="hx-cap-dot" aria-hidden="true"></span>
                            <span><?= $e($photo[2]) ?></span>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ============ MENGAPA DESADROID (Editorial Animated Partnership) ============ -->
<section class="hx-section hx-why" id="why-desadroid">
    <div class="hx-why-grid-bg" aria-hidden="true"></div>
    <div class="hx-container">
        <div class="hx-why-banner" data-reveal>
            <div class="hx-why-banner-copy">
                <span class="hx-kicker">Cara kami bekerja</span>
                <h2>Bukan sekadar vendor. Kami ingin jadi rekan yang bisa kamu andalkan.</h2>
                <p>Kami bekerja seperti tim internal bisnismu sendiri: berdiskusi terbuka, merancang dengan rapi, menjaga keamanan kode, dan tetap mendampingi jauh setelah website atau sistem diluncurkan.</p>
                <a href="<?= $e($b . '/tentang') ?>" class="hx-btn hx-btn-primary hx-btn-sm"><span>Kenali Desadroid lebih dekat</span><?= $i('arrow', 16) ?></a>
            </div>
            <div class="hx-why-banner-media">
                <img src="<?= $e($b . '/src/img/showcase/partner.jpg') ?>" alt="Tim Desadroid berdiskusi mengerjakan proyek digital" loading="lazy">
                <span class="hx-why-media-pill">BOGOR STUDIO &middot; PARTNER DIGITAL</span>
            </div>
        </div>

        <div class="hx-why-stage">
            <div class="hx-why-beam" aria-hidden="true"><span></span></div>
            <div class="hx-why-grid" id="hxWhyGrid">
                <?php
                $why = [
                    ['PHASE 01', 'Mendengar dulu',               'Kami mulai dari memahami bisnis dan tujuanmu, bukan langsung menawarkan teknologi.'],
                    ['PHASE 02', 'Transparan di setiap langkah', 'Progres bisa kamu pantau. Tidak ada kejutan biaya atau jadwal yang tiba-tiba bergeser.'],
                    ['PHASE 03', 'Aman sejak awal',              'Perlindungan dari CSRF, XSS, dan SQL Injection kami terapkan sejak baris kode pertama.'],
                    ['PHASE 04', 'Ada setelah rilis',            'Garansi bug, pemeliharaan, dan konsultasi berkala. Kami tetap menemani setelah sistem live.'],
                ];
                foreach ($why as $n => $w): ?>
                <article class="hx-why-card<?= $n === 0 ? ' is-spot' : '' ?>" data-why-idx="<?= $n ?>" data-reveal>
                    <div class="hx-why-spot-glow" aria-hidden="true"></div>
                    <div class="hx-why-top">
                        <span class="hx-why-code"><?= $e($w[0]) ?></span>
                        <span class="hx-why-num">0<?= $n + 1 ?></span>
                    </div>
                    <h3><?= $e($w[1]) ?></h3>
                    <p><?= $e($w[2]) ?></p>
                    <span class="hx-why-progress" aria-hidden="true"><i></i></span>
                </article>
                <?php endforeach; ?>
            </div>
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

<!-- ============ KLIEN (PURE LOGO MARQUEE) ============ -->
<section id="clients" class="hx-section hx-clients">
    <div class="hx-container">
        <div class="hx-head hx-head-center" data-reveal>
            <span class="hx-kicker">Klien &amp; Mitra</span>
            <h2>Dipercaya berbagai perusahaan &amp; brand berkembang</h2>
            <p>Dari UMKM hingga perusahaan logistik dan IoT industri yang mempercayakan sistem digitalnya bersama Desadroid.</p>
        </div>

        <?php
        $normalizeBrand = static function (string $name): string {
            return preg_replace('/[^a-z0-9]+/', '', strtolower($name)) ?? '';
        };

        $logoItems = [];
        $seenBrands = [];

        // 1) Ambil logo perusahaan yang diunggah lewat Admin -> Klien
        foreach ((array)($clientLogos ?? []) as $row) {
            $rawImg = trim((string)($row['image_url'] ?? ''));
            if ($rawImg === '') {
                continue;
            }
            $brandLabel = trim((string)($row['company'] ?? ''));
            $clientLabel = trim((string)($row['client_name'] ?? ''));
            $displayName = ($clientLabel !== '' && (strlen($brandLabel) < 3 || stripos($clientLabel, $brandLabel) !== false))
                ? $clientLabel
                : ($brandLabel !== '' ? $brandLabel : $clientLabel);
            if ($displayName === '') {
                $displayName = 'Mitra Desadroid';
            }

            $key = $normalizeBrand($displayName);
            $altKey = $normalizeBrand($brandLabel);
            if (($key !== '' && isset($seenBrands[$key])) || ($altKey !== '' && isset($seenBrands[$altKey]))) {
                continue;
            }
            if ($key !== '') {
                $seenBrands[$key] = true;
            }
            if ($altKey !== '') {
                $seenBrands[$altKey] = true;
            }

            $logoItems[] = [
                'name' => $displayName,
                'src'  => $assetUrl($rawImg),
                'fallback' => '',
            ];
        }

        // 2) Daftar logo perusahaan default (hanya ditambahkan jika belum ada dari DB)
        $builtInLogos = [
            ['name' => 'Intime Furniture',           'src' => 'src/img/clients/intime-furniture.png',       'keys' => ['intimefurniture', 'intime']],
            ['name' => 'PT. Warna Logistic',         'src' => 'src/img/clients/warna-logistic.png',         'keys' => ['ptwarnalogistic', 'warnalogistic', 'wnlogistik']],
            ['name' => 'PT. Tiga Teknologi Mandiri', 'src' => 'src/img/clients/tiga-teknologi-mandiri.svg', 'keys' => ['pttigateknologimandiri', 'tigateknologimandiri']],
            ['name' => 'EventTix Organizer',         'src' => 'src/img/clients/eventtix.svg',               'keys' => ['eventtixorganizer', 'eventtix']],
            ['name' => 'Codero Tech Academy',        'src' => 'src/img/clients/codero.svg',                 'keys' => ['coderotechacademy', 'codero']],
            ['name' => 'Naungan Smart POS',          'src' => 'src/img/clients/naungan.svg',                'keys' => ['naungansmartpos', 'naungan']],
        ];

        foreach ($builtInLogos as $builtInItem) {
            $exists = false;
            foreach ($builtInItem['keys'] as $brandKey) {
                if (isset($seenBrands[$brandKey])) {
                    $exists = true;
                    break;
                }
            }
            if ($exists) {
                continue;
            }
            foreach ($builtInItem['keys'] as $brandKey) {
                $seenBrands[$brandKey] = true;
            }
            $logoItems[] = [
                'name' => $builtInItem['name'],
                'src'  => $assetUrl($builtInItem['src']),
                'fallback' => '',
            ];
        }

        // Pastikan tiap setengah lintasan marquee cukup panjang untuk layar ultrawide (seamless tanpa jeda)
        $minPerHalf = 12;
        $repeatTimes = max(2, (int)ceil($minPerHalf / max(1, count($logoItems))));
        $marqueeHalf = [];
        for ($repIdx = 0; $repIdx < $repeatTimes; $repIdx++) {
            foreach ($logoItems as $logoRow) {
                $marqueeHalf[] = $logoRow;
            }
        }
        $marqueeDuration = max(28, (int)round(count($marqueeHalf) * 2.6));
        ?>

        <div class="hx-logo-stage" data-reveal>
            <div class="hx-logo-stage-bar" aria-hidden="true">
                <span class="hx-logo-stage-tag"><span class="hx-dot-live"></span>PORTFOLIO MITRA AKTIF</span>
                <span class="hx-logo-stage-count"><?= count($logoItems) ?>+ BRAND &amp; PERUSAHAAN</span>
            </div>

            <div class="hx-logo-marquee" role="region" aria-label="Logo perusahaan klien Desadroid">
                <div class="hx-logo-track" style="--hx-logo-dur: <?= $marqueeDuration ?>s;">
                    <?php for ($loop = 0; $loop < 2; $loop++): ?>
                    <div class="hx-logo-set" <?= $loop ? 'aria-hidden="true"' : '' ?>>
                        <?php foreach ($marqueeHalf as $logo): ?>
                        <div class="hx-logo-card" title="<?= $e($logo['name']) ?>">
                            <img src="<?= $e($logo['src']) ?>" alt="<?= $e($logo['name']) ?>" loading="lazy" decoding="async" onerror="this.closest('.hx-logo-card').remove()">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="hx-logo-stage-foot">
                <ul class="hx-logo-sectors" aria-label="Sektor industri klien">
                    <li>Logistik &amp; Armada</li>
                    <li>UMKM &amp; Retail</li>
                    <li>IoT &amp; Hardware</li>
                    <li>Event &amp; Ticketing</li>
                    <li>Edukasi &amp; POS</li>
                </ul>
                <a href="#contact" class="hx-link hx-link-sm">Ingin bisnismu jadi mitra berikutnya? <?= $i('arrow', 15) ?></a>
            </div>
        </div>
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
            <?php
            $faqSchemaEntities = array_map(static fn(array $row): array => [
                '@type' => 'Question',
                'name' => $row[0],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $row[1],
                ],
            ], $faqs);
            ?>
            <script type="application/ld+json"><?= json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqSchemaEntities,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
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
