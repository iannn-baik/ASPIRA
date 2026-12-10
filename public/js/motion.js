/* ASPIRA — efek bergulir: Lenis (smooth scroll) + GSAP/ScrollTrigger + Motion.
   Tanpa gradasi warna. Dimatikan otomatis bila pengguna memilih "reduce motion". */
(function () {
    if (!window.gsap || !window.Lenis) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) return;

    const { animate, scroll, stagger } = window.Motion || {};
    gsap.registerPlugin(ScrollTrigger);
    document.documentElement.classList.add('motion-on');

    /* ---------- Lenis: smooth scroll, disinkronkan dengan GSAP ---------- */
    const lenis = new Lenis({ duration: 1.15, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(time => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const id = a.getAttribute('href');
            if (id.length < 2) return;
            const target = document.querySelector(id);
            if (!target) return;
            e.preventDefault();
            lenis.scrollTo(target, { offset: -80 });
        });
    });

    /* ---------- Motion: progress bar saat menggulir ---------- */
    const bar = document.getElementById('scrollProgress');
    if (bar && scroll && animate) scroll(animate(bar, { scaleX: [0, 1] }, { ease: 'linear' }));

    /* ---------- Navbar: bayangan + sedikit mengecil setelah digulir ---------- */
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        ScrollTrigger.create({
            start: 40,
            end: 'max',
            onUpdate: self => navbar.classList.toggle('is-scrolled', self.scroll() > 40)
        });
    }

    /* ---------- Intro halaman ---------- */
    const intro = gsap.timeline({ defaults: { ease: 'power3.out' } });
    intro
        .from('.topbar', { yPercent: -100, duration: .5 })
        .from('.navbar', { y: -24, opacity: 0, duration: .6 }, '<.1')
        .from('.hero h1, .page-head h1', { y: 36, opacity: 0, duration: .8 }, '-=.3')
        .from('.hero > .container > p, .page-head p, .page-head .label', { y: 24, opacity: 0, duration: .7, stagger: .08 }, '-=.55')
        .from('.report-box', { y: 60, opacity: 0, duration: .9 }, '-=.6');

    /* Hero: elemen bergeser pelan saat digulir (parallax) */
    const heroC = document.querySelector('.hero .container');
    if (heroC) gsap.to(heroC, { yPercent: -8, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
    const rb = document.querySelector('.report-box');
    if (rb) gsap.to(rb, { y: -30, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });

    /* ---------- Muncul saat digulir (reveal) ---------- */
    const reveal = (sel, vars = {}) => {
        const els = gsap.utils.toArray(sel).filter(el => !el.closest('.hero'));
        if (!els.length) return;
        gsap.set(els, { opacity: 0, y: vars.y ?? 44 });
        ScrollTrigger.batch(els, {
            start: 'top 88%',
            once: true,
            onEnter: batch => gsap.to(batch, { opacity: 1, y: 0, duration: .85, ease: 'power3.out', stagger: .12, overwrite: true })
        });
    };
    reveal('.alur-head, .section > .container > h2, .section-head');
    reveal('.alur-step', { y: 36 });
    reveal('.stat');
    reveal('.panel');
    reveal('.report-card');
    reveal('.faq', { y: 30 });
    reveal('.explore-card');
    reveal('.filter-bar', { y: 24 });
    reveal('.cta .container', { y: 40 });
    reveal('.pagination-wrap, .link-more', { y: 20 });

    gsap.utils.toArray('.alur-arrow').forEach(el => {
        gsap.from(el, { scale: 0, rotate: -90, duration: .5, ease: 'back.out(2)', scrollTrigger: { trigger: el, start: 'top 92%', once: true } });
    });

    /* ---------- Angka menghitung naik ---------- */
    document.querySelectorAll('.stat strong').forEach(el => {
        const raw = el.textContent.trim();
        const n = parseInt(raw.replace(/[^\d]/g, ''), 10);
        if (isNaN(n)) return;
        const obj = { v: 0 };
        ScrollTrigger.create({
            trigger: el, start: 'top 92%', once: true,
            onEnter: () => gsap.to(obj, { v: n, duration: 1.6, ease: 'power2.out', onUpdate: () => { el.textContent = Math.round(obj.v).toLocaleString('id-ID'); } })
        });
    });

    /* ---------- Bar statistik tumbuh ---------- */
    document.querySelectorAll('.bar').forEach(el => {
        gsap.from(el, { width: 0, duration: 1.2, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 95%', once: true } });
    });

    /* ---------- Motion: interaksi hover/tekan ---------- */
    if (animate) {
        const lift = '.report-card, .stat, .alur-step, .panel, .faq, .explore-card';
        document.querySelectorAll(lift).forEach(el => {
            el.addEventListener('mouseenter', () => animate(el, { y: -6 }, { duration: .25, ease: 'easeOut' }));
            el.addEventListener('mouseleave', () => animate(el, { y: 0 }, { duration: .35, ease: 'easeOut' }));
        });
        document.querySelectorAll('.btn, .tab').forEach(el => {
            el.addEventListener('pointerdown', () => animate(el, { scale: .96 }, { duration: .12 }));
            ['pointerup', 'pointerleave'].forEach(ev => el.addEventListener(ev, () => animate(el, { scale: 1 }, { duration: .25, ease: 'easeOut' })));
        });
    }

    window.addEventListener('load', () => ScrollTrigger.refresh());
})();
