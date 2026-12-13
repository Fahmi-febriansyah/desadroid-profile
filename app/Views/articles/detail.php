<?php include __DIR__ . '/../partials/icons.php'; ?>
<!-- Structured Data: BlogPosting Schema for Google Rich Snippets -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?= $e($canonical) ?>"
  },
  "headline": "<?= $e($article['title']) ?>",
  "description": "<?= $e($article['excerpt'] ?? '') ?>",
  "image": "<?= $e($heroImg) ?>",
  "datePublished": "<?= date('c', strtotime($article['published_date'])) ?>",
  "dateModified": "<?= date('c', strtotime($article['published_date'])) ?>",
  "author": {
    "@type": "Person",
    "name": "<?= $e($article['author'] ?? 'Tim Desadroid') ?>"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Desadroid",
    "logo": {
      "@type": "ImageObject",
      "url": "<?= $e($b . '/src/icon/icon.png') ?>"
    }
  }
}
</script>

<!-- Reading Progress Bar -->
<div class="reading-progress" id="readingProgress"></div>

<!-- ============ HEADER ARTIKEL ============ -->
<section class="hx-page-hero hx-article-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-article-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb">
            <a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?>
            <a href="<?= $e($b . '/artikel') ?>">Artikel</a><?= $i('chevron', 14) ?>
            <span>Detail</span>
        </nav>

        <?php if (!empty($article['category'])): ?>
        <span class="hx-kicker"><?= $e($article['category']) ?></span>
        <?php endif; ?>

        <h1><?= $e($article['title']) ?></h1>

        <div class="hx-article-meta-bar">
            <span><?= $i('users', 16) ?><?= $e($article['author'] ?? 'Tim Desadroid') ?></span>
            <span class="hx-dot"></span>
            <span><?= $i('calendar', 16) ?><?= date('d M Y', strtotime($article['published_date'])) ?></span>
            <span class="hx-dot"></span>
            <span><?= $i('clock', 16) ?><?= $e($readingTime) ?> menit baca</span>
        </div>

        <?php if (!empty($heroImg)): ?>
        <div class="hx-article-cover tone-bg-1">
            <img src="<?= $e($heroImg) ?>" alt="<?= $e($article['title']) ?>" onerror="this.parentElement.remove()">
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ KONTEN ARTIKEL ============ -->
<section class="hx-section hx-article-main">
    <div class="hx-container">
        <div class="hx-article-layout">
            <article class="hx-article-prose-wrap" data-reveal>
                <!-- Share Bar -->
                <div class="hx-share-bar">
                    <span class="hx-share-label">Bagikan artikel:</span>
                    <div class="hx-share-btns">
                        <button type="button" class="hx-share-btn" onclick="copyLink()" title="Salin tautan" aria-label="Salin tautan">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        </button>
                        <a class="hx-share-btn" href="https://wa.me/?text=<?= urlencode($canonical) ?>" target="_blank" rel="noopener" title="Bagikan ke WhatsApp" aria-label="Bagikan ke WhatsApp">
                            <?= $i('chat', 17) ?>
                        </a>
                        <a class="hx-share-btn" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($canonical) ?>" target="_blank" rel="noopener" title="Bagikan ke Facebook" aria-label="Bagikan ke Facebook">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a class="hx-share-btn" href="https://twitter.com/intent/tweet?url=<?= urlencode($canonical) ?>&text=<?= urlencode($article['title']) ?>" target="_blank" rel="noopener" title="Bagikan ke X" aria-label="Bagikan ke X">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Isi Artikel -->
                <div class="hx-prose" id="content">
                <?php
                $renderedContent = $article['content'];
                if (!empty($allArticles)) {
                    foreach ($allArticles as $a) {
                        if ($a['slug'] !== $article['slug']) {
                            $linkUrl = $b . '/artikel/' . rawurlencode($a['slug']);
                            $renderedContent = preg_replace(
                                '/\b(' . preg_quote($a['title'], '/') . ')\b/i',
                                '<a href="' . $linkUrl . '">$1</a>',
                                $renderedContent,
                                1
                            );
                        }
                    }
                }
                echo $renderedContent;
                ?>
                </div>

                <!-- Tags -->
                <?php if (!empty($article['tags'])): ?>
                <div class="hx-tags">
                    <?php foreach (explode(',', $article['tags']) as $tag): ?>
                    <span class="hx-tag">#<?= $e(trim($tag)) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Author Box -->
                <div class="hx-author-card">
                    <span class="hx-tile tone-0"><?= $i('users', 24) ?></span>
                    <div>
                        <small>Ditulis oleh</small>
                        <h4><?= $e($article['author'] ?? 'Tim Desadroid') ?></h4>
                        <p>Tim Desadroid yang senang berbagi catatan praktis seputar pengembangan web, aplikasi, keamanan sistem, dan solusi IoT.</p>
                    </div>
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="hx-article-sidebar">
                <div class="hx-sidebar-card ad-toc-card" data-reveal>
                    <h4><?= $i('book', 18) ?><span>Daftar Isi</span></h4>
                    <div id="tocList" class="hx-toc-list"></div>
                </div>

                <?php if (!empty($related)): ?>
                <div class="hx-sidebar-card" data-reveal>
                    <h4><?= $i('zap', 18) ?><span>Artikel Lainnya</span></h4>
                    <div class="hx-sidebar-articles">
                        <?php foreach (array_slice($related, 0, 4) as $idx => $sr): ?>
                        <a href="<?= $e($b . '/artikel/' . rawurlencode($sr['slug'])) ?>" class="hx-sidebar-item">
                            <span class="hx-sidebar-num"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <span><?= $e($sr['title']) ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="hx-sidebar-cta" data-reveal>
                    <strong>Butuh bantuan teknis untuk bisnismu?</strong>
                    <p>Ngobrol santai dulu dengan tim kami, gratis tanpa komitmen.</p>
                    <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-light hx-btn-sm">
                        <?= $i('chat', 16) ?><span>Chat WhatsApp</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- ============ ARTIKEL TERKAIT ============ -->
