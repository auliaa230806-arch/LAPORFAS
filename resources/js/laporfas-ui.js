document.addEventListener('DOMContentLoaded', () => {

    // Hamburger menu untuk navbar mobile.
    document.querySelectorAll('[data-nav-toggle]').forEach((button) => {
        button.addEventListener('click', () => {

            const menu =
                button.closest('nav')?.parentElement?.querySelector('[data-nav-menu]')
                || document.querySelector('[data-nav-menu]');

            if (!menu) return;

            const willOpen = menu.classList.contains('hidden');

            menu.classList.toggle('hidden', !willOpen);

            button.setAttribute('aria-expanded', String(willOpen));
        });
    });

    // Loading saat form dikirim.
    document.querySelectorAll('[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {

            const button = form.querySelector('[data-loading-button]');

            if (!button) return;

            button.disabled = true;
            button.dataset.originalText = button.textContent.trim();
            button.textContent = 'Memproses…';

            button.classList.add('opacity-70', 'cursor-wait');
        });
    });

    // Konfirmasi sebelum tindakan.
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {

            if (!window.confirm(
                element.dataset.confirm || 'Apakah Anda yakin?'
            )) {
                event.preventDefault();
                event.stopPropagation();
            }
        });
    });

    // Indikator loading pencarian.
    document.querySelectorAll('[data-search-form]').forEach((form) => {
        form.addEventListener('submit', () => {

            const indicator = form.querySelector('[data-search-loading]');

            if (indicator) {
                indicator.classList.remove('hidden');
            }

            const button = form.querySelector('button[type="submit"]');

            if (button) {
                button.disabled = true;
                button.textContent = 'Mencari…';
            }
        });
    });

});
