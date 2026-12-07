// Accueil : écran de bienvenue, navigation, vidéos, apparitions, compteurs
(function () {
    const root = document.documentElement;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Compteurs */
    function runCounters() {
        document.querySelectorAll('[data-count]').forEach(el => {
            const end = +el.dataset.count;
            if (reduce) { el.textContent = end.toLocaleString('fr-FR'); return; }
            const t0 = performance.now(), dur = 1400;
            (function step(t) {
                const p = Math.min((t - t0) / dur, 1);
                el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))).toLocaleString('fr-FR');
                if (p < 1) requestAnimationFrame(step);
            })(t0);
        });
    }

    /* Navigation */
    const nav = document.getElementById('rz-nav');
    if (nav) {
        const burger = document.getElementById('rz-burger');
        const menu = document.getElementById('rz-nav-links');
        const spyLinks = [...document.querySelectorAll('.rz-nav__link')].filter(a => a.hash);
        const targets = spyLinks.map(a => document.querySelector(a.hash));

        const closeMenu = () => {
            menu.classList.remove('rz-nav__links--open');
            burger.setAttribute('aria-expanded', 'false');
            burger.setAttribute('aria-label', 'Ouvrir le menu');
        };
        burger.addEventListener('click', e => {
            e.stopPropagation();
            const open = menu.classList.toggle('rz-nav__links--open');
            burger.setAttribute('aria-expanded', String(open));
            burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
        });
        document.addEventListener('click', e => { if (!nav.contains(e.target)) closeMenu(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
        menu.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));
        window.addEventListener('resize', () => { if (innerWidth > 980) closeMenu(); });

        let ticking = false;
        const onScroll = () => {
            nav.classList.toggle('rz-nav--scrolled', scrollY > 24);
            let cur = 0;
            const y = scrollY + innerHeight * 0.35;
            targets.forEach((t, i) => { if (t && t.getBoundingClientRect().top + scrollY <= y) cur = i; });
            if (innerHeight + scrollY >= document.documentElement.scrollHeight - 4) cur = targets.length - 1;
            spyLinks.forEach((a, i) => a.classList.toggle('rz-nav__link--active', i === cur));
            ticking = false;
        };
        addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
        onScroll();
    }

    /* Vidéos */
    const vDay = document.getElementById('rz-video-day');
    const vNight = document.getElementById('rz-video-night');
    if (vDay && vNight) {
        const sync = () => {
            const dark = root.dataset.theme === 'dark';
            const on = dark ? vNight : vDay, off = dark ? vDay : vNight;
            try { on.currentTime = off.currentTime; } catch (e) {}
            off.pause();
            if (reduce) { on.pause(); return; }
            const p = on.play(); if (p && p.catch) p.catch(() => {});
        };
        new MutationObserver(sync).observe(root, { attributes: true, attributeFilter: ['data-theme'] });
        if (reduce) { vDay.pause(); vNight.pause(); }
        else if (root.dataset.theme === 'dark') sync();
    }

    /* Apparition au scroll */
    const reveals = document.querySelectorAll('.rz-reveal');
    if ('IntersectionObserver' in window && !reduce) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(en => {
                if (en.isIntersecting) { en.target.classList.add('rz-visible'); io.unobserve(en.target); }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(el => io.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('rz-visible'));
    }

    /* Écran de bienvenue */
    let done = false;
    function ready() {
        if (done) return;
        done = true;
        root.classList.remove('rz-lock');
        root.classList.add('rz-ready');
        runCounters();
    }

    const welcome = document.getElementById('welcome-screen');
    if (!welcome) { ready(); return; }

    let seen = false;
    try { seen = sessionStorage.getItem('rz_welcome') === '1'; } catch (e) {}

    if (seen || reduce) {
        welcome.remove();
        ready();
    } else {
        root.classList.add('rz-lock');
        setTimeout(() => {
            welcome.classList.add('rz-hidden');
            try { sessionStorage.setItem('rz_welcome', '1'); } catch (e) {}
            ready();
            setTimeout(() => welcome.remove(), 900);
        }, 2600);
    }
})();