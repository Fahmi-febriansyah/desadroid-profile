<?php
/**
 * Master Layout for Desadroid
 * Variables available:
 * - $content: rendered view content
 * - $pageTitle, $metaDescription, $metaKeywords, $metaImage, $canonical, $metaRobots, $ogType
 * - $baseDir, $baseDirUrl, $csrf_token, $assetUrl
 */

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if (empty($pageTitle)) {
    $pageTitle = 'Desadroid — IT Consultant Bogor & Jasa Pembuatan Website Profesional';
}

if (empty($metaDescription)) {
    $metaDescription = 'Desadroid — IT Consultant Bogor dan jasa pembuatan website modern, aplikasi mobile Android/iOS, UI/UX, sistem custom, hingga solusi IoT untuk UMKM & perusahaan di Bogor dan Jabodetabek.';
}

if (empty($metaKeywords)) {
    $metaKeywords = 'it consultant bogor, jasa pembuatan website bogor, jasa pembuatan web bogor, konsultan it bogor, web developer bogor, software house bogor, jasa bikin website bogor, jasa pembuatan aplikasi bogor, solusi iot bogor, it consultant jabodetabek, desadroid';
}

if (empty($canonical)) {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $canonical = $scheme . '://' . $host . $requestUri;
}

if (!empty($metaImage)) {
    if (strpos($metaImage, 'http') === 0) {
        $fullMetaImage = $metaImage;
    } else {
        $imgPath = \App\Core\View::asset($metaImage);
        $fullMetaImage = $scheme . '://' . $host . $imgPath;
    }
} else {
    $fullMetaImage = $scheme . '://' . $host . ($baseDirUrl ?: '') . '/src/img/DESADROID.jpg';
}

$robotsContent = $metaRobots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$rootPath = dirname(__DIR__, 2);
$cssPath = $rootPath . '/src/css/style.css';
$cssVersion = file_exists($cssPath) ? filemtime($cssPath) : '1.0';
$jsPath = $rootPath . '/src/js/main.js';
$jsVersion = file_exists($jsPath) ? filemtime($jsPath) : '1.0';
$iconPath = htmlspecialchars(($baseDirUrl ?: '') . '/src/icon/icon.png');

// Tema v2 berlaku untuk semua halaman publik (bisa dioverride per-halaman)
$bodyClass = $bodyClass ?? 'home-v2';
$extraCss = $extraCss ?? ['src/css/home.css'];

