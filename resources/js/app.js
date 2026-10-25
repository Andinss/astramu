import './bootstrap';
import './data-table';
import './schedule-calendar';
import ApexCharts from 'apexcharts';
import SlimSelect from 'slim-select';

window.ApexCharts = ApexCharts;

/* ------------------------------------------------------------------
   Sidebar (buka / tutup)
   ------------------------------------------------------------------
   Seluruh state sidebar disimpan sebagai satu class `sidebar-open` pada
   <html>. Sidebar, topbar, dan offset konten diatur lewat CSS di
   resources/css/app.css, jadi ketiganya tidak akan pernah tidak sinkron.
   State tutup TIDAK diingat antar refresh — default desktop selalu
   terbuka (lihat inline script di layouts/layout.blade.php).
------------------------------------------------------------------ */

const DESKTOP_BREAKPOINT = 1024;

const root = document.documentElement;
const sidebar = document.getElementById('app-sidebar');
const backdrop = document.getElementById('app-backdrop');

if (sidebar) {
    const isOpen = () => root.classList.contains('sidebar-open');

    const setOpen = (open) => {
        root.classList.toggle('sidebar-open', open);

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

    // Sembunyikan sidebar otomatis saat layar mengecil.
    window.addEventListener('resize', () => {
        if (window.innerWidth < DESKTOP_BREAKPOINT && isOpen()) {
            setOpen(false);
        }
    });

    // Sinkronkan aria-expanded dengan state yang sudah dipasang inline.
    setOpen(isOpen());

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
   Dropdown notifikasi (lonceng di topbar)
   Meniru pola dropdown profil: toggle saat diklik, tutup saat klik
   di luar panel atau menekan Escape.
------------------------------------------------------------------ */

const notifButton = document.getElementById('notif-menu-button');
const notifMenu = document.getElementById('notif-menu');

if (notifButton && notifMenu) {
    const closeNotif = () => {
        notifMenu.classList.add('hidden');
        notifButton.setAttribute('aria-expanded', 'false');
    };

    notifButton.addEventListener('click', (event) => {
        event.stopPropagation();
        const willOpen = notifMenu.classList.contains('hidden');
        notifMenu.classList.toggle('hidden', !willOpen);
        notifButton.setAttribute('aria-expanded', String(willOpen));
    });

    // Cegah panel tertutup saat klik di dalamnya.
    notifMenu.addEventListener('click', (event) => {
        event.stopPropagation();
    });

    document.addEventListener('click', (event) => {
        if (!notifMenu.contains(event.target) && !notifButton.contains(event.target)) {
            closeNotif();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNotif();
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
    confirmCard.className = 'toast-item toast-info confirm-toast-card';
    confirmCard.setAttribute('role', 'alertdialog');
    confirmCard.setAttribute('aria-live', 'assertive');

    // Posisi & lebar diatur dari resources/css/app.css lewat class
    // `confirm-toast-card` (responsive: menempel kiri-kanan di layar
    // kecil). Cukup `position: fixed` di sini; inset dikendalikan CSS.
    confirmCard.style.position = 'fixed';
    confirmCard.style.setProperty('--toast-magic-info', color);
    confirmCard.style.setProperty('--toast-magic-info-rgb', hexToRgb(color));
    confirmCard.style.setProperty('--tm-toast-duration', timeout + 'ms');

    // Kartu dibuat ringkas: padding & jarak antar elemen lebih kecil
    // dari toast info biasa.
    confirmCard.style.setProperty('--tm-space-container', '0.7rem');
    confirmCard.style.setProperty('--tm-space-icon-gap', '0.5rem');
    confirmCard.style.setProperty('--tm-space-content-gap', '0.2rem');
    confirmCard.style.setProperty('--tm-space-close-gap', '0.4rem');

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
    actions.className = 'mt-2 flex items-center justify-end gap-2';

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

/* ------------------------------------------------------------------
   Hapus AJAX via axios (btn-ajax-delete)
   Class reusable — cukup taro `btn-ajax-delete` pada tombol plus
   attribute `data-url` (endpoint DELETE). Klik memunculkan toast
   konfirmasi; setelah "Ya, Hapus" data dihapus lewat axios tanpa
   reload halaman, baris terdekat dihapus dari tabel, dan toast
   sukses/gagal datang dari ToastMagic sisi klien.

   Attribute opsional:
     data-url              = URL DELETE (wajib)
     data-confirm-message  = pesan toast konfirmasi
     data-remove           = selector elemen yang dihapus dari DOM
                             setelah sukses (default: tr terdekat)
------------------------------------------------------------------ */
document.addEventListener('click', (event) => {
    const trigger =
        event.target.closest && event.target.closest('.btn-ajax-delete');

    if (!trigger) return;

    const url = trigger.getAttribute('data-url');

    if (!url) return;

    event.preventDefault();
    event.stopPropagation();
    event.stopImmediatePropagation();

    const message =
        trigger.getAttribute('data-confirm-message') || CONFIRM_DEFAULT_MESSAGE;

    confirmToast({
        title: 'Konfirmasi Hapus',
        message,
        icon: 'ri-delete-bin-line',
        confirmText: 'Ya, Hapus',
        onConfirm: async () => {
            // Cegah klik ganda selama permintaan berjalan.
            trigger.disabled = true;
            trigger.classList.add('opacity-50', 'pointer-events-none');

            try {
                // Kirim sebagai POST + spoofing _method=DELETE.
                // axios.delete() mengirim method DELETE polos, sedangkan
                // Laravel hanya mengenali DELETE yang datang dari POST
                // (form _method / header override) sehingga router menolak
                // dengan pesan "Supported methods: GET, HEAD, POST".
                const { data } = await window.axios.post(url, {
                    _method: 'DELETE',
                });

                if (window.toastMagic) {
                    const heading = data.title || 'Berhasil';
                    const description = data.message || 'Data berhasil dihapus.';
                    window.toastMagic.success(heading, description);
                }

                const removeSelector =
                    trigger.getAttribute('data-remove') || 'tr';
                const row = trigger.closest(removeSelector);

                if (row) {
                    row.remove();
                }
            } catch (error) {
                if (window.toastMagic) {
                    const data = error.response?.data;
                    window.toastMagic.error(
                        data?.title || 'Gagal Menghapus',
                        data?.message || 'Terjadi kesalahan saat menghapus data.'
                    );
                }
            } finally {
                trigger.disabled = false;
                trigger.classList.remove('opacity-50', 'pointer-events-none');
            }
        },
    });
}, true);

/* ------------------------------------------------------------------
   Upload berkas dengan preview + tombol remove (data-file-upload)
   Class reusable untuk input type="file" — cukup bungkus area upload
   dengan `data-file-upload`. Elemen preview (thumbnail/ikon, nama file,
   ukuran) dan tombol remove dibuat oleh JS, jadi markup view tetap tipis
   dan seragam di semua form. Drag & drop pada dropzone juga ditangani
   kelas ini.

   Kontrak markup:
     <div class="flex flex-col gap-4" data-file-upload>
         <label class="..." data-file-dropzone>
             <input type="file" name="..." accept="..." data-file-input class="hidden">
             ...
         </label>
     </div>

   Alias khusus gambar (dipakai form ruangan):
     data-image-upload, data-image-dropzone, data-image-input

   Preview menyesuaikan jenis berkas:
     • gambar (jpg/png/webp/...) → thumbnail <img>
     • pdf/doc/docx/...          → ikon berkas (pdf merah, doc biru, dll.)

   Attribute opsional pada wrapper:
     data-file-alt / data-image-alt = alt thumbnail (default: "Preview gambar")

   Event yang bisa ditangkap view:
     file:change  → detail: { file } (null saat dibersihkan)
     file:remove  → saat tombol remove ditekan
     (alias lama: image:change / image:remove — ikut di-dispatch)

   Inisialisasi ulang untuk konten yang dimasukkan dinamis:
     FileUploadField.init(container)

   Catatan: perintah show/hide dropzone & ganti jenis preview memakai
   inline style display (bukan class `hidden`) karena elemennya punya
   class `flex` — urutan utility display di CSS bisa membuat class
   `hidden` kalah menimpa.
------------------------------------------------------------------ */

const formatFileSize = (bytes) => {
    if (!Number.isFinite(bytes) || bytes <= 0) return '0 KB';

    const units = ['B', 'KB', 'MB', 'GB'];
    let value = bytes;
    let unit = 0;

    while (value >= 1024 && unit < units.length - 1) {
        value /= 1024;
        unit += 1;
    }

    return `${unit === 0 ? value : value.toFixed(1)} ${units[unit]}`;
};

// Ikon Remix + warna kotak preview untuk berkas non-gambar, per ekstensi.
const FILE_ICONS = {
    pdf: 'ri-file-pdf-2-line',
    doc: 'ri-file-word-2-line',
    docx: 'ri-file-word-2-line',
    xls: 'ri-file-excel-2-line',
    xlsx: 'ri-file-excel-2-line',
    csv: 'ri-file-excel-2-line',
    zip: 'ri-file-zip-line',
    rar: 'ri-file-zip-line',
    ppt: 'ri-file-ppt-2-line',
    pptx: 'ri-file-ppt-2-line',
    default: 'ri-file-text-line',
};

const FILE_ICON_STYLES = {
    pdf: 'bg-red-50 border-red-200 text-red-600',
    doc: 'bg-blue-50 border-blue-200 text-blue-600',
    docx: 'bg-blue-50 border-blue-200 text-blue-600',
    xls: 'bg-green-50 border-green-200 text-green-600',
    xlsx: 'bg-green-50 border-green-200 text-green-600',
    csv: 'bg-green-50 border-green-200 text-green-600',
    default: 'bg-slate-100 border-slate-200 text-slate-600',
};

const getFileExtension = (file) => {
    const match = /\.([a-z0-9]+)$/i.exec(file?.name || '');
    return match ? match[1].toLowerCase() : '';
};

const isImageFile = (file) => {
    if (!file) return false;
    return file.type
        ? file.type.startsWith('image/')
        : /\.(png|jpe?g|gif|webp|avif|bmp|svg)$/i.test(file.name || '');
};

class FileUploadField {
    /** Pasang semua wrapper [data-file-upload] / [data-image-upload] yang belum diinisialisasi. */
    static init(root = document) {
        if (!root || !root.querySelectorAll) return 0;

        const pending = Array.from(
            root.querySelectorAll('[data-file-upload], [data-image-upload]')
        ).filter((wrapper) => !wrapper.dataset.fileUploadReady);

        pending.forEach((wrapper) => {
            wrapper.dataset.fileUploadReady = '1';
            new FileUploadField(wrapper);
        });

        return pending.length;
    }

    constructor(wrapper, options = {}) {
        this.wrapper = wrapper;
        this.options = options;
        this.input =
            wrapper.querySelector('[data-file-input]') ||
            wrapper.querySelector('[data-image-input]') ||
            wrapper.querySelector('input[type="file"]');
        this.dropzone =
            options.dropzone ||
            wrapper.querySelector('[data-file-dropzone]') ||
            wrapper.querySelector('[data-image-dropzone]') ||
            wrapper.querySelector('label');

        if (!this.input) return;

        this.objectUrl = null;
        this.preview = null;

        this.bindEvents();
        this.wrapper.fileUpload = this;
        this.wrapper.imageUpload = this; // alias lama
    }

    bindEvents() {
        this.input.addEventListener('change', () => this.render());

        // Reset form (tombol "Batal"/"Reset") ikut membersihkan preview.
        const form = this.input.form;
        if (form) {
            form.addEventListener('reset', () => this.clear());
        }

        if (!this.dropzone) return;

        this.dropzone.addEventListener('dragenter', (event) => {
            event.preventDefault();
            this.dropzone.style.borderColor = '#2563eb';
        });

        this.dropzone.addEventListener('dragover', (event) => {
            event.preventDefault();
        });

        // relatedTarget dicek supaya border tidak kedip saat kursor
        // melewati ikon/teks di dalam dropzone.
        this.dropzone.addEventListener('dragleave', (event) => {
            if (!this.dropzone.contains(event.relatedTarget)) {
                this.dropzone.style.borderColor = '';
            }
        });

        this.dropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            this.dropzone.style.borderColor = '';

            const file = event.dataTransfer?.files?.[0];
            if (!file) return;

            // Masukkan file hasil drop ke input supaya submit biasa jalan.
            const transfer = new DataTransfer();
            transfer.items.add(file);
            this.input.files = transfer.files;
            this.render();
        });
    }

    /** Isi input dengan file tertentu (mis. dari luar input file). */
    setFile(file) {
        if (!file || !this.input) return;

        const transfer = new DataTransfer();
        transfer.items.add(file);
        this.input.files = transfer.files;
        this.render();
    }

    /** Render preview dari file yang sedang dipilih, atau bersihkan. */
    render() {
        if (!this.input) return;

        const file = this.input.files?.[0] || null;

        if (!file) {
            this.clear();
            return;
        }

        if (!this.preview) this.preview = this.buildPreview();

        const showImage = isImageFile(file);
        const imageEl = this.preview.querySelector('[data-preview-image]');
        const iconEl = this.preview.querySelector('[data-preview-icon]');
        const glyphEl = this.preview.querySelector('[data-preview-glyph]');

        this.revokeUrl();

        if (showImage) {
            this.objectUrl = URL.createObjectURL(file);
            imageEl.src = this.objectUrl;
        } else {
            imageEl.removeAttribute('src');
        }

        // Ikon berkas menyesuaikan ekstensi (pdf merah, doc biru, dll.).
        const extension = getFileExtension(file);
        iconEl.className =
            'w-12 h-12 rounded-lg border flex items-center justify-center shrink-0 ' +
            (FILE_ICON_STYLES[extension] || FILE_ICON_STYLES.default);
        glyphEl.className =
            (FILE_ICONS[extension] || FILE_ICONS.default) + ' text-[22px]';

        imageEl.style.display = showImage ? '' : 'none';
        iconEl.style.display = showImage ? 'none' : '';

        this.preview.querySelector('[data-preview-name]').textContent = file.name;
        this.preview.querySelector('[data-preview-size]').textContent =
            formatFileSize(file.size);

        if (this.dropzone) this.dropzone.style.display = 'none';

        if (!this.preview.isConnected) {
            if (this.dropzone) {
                this.dropzone.insertAdjacentElement('afterend', this.preview);
            } else {
                this.wrapper.appendChild(this.preview);
            }
        }

        this.emit('file:change', { file });
        this.emit('image:change', { file });
    }

    /** Buang preview + file yang dipilih, kembalikan dropzone. */
    clear() {
        if (!this.input) return;

        this.input.value = '';
        this.revokeUrl();

        if (this.preview && this.preview.isConnected) {
            this.preview.remove();
        }

        if (this.dropzone) this.dropzone.style.display = '';
    }

    revokeUrl() {
        if (this.objectUrl) {
            URL.revokeObjectURL(this.objectUrl);
            this.objectUrl = null;
        }
    }

    /** Dispatch event custom dari wrapper (untuk file:* dan alias image:*). */
    emit(name, detail = {}) {
        this.wrapper.dispatchEvent(
            new CustomEvent(name, { bubbles: true, detail })
        );
    }

    buildPreview() {
        const preview = document.createElement('div');
        preview.className =
            'flex items-center justify-between gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200';
        preview.setAttribute('data-file-preview', '');

        const info = document.createElement('div');
        info.className = 'flex items-center gap-3 min-w-0';

        const image = document.createElement('img');
        image.alt =
            this.wrapper.dataset.fileAlt ||
            this.wrapper.dataset.imageAlt ||
            'Preview berkas';
        image.className =
            'w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0';
        image.setAttribute('data-preview-image', '');

        // Kotak ikon untuk berkas non-gambar (pdf, doc, docx, ...).
        const icon = document.createElement('div');
        icon.className =
            'w-12 h-12 rounded-lg border flex items-center justify-center shrink-0 ' +
            FILE_ICON_STYLES.default;
        icon.style.display = 'none';
        icon.setAttribute('data-preview-icon', '');

        const glyph = document.createElement('i');
        glyph.className = FILE_ICONS.default + ' text-[22px]';
        glyph.setAttribute('aria-hidden', 'true');
        glyph.setAttribute('data-preview-glyph', '');
        icon.appendChild(glyph);

        const meta = document.createElement('div');
        meta.className = 'flex flex-col min-w-0';

        const name = document.createElement('span');
        name.className = 'text-[13px] font-semibold text-slate-900 truncate';
        name.setAttribute('data-preview-name', '');

        const size = document.createElement('span');
        size.className = 'text-[11px] text-slate-500';
        size.setAttribute('data-preview-size', '');

        meta.appendChild(name);
        meta.appendChild(size);
        info.appendChild(image);
        info.appendChild(icon);
        info.appendChild(meta);

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className =
            'shrink-0 w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-red-600 hover:border-red-300 hover:bg-red-50 flex items-center justify-center transition-colors';
        remove.title = 'Hapus berkas yang dipilih';
        remove.setAttribute('aria-label', 'Hapus berkas yang dipilih');
        remove.innerHTML = '<i class="ri-close-line text-[18px]" aria-hidden="true"></i>';
        remove.addEventListener('click', () => {
            this.clear();
            this.emit('file:remove', {});
            this.emit('file:change', { file: null });
            // Alias lama untuk form yang sudah memakai nama image:*.
            this.emit('image:remove', {});
            this.emit('image:change', { file: null });
        });

        preview.appendChild(info);
        preview.appendChild(remove);

        return preview;
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => FileUploadField.init());
} else {
    FileUploadField.init();
}

// Global supaya konten yang dimuat dinamis bisa diinisialisasi ulang.
window.FileUploadField = FileUploadField;
// Alias lama (form ruangan) — kelas yang sama.
window.ImageUploadField = FileUploadField;

/* ------------------------------------------------------------------
   SlimSelect — <select> di dalam <form> diganti dropdown SlimSelect
   Library: slim-select (sudah terpasang di package.json).

   Markup view TIDAK perlu diubah sama sekali: name, @selected, @error,
   required, dan class Tailwind pada <select> tetap dipakai apa adanya.
   Yang diandalkan dari SlimSelect:
     • <select> aslinya cuma di-hide, bukan dihapus — submit form,
       validasi required, dan baca value dari JS tetap jalan.
     • class Tailwind ikut disalin SlimSelect ke UI barunya, jadi tinggi
       40px, sudut rounded-xl, dan state error (@error → border-red-400)
       tetap tampil (di-counter ulang lewat CSS di app.css).
     • event `change` tetap dipancarkan ke <select> asli, jadi
       [data-autosubmit] (filter otomatis) tetap berfungsi.
     • opsi yang diganti dari JS (mis. dependensi unit → ruangan)
       disinkron otomatis lewat MutationObserver bawaan SlimSelect.

   Attribute opsional pada <select>:
     data-slim        → ikut dipasang meski di luar <form>
     data-slim-search → selalu tampilkan kolom pencarian
     data-slim-skip   → biarkan tetap memakai select bawaan browser

   Inisialisasi ulang untuk konten yang dimasukkan dinamis:
     SlimSelectField.init(container)
------------------------------------------------------------------ */

const initSlimSelects = (root = document) => {
    if (!root || !root.querySelectorAll) return 0;

    const selects = Array.from(
        root.querySelectorAll('form select, select[data-slim]')
    ).filter(
        (el) => !el.dataset.slimReady && !el.hasAttribute('data-slim-skip')
    );

    selects.forEach((el) => {
        el.dataset.slimReady = '1';

        new SlimSelect({
            select: el,
            settings: {
                // Kolom cari untuk daftar panjang atau <select> yang menandai
                // data-slim-search (mis. pilihan ruangan); daftar pendek
                // (status, kategori, dll.) pakai type-ahead bawaan.
                showSearch: el.hasAttribute('data-slim-search') || el.options.length >= 8,
                searchPlaceholder: 'Cari...',
            },
        });
    });

    return selects.length;
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSlimSelects);
} else {
    initSlimSelects();
}

window.SlimSelectField = { init: initSlimSelects, SlimSelect };