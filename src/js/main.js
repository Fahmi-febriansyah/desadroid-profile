/* ── Desadroid Premium JS (Light + Dark Tactile Theme) ── */
(function(){
'use strict';

/* ── Theme Switcher (Bright Light Mode <-> Obsidian Dark Mode) ── */
const rootHtml = document.documentElement;
const themeToggleBtn = document.getElementById('themeToggle');
const themeToggleLbl = document.getElementById('themeToggleLabel');
const syncThemeUi = (mode) => {
    rootHtml.setAttribute('data-theme', mode);
    if (themeToggleLbl) {
        themeToggleLbl.textContent = (mode === 'dark') ? 'Light' : 'Dark';
    }
    if (themeToggleBtn) {
        themeToggleBtn.setAttribute('aria-pressed', mode === 'dark' ? 'true' : 'false');
    }
};
const initTheme = () => {
    let saved = 'light';
    try {
        const ls = localStorage.getItem('desadroid_theme');
        if (ls === 'dark' || ls === 'light') saved = ls;
    } catch (e) {}
    syncThemeUi(saved);
};
initTheme();
if (themeToggleBtn) {
    themeToggleBtn.addEventListener('click', () => {
        const cur = rootHtml.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        const next = cur === 'dark' ? 'light' : 'dark';
        syncThemeUi(next);
        try { localStorage.setItem('desadroid_theme', next); } catch (e) {}
    });
}

/* ── Top Scroll Progress Bar & Back to Top ── */
const progressBar = document.querySelector('#hxScrollProgress > span');
const backTopBtn = document.getElementById('hxBackTop');
const updateScrollChrome = () => {
    const docEl = document.documentElement;
    const maxScroll = Math.max(1, docEl.scrollHeight - window.innerHeight);
    const ratio = Math.min(1, Math.max(0, window.scrollY / maxScroll));
    if (progressBar) {
        progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
    }
    if (backTopBtn) {
        backTopBtn.classList.toggle('is-visible', window.scrollY > 420);
    }
};
window.addEventListener('scroll', updateScrollChrome, { passive: true });
window.addEventListener('load', updateScrollChrome);
if (backTopBtn) {
    backTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* ── Interactive Before/After Showcase (Empathy Section) ── */
const compareBox = document.getElementById('hxCompareBox');
if (compareBox) {
    const scenarios = [
        {
            tag: 'KASUS 01 · MANAJEMEN DATA',
            before: {
                metricLabel: 'REKAP HARIAN MANUAL',
                metricVal: '2–3 Jam / Hari',
                state: 'RAWAN SELISIH',
                title: 'Data tersebar di chat WA, nota kertas, dan file terpisah',
                desc: 'Tim admin harus mencocokkan stok dan transaksi secara manual setiap sore; laporan terlambat dan sering terjadi salah hitung.'
            },
            after: {
                metricLabel: 'SINKRONISASI DASHBOARD',
                metricVal: 'Real-time (< 2 dtk)',
                state: 'TERINTEGRASI',
                title: 'Satu dashboard untuk stok, transaksi, dan pelanggan',
                desc: 'Semua data tercatat otomatis di satu tempat, minim human-error, dan bisa dipantau kapan saja dari laptop maupun HP.'
            }
        },
        {
            tag: 'KASUS 02 · PERTUMBUHAN & SEO',
            before: {
                metricLabel: 'VISIBILITAS PENCARIAN',
                metricVal: 'Sulit Ditemukan',
                state: 'TERTINGGAL',
                title: 'Calon pelanggan lari ke kompetitor karena info tidak jelas',
                desc: 'Hanya mengandalkan bio media sosial atau link berantakan; calon klien ragu karena tidak ada profil resmi yang meyakinkan.'
            },
            after: {
                metricLabel: 'PERFORMA & STRUKTUR SEO',
                metricVal: '95+ Core Web Vitals',
                state: 'SIAP DITEMUKAN',
                title: 'Website cepat, modern, dan teroptimasi di Google',
                desc: 'Dilengkapi struktur Schema.org, CTA WhatsApp langsung, dan portofolio jelas agar calon klien cepat percaya dan langsung menghubungi.'
            }
        },
        {
            tag: 'KASUS 03 · DUKUNGAN TEKNIS',
            before: {
                metricLabel: 'ALUR KOMUNIKASI',
                metricVal: 'Penuh Istilah Rumit',
                state: 'BINGUNG MULAI',
                title: 'Takut salah ambil keputusan karena penjelasan terlalu teknis',
                desc: 'Vendor sebelumnya langsung bicara server, API, atau framework tanpa memahami operasional harian bisnis Anda.'
            },
            after: {
                metricLabel: 'PENDAMPINGAN PARTNER',
                metricVal: 'Bahasa Manusiawi',
                state: 'TERDAMPINGI',
                title: 'Ngobrol santai dulu, baru kami terjemahkan ke teknologi',
                desc: 'Progres transparan per tahap, dokumentasi jelas, pelatihan tim, serta garansi pemeliharaan setelah sistem diluncurkan.'
            }
        }
    ];

    let curMode = 'after';
    let curCase = 0;

    const elTag   = document.getElementById('hxCompareTag');
    const elMLbl  = document.getElementById('hxMetricLabel');
    const elMVal  = document.getElementById('hxMetricVal');
    const elState = document.getElementById('hxCompareState');
    const elTitle = document.getElementById('hxCompareTitle');
    const elDesc  = document.getElementById('hxCompareDesc');
    const painCards = document.querySelectorAll('.hx-pain[data-pain-index]');
    const swBtns    = compareBox.querySelectorAll('[data-compare-mode]');

    const renderCompare = () => {
        const sc = scenarios[curCase] || scenarios[0];
        const d  = sc[curMode];
        compareBox.setAttribute('data-mode', curMode);
        if (elTag)   elTag.textContent   = sc.tag;
        if (elMLbl)  elMLbl.textContent  = d.metricLabel;
        if (elMVal)  elMVal.textContent  = d.metricVal;
        if (elState) elState.textContent = d.state;
        if (elTitle) elTitle.textContent = d.title;
        if (elDesc)  elDesc.textContent  = d.desc;

        swBtns.forEach((b) => {
            const active = b.getAttribute('data-compare-mode') === curMode;
            b.classList.toggle('is-active', active);
            b.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        painCards.forEach((card) => {
            card.classList.toggle('is-selected', Number(card.getAttribute('data-pain-index')) === curCase);
        });
    };

    swBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            curMode = btn.getAttribute('data-compare-mode') === 'before' ? 'before' : 'after';
            renderCompare();
        });
    });

    painCards.forEach((card) => {
        const pick = () => {
            curCase = Number(card.getAttribute('data-pain-index')) || 0;
            renderCompare();
        };
        card.addEventListener('click', pick);
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                pick();
            }
        });
    });

    renderCompare();
}