// Penanda menu aktif
$rawReqPath = trim(rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)), '/');
$rawBasePath = trim((string)($baseDir ?? ''), '/');
$relPath = $rawReqPath;
if ($rawBasePath !== '' && stripos($relPath, $rawBasePath) === 0) {
    $relPath = trim(substr($relPath, strlen($rawBasePath)), '/');
}
$navIs = function (string $slug) use ($relPath): string {
    if ($slug === '') {
        return $relPath === '' ? ' class="active" aria-current="page"' : '';
    }
    return preg_match('#^' . preg_quote($slug, '#') . '(/|$)#', $relPath) ? ' class="active" aria-current="page"' : '';
};
?>
<!DOCTYPE html>
<html lang="id" data-theme="light" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <script>(function(){try{var t=localStorage.getItem('desadroid_theme');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();</script>

    <!-- Primary SEO Meta Tags -->
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKeywords) ?>">
    <meta name="author" content="Desadroid IT Consultant">
    <meta name="publisher" content="Desadroid">
    <meta name="theme-color" content="#fbf8f2" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#080a0f" media="(prefers-color-scheme: dark)">
    <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
    <link rel="alternate" hreflang="id-ID" href="<?= htmlspecialchars($canonical) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($canonical) ?>">

    <!-- Search Bot Directives -->
    <meta name="google-site-verification" content="EXq0tRobUL_0MB3DIpT2t3Zmn3PkQ2GKlzfpuo7HGLw">
    <meta name="robots" content="<?= htmlspecialchars($robotsContent) ?>">
    <meta name="googlebot" content="<?= htmlspecialchars($robotsContent) ?>">
    <meta name="bingbot" content="<?= htmlspecialchars($robotsContent) ?>">

    <!-- Regional & Local SEO Tags (Bogor, Jawa Barat) -->
    <meta name="geo.region" content="ID-JB">
    <meta name="geo.placename" content="Bogor">
    <meta name="geo.position" content="-6.38738;106.93634">
    <meta name="ICBM" content="-6.38738, 106.93634">

    <!-- Open Graph / Facebook -->
    <meta property="og:site_name" content="Desadroid">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
    <meta property="og:type" content="<?= htmlspecialchars($ogType ?? 'website') ?>">
    <meta property="og:locale" content="id_ID">
    <?php if (!empty($fullMetaImage)): ?>
    <meta property="og:image" content="<?= htmlspecialchars($fullMetaImage) ?>">
    <meta property="og:image:alt" content="<?= htmlspecialchars($pageTitle) ?>">
    <?php if (strpos($fullMetaImage, 'https') === 0): ?>
    <meta property="og:image:secure_url" content="<?= htmlspecialchars($fullMetaImage) ?>">
    <?php endif; ?>
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($metaDescription) ?>">
    <meta name="twitter:url" content="<?= htmlspecialchars($canonical) ?>">
    <?php if (!empty($fullMetaImage)): ?>
    <meta name="twitter:image" content="<?= htmlspecialchars($fullMetaImage) ?>">
    <meta name="twitter:image:alt" content="<?= htmlspecialchars($pageTitle) ?>">
    <?php endif; ?>

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="<?= $iconPath ?>">
    <link rel="shortcut icon" href="<?= $iconPath ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= $iconPath ?>">

    <!-- Performance: Preconnect & Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//embed.tawk.to">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800;900&family=IBM+Plex+Mono:wght@400;500;600&family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/src/css/style.css?v=' . $cssVersion) ?>">
    <?php foreach ((array)($extraCss ?? []) as $extraCssFile):
        $extraCssPath = $rootPath . '/' . ltrim($extraCssFile, '/');
        $extraCssVer = file_exists($extraCssPath) ? filemtime($extraCssPath) : '1.0'; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/' . ltrim($extraCssFile, '/') . '?v=' . $extraCssVer) ?>">
    <?php endforeach; ?>

    <!-- Structured Data: Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": ["ProfessionalService", "LocalBusiness", "Organization"],
          "@id": "https://desadroid.com/#organization",
          "name": "Desadroid",
          "alternateName": [
            "Desadroid IT Consultant",
            "Desadroid IT Consultant Bogor",
            "Desadroid Jasa Pembuatan Website Bogor",
            "Desadroid Web Development Bogor"
          ],
          "slogan": "Ngobrol dulu, ngoding kemudian — Solusi IT & Web Profesional untuk Bisnis.",
          "url": "https://desadroid.com/",
          "logo": "https://desadroid.com/src/icon/icon.png",
          "image": "https://desadroid.com/src/img/DESADROID.jpg",
          "description": "IT Consultant Bogor dan penyedia jasa pembuatan website modern, sistem informasi custom, aplikasi mobile Android/iOS, UI/UX, serta solusi IoT scalable untuk UMKM hingga perusahaan.",
          "telephone": "+6285183252240",
          "email": "consulting@desadroid.com",
          "priceRange": "$$",
          "knowsAbout": [
            "IT Consulting",
            "Jasa Pembuatan Website",
            "Web Application Development",
            "Mobile App Development",
            "UI/UX Design",
            "E-Commerce Development",
            "Internet of Things (IoT)",
            "Technical SEO"
          ],
          "areaServed": [
            {"@type": "City", "name": "Bogor"},
            {"@type": "AdministrativeArea", "name": "Kabupaten Bogor"},
            {"@type": "City", "name": "Depok"},
            {"@type": "City", "name": "Jakarta"},
            {"@type": "Country", "name": "Indonesia"}
          ],
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+6285183252240",
            "contactType": "customer service",
            "email": "consulting@desadroid.com",
            "areaServed": "ID",
            "availableLanguage": ["Indonesian", "English"]
          },
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Cikeas Udik",
            "addressLocality": "Bogor",
            "addressRegion": "Jawa Barat",
            "postalCode": "16966",
            "addressCountry": "ID"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": -6.38738,
            "longitude": 106.93634
          },
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
              "opens": "09:00",
              "closes": "18:00"
            }
          ],
          "sameAs": [
            "https://github.com/Fahmi-febriansyah",
            "https://www.linkedin.com/in/fahmifebriansyah/",
            "https://www.instagram.com/desadroiditconsultant/"
          ],
          "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Layanan IT & Web Development Desadroid Bogor",
            "itemListElement": [
              {
                "@type": "Offer",
                "itemOffered": {
                  "@type": "Service",
                  "name": "IT Consultant Bogor",
                  "description": "Layanan konsultasi arsitektur IT, audit sistem, dan perencanaan transformasi digital bisnis terpercaya di Bogor."
                }
              },
              {
                "@type": "Offer",
                "itemOffered": {
                  "@type": "Service",
                  "name": "Jasa Pembuatan Web Bogor",
                  "description": "Jasa pembuatan website modern, company profile, web app scalable, dan sistem e-commerce responsif di Bogor."
                }
              },
              {
                "@type": "Offer",
                "itemOffered": {
                  "@type": "Service",
                  "name": "Pengembangan Aplikasi Mobile",
                  "description": "Pembuatan aplikasi Android dan iOS native maupun cross-platform dengan kinerja optimal dan UX intuitif."
                }
              },
              {
                "@type": "Offer",
                "itemOffered": {
                  "@type": "Service",
                  "name": "Solusi IoT & Monitoring",
                  "description": "Pengembangan sistem Internet of Things: integrasi sensor dan mikrokontroler, dashboard monitoring real-time, serta notifikasi otomatis."
                }
              },
              {
                "@type": "Offer",
                "itemOffered": {
                  "@type": "Service",
                  "name": "UI/UX & Desain Sistem Digital",
                  "description": "Perancangan antarmuka pengguna (UI/UX) berbasis riset mendalam untuk memaksimalkan konversi bisnis."
                }
              }
            ]
          }
        },
        {
          "@type": "WebSite",
          "@id": "https://desadroid.com/#website",
          "url": "https://desadroid.com/",
          "name": "Desadroid",
          "publisher": {
            "@id": "https://desadroid.com/#organization"
          },
          "inLanguage": "id-ID"
        }
      ]
    }
    </script>
