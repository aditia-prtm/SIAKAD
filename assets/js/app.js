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

    // Toggle menu mobile (hamburger)
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Dropdown Data Master (klik & Escape)
    const dropdownToggles = document.querySelectorAll('.nav-dropdown-toggle');
    const closeAllDropdowns = () => {
        dropdownToggles.forEach((t) => {
            t.setAttribute('aria-expanded', 'false');
            const menu = t.nextElementSibling;
            if (menu) menu.hidden = true;
        });
    };

    dropdownToggles.forEach((toggle) => {
        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const menu = toggle.nextElementSibling;
            if (!menu) return;
            const willOpen = menu.hidden;
            closeAllDropdowns();
            menu.hidden = !willOpen;
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('click', closeAllDropdowns);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllDropdowns();
        }
    });
});
