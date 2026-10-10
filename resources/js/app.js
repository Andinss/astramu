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
   Tombol mata password — tampilkan / sembunyikan kata sandi
------------------------------------------------------------------ */

const passwordInput = document.getElementById('password-input');
const passwordToggleButton = document.getElementById('toggle-password-btn');
const passwordToggleIcon = document.getElementById('password-toggle-icon');

if (passwordInput && passwordToggleButton && passwordToggleIcon) {
    passwordToggleButton.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        passwordToggleIcon.classList.toggle('ri-eye-line', !isPassword);
        passwordToggleIcon.classList.toggle('ri-eye-off-line', isPassword);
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

/* ------------------------------------------------------------------
   Konfirmasi toast umum (window.confirmToast)
   Versi general dari konfirmasi hapus di atas — judul, pesan, ikon,
   warna, teks tombol, dan callback bisa diatur dari view mana pun.
   Warna bawaan sama (oranye #f97316) seperti btn-confirm-delete.

   Contoh pemakaian:
     confirmToast({
         title: 'Konfirmasi Tindakan',
         message: 'Yakin melanjutkan aksi ini?',
         icon: 'ri-question-line',      // opsional
         color: '#f97316',              // opsional, default oranye
         confirmText: 'Ya, Lanjutkan',  // opsional
         cancelText: 'Batal',           // opsional
         timeout: 10000,                // opsional, ms
         onConfirm: () => { doSomething(); },
         onCancel: () => {},
     });
------------------------------------------------------------------ */

// Ubah warna hex (#RRGGBB) menjadi triplet rgb "R, G, B" milik CSS var.
const hexToRgb = (hex) => {
    const clean = String(hex).replace('#', '');
    const full = clean.length === 3
        ? clean.split('').map((c) => c + c).join('')
        : clean;
    const value = parseInt(full, 16);
    return `${(value >> 16) & 255}, ${(value >> 8) & 255}, ${value & 255}`;
};

const DEFAULT_CONFIRM_COLOR = '#f97316';

const confirmToast = (options = {}) => {
    const {
        title = 'Konfirmasi Tindakan',
        message = 'Yakin melanjutkan aksi ini?',
        icon = 'ri-question-line',
        color = DEFAULT_CONFIRM_COLOR,
        confirmText = 'Ya, Lanjutkan',
        cancelText = 'Batal',
        onConfirm = () => {},
        onCancel = () => {},
        timeout = CONFIRM_TIMEOUT_MS,
    } = options;

    const handleCancel = () => {
        onCancel();
        dismissConfirmToast();
    };

    const handleConfirm = () => {
        dismissConfirmToast();
        onConfirm();
    };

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
    // dan warna oranye bawaan — variabel diwarisi ikon, progress bar,
    // dan tombol konfirmasi sekaligus.
    confirmCard.style.position = 'fixed';
    confirmCard.style.bottom = '30px';
    confirmCard.style.right = '20px';
    confirmCard.style.setProperty('--toast-magic-info', color);
    confirmCard.style.setProperty('--toast-magic-info-rgb', hexToRgb(color));
    confirmCard.style.setProperty('--tm-toast-duration', timeout + 'ms');

    const relative = document.createElement('div');
    relative.className = 'toast-magic-relative';

    const center = document.createElement('div');
    center.className = 'toast-item-content-center';

    const body = document.createElement('div');
    body.className = 'toast-body';

    const iconContainer = document.createElement('span');
    iconContainer.className = 'toast-body-icon-container toast-text-info';

    const iconEl = document.createElement('i');
    iconEl.className = icon;
    iconEl.setAttribute('aria-hidden', 'true');
    iconContainer.appendChild(iconEl);

    const text = document.createElement('div');
    text.className = 'toast-body-container';

    const titleWrap = document.createElement('div');
    titleWrap.className = 'toast-body-title';
    const heading = document.createElement('h4');
    heading.textContent = title;
    titleWrap.appendChild(heading);

    const description = document.createElement('p');
    description.className = 'toast-body-description';
    description.textContent = message;

    text.appendChild(titleWrap);
    text.appendChild(description);

    const end = document.createElement('div');
    end.className = 'toast-body-end';

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'toast-close-btn';
    closeBtn.setAttribute('aria-label', 'Tutup konfirmasi');
    closeBtn.addEventListener('click', handleCancel);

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

    // Aksi Batal / Ya, Lanjutkan memakai gaya toast-custom-btn.
    const actions = document.createElement('div');
    actions.className = 'mt-3 flex items-center justify-end gap-2';

    const cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.className = 'toast-custom-btn confirm-toast-btn';
    cancel.style.setProperty('--toast-custom-btn-bg-rgb', '100, 116, 139');
    cancel.textContent = cancelText;
    cancel.addEventListener('click', handleCancel);

    const confirm = document.createElement('button');
    confirm.type = 'button';
    confirm.className = 'toast-custom-btn toast-btn-bg-info confirm-toast-btn';
    confirm.textContent = confirmText;
    confirm.addEventListener('click', handleConfirm);

    actions.appendChild(cancel);
    actions.appendChild(confirm);
    confirmCard.appendChild(actions);

    container.appendChild(confirmCard);

    // Animasi masuk — jeda 300ms seperti toast biasa.
    window.setTimeout(() => confirmCard.classList.add('show'), 300);

    confirmTimer = setTimeout(dismissConfirmToast, timeout);

    // Kembalikan card agar pemanggil bisa menutup manual bila perlu.
    return confirmCard;
};

// Tersedia global supaya bisa dipanggil langsung dari view mana pun.
window.confirmToast = confirmToast;

// Pertahankan handler btn-confirm-delete (delegasi ke confirmToast).
const showConfirmToast = (message, onConfirm) => {
    confirmToast({
        title: 'Konfirmasi Hapus',
        message,
        icon: 'ri-delete-bin-line',
        confirmText: 'Ya, Hapus',
        onConfirm,
    });
};

// Jalankan aksi asli elemen setelah konfirmasi disetujui — dipakai
// bersama oleh btn-confirm-delete dan btn-confirm-action.
const runConfirmedTrigger = (trigger) => {
    const form = trigger.form || trigger.closest('form');

    if (trigger.matches('[type="submit"]') && form) {
        form.requestSubmit(trigger);
    } else if (trigger.tagName === 'A' && trigger.href && trigger.href !== '#') {
        window.location.href = trigger.href;
    } else {
        trigger.dataset.confirmed = '1';
        trigger.click();
    }
};

// Handler btn-confirm-delete (aksi hapus khusus).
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
        runConfirmedTrigger(trigger);
    });
}, true);

/* ------------------------------------------------------------------
   Konfirmasi umum (btn-confirm-action)
   Cukup taro class `btn-confirm-action` pada tombol/link — toast
   konfirmasi oranye (ikon tanda tanya) muncul otomatis saat diklik.
   Pengaturan lewat attribute:
     data-confirm-message, data-confirm-title,
     data-confirm-text (tombol "ya"), data-confirm-cancel.
   Setelah "Ya, Lanjutkan" — tombol type=submit di-submit, link
   dinavigasi, atau tombol biasa di-click ulang.
------------------------------------------------------------------ */
document.addEventListener('click', (event) => {
    const trigger =
        event.target.closest && event.target.closest('.btn-confirm-action');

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

    confirmToast({
        title:
            trigger.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan',
        message:
            trigger.getAttribute('data-confirm-message') ||
            'Yakin melanjutkan aksi ini?',
        confirmText:
            trigger.getAttribute('data-confirm-text') || 'Ya, Lanjutkan',
        cancelText:
            trigger.getAttribute('data-confirm-cancel') || 'Batal',
        onConfirm: () => {
            runConfirmedTrigger(trigger);
        },
    });
}, true);