</head>
<body class="<?= htmlspecialchars($bodyClass ?? '') ?>">
    <div class="hx-grain" aria-hidden="true"></div>
    <div class="hx-scroll-progress" id="hxScrollProgress" aria-hidden="true"><span></span></div>

    <!-- Navbar Header -->
    <header class="navbar">
        <div class="container">
            <div class="logo"><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/') ?>" aria-label="Desadroid — Beranda"><img class="logo-mark" src="<?= $iconPath ?>" alt="" width="36" height="36"><span class="logo-text">desa<b>droid</b></span></a></div>
            <nav class="nav-links">
                <a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/') ?>"<?= $navIs('') ?>>Beranda</a>
                <a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/tentang') ?>"<?= $navIs('tentang') ?>>Tentang</a>
                <a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/layanan') ?>"<?= $navIs('layanan') ?>>Layanan</a>
                <a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/proyek') ?>"<?= $navIs('proyek') ?>>Proyek</a>
                <a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/artikel') ?>"<?= $navIs('artikel') ?>>Artikel</a>
                <a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/kontak') ?>"<?= $navIs('kontak') ?>>Kontak</a>
            </nav>
            <div class="hx-nav-actions">
                <button type="button" class="hx-theme-toggle" id="themeToggle" aria-label="Ubah mode terang / gelap" title="Ubah Mode Terang / Gelap">
                    <svg class="hx-theme-ico hx-ico-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="hx-theme-ico hx-ico-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                    <span class="hx-theme-label" id="themeToggleLabel">Dark</span>
                </button>
                <a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/kontak') ?>" class="btn primary hire-btn">Hubungi Kami</a>
                <button class="menu-toggle" aria-label="Buka menu"><span></span><span></span><span></span></button>
            </div>
        </div>
    </header>

    <!-- Main Dynamic Content -->
    <main>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="footer" data-reveal>
        <div class="footer-glow"></div>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section about">
                    <div class="logo mb-2" style="font-size: 1.5rem;"><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/') ?>" aria-label="Desadroid — Beranda"><img class="logo-mark" src="<?= $iconPath ?>" alt="" width="34" height="34"><span class="logo-text">desa<b>droid</b></span></a></div>
                    <p>Studio Teknologi &amp; IT Consultant profesional berbasis di Bogor. Kami merancang website modern, aplikasi mobile berkinerja tinggi, solusi IoT, dan sistem kustom untuk bisnismu.</p>
                    <div class="social">
                        <a href="https://github.com/Fahmi-febriansyah" aria-label="GitHub Desadroid" title="GitHub" class="social-link" target="_blank" rel="noopener">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.7-3.87-1.54-3.87-1.54-.52-1.33-1.28-1.69-1.28-1.69-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.71 1.26 3.37.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.69 0-1.26.45-2.29 1.19-3.09-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.04 11.04 0 0 1 5.79 0c2.21-1.49 3.18-1.18 3.18-1.18.63 1.59.23 2.76.11 3.05.74.8 1.19 1.83 1.19 3.09 0 4.42-2.69 5.39-5.26 5.68.41.36.78 1.06.78 2.14 0 1.55-.01 2.79-.01 3.17 0 .31.21.67.8.56A11.51 11.51 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5z"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/in/fahmifebriansyah/" aria-label="LinkedIn Desadroid" title="LinkedIn" class="social-link" target="_blank" rel="noopener">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/desadroiditconsultant/" aria-label="Instagram Desadroid" title="Instagram" class="social-link" target="_blank" rel="noopener">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                    </div>
                </div>
                <div class="footer-section">
                    <h5>Perusahaan</h5>
                    <ul>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/tentang') ?>">Tentang Kami</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/proyek') ?>">Portofolio Proyek</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/artikel') ?>">Blog &amp; Insight</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/kontak') ?>">Hubungi Kami</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/privacy') ?>">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h5>Layanan Unggulan</h5>
                    <ul>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/layanan') ?>">Jasa Pembuatan Website</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/layanan') ?>">Pengembangan Aplikasi Mobile</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/layanan') ?>">Desain UI/UX &amp; Prototyping</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/layanan') ?>">Konsultasi IT &amp; Cloud Architecture</a></li>
                        <li><a href="<?= htmlspecialchars(($baseDirUrl ?: '') . '/layanan') ?>">Solusi IoT &amp; Monitoring</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h5>Lokasi &amp; Kontak</h5>
                    <ul style="color: var(--text2); font-size: 0.92rem; line-height: 1.6;">
                        <li style="margin-bottom: 0.5rem;"><strong style="color: var(--text);">Kantor:</strong> Cikeas Udik, Kabupaten Bogor, Jawa Barat</li>
                        <li style="margin-bottom: 0.5rem;"><strong style="color: var(--text);">Email:</strong> <a href="mailto:consulting@desadroid.com">consulting@desadroid.com</a></li>
                        <li style="margin-bottom: 0.5rem;"><strong style="color: var(--text);">WhatsApp:</strong> <a href="https://wa.me/6285183252240" target="_blank" rel="noopener">+62 851 8325 2240</a></li>
                        <li><strong style="color: var(--text);">Jam Kerja:</strong> Sen - Jum 09:00 - 18:00 WIB</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <div>&copy; 2026 Desadroid. All rights reserved.</div>
                <div>Mitra Inovasi Digital &amp; IT Consultant Bogor, Jawa Barat</div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Pill -->
    <button type="button" class="hx-back-top" id="hxBackTop" aria-label="Kembali ke atas" title="Kembali ke atas">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
        <span>Atas</span>
    </button>

    <!-- Scripts -->
    <script src="<?= htmlspecialchars(($baseDirUrl ?: '') . '/src/js/main.js?v=' . $jsVersion) ?>"></script>

    <!-- Tawk.to Live Chat -->
    <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/69b25f11f2d5f91c395012be/1jjgc6o5n';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
    </script>
</body>
</html>
