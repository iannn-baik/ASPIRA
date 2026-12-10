/* ASPIRA: gulir halus dan gerak halaman dashboard mahasiswa.
   Memakai Lenis, GSAP/ScrollTrigger, dan Motion. Mati bila pengguna memilih "reduce motion". */
(function () {
    if (!window.gsap || !window.Lenis || !window.ScrollTrigger) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    gsap.registerPlugin(ScrollTrigger);
    document.documentElement.classList.add('motion-on');

    /* Gulir halus: Lenis disinkronkan dengan ticker GSAP. */
    const lenis = new Lenis({
        duration: 1.1,
        easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true
    });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(time => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    /* Masuk halaman: blok utama muncul berurutan. */
    gsap.timeline({ defaults: { ease: 'power3.out' } })
        .from('.topbar', { y: -14, opacity: 0, duration: .5 })
        .from('.content > .welcome, .content > .profile-card', { y: 24, opacity: 0, duration: .7 }, '-=.25')
        .from('.stat-card', { y: 24, opacity: 0, duration: .6, stagger: .08 }, '-=.4');

    /* Elemen yang muncul saat digulir. */
    gsap.utils.toArray('.section-heading, .report-item, .profile-row').forEach(el => {
        gsap.from(el, {
            y: 22, opacity: 0, duration: .7, ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 92%', once: true }
        });
    });

    /* Umpan balik saat kursor di atas kartu dan saat tombol ditekan. */
    if (window.Motion && Motion.animate) {
        const animate = Motion.animate;
        document.querySelectorAll('.stat-card, .report-item').forEach(el => {
            el.addEventListener('mouseenter', () => animate(el, { y: -4 }, { duration: .25, ease: 'easeOut' }));
            el.addEventListener('mouseleave', () => animate(el, { y: 0 }, { duration: .35, ease: 'easeOut' }));
        });
        document.querySelectorAll('.primary-button, .logout').forEach(el => {
            el.addEventListener('pointerdown', () => animate(el, { scale: .97 }, { duration: .12 }));
            ['pointerup', 'pointerleave'].forEach(ev =>
                el.addEventListener(ev, () => animate(el, { scale: 1 }, { duration: .25, ease: 'easeOut' })));
        });
    }

    window.addEventListener('load', () => ScrollTrigger.refresh());
})();
