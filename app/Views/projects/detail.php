<?php
include __DIR__ . '/../partials/icons.php';

$progress = isset($project['progress']) ? max(0, min(100, (int)$project['progress'])) : 0;
$status = $progress >= 100 ? ['Selesai', 'done'] : ($progress > 0 ? ['Berjalan', 'progress'] : ['Direncanakan', 'plan']);
$shortDesc = trim((string)($project['description'] ?? ''));
?>

<!-- Structured Data: CreativeWork -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CreativeWork",
  "name": "<?= $e($project['title']) ?>",
  "description": "<?= $e($metaDescription) ?>",
  "url": "<?= $e($canonical) ?>",
  "creator": {
    "@type": "Organization",
    "name": "Desadroid"
  }
}
</script>

<!-- ============ HERO DETAIL PROYEK ============ -->
<section class="hx-page-hero hx-article-hero">
    <div class="hx-blob hx-blob-a" aria-hidden="true"></div>
    <div class="hx-blob hx-blob-b" aria-hidden="true"></div>
    <div class="hx-container hx-article-hero-inner">
        <nav class="hx-crumbs" aria-label="Breadcrumb">
            <a href="<?= $e($b . '/') ?>">Beranda</a><?= $i('chevron', 14) ?>
            <a href="<?= $e($b . '/proyek') ?>">Proyek</a><?= $i('chevron', 14) ?>
            <span>Detail</span>
        </nav>

        <div class="hx-proj-badges-top">
            <?php if (!empty($project['category'])): ?>
            <span class="hx-kicker" style="margin-bottom:0;"><?= $e($project['category']) ?></span>
            <?php endif; ?>
            <span class="hx-proj-pill hx-proj-pill-<?= $status[1] ?>"><?= $status[0] ?> (<?= $progress ?>%)</span>
            <?php if (!$hasDirectLink): ?>
            <span class="hx-proj-pill hx-proj-pill-private"><?= $i('lock', 13) ?><span>Tanpa Tautan Langsung (Privat)</span></span>
            <?php endif; ?>
        </div>

        <h1 style="margin-top:.85rem;"><?= $e($project['title']) ?></h1>

        <?php if ($shortDesc !== ''): ?>
        <p class="hx-lead" style="margin-bottom:1.25rem;"><?= $e($shortDesc) ?></p>
        <?php endif; ?>

        <div class="hx-article-meta-bar">
            <?php if (!empty($project['client_name'])): ?>
            <span><?= $i('users', 16) ?>Klien: <?= $e($project['client_name']) ?></span>
            <span class="hx-dot"></span>
            <?php endif; ?>
            <span><?= $i('calendar', 16) ?><?= date('M Y', strtotime($project['created_at'] ?? 'now')) ?></span>
            <span class="hx-dot"></span>
            <span><?= $hasDirectLink ? $i('globe', 16) . 'Akses Live Tersedia' : $i('lock', 16) . 'Studi Kasus Internal' ?></span>
        </div>

        <div class="hx-cta-row" style="margin-top:1.5rem;">
            <?php if ($hasDirectLink): ?>
                <a href="<?= $e($project['link']) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-primary">
                    <span>Kunjungi Website / Demo</span><?= $i('external', 17) ?>
                </a>
                <?php if ($hasCodeLink): ?>
                <a href="<?= $e($project['code_link']) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-ghost">
                    <?= $i('code', 17) ?><span>Lihat Repository</span>
                </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?= $e($b . '/kontak') ?>" class="hx-btn hx-btn-primary">
                    <span>Diskusikan Proyek Serupa</span><?= $i('arrow', 17) ?>
                </a>
                <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-ghost">
                    <?= $i('chat', 17) ?><span>Chat via WhatsApp</span>
                </a>
            <?php endif; ?>
        </div>

        <?php if (!empty($heroImg)): ?>
        <div class="hx-article-cover tone-bg-1">
            <img src="<?= $e($heroImg) ?>" alt="<?= $e($project['title']) ?>" onerror="this.parentElement.remove()">
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ PENJELASAN & DETAIL PROYEK ============ -->
<section class="hx-section hx-article-main">
    <div class="hx-container">
        <div class="hx-article-layout">
            <article class="hx-article-prose-wrap" data-reveal>
                <div class="hx-share-bar">
                    <span class="hx-share-label">Penjelasan Lengkap Proyek</span>
                    <button type="button" class="hx-share-btn" onclick="copyProjectLink()" title="Salin tautan halaman" aria-label="Salin tautan halaman" style="width:auto;padding:0 .9rem;gap:.45rem;font:600 .84rem/1 var(--hx-font-head);">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <span>Salin Link</span>
                    </button>
                </div>

                <!-- Penjelasan Studi Kasus -->
                <div class="hx-prose">
                    <?php if ($detailsHtml !== ''): ?>
                        <?= $detailsHtml ?>
                    <?php elseif ($shortDesc !== ''): ?>
                        <p><?= nl2br($e($shortDesc)) ?></p>
                    <?php else: ?>
                        <p>Sistem ini dirancang dan dibangun oleh tim Desadroid dengan fokus pada kemudahan penggunaan, performa yang stabil, serta keamanan data sesuai kebutuhan bisnis klien.</p>
                    <?php endif; ?>
                </div>

                <!-- Fitur Utama -->
                <?php if (!empty($featuresList)): ?>
                <div class="hx-proj-features">
                    <h3><?= $i('check', 18) ?><span>Fitur &amp; Modul Utama yang Dibangun</span></h3>
                    <ul>
                        <?php foreach ($featuresList as $feat): ?>
                        <li><?= $i('check', 16) ?><span><?= $e($feat) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Box Akses Direct atau Mode Privat -->
                <?php if ($hasDirectLink): ?>
                <div class="hx-proj-direct-box">
                    <div>
                        <span class="hx-read-also-label">Tautan Direct Website / Aplikasi</span>
                        <h4>Ingin melihat sistemnya berjalan secara langsung?</h4>
                        <p>Klik tombol di samping untuk membuka aplikasi atau website proyek ini di tab baru.</p>
                    </div>
                    <div class="hx-proj-direct-actions">
                        <a href="<?= $e($project['link']) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-primary hx-btn-sm">
                            <span>Buka Live Preview</span><?= $i('external', 16) ?>
                        </a>
                        <?php if ($hasCodeLink): ?>
                        <a href="<?= $e($project['code_link']) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-ghost hx-btn-sm">
                            <?= $i('code', 16) ?><span>Source / Docs</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="hx-proj-privacy-box">
                    <span class="hx-tile tone-0"><?= $i('lock', 22) ?></span>
                    <div>
                        <span class="hx-read-also-label">Privasi &amp; Keamanan Klien</span>
                        <h4>Proyek Privat — Tautan Langsung Tidak Ditampilkan</h4>
                        <p>Sesuai kebijakan privasi dan kebutuhan internal klien, proyek ini sengaja ditampilkan tanpa tombol direct URL ke aplikasi aslinya. Jika Anda ingin melihat demo terpisah atau membangun sistem dengan alur serupa, tim kami siap berdiskusi langsung dengan Anda.</p>
                        <div style="display:flex;flex-wrap:wrap;gap:.65rem;margin-top:1rem;">
                            <a href="<?= $e($b . '/kontak') ?>" class="hx-btn hx-btn-primary hx-btn-sm"><span>Minta Penjelasan / Demo Privat</span><?= $i('arrow', 15) ?></a>
                            <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-ghost hx-btn-sm"><?= $i('chat', 15) ?><span>Tanya via WhatsApp</span></a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </article>

            <!-- Sidebar -->
            <aside class="hx-article-sidebar">
                <div class="hx-sidebar-card" data-reveal>
                    <h4><?= $i('monitor', 18) ?><span>Ringkasan Proyek</span></h4>
                    <dl class="hx-proj-meta-list">
                        <?php if (!empty($project['category'])): ?>
                        <div><dt>Kategori</dt><dd><?= $e($project['category']) ?></dd></div>
                        <?php endif; ?>
                        <?php if (!empty($project['client_name'])): ?>
                        <div><dt>Klien / Sektor</dt><dd><?= $e($project['client_name']) ?></dd></div>
                        <?php endif; ?>
                        <div><dt>Status</dt><dd><?= $status[0] ?></dd></div>
                        <div><dt>Akses Publik</dt><dd><?= $hasDirectLink ? 'Dengan Direct Link' : 'Privat (Tanpa Direct)' ?></dd></div>
                    </dl>
                    <div class="hx-progress" style="margin-top:1rem;" role="img" aria-label="Progres <?= $progress ?> persen">
                        <div class="hx-progress-meta"><span>Progres pengerjaan</span><strong><?= $progress ?>%</strong></div>
                        <div class="hx-progress-bar"><span style="width:<?= $progress ?>%"></span></div>
                    </div>
                </div>

                <?php if (!empty($techList)): ?>
                <div class="hx-sidebar-card" data-reveal>
                    <h4><?= $i('code', 18) ?><span>Teknologi Digunakan</span></h4>
                    <div class="hx-tags" style="margin-top:0;padding-top:0;border-top:none;">
                        <?php foreach ($techList as $tech): ?>
                        <span class="hx-tag" style="background:#fff;"><?= $e($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($related)): ?>
                <div class="hx-sidebar-card" data-reveal>
                    <h4><?= $i('zap', 18) ?><span>Proyek Lainnya</span></h4>
                    <div class="hx-sidebar-articles">
                        <?php foreach ($related as $idx => $rp): ?>
                        <a href="<?= $e($b . '/proyek/' . rawurlencode($rp['slug'])) ?>" class="hx-sidebar-item">
                            <span class="hx-sidebar-num"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <span><?= $e($rp['title']) ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="hx-sidebar-cta" data-reveal>
                    <strong>Tertarik membuat sistem seperti ini?</strong>
                    <p>Konsultasikan kebutuhan bisnis Anda secara gratis bersama tim Desadroid.</p>
                    <a href="<?= $e($waLink) ?>" target="_blank" rel="noopener" class="hx-btn hx-btn-light hx-btn-sm">
                        <?= $i('chat', 16) ?><span>Chat WhatsApp</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php if (!empty($related)): ?>
