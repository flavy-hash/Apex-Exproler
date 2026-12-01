// Interactive parts of the home page sections (resources/views/home/*).

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const pad = (n) => String(n).padStart(2, '0');

/* Popular tours: horizontal scroll-snap slider with counter, arrows and progress bar. */
function initSliders() {
    document.querySelectorAll('[data-slider]').forEach((root) => {
        const track = root.querySelector('[data-slider-track]');
        const items = root.querySelectorAll('[data-slider-item]');
        const current = root.querySelector('[data-slider-current]');
        const bar = root.querySelector('[data-slider-bar]');
        const prev = root.querySelector('[data-slider-prev]');
        const next = root.querySelector('[data-slider-next]');
        if (!track || !items.length) return;

        const step = () => {
            const [a, b] = items;
            return b ? b.offsetLeft - a.offsetLeft : a.offsetWidth;
        };

        const update = () => {
            const max = track.scrollWidth - track.clientWidth;
            const index = Math.min(items.length - 1, Math.round(track.scrollLeft / step()));
            if (current) current.textContent = pad(index + 1);
            if (bar) bar.style.width = `${max > 0 ? Math.max(8, (track.scrollLeft / max) * 100) : 100}%`;
            if (prev) prev.disabled = track.scrollLeft <= 2;
            if (next) next.disabled = track.scrollLeft >= max - 2;
        };

        const go = (dir) => track.scrollBy({ left: dir * step(), behavior: reduceMotion ? 'auto' : 'smooth' });
        prev?.addEventListener('click', () => go(-1));
        next?.addEventListener('click', () => go(1));
        track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
        window.addEventListener('resize', update);
        update();
    });
}

/* Generic "list item activates a matching image" behaviour, used by steps and destinations. */
function linkListToImages(root, { itemSel, itemKey, imageSel, imageKey, onChange }) {
    const items = [...root.querySelectorAll(itemSel)];
    const images = [...root.querySelectorAll(imageSel)];

    const activate = (index) => {
        items.forEach((el) => {
            const on = el.dataset[itemKey] === index;
            el.classList.toggle('is-active', on);
            if (el.hasAttribute('aria-pressed')) el.setAttribute('aria-pressed', String(on));
        });
        images.forEach((el) => el.classList.toggle('is-active', el.dataset[imageKey] === index));
        onChange?.(Number(index));
    };

    items.forEach((el) => {
        const index = el.dataset[itemKey];
        el.addEventListener('mouseenter', () => activate(index));
        el.addEventListener('focus', () => activate(index));
        el.addEventListener('click', () => activate(index));
    });

    return { items, activate };
}

function initSteps() {
    document.querySelectorAll('[data-steps]').forEach((root) => {
        const counter = root.querySelector('[data-step-counter]');
        const { items, activate } = linkListToImages(root, {
            itemSel: '[data-step]', itemKey: 'step',
            imageSel: '[data-step-image]', imageKey: 'stepImage',
            onChange: (i) => { if (counter) counter.textContent = pad(i + 1); },
        });

        // Scrolling a step through the middle of the screen activates it.
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((e) => e.isIntersecting && activate(e.target.dataset.step));
            }, { rootMargin: '-45% 0px -45% 0px' });
            items.forEach((el) => io.observe(el));
        }
    });
}

function initDestinations() {
    document.querySelectorAll('[data-destinations]').forEach((root) => {
        linkListToImages(root, {
            itemSel: '[data-dest]', itemKey: 'dest',
            imageSel: '[data-dest-image]', imageKey: 'destImage',
        });
    });
}

/* Fade sections up as they scroll into view. Content stays visible without JS. */
function initReveal() {
    const els = document.querySelectorAll('[data-reveal]');
    if (reduceMotion || !els.length || !('IntersectionObserver' in window)) return;

    document.documentElement.classList.add('ax-reveal-ready');
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (!e.isIntersecting) return;
            e.target.classList.add('is-in');
            io.unobserve(e.target);
        });
    }, { rootMargin: '0px 0px -8% 0px' });
    els.forEach((el) => io.observe(el));
}

/* Review cards: "Read Review" expands the clamped text in place. */
function initReviews() {
    document.querySelectorAll('[data-review-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.ax-review');
            const open = card.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', String(open));
            btn.textContent = open ? 'Show less' : 'Read Review';
        });
    });
}

/* Tours page filters: apply on change, and drop empty fields so URLs stay short. */
function initAutoSubmitForms() {
    document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
        form.addEventListener('change', (event) => {
            if (event.target.matches('select, input[type="radio"]')) form.requestSubmit();
        });

        form.addEventListener('submit', () => {
            form.querySelectorAll('input, select').forEach((el) => {
                const isDefault = el.name === 'sort' && el.value === 'popular';
                if (el.value === '' || isDefault) el.disabled = true;
            });
        });
    });

    // Re-enable fields when coming back with the browser's back button.
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('form[data-autosubmit] [disabled]').forEach((el) => { el.disabled = false; });
    });
}

export function initHome() {
    initSliders();
    initSteps();
    initDestinations();
    initReveal();
    initReviews();
    initAutoSubmitForms();
}
