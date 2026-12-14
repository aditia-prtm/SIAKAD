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

    // Toggle lihat / sembunyikan password
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');

            const eyeOpen = btn.querySelector('.icon-eye');
            const eyeOff = btn.querySelector('.icon-eye-off');
            if (eyeOpen && eyeOff) {
                eyeOpen.hidden = isHidden;
                eyeOff.hidden = !isHidden;
            }
        });
    });
});
