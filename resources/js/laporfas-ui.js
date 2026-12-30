document.addEventListener('DOMContentLoaded', () => {
    // Menampilkan indikator loading saat form dikirim.
    document.querySelectorAll('[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-loading-button]');

            if (button) {
                button.disabled = true;
                button.dataset.originalText = button.textContent;
                button.textContent = 'Memproses...';
            }
        });
    });

    // Konfirmasi sebelum tindakan yang ditandai memerlukan konfirmasi.
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            const message = element.dataset.confirm || 'Apakah Anda yakin?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Indikator loading untuk pencarian.
    document.querySelectorAll('[data-search-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const indicator = form.querySelector('[data-search-loading]');

            if (indicator) {
                indicator.classList.remove('hidden');
            }
        });
    });
});