/* ── Scroll Reveal (replaces AOS) ── */
const revealEls = document.querySelectorAll('[data-reveal]');
const revealNow = (el) => {
    if (el.classList.contains('revealed')) return;
    const d = el.dataset.revealDelay || 0;
    setTimeout(() => el.classList.add('revealed'), Number(d));
};
const revealObs = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
        if (e.isIntersecting) {
            revealNow(e.target);
            revealObs.unobserve(e.target);
        }
    });
}, { threshold: 0.01, rootMargin: '0px 0px 80px 0px' });
revealEls.forEach(el => revealObs.observe(el));

// Pastikan elemen di atas / dalam viewport saat load atau fast-scroll tidak pernah tertahan tersembunyi
const checkVisibleReveals = () => {
    const vh = window.innerHeight || document.documentElement.clientHeight;
    revealEls.forEach(el => {
        if (el.classList.contains('revealed')) return;
        const rect = el.getBoundingClientRect();
        if (rect.top < vh + 100) {
            revealNow(el);
            revealObs.unobserve(el);
        }
    });
};
window.addEventListener('scroll', checkVisibleReveals, { passive: true });
window.addEventListener('load', checkVisibleReveals);
setTimeout(checkVisibleReveals, 300);

/* ── Staggered cards ── */
document.querySelectorAll('.card, .project, .project-card, .blog-card, .testimonial-card, .step, .stat, .related-card, .articles article').forEach((c,i)=>{
    c.setAttribute('data-reveal','');
    c.dataset.revealDelay = i * 80;
    revealObs.observe(c);
});

/* ── Navbar scroll effect ── */
const nav = document.querySelector('.navbar');
if(nav){
    let last=0;
    window.addEventListener('scroll',()=>{
        const y=window.scrollY;
        nav.classList.toggle('scrolled', y>40);
        nav.classList.toggle('nav-hidden', y>last && y>100);
        last=y;
    },{passive:true});
}

/* ── Mobile nav toggle ── */
const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');
if(menuToggle && navLinks){
    menuToggle.addEventListener('click',()=>{
        navLinks.classList.toggle('open');
        menuToggle.classList.toggle('active');
    });
    navLinks.querySelectorAll('a').forEach(link=>{
        link.addEventListener('click',()=>{
            navLinks.classList.remove('open');
            menuToggle.classList.remove('active');
        });
    });
    document.addEventListener('click',(e)=>{
        if(!e.target.closest('.navbar')){
            navLinks.classList.remove('open');
            menuToggle.classList.remove('active');
        }
    });
}

