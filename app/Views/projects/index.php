<?php include __DIR__ . '/../partials/icons.php'; ?>

<!-- ============ HERO HALAMAN ============ -->
<section class="hx-page-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-page-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb"><a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?><span>Proyek</span></nav>
        <span class="hx-kicker">Portofolio Desadroid</span>
        <h1>Karya nyata &amp; <span class="hx-mark">studi kasus</span> yang memberi dampak.</h1>
        <p class="hx-lead">Lihat detail penjelasan sistem, fitur utama, hingga progres dari berbagai website, aplikasi, dan solusi IoT yang kami bangun. Sebagian proyek menyertakan akses langsung, sementara sistem internal klien kami sajikan tanpa tautan langsung demi menjaga privasi.</p>

        <dl class="hx-stats hx-stats-compact">
            <div><dt><?= count($projects) ?></dt><dd>Proyek publik</dd></div>
            <div><dt><?= (int)$completedCount ?></dt><dd>Telah selesai</dd></div>
            <div><dt><?= max(0, count($categories) - 1) ?></dt><dd>Kategori solusi</dd></div>
        </dl>
    </div>
</section>

<!-- ============ DAFTAR PROYEK ============ -->
<section class="hx-section hx-articles-list">
    <div class="hx-container">
        <?php if (count($categories) > 2): ?>
        <div class="hx-filter-row" role="group" aria-label="Filter kategori proyek">
            <?php foreach ($categories as $cat): ?>
            <button type="button" class="hx-filter-btn <?= $cat === 'Semua' ? 'active' : '' ?>" data-filter="<?= $e($cat) ?>">
                <?= $e($cat) ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($projects)): ?>
        <div class="hx-project-grid<?= count($projects) === 1 ? ' hx-grid-single' : (count($projects) === 2 ? ' hx-grid-2' : '') ?>" id="plist-grid">
            <?php foreach ($projects as $pi => $project):
                $imgUrl = !empty($project['image_url']) ? $assetUrl($project['image_url']) : '';
                $progress = isset($project['progress']) ? max(0, min(100, (int)$project['progress'])) : 0;
                $status = $progress >= 100 ? ['Selesai', 'done'] : ($progress > 0 ? ['Berjalan', 'progress'] : ['Direncanakan', 'plan']);
                $detailUrl = $b . '/proyek/' . rawurlencode($project['slug']);
                $canDirect = \App\Models\Project::canShowDirectLink($project);
            ?>
            <article class="hx-project" data-reveal data-cat="<?= $e($project['category'] ?? '') ?>">
                <a href="<?= $e($detailUrl) ?>" class="hx-project-thumb tone-bg-<?= $pi % 3 ?>">
                    <span class="hx-thumb-mark" aria-hidden="true"><?= $i('monitor', 36) ?></span>
                    <?php if ($imgUrl): ?>
                    <img src="<?= $e($imgUrl) ?>" alt="<?= $e($project['title']) ?>" loading="lazy" onerror="this.remove()">
                    <?php endif; ?>
                    <?php if (!empty($project['category'])): ?>
                    <span class="hx-badge"><?= $e($project['category']) ?></span>
                    <?php endif; ?>
                    <span class="hx-status hx-status-<?= $status[1] ?>"><?= $status[0] ?></span>
                </a>
                <div class="hx-project-body">
                    <?php if (!empty($project['client_name'])): ?>
                    <span class="hx-proj-client-label"><?= $e($project['client_name']) ?></span>
                    <?php endif; ?>
                    <h3><a href="<?= $e($detailUrl) ?>"><?= $e($project['title']) ?></a></h3>
                    <p><?= $e(mb_strimwidth(strip_tags((string)($project['description'] ?? '')), 0, 120, '…')) ?></p>
                    <div class="hx-progress" role="img" aria-label="Progres pengerjaan <?= $progress ?> persen">
                        <div class="hx-progress-meta"><span>Progres pengerjaan</span><strong><?= $progress ?>%</strong></div>
                        <div class="hx-progress-bar"><span style="width:<?= $progress ?>%"></span></div>
                    </div>
                    <div class="hx-project-actions">
                        <a href="<?= $e($detailUrl) ?>" class="hx-link hx-link-sm">Lihat detail &amp; penjelasan <?= $i('arrow', 14) ?></a>
                        <?php if ($canDirect): ?>
                        <a href="<?= $e($project['link']) ?>" target="_blank" rel="noopener" class="hx-icon-btn" title="Kunjungi website langsung" aria-label="Kunjungi website proyek"><?= $i('external', 16) ?></a>
                        <?php else: ?>
                        <span class="hx-proj-priv-pill" title="Akses langsung bersifat privat (hanya studi kasus)">
                            <?= $i('lock', 13) ?><span>Privat</span>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="hx-empty" id="plist-no-result" style="display:none;">
            <?= $i('search', 20) ?><p>Tidak ada proyek dalam kategori ini.</p>
        </div>

        <?php else: ?>
        <div class="hx-empty">
            <?= $i('clock', 24) ?><p>Portofolio proyek sedang kami perbarui. Segera hadir!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $ctaBand('Ingin membangun sistem serupa untuk bisnismu?', 'Ceritakan kebutuhanmu — baik sistem publik maupun aplikasi internal privat, kami siap bantu dari rancangan hingga rilis.', 'Mulai Diskusi Proyek') ?>

<script>
(function(){
    const btns = document.querySelectorAll('.hx-filter-btn');
    const cards = document.querySelectorAll('#plist-grid .hx-project');
    const noResult = document.getElementById('plist-no-result');

    btns.forEach(btn => {
        btn.addEventListener('click', function() {
            btns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            let visible = 0;

            cards.forEach(card => {
                if (filter === 'Semua' || card.dataset.cat === filter) {
                    card.style.display = '';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (noResult) {
                noResult.style.display = visible === 0 ? 'flex' : 'none';
            }
        });
    });
})();
</script>
