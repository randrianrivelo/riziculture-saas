// Espace connecté : menu latéral mobile
(function () {
    const sidebar = document.getElementById('rz-sidebar');
    const openBtn = document.getElementById('rz-sidebar-open');
    const backdrop = document.getElementById('rz-sidebar-backdrop');
    if (!sidebar || !openBtn || !backdrop) return;

    const root = document.documentElement;

    const setOpen = (open) => {
        sidebar.classList.toggle('rz-sidebar--open', open);
        backdrop.classList.toggle('rz-sidebar-backdrop--show', open);
        openBtn.setAttribute('aria-expanded', String(open));
        root.classList.toggle('rz-lock', open);
    };

    openBtn.addEventListener('click', () => setOpen(!sidebar.classList.contains('rz-sidebar--open')));
    backdrop.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
    sidebar.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
    window.addEventListener('resize', () => { if (innerWidth > 980) setOpen(false); });

    const active = sidebar.querySelector('.rz-sidebar__link--active');
    if (active) active.scrollIntoView({ block: 'nearest' });
})();
