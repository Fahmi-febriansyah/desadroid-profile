<?php include __DIR__ . '/../partials/icons.php'; ?>

<!-- ============ HERO HALAMAN ============ -->
<section class="hx-page-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-page-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb"><a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?><span>Artikel</span></nav>
        <span class="hx-kicker">Catatan &amp; wawasan</span>
        <h1>Belajar bareng seputar <span class="hx-mark">teknologi</span> &amp; bisnis digital.</h1>
        <p class="hx-lead">Panduan praktis, insight arsitektur sistem, hingga tips membangun website, aplikasi, dan solusi IoT dengan bahasa yang ringan dan mudah dipraktikkan.</p>

        <dl class="hx-stats hx-stats-compact">
            <div><dt><?= count($articles) ?></dt><dd>Artikel terbit</dd></div>
            <div><dt><?= max(0, count($categories) - 1) ?></dt><dd>Topik pembahasan</dd></div>
        </dl>
    </div>
</section>

<?php if ($featured): ?>
<?php
    $fUrl = $b . '/artikel/' . rawurlencode($featured['slug']);
    $fImg = !empty($featured['featured_image']) ? $assetUrl($featured['featured_image']) : '';
?>
<!-- ============ ARTIKEL UNGGULAN ============ -->
<section class="hx-section hx-articles-featured-sec">
    <div class="hx-container">
        <article class="hx-featured-article" data-reveal>
            <a href="<?= $e($fUrl) ?>" class="hx-featured-thumb tone-bg-0">
                <span class="hx-thumb-mark" aria-hidden="true"><?= $i('book', 44) ?></span>
                <?php if ($fImg): ?>
                <img src="<?= $e($fImg) ?>" alt="<?= $e($featured['title']) ?>" loading="lazy" onerror="this.remove()">
                <?php endif; ?>
                <span class="hx-badge hx-badge-amber">Artikel Unggulan</span>
            </a>
            <div class="hx-featured-body">
                <span class="hx-kicker"><?= $e($featured['category']) ?></span>
                <h2><a href="<?= $e($fUrl) ?>"><?= $e($featured['title']) ?></a></h2>
                <p><?= $e(mb_strimwidth($featured['excerpt'] ?? '', 0, 200, '…')) ?></p>
                <div class="hx-meta">
                    <span><?= date('d M Y', strtotime($featured['published_date'])) ?></span>
                    <span class="hx-dot"></span>
                    <span><?= $e($featured['read_time'] ?? '5') ?> menit baca</span>
                </div>
                <a href="<?= $e($fUrl) ?>" class="hx-btn hx-btn-primary hx-btn-sm">
                    <span>Baca Artikel</span><?= $i('arrow', 16) ?>
                </a>
            </div>
        </article>
    </div>
</section>
<?php endif; ?>

<!-- ============ DAFTAR ARTIKEL ============ -->
<section class="hx-section hx-articles-list">
    <div class="hx-container">
        <?php if (count($categories) > 2): ?>
        <div class="hx-filter-row" role="group" aria-label="Filter kategori artikel">
            <?php foreach ($categories as $cat): ?>
            <button type="button" class="hx-filter-btn <?= $cat === 'Semua' ? 'active' : '' ?>" data-filter="<?= $e($cat) ?>">
                <?= $e($cat) ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($rest)): ?>
        <div class="hx-article-grid" id="alist-grid">
            <?php foreach ($rest as $ai => $article):
                $aUrl = $b . '/artikel/' . rawurlencode($article['slug']);
                $aImg = !empty($article['featured_image']) ? $assetUrl($article['featured_image']) : '';
            ?>
            <article class="hx-article" data-reveal data-cat="<?= $e($article['category']) ?>">
                <a href="<?= $e($aUrl) ?>" class="hx-article-thumb tone-bg-<?= ($ai + 1) % 3 ?>">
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
                    <h3><a href="<?= $e($aUrl) ?>"><?= $e($article['title']) ?></a></h3>
                    <p><?= $e(mb_strimwidth($article['excerpt'] ?? '', 0, 110, '…')) ?></p>
                    <a href="<?= $e($aUrl) ?>" class="hx-link hx-link-sm">Baca selengkapnya <?= $i('arrow', 14) ?></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="hx-empty" id="alist-no-result" style="display:none;">
            <?= $i('search', 20) ?><p>Tidak ada artikel dalam kategori ini.</p>
        </div>

        <?php elseif (empty($articles)): ?>
        <div class="hx-empty">
            <?= $i('file', 24) ?><p>Belum ada artikel. Artikel terbaru akan segera kami terbitkan.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $ctaBand('Punya topik atau tantangan teknologi yang ingin didiskusikan?', 'Ceritakan kondisi bisnismu, kami siap berbagi pandangan teknis dan solusi yang paling pas.', 'Hubungi Tim Desadroid') ?>

<script>
(function(){
    const btns = document.querySelectorAll('.hx-filter-btn');
    const cards = document.querySelectorAll('#alist-grid .hx-article');
    const noResult = document.getElementById('alist-no-result');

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
            if (noResult) noResult.style.display = visible === 0 ? 'flex' : 'none';
        });
    });
})();
</script>