/* ── Smooth scroll for anchors ── */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
    a.addEventListener('click',(e)=>{
        const t=document.querySelector(a.getAttribute('href'));
        if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'});}
    });
});

/* ── Counter animation ── */
const counters = document.querySelectorAll('.stat h3, .hx-stats dt[data-count]');
const counterObs = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
        if(!e.isIntersecting) return;
        const el=e.target;
        if (el.dataset.count) {
            const targetNum = parseInt(el.dataset.count, 10);
            const suffix = el.dataset.suffix || '';
            if (!isNaN(targetNum)) {
                let cur = 0;
                const step = Math.max(1, Math.ceil(targetNum / 28));
                const timer = setInterval(() => {
                    cur += step;
                    if (cur >= targetNum) { cur = targetNum; clearInterval(timer); }
                    el.innerHTML = cur + (suffix ? '<sup>' + suffix + '</sup>' : '');
                }, 28);
            }
            counterObs.unobserve(el);
            return;
        }
        const raw=el.textContent.trim(), num=parseInt(raw, 10);
        if(isNaN(num)){counterObs.unobserve(el);return;}
        const suffix=raw.replace(String(num),'');
        let cur=0; const step=Math.max(1,Math.floor(num/40));
        const timer=setInterval(()=>{
            cur+=step; if(cur>=num){cur=num;clearInterval(timer);}
            el.textContent=cur+suffix;
        },30);
        counterObs.unobserve(el);
    });
},{threshold:0.35});
counters.forEach(c=>counterObs.observe(c));

/* ── Typing effect for hero ── */
const heroH1 = document.querySelector('.hero h1');
if(heroH1){
    const text=heroH1.textContent;
    heroH1.textContent='';
    heroH1.style.borderRight='2px solid rgba(255,255,255,.7)';
    let i=0;
    const type=()=>{
        if(i<text.length){heroH1.textContent+=text[i];i++;setTimeout(type,28);}
        else{setTimeout(()=>{heroH1.style.borderRight='none';},1200);}
    };
    setTimeout(type,400);
}

/* ── Parallax hero ── */
const hero = document.querySelector('.hero');
if(hero){
    window.addEventListener('scroll',()=>{
        const y=window.scrollY;
        if(y<window.innerHeight){
            hero.style.setProperty('--parallax', y*0.3+'px');
        }
    },{passive:true});
}

/* ── FAQ Accordion ── */
document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const item = button.closest('.faq-item');
        const isActive = item.classList.contains('active');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
        if (!isActive) {
            item.classList.add('active');
        }
    });
});

/* ── Interactive Services Stage (#hxServiceShowcase) ── */
const svcShowcase = document.getElementById('hxServiceShowcase');
if (svcShowcase) {
    const tabs = svcShowcase.querySelectorAll('.hx-svc-tab[data-svc-index]');
    const panels = svcShowcase.querySelectorAll('.hx-svc-panel[data-svc-panel]');
    const activateSvc = (idx) => {
        tabs.forEach((t) => {
            const on = Number(t.getAttribute('data-svc-index')) === idx;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach((p) => {
            const on = Number(p.getAttribute('data-svc-panel')) === idx;
            p.classList.toggle('is-active', on);
        });
    };
    tabs.forEach((t) => {
        t.addEventListener('click', () => {
            activateSvc(Number(t.getAttribute('data-svc-index')) || 0);
        });
    });
}

/* ── Animated Partnership Arena (#hxWhyGrid) ── */
const whyGrid = document.getElementById('hxWhyGrid');
if (whyGrid) {
    const whyCards = Array.from(whyGrid.querySelectorAll('.hx-why-card'));
    let spotIdx = 0;
    let paused = false;

    const setSpot = (idx) => {
        whyCards.forEach((c, ci) => c.classList.toggle('is-spot', ci === idx));
    };

    whyCards.forEach((card, idx) => {
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            const x = ((e.clientX - r.left) / Math.max(1, r.width)) * 100;
            const y = ((e.clientY - r.top) / Math.max(1, r.height)) * 100;
            card.style.setProperty('--mx', x.toFixed(1) + '%');
            card.style.setProperty('--my', y.toFixed(1) + '%');
        });
        card.addEventListener('mouseenter', () => {
            paused = true;
            spotIdx = idx;
            setSpot(idx);
        });
        card.addEventListener('mouseleave', () => {
            paused = false;
        });
    });

    if (whyCards.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(() => {
            if (paused) return;
            spotIdx = (spotIdx + 1) % whyCards.length;
            setSpot(spotIdx);
        }, 3400);
    }
}

})();