<section class="hx-section hx-articles">
    <div class="hx-container">
        <div class="hx-head hx-head-row" data-reveal>
            <div>
                <span class="hx-kicker">Portofolio lainnya</span>
                <h2>Proyek lain yang mungkin relevan</h2>
            </div>
            <a href="<?= $e($b . '/proyek') ?>" class="hx-link">Lihat semua proyek <?= $i('arrow', 16) ?></a>
        </div>
        <div class="hx-project-grid<?= count($related) === 1 ? ' hx-grid-single' : (count($related) === 2 ? ' hx-grid-2' : '') ?>">
            <?php foreach ($related as $ri => $rp):
                $rpUrl = $b . '/proyek/' . rawurlencode($rp['slug']);
                $rpImg = !empty($rp['image_url']) ? $assetUrl($rp['image_url']) : '';
                $rpProg = isset($rp['progress']) ? max(0, min(100, (int)$rp['progress'])) : 0;
                $rpStat = $rpProg >= 100 ? ['Selesai', 'done'] : ($rpProg > 0 ? ['Berjalan', 'progress'] : ['Direncanakan', 'plan']);
                $rpDirect = \App\Models\Project::canShowDirectLink($rp);
            ?>
            <article class="hx-project" data-reveal>
                <a href="<?= $e($rpUrl) ?>" class="hx-project-thumb tone-bg-<?= ($ri + 1) % 3 ?>">
                    <span class="hx-thumb-mark" aria-hidden="true"><?= $i('monitor', 36) ?></span>
                    <?php if ($rpImg): ?>
                    <img src="<?= $e($rpImg) ?>" alt="<?= $e($rp['title']) ?>" loading="lazy" onerror="this.remove()">
                    <?php endif; ?>
                    <?php if (!empty($rp['category'])): ?><span class="hx-badge"><?= $e($rp['category']) ?></span><?php endif; ?>
                    <span class="hx-status hx-status-<?= $rpStat[1] ?>"><?= $rpStat[0] ?></span>
                </a>
                <div class="hx-project-body">
                    <h3><a href="<?= $e($rpUrl) ?>"><?= $e($rp['title']) ?></a></h3>
                    <p><?= $e(mb_strimwidth(strip_tags((string)($rp['description'] ?? '')), 0, 110, '…')) ?></p>
                    <div class="hx-project-actions">
                        <a href="<?= $e($rpUrl) ?>" class="hx-link hx-link-sm">Lihat detail <?= $i('arrow', 14) ?></a>
                        <?php if ($rpDirect): ?>
                        <a href="<?= $e($rp['link']) ?>" target="_blank" rel="noopener" class="hx-icon-btn" title="Kunjungi website" aria-label="Kunjungi website proyek"><?= $i('external', 16) ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $ctaBand('Punya rencana proyek digital untuk bisnismu?', 'Diskusikan bersama kami dari nol hingga siap digunakan, dengan keamanan dan kualitas kode yang terjaga.', 'Mulai Konsultasi Gratis') ?>

<script>
function copyProjectLink() {
    navigator.clipboard.writeText(window.location.href).then(function(){
        const toast = document.createElement('div');
        toast.className = 'hx-toast';
        toast.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Tautan proyek berhasil disalin!';
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    });
}
</script>
