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

/* ------------------------------------------------------------------
   Tombol submit loading state
   Semua <button type="submit" class="btn-loading"> otomatis
   disable + tampilkan spinner saat form-nya di-submit, dan
   submit ganda pada form yang sama diblokir.
------------------------------------------------------------------ */

const submittingForms = new WeakSet();

document.addEventListener('submit', (event) => {
    const form = event.target;

    let button = event.submitter;
    if (!button || !button.classList.contains('btn-loading')) {
        button = form.querySelector('button[type="submit"].btn-loading');
        if (!button) return;
    }

    if (submittingForms.has(form)) {
        event.preventDefault();
        return;
    }
    submittingForms.add(form);

    const label = button.textContent.trim();

    button.disabled = true;
    button.classList.add('opacity-70', 'cursor-not-allowed');
    button.innerHTML =
        '<i class="ri-loader-4-line animate-spin text-[20px]"></i><span>' + label + '</span>';
});

/* ------------------------------------------------------------------
   Toast Magic — ikon Remix
   Menukar ikon SVG bawaan toast dengan ikon Remix supaya
   seragam dengan ikon di seluruh aplikasi. Warna tipe info
   sendiri ditimpa lewat CSS di app.css (biru primer blue-600).
------------------------------------------------------------------ */

const TOAST_MAGIC_ICONS = {
    success: 'ri-check-line',
    error: 'ri-close-circle-line',
    warning: 'ri-alert-line',
    info: 'ri-information-line',
};

const applyToastMagicIcons = (toast) => {
    if (toast.dataset.tmRemixIcons) return;
    toast.dataset.tmRemixIcons = '1';

    const iconName =
        TOAST_MAGIC_ICONS[toast.dataset.toastItemType] || TOAST_MAGIC_ICONS.info;

    const holder = toast.querySelector('.toast-body-icon-container');
    if (holder) {
        holder.textContent = '';

        const icon = document.createElement('i');
        icon.className = iconName;
        icon.setAttribute('aria-hidden', 'true');
        icon.style.fontSize = '20px';
        holder.appendChild(icon);
    }

    const closeBtn = toast.querySelector('.toast-close-btn');
    if (closeBtn) {
        closeBtn.textContent = '';

        const closeIcon = document.createElement('i');
        closeIcon.className = 'ri-close-line';
        closeIcon.setAttribute('aria-hidden', 'true');
        closeIcon.style.fontSize = '14px';
        closeBtn.appendChild(closeIcon);
    }
};

const initToastMagicIcons = () => {
    if (!document.body) {
        document.addEventListener('DOMContentLoaded', initToastMagicIcons);
        return;
    }

    new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (!(node instanceof HTMLElement)) return;

                if (node.classList.contains('toast-item')) {
                    applyToastMagicIcons(node);
                }

                node.querySelectorAll('.toast-item').forEach(applyToastMagicIcons);
            });
        });
    }).observe(document.body, { childList: true, subtree: true });
};

initToastMagicIcons();

/* ------------------------------------------------------------------
   Konfirmasi hapus (btn-confirm-delete)
   Khusus aksi hapus — simpan/update tidak perlu konfirmasi.
   Tinggal tambahkan class `btn-confirm-delete` pada tombol
   atau link hapus — klik pertama menampilkan toast
   konfirmasi, penghapusan baru jalan setelah "Ya, Hapus"
   ditekan. Pesannya bisa diubah lewat data-confirm-message.
------------------------------------------------------------------ */

const CONFIRM_DEFAULT_MESSAGE = 'Yakin menghapus data ini?';
const CONFIRM_TIMEOUT_MS = 10000;

let confirmCard = null;
let confirmTimer = null;

const dismissConfirmToast = () => {
    if (confirmTimer) {
        clearTimeout(confirmTimer);
        confirmTimer = null;
    }

    if (confirmCard) {
        const card = confirmCard;
        confirmCard = null;

        // Keluar dengan animasi yang sama seperti toast biasa.
        card.classList.add('hide');
        window.setTimeout(() => card.remove(), 500);
    }
};

