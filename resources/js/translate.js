// Language pickers drive the hidden Google Translate widget. Google's own `googtrans`
// cookie carries the choice across page loads, so no extra storage is needed.

function currentLanguage() {
    const match = document.cookie.match(/googtrans=\/[^/]+\/([a-zA-Z-]+)/);
    return match ? match[1] : 'en';
}

function clearTranslationCookie() {
    const expired = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
    document.cookie = expired;
    document.cookie = `${expired} domain=${location.hostname};`;
    document.cookie = `${expired} domain=.${location.hostname};`;
}

function setLanguage(lang) {
    if (lang === 'en') {
        clearTranslationCookie();
        location.reload();
        return;
    }

    document.cookie = `googtrans=/en/${lang}; path=/`;

    const combo = document.querySelector('select.goog-te-combo');
    if (combo) {
        // Widget is ready: switch without reloading.
        combo.value = lang;
        combo.dispatchEvent(new Event('change'));
    } else {
        // Widget not loaded yet: it picks the cookie up on the next load.
        location.reload();
    }
}

function render(picker, lang) {
    const options = [...picker.querySelectorAll('[data-lang]')];
    const active = options.find((o) => o.dataset.lang === lang) ?? options[0];

    options.forEach((o) => o.setAttribute('aria-pressed', String(o === active)));

    const label = picker.querySelector('[data-lang-current-label]');
    label.textContent = label.dataset.langCurrentLabel === 'short' ? active.dataset.langShort : active.dataset.langName;
    picker.querySelector('[data-lang-current-flag]').replaceChildren(active.querySelector('.ax-flag').cloneNode(true));
}

export function initLanguagePickers() {
    const pickers = [...document.querySelectorAll('[data-lang-picker]')];
    if (pickers.length === 0) return;

    const setOpen = (picker, open) => {
        picker.querySelector('[data-lang-toggle]').setAttribute('aria-expanded', String(open));
        picker.querySelector('[data-lang-panel]').hidden = !open;
    };

    pickers.forEach((picker) => {
        render(picker, currentLanguage());

        const toggle = picker.querySelector('[data-lang-toggle]');
        toggle.addEventListener('click', () => setOpen(picker, toggle.getAttribute('aria-expanded') !== 'true'));

        picker.querySelectorAll('[data-lang]').forEach((option) =>
            option.addEventListener('click', () => {
                pickers.forEach((p) => {
                    render(p, option.dataset.lang);
                    setOpen(p, false);
                });
                setLanguage(option.dataset.lang);
            }),
        );
    });

    document.addEventListener('click', (event) => {
        pickers.forEach((p) => !p.contains(event.target) && setOpen(p, false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        pickers.forEach((p) => {
            if (p.querySelector('[data-lang-toggle]').getAttribute('aria-expanded') !== 'true') return;
            setOpen(p, false);
            p.querySelector('[data-lang-toggle]').focus();
        });
    });
}
