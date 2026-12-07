// Thème clair / sombre avec transition en cercle depuis le bouton
(function () {
    const KEY = 'rz-theme';
    const root = document.documentElement;
    const btn = document.getElementById('theme-toggle');
    if (!btn) return;

    const iconMoon = document.getElementById('theme-icon-light');
    const iconSun = document.getElementById('theme-icon-dark');
    const meta = document.querySelector('meta[name="theme-color"]');
    const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function apply(theme) {
        const dark = theme === 'dark';
        root.dataset.theme = theme;
        if (iconMoon) iconMoon.style.display = dark ? 'none' : 'block';
        if (iconSun) iconSun.style.display = dark ? 'block' : 'none';
        btn.setAttribute('aria-pressed', String(dark));
        if (meta) meta.setAttribute('content', dark ? '#0e1a14' : '#f4f8f5');
        try { localStorage.setItem(KEY, theme); } catch (e) {}
    }

    apply(root.dataset.theme === 'dark' ? 'dark' : 'light');

    let busy = false;
    btn.addEventListener('click', () => {
        if (busy) return;
        const next = root.dataset.theme === 'dark' ? 'light' : 'dark';

        if (reduce()) { apply(next); return; }

        // Si le navigateur supporte les View Transitions (Chrome/Edge)
        if (document.startViewTransition) {
            busy = true;
            const r = btn.getBoundingClientRect();
            const x = r.left + r.width / 2;
            const y = r.top + r.height / 2;
            const radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));

            root.classList.add('rz-theme-vt');
            const t = document.startViewTransition(() => apply(next));
            
            t.ready.then(() => {
                root.animate(
                    { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${radius}px at ${x}px ${y}px)`] },
                    { duration: 600, easing: 'cubic-bezier(.4,0,.2,1)', pseudoElement: '::view-transition-new(root)' }
                );
            }).catch(() => {});
            
            t.finished.finally(() => { root.classList.remove('rz-theme-vt'); busy = false; });
            return;
        }

        // Fallback pour les autres navigateurs (Firefox/Safari) : fondu
        root.classList.add('rz-theme-anim');
        apply(next);
        setTimeout(() => root.classList.remove('rz-theme-anim'), 500);
    });
})();