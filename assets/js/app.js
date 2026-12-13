document.addEventListener('DOMContentLoaded', () => {
    // Konfirmasi otomatis untuk tombol/link dengan atribut data-confirm
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (event) => {
            const msg = el.getAttribute('data-confirm') || 'Yakin ingin melanjutkan tindakan ini?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });
});