<?php if (!empty($related)): ?>
<section class="hx-section hx-articles">
    <div class="hx-container">
        <div class="hx-head hx-head-row" data-reveal>
            <div>
                <span class="hx-kicker">Baca selanjutnya</span>
                <h2>Artikel terkait untukmu</h2>
            </div>
            <a href="<?= $e($b . '/artikel') ?>" class="hx-link">Semua artikel <?= $i('arrow', 16) ?></a>
        </div>
        <div class="hx-article-grid">
            <?php foreach ($related as $ri => $r):
                $rUrl = $b . '/artikel/' . rawurlencode($r['slug']);
                $rImg = !empty($r['featured_image']) ? $assetUrl($r['featured_image']) : '';
            ?>
            <article class="hx-article" data-reveal>
                <a href="<?= $e($rUrl) ?>" class="hx-article-thumb tone-bg-<?= ($ri + 1) % 3 ?>">
                    <span class="hx-thumb-mark" aria-hidden="true"><?= $i('book', 36) ?></span>
                    <?php if ($rImg): ?>
                    <img src="<?= $e($rImg) ?>" alt="<?= $e($r['title']) ?>" loading="lazy" onerror="this.remove()">
                    <?php endif; ?>
                    <?php if (!empty($r['category'])): ?><span class="hx-badge"><?= $e($r['category']) ?></span><?php endif; ?>
                </a>
                <div class="hx-article-body">
                    <div class="hx-meta">
                        <span><?= date('d M Y', strtotime($r['published_date'])) ?></span>
                    </div>
                    <h3><a href="<?= $e($rUrl) ?>"><?= $e($r['title']) ?></a></h3>
                    <a href="<?= $e($rUrl) ?>" class="hx-link hx-link-sm">Baca selengkapnya <?= $i('arrow', 14) ?></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function copyLink(){
    navigator.clipboard.writeText(window.location.href).then(function(){
        const toast = document.createElement('div');
        toast.className = 'hx-toast';
        toast.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Tautan berhasil disalin!';
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    });
}

/* BACA JUGA - setiap 2 blok konten */
(function(){
    const content = document.getElementById('content');
    if (!content) return;

    const blocks = Array.from(content.querySelectorAll(':scope > p, :scope > h2, :scope > h3, :scope > ul, :scope > ol, :scope > blockquote, :scope > figure'));
    const relatedArticles = <?= json_encode(array_map(function($r) use ($b){
        return [
            'title' => $r['title'],
            'url'   => $b . '/artikel/' . rawurlencode($r['slug'])
        ];
    }, $related ?? [])) ?>;

    if (relatedArticles.length === 0 || blocks.length < 3) return;

    let insertedCount = 0;
    for (let i = 1; i < blocks.length - 1; i++) {
        if ((i % 2) === 0 && insertedCount < relatedArticles.length) {
            const art = relatedArticles[insertedCount % relatedArticles.length];
            const box = document.createElement('div');
            box.className = 'hx-read-also';
            box.innerHTML =
                '<span class="hx-read-also-label">Baca Juga</span>' +
                '<a href="' + art.url + '" class="hx-link">' +
                    '<span>' + art.title + '</span>' +
                    '<svg class="hx-ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>' +
                '</a>';
            blocks[i].after(box);
            insertedCount++;
        }
    }
})();

/* Reading Progress Bar */
window.addEventListener('scroll', function(){
    const bar = document.getElementById('readingProgress');
    const article = document.querySelector('.hx-article-prose-wrap');
    if (!article || !bar) return;
    const rect = article.getBoundingClientRect();
    const top = window.scrollY + rect.top;
    const height = article.offsetHeight;
    const scrolled = window.scrollY - top;
    const progress = Math.min(Math.max(scrolled / Math.max(1, height - window.innerHeight), 0), 1);
    bar.style.width = (progress * 100) + '%';
}, { passive: true });

/* Auto-generate Table of Contents */
(function(){
    const content = document.getElementById('content');
    const tocList = document.getElementById('tocList');
    if (!content || !tocList) return;

    const headings = content.querySelectorAll('h2, h3');
    if (headings.length === 0) {
        const tocCard = document.querySelector('.ad-toc-card');
        if (tocCard) tocCard.style.display = 'none';
        return;
    }

    headings.forEach(function(h, i){
        const id = 'section-' + i;
        h.id = id;
        const a = document.createElement('a');
        a.href = '#' + id;
        a.className = 'hx-toc-item' + (h.tagName === 'H3' ? ' hx-toc-sub' : '');
        a.textContent = h.textContent;
        tocList.appendChild(a);
    });
})();
</script>
