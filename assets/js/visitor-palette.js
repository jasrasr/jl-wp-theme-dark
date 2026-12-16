(() => {
    const root = document.documentElement;
    const sitePalette = root.dataset.jlPalette;
    const key = 'jl-theme-visitor-palette';

    function readChoice() {
        try {
            return localStorage.getItem(key);
        } catch {
            return null;
        }
    }

    function apply(value) {
        const choice = value === 'dark' || value === 'light' ? value : 'site';
        root.dataset.jlPalette = choice === 'site' ? sitePalette : choice;
        const select = document.getElementById('jl-visitor-palette');
        if (select) select.value = choice;
    }

    apply(readChoice());
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('jl-visitor-palette');
        if (!select) return;
        apply(readChoice());
        select.addEventListener('change', () => {
            const choice = select.value;
            apply(choice);
            try {
                if (choice === 'site') localStorage.removeItem(key);
                else localStorage.setItem(key, choice);
            } catch {
                // The current page still honors the choice when storage is unavailable.
            }
        });
        document.getElementById('jl-palette-control').hidden = false;
    });
    window.addEventListener('storage', event => {
        if (event.key === key || event.key === null) apply(readChoice());
    });
    window.addEventListener('pageshow', event => {
        if (event.persisted) apply(readChoice());
    });
})();
