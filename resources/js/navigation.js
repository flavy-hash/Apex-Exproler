const desktop = window.matchMedia('(min-width: 1024px)');
const desktopHover = window.matchMedia('(min-width: 1024px) and (hover: hover)');

// Header switches from transparent to solid once the page scrolls.
function initHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;

    const solid = header.hasAttribute('data-solid');
    const update = () => header.classList.toggle('ax-header-scrolled', solid || window.scrollY > 0);

    update();
    window.addEventListener('scroll', update, { passive: true });
}

// Dropdown groups: desktop mega menus (hover + click) and mobile accordions (click).
function initMenus() {
    document.querySelectorAll('[data-menu-group]').forEach((group) => {
        const triggers = [...group.querySelectorAll('[data-menu-trigger]')];
        const hover = group.hasAttribute('data-menu-hover');
        let closeTimer;

        const panelFor = (trigger) => document.getElementById(trigger.getAttribute('aria-controls'));
        const isOpen = (trigger) => trigger.getAttribute('aria-expanded') === 'true';

        const setOpen = (trigger, open) => {
            const panel = panelFor(trigger);
            if (open && panel.hidden) panel.dispatchEvent(new CustomEvent('menu:open'));
            trigger.setAttribute('aria-expanded', String(open));
            panel.hidden = !open;
        };

        const closeAll = (except) => triggers.forEach((t) => t !== except && setOpen(t, false));
        const open = (trigger) => {
            closeAll(trigger);
            setOpen(trigger, true);
        };

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                // On hover devices a real click keeps the menu open; keyboard "clicks" (detail 0) toggle.
                if (hover && desktopHover.matches && event.detail > 0) open(trigger);
                else if (isOpen(trigger)) setOpen(trigger, false);
                else open(trigger);
            });

            if (!hover) return;

            const item = trigger.parentElement;
            item.addEventListener('mouseenter', () => {
                if (!desktopHover.matches) return;
                clearTimeout(closeTimer);
                open(trigger);
            });
            item.addEventListener('mouseleave', () => {
                if (!desktopHover.matches) return;
                closeTimer = setTimeout(() => closeAll(), 150);
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            const active = triggers.find(isOpen);
            if (!active) return;
            closeAll();
            if (group.contains(document.activeElement)) active.focus();
        });

        if (hover) {
            document.addEventListener('click', (event) => {
                if (!group.contains(event.target)) closeAll();
            });
            group.addEventListener('focusout', (event) => {
                if (!group.contains(event.relatedTarget)) closeAll();
            });
        }

        desktopHover.addEventListener('change', () => closeAll());
    });
}

// Mega panel: hovering/focusing a link highlights it and swaps the preview (title, text,
// button and photo) on the right. Each time the panel opens it resets to the menu's default.
function initMegaLinks() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    document.querySelectorAll('[data-mega-panel]').forEach((panel) => {
        const links = [...panel.querySelectorAll('[data-mega-link]')];
        const body = panel.querySelector('[data-mega-body]');
        const title = panel.querySelector('[data-mega-title]');
        const text = panel.querySelector('[data-mega-text]');
        const cta = panel.querySelector('[data-mega-cta]');
        const ctaLabel = panel.querySelector('[data-mega-cta-label]');
        const img = panel.querySelector('[data-mega-img]');
        if (!body || !img) return;

        const defaults = {
            title: panel.dataset.defaultTitle,
            text: panel.dataset.defaultText,
            image: panel.dataset.defaultImage,
            cta: panel.dataset.defaultCta,
            url: panel.dataset.defaultUrl,
        };
        let current = defaults;
        let swapTimer;
        let preloaded = false;

        const render = (data) => {
            title.textContent = data.title;
            text.textContent = data.text;
            ctaLabel.textContent = data.cta;
            cta.href = data.url;
            if (img.getAttribute('src') !== data.image) img.src = data.image;
        };

        const show = (data, animate = true) => {
            if (data.title === current.title && data.image === current.image) return;
            current = data;
            clearTimeout(swapTimer);

            if (!animate || reduceMotion.matches) {
                render(data);
                return;
            }

            // Fade out, swap, then fade back in once the new photo is ready.
            body.classList.add('is-swapping');
            img.classList.add('is-swapping');
            swapTimer = setTimeout(() => {
                render(data);
                body.classList.remove('is-swapping');
                const reveal = () => img.classList.remove('is-swapping');
                if (img.complete) reveal();
                else img.addEventListener('load', reveal, { once: true });
            }, 140);
        };

        const activate = (link) => {
            links.forEach((l) => l.classList.toggle('is-active', l === link));
            show({
                title: link.dataset.title,
                text: link.dataset.text,
                image: link.dataset.image,
                cta: link.dataset.cta,
                url: link.href,
            });
        };

        panel.addEventListener('menu:open', () => {
            links.forEach((l) => l.classList.remove('is-active'));
            clearTimeout(swapTimer);
            body.classList.remove('is-swapping');
            img.classList.remove('is-swapping');
            current = defaults;
            render(defaults);
            img.loading = 'eager';

            // Warm the browser cache so swapping photos is instant.
            if (!preloaded) {
                preloaded = true;
                links.forEach((l) => { new Image().src = l.dataset.image; });
            }
        });

        links.forEach((link) => {
            link.addEventListener('mouseenter', () => activate(link));
            link.addEventListener('focus', () => activate(link));
        });
    });
}

// Slide-in mobile drawer, opened from the header toggle or the bottom nav "Menu" button.
function initMobileDrawer() {
    const panel = document.querySelector('[data-mobile-panel]');
    const toggles = [...document.querySelectorAll('[data-mobile-toggle]')];
    if (!panel || toggles.length === 0) return;

    let lastToggle = toggles[0];

    const setOpen = (open) => {
        panel.classList.toggle('is-open', open);
        panel.setAttribute('aria-hidden', String(!open));
        toggles.forEach((t) => t.setAttribute('aria-expanded', String(open)));
        document.body.classList.toggle('ax-nav-open', open);
        if (open) panel.querySelector('[data-mobile-close]')?.focus();
    };

    toggles.forEach((toggle) =>
        toggle.addEventListener('click', () => {
            lastToggle = toggle;
            setOpen(true);
        }),
    );

    panel.querySelectorAll('[data-mobile-close]').forEach((btn) => btn.addEventListener('click', () => setOpen(false)));

    // Close when tapping the backdrop, following a link or picking a language.
    panel.addEventListener('click', (event) => {
        if (event.target === panel || event.target.closest('a, [data-lang]')) setOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && panel.classList.contains('is-open')) {
            setOpen(false);
            lastToggle.focus();
        }
    });

    desktop.addEventListener('change', (event) => event.matches && setOpen(false));
}

export function initNavigation() {
    initHeader();
    initMenus();
    initMegaLinks();
    initMobileDrawer();
}