const showConfirmToast = (message, onConfirm) => {
    dismissConfirmToast();

    // Menumpuk ke container toast paket supaya desain,
    // posisi, dan animasinya persis sama dengan toast lain.
    const container =
        document.querySelector('.toast-container') || document.body;

    confirmCard = document.createElement('div');
    confirmCard.className = 'toast-item toast-info';
    confirmCard.setAttribute('role', 'alertdialog');
    confirmCard.setAttribute('aria-live', 'assertive');

    // Posisi sendiri di kanan bawah (toast biasa tetap di kanan atas)
    // dan warna oranye — variabel diwarisi ikon, progress bar,
    // dan tombol "Ya, Hapus" sekaligus.
    confirmCard.style.position = 'fixed';
    confirmCard.style.bottom = '30px';
    confirmCard.style.right = '20px';
    confirmCard.style.setProperty('--toast-magic-info', '#f97316');
    confirmCard.style.setProperty('--toast-magic-info-rgb', '249, 115, 22');
    confirmCard.style.setProperty(
        '--tm-toast-duration', CONFIRM_TIMEOUT_MS + 'ms'
    );

    const relative = document.createElement('div');
    relative.className = 'toast-magic-relative';

    const center = document.createElement('div');
    center.className = 'toast-item-content-center';

    const body = document.createElement('div');
    body.className = 'toast-body';

    const iconContainer = document.createElement('span');
    iconContainer.className = 'toast-body-icon-container toast-text-info';

    const icon = document.createElement('i');
    icon.className = 'ri-delete-bin-line';
    icon.setAttribute('aria-hidden', 'true');
    iconContainer.appendChild(icon);

    const text = document.createElement('div');
    text.className = 'toast-body-container';

    const title = document.createElement('div');
    title.className = 'toast-body-title';
    const heading = document.createElement('h4');
    heading.textContent = 'Konfirmasi Hapus';
    title.appendChild(heading);

    const description = document.createElement('p');
    description.className = 'toast-body-description';
    description.textContent = message;

    text.appendChild(title);
    text.appendChild(description);

    const end = document.createElement('div');
    end.className = 'toast-body-end';

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'toast-close-btn';
    closeBtn.setAttribute('aria-label', 'Tutup konfirmasi');
    closeBtn.addEventListener('click', dismissConfirmToast);

    const closeIcon = document.createElement('i');
    closeIcon.className = 'ri-close-line';
    closeIcon.setAttribute('aria-hidden', 'true');
    closeBtn.appendChild(closeIcon);
    end.appendChild(closeBtn);

    body.appendChild(iconContainer);
    body.appendChild(text);
    center.appendChild(body);
    center.appendChild(end);
    relative.appendChild(center);
    confirmCard.appendChild(relative);

    // Aksi Batal / Ya, Hapus memakai gaya toast-custom-btn.
    const actions = document.createElement('div');
    actions.className = 'mt-3 flex items-center justify-end gap-2';

    const cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.className = 'toast-custom-btn';
    cancel.style.setProperty('--toast-custom-btn-bg-rgb', '100, 116, 139');
    cancel.textContent = 'Batal';
    cancel.addEventListener('click', dismissConfirmToast);

    const confirm = document.createElement('button');
    confirm.type = 'button';
    confirm.className = 'toast-custom-btn toast-btn-bg-info';
    confirm.textContent = 'Ya, Hapus';
    confirm.addEventListener('click', () => {
        dismissConfirmToast();
        onConfirm();
    });

    actions.appendChild(cancel);
    actions.appendChild(confirm);
    confirmCard.appendChild(actions);

    container.appendChild(confirmCard);

    // Animasi masuk — jeda 300ms seperti toast biasa.
    window.setTimeout(() => confirmCard.classList.add('show'), 300);

    confirmTimer = setTimeout(dismissConfirmToast, CONFIRM_TIMEOUT_MS);
};

document.addEventListener('click', (event) => {
    const trigger =
        event.target.closest && event.target.closest('.btn-confirm-delete');

    if (!trigger) return;

    // Klik ulang setelah pengguna menekan "Ya, Lanjutkan" —
    // biarkan handler asli tombol jalan.
    if (trigger.dataset.confirmed === '1') {
        delete trigger.dataset.confirmed;
        return;
    }

    event.preventDefault();
    event.stopPropagation();
    event.stopImmediatePropagation();

    const message =
        trigger.getAttribute('data-confirm-message') || CONFIRM_DEFAULT_MESSAGE;

    showConfirmToast(message, () => {
        const form = trigger.form || trigger.closest('form');

        if (trigger.matches('[type="submit"]') && form) {
            form.requestSubmit(trigger);
        } else if (trigger.tagName === 'A' && trigger.href && trigger.href !== '#') {
            window.location.href = trigger.href;
        } else {
            trigger.dataset.confirmed = '1';
            trigger.click();
        }
    });
}, true);