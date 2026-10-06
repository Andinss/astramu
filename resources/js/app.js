// import './bootstrap';
import './data-table';
import ApexCharts from 'apexcharts';

window.ApexCharts = ApexCharts;

/* ------------------------------------------------------------------
   Sidebar (buka / tutup)
   ------------------------------------------------------------------
   Seluruh state sidebar disimpan sebagai satu class `sidebar-open` pada
   <html>. Sidebar, topbar, dan offset konten diatur lewat CSS di
   resources/css/app.css, jadi ketiganya tidak akan pernah tidak sinkron.
------------------------------------------------------------------ */

const SIDEBAR_KEY = 'astramu:sidebar';
const DESKTOP_BREAKPOINT = 1024;

const root = document.documentElement;
const sidebar = document.getElementById('app-sidebar');
const backdrop = document.getElementById('app-backdrop');

if (sidebar) {
    const isOpen = () => root.classList.contains('sidebar-open');

    const setOpen = (open, { persist = true } = {}) => {
        root.classList.toggle('sidebar-open', open);

        if (persist) {
            try {
                localStorage.setItem(SIDEBAR_KEY, open ? 'open' : 'closed');
            } catch (e) {
                /* localStorage tidak tersedia (mis. mode privat) */
            }
        }

        document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
            button.setAttribute('aria-expanded', String(open));
        });
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => setOpen(!isOpen()));
    });

    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        button.addEventListener('click', () => setOpen(false));
    });

    if (backdrop) {
        backdrop.addEventListener('click', () => setOpen(false));
    }

    // Sembunyikan sidebar otomatis saat layar mengecil (tanpa menimpa
    // preferensi sidebar di desktop).
    window.addEventListener('resize', () => {
        if (window.innerWidth < DESKTOP_BREAKPOINT && isOpen()) {
            setOpen(false, { persist: false });
        }
    });

    // Sinkronkan aria-expanded dengan state yang sudah dipasang inline.
    setOpen(isOpen(), { persist: false });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
        }
    });
}

/* ------------------------------------------------------------------
   Dropdown profil di topbar
------------------------------------------------------------------ */

const profileButton = document.getElementById('profile-menu-button');
const profileMenu = document.getElementById('profile-menu');

if (profileButton && profileMenu) {
    const closeMenu = () => {
        profileMenu.classList.add('hidden');
        profileButton.setAttribute('aria-expanded', 'false');
    };

    profileButton.addEventListener('click', (event) => {
        event.stopPropagation();
        const willOpen = profileMenu.classList.contains('hidden');
        profileMenu.classList.toggle('hidden', !willOpen);
        profileButton.setAttribute('aria-expanded', String(willOpen));
    });

    document.addEventListener('click', (event) => {
        if (!profileMenu.contains(event.target) && !profileButton.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });
}