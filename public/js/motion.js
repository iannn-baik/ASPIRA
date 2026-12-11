/* ASPIRA: gerak dan gulir halus untuk semua halaman.
   Lenis (gulir), GSAP + ScrollTrigger (masuk/gulir), Motion (hover dan tekan).
   Mati otomatis bila pengguna memilih "reduce motion". */
(function () {
    if (window.__aspiraMotion) return;
    window.__aspiraMotion = true;

    /* Cegah kirim ganda: tombol submit dikunci setelah formulir dikirim. */
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            if (form.dataset.noLock !== undefined) return;
            const btn = form.querySelector('button[type="submit"], button:not([type])');
            if (!btn || btn.disabled) return;
            setTimeout(() => { btn.disabled = true; }, 0);
        });
    });
    window.addEventListener('pageshow', e => {
        if (e.persisted) document.querySelectorAll('form button:disabled').forEach(b => { b.disabled = false; });
    });

    /* Baris tabel admin bisa diklik. */
    document.querySelectorAll('tr[data-href]').forEach(tr => {
        tr.addEventListener('click', e => { if (!e.target.closest('a')) window.location = tr.dataset.href; });
    });

    if (!window.gsap || !window.Lenis || !window.ScrollTrigger) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    gsap.registerPlugin(ScrollTrigger);
    document.documentElement.classList.add('motion-on');
    const $ = s => gsap.utils.toArray(s);
    const has = s => document.querySelector(s);
    const { animate, scroll } = window.Motion || {};

    /* ---------- Lenis, disinkronkan dengan ticker GSAP ---------- */
    const lenis = new Lenis({ duration: 1.2, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true, wheelMultiplier: .9 });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(time => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const id = a.getAttribute('href');
            const target = id.length > 1 && document.querySelector(id);
            if (!target) return;
            e.preventDefault();
            lenis.scrollTo(target, { offset: -90 });
        });
    });

    /* ---------- Garis progres gulir (Motion) ---------- */
    let bar = document.getElementById('scrollProgress');
    if (!bar) { bar = document.createElement('div'); bar.id = 'scrollProgress'; document.body.prepend(bar); }
    if (scroll && animate) scroll(animate(bar, { scaleX: [0, 1] }, { ease: 'linear' }));

    /* ---------- Utilitas ---------- */
    const rise = (targets, vars = {}) => {
        const els = $(targets); if (!els.length) return;
        gsap.set(els, { opacity: 0, y: vars.y ?? 32 });
        ScrollTrigger.batch(els, {
            start: 'top 90%', once: true,
            onEnter: b => gsap.to(b, { opacity: 1, y: 0, duration: .8, ease: 'power3.out', stagger: .1, overwrite: true })
        });
    };
    const countUp = (sel, trigger) => {
        $(sel).forEach(el => {
            const n = parseInt(el.textContent.replace(/[^\d]/g, ''), 10);
            if (isNaN(n) || n === 0) return;
            const o = { v: 0 };
            ScrollTrigger.create({ trigger: el, start: 'top 95%', once: true, onEnter: () => gsap.to(o, { v: n, duration: 1.3, ease: 'power2.out', onUpdate: () => { el.textContent = Math.round(o.v).toLocaleString('id-ID'); } }) });
        });
    };
    const lift = (sel, y = -5) => {
        if (!animate) return;
        document.querySelectorAll(sel).forEach(el => {
            el.addEventListener('mouseenter', () => animate(el, { y }, { duration: .25, ease: 'easeOut' }));
            el.addEventListener('mouseleave', () => animate(el, { y: 0 }, { duration: .35, ease: 'easeOut' }));
        });
    };

    /* ---------- Tombol: umpan balik tekan di semua halaman ---------- */
    if (animate) {
        document.querySelectorAll('.btn, .primary-button, .login-button, .edit-button, .logout, .side button, .tab').forEach(el => {
            el.addEventListener('pointerdown', () => animate(el, { scale: .96 }, { duration: .12 }));
            ['pointerup', 'pointerleave'].forEach(ev => el.addEventListener(ev, () => animate(el, { scale: 1 }, { duration: .3, ease: 'easeOut' })));
        });
    }

    /* =========================================================
       ADMIN
       ========================================================= */
    if (has('.side')) {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        tl.from('.side', { x: -36, opacity: 0, duration: .6 })
          .from('.side > a, .side form button', { x: -14, opacity: 0, duration: .4, stagger: .07 }, '-=.3')
          .from('.main .alert', { y: -12, opacity: 0, duration: .45 }, '-=.3')
          .from('.main .back, .main .head > *', { y: 18, opacity: 0, duration: .55, stagger: .07 }, '-=.35');
        if (has('.stats .stat')) tl.from('.stats .stat', { y: 26, opacity: 0, duration: .55, stagger: .07 }, '-=.3');
        if (has('.main > .card')) tl.from('.main > .card', { y: 26, opacity: 0, duration: .65 }, '-=.35');
        if (has('tbody tr')) tl.from('tbody tr', { y: 14, opacity: 0, duration: .45, stagger: .05 }, '-=.4');
        if (has('.grid')) tl.from('.grid > div > .card, .grid > form.card', { y: 28, opacity: 0, duration: .65, stagger: .12 }, '-=.35');
        $('.cmt').forEach((el, i) => gsap.from(el, { x: -14, opacity: 0, duration: .5, delay: .5 + i * .08, ease: 'power3.out' }));
        $('.stat b').forEach(el => {
            const n = parseInt(el.textContent, 10);
            if (isNaN(n) || n === 0) return;
            const o = { v: 0 };
            gsap.to(o, { v: n, duration: 1.1, delay: .5, ease: 'power2.out', onUpdate: () => { el.textContent = Math.round(o.v); } });
        });
        lift('.stats .stat', -4);
    }

    /* =========================================================
       DASHBOARD MAHASISWA
       ========================================================= */
    if (has('.sidebar')) {
        gsap.timeline({ defaults: { ease: 'power3.out' } })
            .from('.topbar', { y: -14, opacity: 0, duration: .5 })
            .from('.content > .welcome, .content > .profile-card', { y: 24, opacity: 0, duration: .7 }, '-=.25')
            .from('.stat-card', { y: 24, opacity: 0, duration: .6, stagger: .08 }, '-=.4');
        rise('.section-heading, .report-item, .profile-row', { y: 22 });
        lift('.stat-card, .report-item', -4);
    }

    /* =========================================================
       AUTH
       ========================================================= */
    if (has('.login-card')) {
        gsap.timeline({ defaults: { ease: 'power3.out' } })
            .from('.login-card', { y: 30, opacity: 0, duration: .8 })
            .from('.login-card .welcome-text > *, .login-card .form-group, .login-card .form-options, .login-card .login-button', { y: 14, opacity: 0, duration: .5, stagger: .06 }, '-=.45');
    }

    /* =========================================================
       HALAMAN PUBLIK
       ========================================================= */
    if (has('.nav-inner')) {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            navbar.style.transition = 'box-shadow .3s ease';
            ScrollTrigger.create({ start: 40, end: 'max', onUpdate: self => { navbar.style.boxShadow = self.scroll() > 40 ? '0 6px 20px rgba(12,78,135,.12)' : 'none'; } });
        }
        const intro = gsap.timeline({ defaults: { ease: 'power3.out' } });
        intro.from('.navbar', { y: -20, opacity: 0, duration: .55 });
        if (has('.hero-split')) {
            intro.from('.hero-copy h1', { y: 34, opacity: 0, duration: .8 }, '-=.2')
                 .from('.hero-copy > p, .hero-points li', { y: 22, opacity: 0, duration: .6, stagger: .09 }, '-=.5')
                 .from('.hero-split .report-box', { y: 50, opacity: 0, duration: .85 }, '-=.7');
        } else if (has('.page-head')) {
            intro.from('.page-head .label, .page-head h1, .page-head p', { y: 24, opacity: 0, duration: .65, stagger: .09 }, '-=.2');
        }
        rise('.alur-intro, .alur-item', { y: 30 });
        rise('.stat');
        rise('.panel');
        rise('.report-card');
        rise('.faq', { y: 24 });
        rise('.filter-bar', { y: 18 });
        rise('.pagination-wrap', { y: 16 });
        countUp('.stat strong');
        $('.bar-fill').forEach(el => gsap.from(el, { width: 0, duration: 1.1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 95%', once: true } }));
        lift('.report-card, .stat, .panel');
    }

    window.addEventListener('load', () => ScrollTrigger.refresh());
})();
