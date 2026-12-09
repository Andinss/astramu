import "./bootstrap";
import "./form-validation";
import "./data-table";
import "./modal";
import "./schedule-calendar";
import { initScheduleForm } from "./schedule-form";
import { initInventoryForm } from "./inventory-form";
import Splide from "@splidejs/splide";
import "@splidejs/splide/css";
import ApexCharts from "apexcharts";
import SlimSelect from "slim-select";
import { TimepickerUI } from "timepicker-ui";
import { Calendar } from "vanilla-calendar-pro";
import "vanilla-calendar-pro/styles/core.css";

window.ApexCharts = ApexCharts;


const DESKTOP_BREAKPOINT = 1024;

const root = document.documentElement;
const sidebar = document.getElementById("app-sidebar");
const backdrop = document.getElementById("app-backdrop");

if (sidebar) {
    const isOpen = () => root.classList.contains("sidebar-open");

    const setOpen = (open) => {
        const shouldLockScroll = open && window.innerWidth < DESKTOP_BREAKPOINT;

        root.classList.toggle("sidebar-open", open);
        document.body.classList.toggle("overflow-hidden", shouldLockScroll);

        document.querySelectorAll("[data-sidebar-toggle]").forEach((button) => {
            button.setAttribute("aria-expanded", String(open));
        });
    };

    document.querySelectorAll("[data-sidebar-toggle]").forEach((button) => {
        button.addEventListener("click", () => setOpen(!isOpen()));
    });

    document.querySelectorAll("[data-sidebar-close]").forEach((button) => {
        button.addEventListener("click", () => setOpen(false));
    });

    if (backdrop) {
        backdrop.addEventListener("click", () => setOpen(false));
    }

    // Sembunyikan sidebar otomatis saat layar mengecil.
    window.addEventListener("resize", () => {
        if (window.innerWidth < DESKTOP_BREAKPOINT) {
            if (isOpen()) {
                setOpen(false);
            }
        } else {
            document.body.classList.remove("overflow-hidden");
        }
    });

    // Sinkronkan aria-expanded dengan state yang sudah dipasang inline.
    setOpen(isOpen());

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && isOpen()) {
            setOpen(false);
        }
    });
}

/* ------------------------------------------------------------------
   Dropdown profil di topbar
------------------------------------------------------------------ */

const profileButton = document.getElementById("profile-menu-button");
const profileMenu = document.getElementById("profile-menu");

if (profileButton && profileMenu) {
    const closeMenu = () => {
        profileMenu.classList.add("hidden");
        profileButton.setAttribute("aria-expanded", "false");
    };

    profileButton.addEventListener("click", (event) => {
        event.stopPropagation();
        const willOpen = profileMenu.classList.contains("hidden");
        profileMenu.classList.toggle("hidden", !willOpen);
        profileButton.setAttribute("aria-expanded", String(willOpen));
    });

    document.addEventListener("click", (event) => {
        if (
            !profileMenu.contains(event.target) &&
            !profileButton.contains(event.target)
        ) {
            closeMenu();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeMenu();
        }
    });
}

/* ------------------------------------------------------------------
   Dropdown notifikasi (lonceng di topbar)
   Meniru pola dropdown profil: toggle saat diklik, tutup saat klik
   di luar panel atau menekan Escape.
------------------------------------------------------------------ */

const notifButton = document.getElementById("notif-menu-button");
const notifMenu = document.getElementById("notif-menu");

if (notifButton && notifMenu) {
    const closeNotif = () => {
        notifMenu.classList.add("hidden");
        notifButton.setAttribute("aria-expanded", "false");
    };

    notifButton.addEventListener("click", (event) => {
        event.stopPropagation();
        const willOpen = notifMenu.classList.contains("hidden");
        notifMenu.classList.toggle("hidden", !willOpen);
        notifButton.setAttribute("aria-expanded", String(willOpen));
    });

    // Cegah panel tertutup saat klik di dalamnya.
    notifMenu.addEventListener("click", (event) => {
        event.stopPropagation();
    });

    document.addEventListener("click", (event) => {
        if (
            !notifMenu.contains(event.target) &&
            !notifButton.contains(event.target)
        ) {
            closeNotif();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeNotif();
        }
    });

    /* ------------------------------------------------------------------
       Notifikasi real-time via Laravel Reverb.
       Channel private per user: App.Models.User.{id}
    ------------------------------------------------------------------ */
    const notifBadge = document.getElementById("notif-badge");
    const notifCount = document.getElementById("notif-count");
    const notifReadAllForm = document.getElementById("notif-read-all-form");
    const notifList = document.getElementById("notif-list");
    const notifEmpty = document.getElementById("notif-empty");
    const notifUserId = notifMenu.dataset.userId;
    const notifReadUrlTemplate = notifMenu.dataset.readUrlTemplate;

    const syncNotifCount = (count) => {
        const normalized = Math.max(0, Number(count) || 0);

        if (notifCount) {
            notifCount.textContent = String(normalized);
            notifCount.classList.toggle("hidden", normalized === 0);
        }

        if (notifBadge) {
            notifBadge.classList.toggle("hidden", normalized === 0);
        }

        if (notifReadAllForm) {
            notifReadAllForm.classList.toggle("hidden", normalized === 0);
        }
    };

    const currentNotifCount = () => Number(notifCount?.textContent ?? 0) || 0;

    const buildRealtimeNotif = (payload) => {
        const data = payload?.data ?? payload ?? {};
        const link = document.createElement("a");
        link.className =
            "flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors relative notif-realtime-item";

        const notificationId = payload?.id ?? data.id;
        const readUrlTemplate = notifReadUrlTemplate || "";
        link.href = notificationId && readUrlTemplate
            ? readUrlTemplate.replace("__ID__", encodeURIComponent(notificationId))
            : (data.url || "#");

        const iconWrap = document.createElement("span");
        iconWrap.className =
            "w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 " +
            (data.icon_bg || "bg-slate-100 text-slate-600 border-slate-200");

        const icon = document.createElement("i");
        icon.className = (data.icon || "ri-notification-3-line") + " text-[18px]";
        iconWrap.appendChild(icon);

        const body = document.createElement("div");
        body.className = "flex flex-col min-w-0 flex-1";

        const title = document.createElement("span");
        title.className = "text-[13px] font-semibold text-slate-900 leading-snug";
        title.textContent = data.title || "Notifikasi";

        const message = document.createElement("span");
        message.className = "text-[11px] text-slate-500 leading-snug mt-0.5";
        message.textContent = data.message || "-";

        const time = document.createElement("span");
        time.className = "text-[10px] text-slate-400 mt-1";
        time.textContent = "Baru saja";

        body.append(title, message, time);

        const dot = document.createElement("span");
        dot.className = "w-2 h-2 rounded-full bg-blue-600 shrink-0 mt-1.5";

        link.append(iconWrap, body, dot);

        return link;
    };

    if (window.Echo && notifUserId && notifList) {
        window.Echo.private(`App.Models.User.${notifUserId}`).notification((payload) => {
            notifList.prepend(buildRealtimeNotif(payload));

            if (notifEmpty) {
                notifEmpty.classList.add("hidden");
            }

            syncNotifCount(currentNotifCount() + 1);

            // Dropdown topbar cukup menampilkan 5 notifikasi terbaru.
            const items = notifList.querySelectorAll("a");
            if (items.length > 5) {
                items[items.length - 1].remove();
            }
        });
    }
}

/* ------------------------------------------------------------------
   Tombol mata password — tampilkan / sembunyikan kata sandi
------------------------------------------------------------------ */

const passwordInput = document.getElementById("password-input");
const passwordToggleButton = document.getElementById("toggle-password-btn");
const passwordToggleIcon = document.getElementById("password-toggle-icon");

if (passwordInput && passwordToggleButton && passwordToggleIcon) {
    passwordToggleButton.addEventListener("click", () => {
        const isPassword = passwordInput.type === "password";
        passwordInput.type = isPassword ? "text" : "password";
        passwordToggleIcon.classList.toggle("ri-eye-line", !isPassword);
        passwordToggleIcon.classList.toggle("ri-eye-off-line", isPassword);
    });
}

/* ------------------------------------------------------------------
   Helper submit AJAX (fetch) — dipakai bersama oleh login, logout,
   kirim email reset, dan simpan kata sandi baru.
   • Event `submit` di form (bukan click di tombol) + guard
     `isSubmitting` di awal handler — mencegah double-fire dari
     Enter + klik, dan menghormati validasi custom yang memanggil
     preventDefault sebelumnya (mis. cek konfirmasi password).
   • Tombol submit diberi attribute `disabled` (bukan cuma class)
     dengan HTML loading sebagai feedback visual.
   • Sukses: state TIDAK direset — tombol tetap locked sampai JS
     mengarahkan browser ke `data.redirect` dari server.
   • Gagal (password salah / rate limit / error jaringan): state
     direset, widget Turnstile di-refresh bila diminta (token-nya
     hanya sekali pakai), dan pesan ditampilkan lewat toast.
   Form yang memakai helper ini ditandai `data-ajax-submit-ready`,
   sehingga handler global `btn-loading` di bawah melewatinya.
------------------------------------------------------------------ */

const bindAjaxSubmit = (form, options = {}) => {
    if (!form || form.dataset.ajaxSubmitReady) return;

    form.dataset.ajaxSubmitReady = "1";

    const button = form.querySelector('button[type="submit"]');
    const originalHtml = button?.innerHTML ?? "";
    const loadingHtml =
        options.loadingHtml ||
        '<i class="ri-loader-4-line animate-spin text-[20px]"></i><span>Loading...</span>';
    let isSubmitting = false;

    const resetSubmitState = () => {
        isSubmitting = false;

        if (button) {
            button.disabled = false;
            button.innerHTML = originalHtml;
        }
    };

    const attach = () => {
        form.addEventListener("submit", async (event) => {
            // Validasi custom lain (mis. mencocokkan konfirmasi kata
            // sandi) boleh mencegah submit — hormati keputusannya.
            if (event.defaultPrevented) return;

            event.preventDefault();

            // Guard — masih ada proses berjalan? return saja.
            if (isSubmitting) return;

            isSubmitting = true;

            if (button) {
                button.disabled = true;
                button.innerHTML = loadingHtml;
            }

            const csrfToken = form.querySelector('input[name="_token"]')?.value;

            try {
                const response = await fetch(form.action, {
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                        ...(csrfToken ? { "X-CSRF-TOKEN": csrfToken } : {}),
                    },
                    body: new FormData(form),
                });

                // 419 = sesi/CSRF kadaluarsa — muat ulang halaman untuk
                // mendapat token baru (tombol locked selama reload).
                if (response.status === 419) {
                    window.location.reload();
                    return;
                }

                const data = await response.json().catch(() => null);

                if (!response.ok) {
                    throw new Error(
                        data?.message ||
                            options.fallbackError ||
                            "Terjadi kesalahan saat memproses permintaan.",
                    );
                }

                // Sukses — JANGAN reset `isSubmitting` / enable tombol.
                // Biarkan locked sampai browser berpindah halaman.
                window.location.href =
                    data?.redirect || options.fallbackRedirect || "/";
            } catch (error) {
                // Gagal — reset state, refresh Turnstile bila diminta.
                resetSubmitState();

                if (options.resetTurnstile && window.turnstile) {
                    window.turnstile.reset();
                }

                if (window.toastMagic) {
                    window.toastMagic.error(
                        options.errorTitle || "Error",
                        error.message,
                    );
                }
            }
        });
    };

    // Daftarkan lewat DOMContentLoaded supaya listener inline
    // (validasi custom) yang terdaftar lebih dulu bisa berjalan
    // sebelum fetch dikirim.
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", attach);
    } else {
        attach();
    }
};

const LOADING_TEMPLATE = (text) =>
    `<i class="ri-loader-4-line animate-spin text-[20px]"></i><span>${text}</span>`;

// Login — refresh Turnstile saat gagal karena token-nya sekali pakai.
const loginForm = document.getElementById("astramu-login-form");

if (loginForm) {
    bindAjaxSubmit(loginForm, {
        loadingHtml: LOADING_TEMPLATE("Logging in..."),
        resetTurnstile: true,
        errorTitle: "Login Gagal",
    });
}

// Logout — topbar, sidebar, dan form di halaman wajib ganti kata sandi.
document.querySelectorAll("form[data-logout-form]").forEach((form) => {
    bindAjaxSubmit(form, {
        loadingHtml: LOADING_TEMPLATE("Logging out..."),
        errorTitle: "Logout Gagal",
        fallbackRedirect: "/login",
    });
});

// Kirim tautan reset kata sandi lewat email.
const forgotForm = document.getElementById("astramu-forgot-form");

if (forgotForm) {
    bindAjaxSubmit(forgotForm, {
        loadingHtml: LOADING_TEMPLATE("Mengirim..."),
        errorTitle: "Gagal Mengirim",
    });
}

// Simpan kata sandi baru — via tautan email maupun wajib ganti
// setelah login (dua mode memakai form yang sama).
const resetForm = document.getElementById("astramu-reset-form");

if (resetForm) {
    bindAjaxSubmit(resetForm, {
        loadingHtml: LOADING_TEMPLATE("Menyimpan..."),
        errorTitle: "Gagal Simpan Kata Sandi",
    });
}

/* ------------------------------------------------------------------
    Tombol submit loading state
   Semua <button type="submit" class="btn-loading"> otomatis
   disable + tampilkan spinner saat form-nya di-submit, dan
   submit ganda pada form yang sama diblokir.
------------------------------------------------------------------ */

const submittingForms = new WeakSet();

/**
 * Idempotency key unik per percobaan submit. Dipertimbangkan sisi
 * server lewat middleware PreventDoubleSubmission (Cache::add atomik).
 */
const newIdempotencyKey = () => {
    if (window.crypto?.randomUUID) return window.crypto.randomUUID();

    const bytes = new Uint8Array(16);
    window.crypto?.getRandomValues?.(bytes);

    const hex = Array.from(bytes, (byte) => String(byte).padStart(2, "0")).join(
        "",
    );

    return (
        hex || `${Date.now()}-${Math.round(Math.random() * 1e12)}`
    );
};

document.addEventListener("submit", (event) => {
    const form = event.target;

    // Form yang memakai helper AJAX (fetch) menangani dirinya sendiri.
    if (form.dataset?.ajaxSubmitReady) return;

    // Form boleh membatalkan submit lewat validasi custom sendiri.
    if (event.defaultPrevented) return;

    let button = event.submitter;
    if (!button || !button.classList.contains("btn-loading")) {
        button = form.querySelector('button[type="submit"].btn-loading');
        if (!button) return;
    }

    if (submittingForms.has(form)) {
        event.preventDefault();
        return;
    }
    submittingForms.add(form);

    // Idempotency: hidden input unik per percobaan submit. Dibaca
    // PreventDoubleSubmission (header X-Idempotency-Key ATAU field ini).
    let idempotencyInput = form.querySelector('input[name="_idempotency"]');

    if (!idempotencyInput) {
        idempotencyInput = document.createElement("input");
        idempotencyInput.type = "hidden";
        idempotencyInput.name = "_idempotency";
        form.appendChild(idempotencyInput);
    }
    idempotencyInput.value = newIdempotencyKey();

    button.disabled = true;
    button.classList.add("opacity-70", "cursor-not-allowed");

    // Label seragam "Menyimpan..." — create/edit memakai form POST biasa
    // (full reload), jadi state tidak perlu direset manual: sukses maupun
    // gagal mengarah ke halaman baru yang tombolnya sudah fresh.
    button.innerHTML =
        '<i class="ri-loader-4-line animate-spin text-[20px]"></i><span>Menyimpan...</span>';
});

/* ------------------------------------------------------------------
   Toast Magic — ikon Remix
   Menukar ikon SVG bawaan toast dengan ikon Remix supaya
   seragam dengan ikon di seluruh aplikasi. Warna tipe info
   sendiri ditimpa lewat CSS di app.css (biru primer blue-600).
------------------------------------------------------------------ */

const TOAST_MAGIC_ICONS = {
    success: "ri-check-line",
    error: "ri-close-circle-line",
    warning: "ri-alert-line",
    info: "ri-information-line",
};

const applyToastMagicIcons = (toast) => {
    if (toast.dataset.tmRemixIcons) return;
    toast.dataset.tmRemixIcons = "1";

    const iconName =
        TOAST_MAGIC_ICONS[toast.dataset.toastItemType] ||
        TOAST_MAGIC_ICONS.info;

    const holder = toast.querySelector(".toast-body-icon-container");
    if (holder) {
        holder.textContent = "";

        const icon = document.createElement("i");
        icon.className = iconName;
        icon.setAttribute("aria-hidden", "true");
        icon.style.fontSize = "20px";
        holder.appendChild(icon);
    }

    const closeBtn = toast.querySelector(".toast-close-btn");
    if (closeBtn) {
        closeBtn.textContent = "";

        const closeIcon = document.createElement("i");
        closeIcon.className = "ri-close-line";
        closeIcon.setAttribute("aria-hidden", "true");
        closeIcon.style.fontSize = "14px";
        closeBtn.appendChild(closeIcon);
    }
};

const initToastMagicIcons = () => {
    if (!document.body) {
        document.addEventListener("DOMContentLoaded", initToastMagicIcons);
        return;
    }

    new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (!(node instanceof HTMLElement)) return;

                if (node.classList.contains("toast-item")) {
                    applyToastMagicIcons(node);
                }

                node.querySelectorAll(".toast-item").forEach(
                    applyToastMagicIcons,
                );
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

const CONFIRM_DEFAULT_MESSAGE = "Yakin menghapus data ini?";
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
        card.classList.add("hide");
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
    const clean = String(hex).replace("#", "");
    const full =
        clean.length === 3
            ? clean
                  .split("")
                  .map((c) => c + c)
                  .join("")
            : clean;
    const value = parseInt(full, 16);
    return `${(value >> 16) & 255}, ${(value >> 8) & 255}, ${value & 255}`;
};

const DEFAULT_CONFIRM_COLOR = "#f97316";

const confirmToast = (options = {}) => {
    const {
        title = "Konfirmasi Tindakan",
        message = "Yakin melanjutkan aksi ini?",
        icon = "ri-question-line",
        color = DEFAULT_CONFIRM_COLOR,
        confirmText = "Ya, Lanjutkan",
        cancelText = "Batal",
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
        document.querySelector(".toast-container") || document.body;

    confirmCard = document.createElement("div");
    confirmCard.className = "toast-item toast-info confirm-toast-card";
    confirmCard.setAttribute("role", "alertdialog");
    confirmCard.setAttribute("aria-live", "assertive");

    // Posisi & lebar diatur dari resources/css/app.css lewat class
    // `confirm-toast-card` (responsive: menempel kiri-kanan di layar
    // kecil). Cukup `position: fixed` di sini; inset dikendalikan CSS.
    confirmCard.style.position = "fixed";
    confirmCard.style.setProperty("--toast-magic-info", color);
    confirmCard.style.setProperty("--toast-magic-info-rgb", hexToRgb(color));
    confirmCard.style.setProperty("--tm-toast-duration", timeout + "ms");

    // Kartu dibuat ringkas: padding & jarak antar elemen lebih kecil
    // dari toast info biasa.
    confirmCard.style.setProperty("--tm-space-container", "0.7rem");
    confirmCard.style.setProperty("--tm-space-icon-gap", "0.5rem");
    confirmCard.style.setProperty("--tm-space-content-gap", "0.2rem");
    confirmCard.style.setProperty("--tm-space-close-gap", "0.4rem");

    const relative = document.createElement("div");
    relative.className = "toast-magic-relative";

    const center = document.createElement("div");
    center.className = "toast-item-content-center";

    const body = document.createElement("div");
    body.className = "toast-body";

    const iconContainer = document.createElement("span");
    iconContainer.className = "toast-body-icon-container toast-text-info";

    const iconEl = document.createElement("i");
    iconEl.className = icon;
    iconEl.setAttribute("aria-hidden", "true");
    iconContainer.appendChild(iconEl);

    const text = document.createElement("div");
    text.className = "toast-body-container";

    const titleWrap = document.createElement("div");
    titleWrap.className = "toast-body-title";
    const heading = document.createElement("h4");
    heading.textContent = title;
    titleWrap.appendChild(heading);

    const description = document.createElement("p");
    description.className = "toast-body-description";
    description.textContent = message;

    text.appendChild(titleWrap);
    text.appendChild(description);

    const end = document.createElement("div");
    end.className = "toast-body-end";

    const closeBtn = document.createElement("button");
    closeBtn.type = "button";
    closeBtn.className = "toast-close-btn";
    closeBtn.setAttribute("aria-label", "Tutup konfirmasi");
    closeBtn.addEventListener("click", handleCancel);

    const closeIcon = document.createElement("i");
    closeIcon.className = "ri-close-line";
    closeIcon.setAttribute("aria-hidden", "true");
    closeBtn.appendChild(closeIcon);
    end.appendChild(closeBtn);

    body.appendChild(iconContainer);
    body.appendChild(text);
    center.appendChild(body);
    center.appendChild(end);
    relative.appendChild(center);
    confirmCard.appendChild(relative);

    // Aksi Batal / Ya, Lanjutkan memakai gaya toast-custom-btn.
    const actions = document.createElement("div");
    actions.className = "mt-2 flex items-center justify-end gap-2";

    const cancel = document.createElement("button");
    cancel.type = "button";
    cancel.className = "toast-custom-btn confirm-toast-btn";
    cancel.style.setProperty("--toast-custom-btn-bg-rgb", "100, 116, 139");
    cancel.textContent = cancelText;
    cancel.addEventListener("click", handleCancel);

    const confirm = document.createElement("button");
    confirm.type = "button";
    confirm.className = "toast-custom-btn toast-btn-bg-info confirm-toast-btn";
    confirm.textContent = confirmText;
    confirm.addEventListener("click", handleConfirm);

    actions.appendChild(cancel);
    actions.appendChild(confirm);
    confirmCard.appendChild(actions);

    container.appendChild(confirmCard);

    // Animasi masuk — jeda 300ms seperti toast biasa.
    window.setTimeout(() => confirmCard.classList.add("show"), 300);

    confirmTimer = setTimeout(dismissConfirmToast, timeout);

    // Kembalikan card agar pemanggil bisa menutup manual bila perlu.
    return confirmCard;
};

// Tersedia global supaya bisa dipanggil langsung dari view mana pun.
window.confirmToast = confirmToast;

/* ------------------------------------------------------------------
   Ringkasan halaman (kartu statistik) tanpa reload
   Setelah aksi hapus AJAX sukses, ambil ulang halaman yang sama lalu
   tukar HANYA blok yang ditandai `data-summary-cards`. Dengan begitu
   angka kartu (total, aktif, pending, dll.) ikut berubah tanpa
   me-reload seluruh halaman.
------------------------------------------------------------------ */
const SUMMARY_SELECTOR = "[data-summary-cards]";

const refreshSummaryCards = async () => {
    const containers = Array.from(document.querySelectorAll(SUMMARY_SELECTOR));

    if (!containers.length) return;

    try {
        const response = await fetch(window.location.href, {
            credentials: "same-origin",
            cache: "no-store",
            headers: { Accept: "text/html" },
        });

        if (!response.ok) return;

        const html = await response.text();
        const doc = new DOMParser().parseFromString(html, "text/html");
        const freshContainers = Array.from(
            doc.querySelectorAll(SUMMARY_SELECTOR),
        );

        containers.forEach((element, index) => {
            const fresh = freshContainers[index];

            if (fresh) {
                element.replaceWith(document.importNode(fresh, true));
            }
        });
    } catch (error) {
        // Diamkan saja — kartu lama tetap tampil bila gagal.
    }
};

/* ------------------------------------------------------------------
   Toast setelah redirect
   Untuk hapus di halaman detail yang harus kembali ke daftar, pesan
   sukses dititipkan ke sessionStorage lalu ditampilkan di halaman
   tujuan.
------------------------------------------------------------------ */
const QUEUED_TOAST_KEY = "astramu:queued-toast";

const queueToast = (type, title, message) => {
    try {
        sessionStorage.setItem(
            QUEUED_TOAST_KEY,
            JSON.stringify({ type, title, message }),
        );
    } catch (error) {
        // sessionStorage tidak tersedia — abaikan.
    }
};

const flushQueuedToast = () => {
    try {
        const raw = sessionStorage.getItem(QUEUED_TOAST_KEY);

        if (!raw) return;

        sessionStorage.removeItem(QUEUED_TOAST_KEY);

        const payload = JSON.parse(raw);
        const show =
            window.toastMagic?.[payload?.type] || window.toastMagic?.success;

        if (payload?.message && show) {
            show(payload.title || "Berhasil", payload.message);
        }
    } catch (error) {
        // Payload rusak — abaikan.
    }
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", flushQueuedToast);
} else {
    flushQueuedToast();
}

// Pertahankan handler btn-confirm-delete (delegasi ke confirmToast).
const showConfirmToast = (message, onConfirm) => {
    confirmToast({
        title: "Konfirmasi Hapus",
        message,
        icon: "ri-delete-bin-line",
        confirmText: "Ya, Hapus",
        onConfirm,
    });
};

// Jalankan aksi asli elemen setelah konfirmasi disetujui — dipakai
// bersama oleh btn-confirm-delete dan btn-confirm-action.
const runConfirmedTrigger = (trigger) => {
    const form = trigger.form || trigger.closest("form");

    if (trigger.matches('[type="submit"]') && form) {
        form.requestSubmit(trigger);
    } else if (
        trigger.tagName === "A" &&
        trigger.href &&
        trigger.href !== "#"
    ) {
        window.location.href = trigger.href;
    } else {
        trigger.dataset.confirmed = "1";
        trigger.click();
    }
};

// Handler btn-confirm-delete (aksi hapus khusus).
document.addEventListener(
    "click",
    (event) => {
        const trigger =
            event.target.closest && event.target.closest(".btn-confirm-delete");

        if (!trigger) return;

        // Klik ulang setelah pengguna menekan "Ya, Lanjutkan" —
        // biarkan handler asli tombol jalan.
        if (trigger.dataset.confirmed === "1") {
            delete trigger.dataset.confirmed;
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

        const message =
            trigger.getAttribute("data-confirm-message") ||
            CONFIRM_DEFAULT_MESSAGE;

        showConfirmToast(message, () => {
            runConfirmedTrigger(trigger);
        });
    },
    true,
);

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
document.addEventListener(
    "click",
    (event) => {
        const trigger =
            event.target.closest && event.target.closest(".btn-confirm-action");

        if (!trigger) return;

        // Klik ulang setelah pengguna menekan "Ya, Lanjutkan" —
        // biarkan handler asli tombol jalan.
        if (trigger.dataset.confirmed === "1") {
            delete trigger.dataset.confirmed;
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

        confirmToast({
            title:
                trigger.getAttribute("data-confirm-title") ||
                "Konfirmasi Tindakan",
            message:
                trigger.getAttribute("data-confirm-message") ||
                "Yakin melanjutkan aksi ini?",
            confirmText:
                trigger.getAttribute("data-confirm-text") || "Ya, Lanjutkan",
            cancelText: trigger.getAttribute("data-confirm-cancel") || "Batal",
            onConfirm: () => {
                runConfirmedTrigger(trigger);
            },
        });
    },
    true,
);

document.addEventListener(
    "click",
    (event) => {
        const trigger =
            event.target.closest && event.target.closest(".btn-ajax-delete");

        if (!trigger) return;

        const url = trigger.getAttribute("data-url");

        if (!url) return;

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

        const message =
            trigger.getAttribute("data-confirm-message") ||
            CONFIRM_DEFAULT_MESSAGE;

        confirmToast({
            title: "Konfirmasi Hapus",
            message,
            icon: "ri-delete-bin-line",
            confirmText: "Ya, Hapus",
            onConfirm: async () => {
                // Cegah klik ganda selama permintaan berjalan.
                trigger.disabled = true;
                trigger.classList.add("opacity-50", "pointer-events-none");

                try {
              
                    const { data } = await window.axios.post(url, {
                        _method: "DELETE",
                    });

                    const heading = data?.title || "Berhasil";
                    const description =
                        data?.message || "Data berhasil dihapus.";

                    const removeSelector =
                        trigger.getAttribute("data-remove") || "tr";
                    const row = trigger.closest(removeSelector);

                    if (row) {
                        const table = row.closest("table[data-table]");

                        row.remove();

                        // Beri tahu data-table.js supaya total & pagination
                        // ikut menghitung ulang tanpa reload.
                        if (table) {
                            table.dispatchEvent(
                                new CustomEvent("data-table:row-removed", {
                                    detail: { row },
                                }),
                            );
                        }
                    }

                    // Halaman detail: tampilkan pesan setelah pindah ke daftar.
                    const redirect = trigger.getAttribute("data-redirect");

                    if (redirect) {
                        queueToast("success", heading, description);
                        window.location.href = redirect;

                        return;
                    }

                    if (window.toastMagic) {
                        window.toastMagic.success(heading, description);
                    }

                    // Kartu statistik di atas tabel ikut berubah tanpa reload.
                    refreshSummaryCards();
                } catch (error) {
                    if (window.toastMagic) {
                        const data = error.response?.data;
                        window.toastMagic.error(
                            data?.title || "Gagal Menghapus",
                            data?.message ||
                                "Terjadi kesalahan saat menghapus data.",
                        );
                    }
                } finally {
                    trigger.disabled = false;
                    trigger.classList.remove(
                        "opacity-50",
                        "pointer-events-none",
                    );
                }
            },
        });
    },
    true,
);


const formatFileSize = (bytes) => {
    if (!Number.isFinite(bytes) || bytes <= 0) return "0 KB";

    const units = ["B", "KB", "MB", "GB"];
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
    pdf: "ri-file-pdf-2-line",
    doc: "ri-file-word-2-line",
    docx: "ri-file-word-2-line",
    xls: "ri-file-excel-2-line",
    xlsx: "ri-file-excel-2-line",
    csv: "ri-file-excel-2-line",
    zip: "ri-file-zip-line",
    rar: "ri-file-zip-line",
    ppt: "ri-file-ppt-2-line",
    pptx: "ri-file-ppt-2-line",
    default: "ri-file-text-line",
};

const FILE_ICON_STYLES = {
    pdf: "bg-red-50 border-red-200 text-red-600",
    doc: "bg-blue-50 border-blue-200 text-blue-600",
    docx: "bg-blue-50 border-blue-200 text-blue-600",
    xls: "bg-green-50 border-green-200 text-green-600",
    xlsx: "bg-green-50 border-green-200 text-green-600",
    csv: "bg-green-50 border-green-200 text-green-600",
    default: "bg-slate-100 border-slate-200 text-slate-600",
};

const getFileExtension = (file) => {
    const match = /\.([a-z0-9]+)$/i.exec(file?.name || "");
    return match ? match[1].toLowerCase() : "";
};

const isImageFile = (file) => {
    if (!file) return false;
    return file.type
        ? file.type.startsWith("image/")
        : /\.(png|jpe?g|gif|webp|avif|bmp|svg)$/i.test(file.name || "");
};

class FileUploadField {
    /** Pasang semua wrapper [data-file-upload] / [data-image-upload] yang belum diinisialisasi. */
    static init(root = document) {
        if (!root || !root.querySelectorAll) return 0;

        const pending = Array.from(
            root.querySelectorAll("[data-file-upload], [data-image-upload]"),
        ).filter((wrapper) => !wrapper.dataset.fileUploadReady);

        pending.forEach((wrapper) => {
            wrapper.dataset.fileUploadReady = "1";
            new FileUploadField(wrapper);
        });

        return pending.length;
    }

    constructor(wrapper, options = {}) {
        this.wrapper = wrapper;
        this.options = options;
        this.input =
            wrapper.querySelector("[data-file-input]") ||
            wrapper.querySelector("[data-image-input]") ||
            wrapper.querySelector('input[type="file"]');
        this.dropzone =
            options.dropzone ||
            wrapper.querySelector("[data-file-dropzone]") ||
            wrapper.querySelector("[data-image-dropzone]") ||
            wrapper.querySelector("label");

        if (!this.input) return;

        this.objectUrl = null;
        this.preview = null;

        this.bindEvents();
        this.wrapper.fileUpload = this;
        this.wrapper.imageUpload = this; // alias lama
    }

    bindEvents() {
        this.input.addEventListener("change", () => this.render());

        // Reset form (tombol "Batal"/"Reset") ikut membersihkan preview.
        const form = this.input.form;
        if (form) {
            form.addEventListener("reset", () => this.clear());
        }

        if (!this.dropzone) return;

        this.dropzone.addEventListener("dragenter", (event) => {
            event.preventDefault();
            this.dropzone.style.borderColor = "#2563eb";
        });

        this.dropzone.addEventListener("dragover", (event) => {
            event.preventDefault();
        });

        // relatedTarget dicek supaya border tidak kedip saat kursor
        // melewati ikon/teks di dalam dropzone.
        this.dropzone.addEventListener("dragleave", (event) => {
            if (!this.dropzone.contains(event.relatedTarget)) {
                this.dropzone.style.borderColor = "";
            }
        });

        this.dropzone.addEventListener("drop", (event) => {
            event.preventDefault();
            this.dropzone.style.borderColor = "";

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
        const imageEl = this.preview.querySelector("[data-preview-image]");
        const iconEl = this.preview.querySelector("[data-preview-icon]");
        const glyphEl = this.preview.querySelector("[data-preview-glyph]");

        this.revokeUrl();

        if (showImage) {
            this.objectUrl = URL.createObjectURL(file);
            imageEl.src = this.objectUrl;
        } else {
            imageEl.removeAttribute("src");
        }

        // Ikon berkas menyesuaikan ekstensi (pdf merah, doc biru, dll.).
        const extension = getFileExtension(file);
        iconEl.className =
            "w-12 h-12 rounded-lg border flex items-center justify-center shrink-0 " +
            (FILE_ICON_STYLES[extension] || FILE_ICON_STYLES.default);
        glyphEl.className =
            (FILE_ICONS[extension] || FILE_ICONS.default) + " text-[22px]";

        imageEl.style.display = showImage ? "" : "none";
        iconEl.style.display = showImage ? "none" : "";

        this.preview.querySelector("[data-preview-name]").textContent =
            file.name;
        this.preview.querySelector("[data-preview-size]").textContent =
            formatFileSize(file.size);

        if (this.dropzone) this.dropzone.style.display = "none";

        if (!this.preview.isConnected) {
            if (this.dropzone) {
                this.dropzone.insertAdjacentElement("afterend", this.preview);
            } else {
                this.wrapper.appendChild(this.preview);
            }
        }

        this.emit("file:change", { file });
        this.emit("image:change", { file });
    }

    /** Buang preview + file yang dipilih, kembalikan dropzone. */
    clear() {
        if (!this.input) return;

        this.input.value = "";
        this.revokeUrl();

        if (this.preview && this.preview.isConnected) {
            this.preview.remove();
        }

        if (this.dropzone) this.dropzone.style.display = "";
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
            new CustomEvent(name, { bubbles: true, detail }),
        );
    }

    buildPreview() {
        const preview = document.createElement("div");
        preview.className =
            "flex items-center justify-between gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200";
        preview.setAttribute("data-file-preview", "");

        const info = document.createElement("div");
        info.className = "flex items-center gap-3 min-w-0";

        const image = document.createElement("img");
        image.alt =
            this.wrapper.dataset.fileAlt ||
            this.wrapper.dataset.imageAlt ||
            "Preview berkas";
        image.className =
            "w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0";
        image.setAttribute("data-preview-image", "");

        // Kotak ikon untuk berkas non-gambar (pdf, doc, docx, ...).
        const icon = document.createElement("div");
        icon.className =
            "w-12 h-12 rounded-lg border flex items-center justify-center shrink-0 " +
            FILE_ICON_STYLES.default;
        icon.style.display = "none";
        icon.setAttribute("data-preview-icon", "");

        const glyph = document.createElement("i");
        glyph.className = FILE_ICONS.default + " text-[22px]";
        glyph.setAttribute("aria-hidden", "true");
        glyph.setAttribute("data-preview-glyph", "");
        icon.appendChild(glyph);

        const meta = document.createElement("div");
        meta.className = "flex flex-col min-w-0";

        const name = document.createElement("span");
        name.className = "text-[13px] font-semibold text-slate-900 truncate";
        name.setAttribute("data-preview-name", "");

        const size = document.createElement("span");
        size.className = "text-[11px] text-slate-500";
        size.setAttribute("data-preview-size", "");

        meta.appendChild(name);
        meta.appendChild(size);
        info.appendChild(image);
        info.appendChild(icon);
        info.appendChild(meta);

        const remove = document.createElement("button");
        remove.type = "button";
        remove.className =
            "shrink-0 w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-red-600 hover:border-red-300 hover:bg-red-50 flex items-center justify-center transition-colors";
        remove.title = "Hapus berkas yang dipilih";
        remove.setAttribute("aria-label", "Hapus berkas yang dipilih");
        remove.innerHTML =
            '<i class="ri-close-line text-[18px]" aria-hidden="true"></i>';
        remove.addEventListener("click", () => {
            this.clear();
            this.emit("file:remove", {});
            this.emit("file:change", { file: null });
            // Alias lama untuk form yang sudah memakai nama image:*.
            this.emit("image:remove", {});
            this.emit("image:change", { file: null });
        });

        preview.appendChild(info);
        preview.appendChild(remove);

        return preview;
    }
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => FileUploadField.init());
} else {
    FileUploadField.init();
}

// Global supaya konten yang dimuat dinamis bisa diinisialisasi ulang.
window.FileUploadField = FileUploadField;
// Alias lama (form ruangan) — kelas yang sama.
window.ImageUploadField = FileUploadField;

const initSlimSelects = (root = document) => {
    if (!root || !root.querySelectorAll) return 0;

    const selects = Array.from(
        root.querySelectorAll("form select, select[data-slim]"),
    ).filter(
        (el) => !el.dataset.slimReady && !el.hasAttribute("data-slim-skip"),
    );

    selects.forEach((el) => {
        el.dataset.slimReady = "1";

        // Simpan instance agar select dinamis (mis. form jadwal) bisa
        // memperbarui opsi lewat setData()/setSelected().
        el.slimSelect = new SlimSelect({
            select: el,
            settings: {
              
                showSearch:
                    el.hasAttribute("data-slim-search") ||
                    el.options.length >= 8,
                searchPlaceholder: "Cari...",
            },
        });
    });

    return selects.length;
};

const bootScheduleForm = () => {
    initSlimSelects();
    initScheduleForm();
    initInventoryForm();
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootScheduleForm);
} else {
    bootScheduleForm();
}

window.SlimSelectField = { init: initSlimSelects, SlimSelect };


if (typeof Splide !== "undefined") {
    class RoomImageUploader {
        constructor(wrapper) {
            this.wrapper = wrapper;
            this.form = wrapper.closest("form");
            // Binding rute memakai kolom `code` (Room::getRouteKeyName),
            // jadi URL aksi harus memakai kode ruangan, bukan UUID.
            this.roomId =
                wrapper.dataset.roomCode || wrapper.dataset.roomId || "";
            this.isCreate = !this.roomId;

            this.uploadSlots = wrapper.querySelectorAll(".image-upload-slot");
            this.imageInputs = wrapper.querySelectorAll(".room-image-input");
            this.previewSlider = wrapper.querySelector(".room-images-preview");
            this.hiddenImagesInput = document.getElementById(
                "images-hidden-input",
            );
            this.hiddenMainImageInput = document.getElementById(
                "image-room-hidden-input",
            );

            this.existingImages = [];
            this.pendingFiles = []; // hanya dipakai di mode create
            this.objectUrls = [];

            this.init();
        }

        init() {
            // Ambil gambar lama dari preview slider (jika ada)
            if (this.previewSlider) {
                this.previewSlider
                    .querySelectorAll(".splide__slide img")
                    .forEach((img) => {
                        const path = img.src.replace(
                            window.location.origin + "/",
                            "",
                        );
                        if (path && !this.existingImages.includes(path)) {
                            this.existingImages.push(path);
                        }
                    });
            }

            this.mountSlider("#room-images-upload");
            if (this.existingImages.length > 0)
                this.mountSlider("#room-images-preview");

            // Handler input file
            this.imageInputs.forEach((input) => {
                input.addEventListener("change", (e) =>
                    this.handleImageUpload(e),
                );
            });

            // Klik slot → buka file picker
            this.uploadSlots.forEach((slot) => {
                slot.addEventListener("click", (e) => {
                    if (e.target.closest(".remove-existing-image")) return;
                    const input = slot.querySelector(".room-image-input");
                    if (input) input.click();
                });
            });

            // Tombol hapus di preview (jika ada)
            this.wrapper
                .querySelectorAll(".remove-existing-image")
                .forEach((btn) => {
                    btn.addEventListener("click", (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        const path = btn.dataset.path;
                        if (!path) return;

                        if (this.isCreate) {
                            this.pendingFiles = this.pendingFiles.filter(
                                (p) => p.path !== path,
                            );
                            this.revokeAllUrls();
                            this.existingImages = this.existingImages.filter(
                                (p) => p !== path,
                            );
                            this.updateHiddenInputs();
                            this.rerenderPendingPreview();
                        } else {
                            this.removeExistingImage(path);
                        }
                    });
                });

            // Saat submit: semua foto yang dipilih (create maupun edit) baru
            // dikirim ke server di sini. Sebelum submit server belum menerima
            // apa pun, jadi tombol "Batal" tidak mengubah gambar.
            this.buildMultipartInput();
            this.form?.addEventListener("submit", () => {
                this.syncMultipartInput();
                this.syncReplacePaths();
            });
        }

        mountSlider(selector) {
            const el = this.wrapper.querySelector(selector);
            if (!el) return;
            if (el.__splide__) el.__splide__.destroy();
            new Splide(el, {
                type: "loop",
                perPage: 3,
                perMove: 1,
                gap: "1rem",
                pagination: false,
                arrows: true,
                breakpoints: { 640: { perPage: 2 } },
            }).mount();
        }

        buildMultipartInput() {
            if (this.form.querySelector('input[name="new_images[]"]')) return;
            const multi = document.createElement("input");
            multi.type = "file";
            multi.name = "new_images[]";
            multi.multiple = true;
            multi.style.display = "none";
            multi.dataset.pendingImages = "1";
            this.form.appendChild(multi);
            this.multipartInput = multi;
        }

        syncMultipartInput() {
            if (!this.multipartInput) return;
            const dt = new DataTransfer();
            this.pendingFiles.forEach((item) => dt.items.add(item.file));
            this.multipartInput.files = dt.files;
        }

        /**
         * Path lama yang diganti, urutannya sejajar dengan `new_images[]`.
         * String kosong = foto baru (ditambahkan, bukan menggantikan).
         */
        syncReplacePaths() {
            if (!this.form) return;

            let input = this.form.querySelector('input[name="replace_paths"]');
            if (!input) {
                input = document.createElement("input");
                input.type = "hidden";
                input.name = "replace_paths";
                this.form.appendChild(input);
            }

            input.value = JSON.stringify(
                this.pendingFiles.map((item) => item.oldPath || ""),
            );
        }

        handleImageUpload(event) {
            const input = event.target;
            const slot = input.closest(".image-upload-slot");

            if (!input.files || input.files.length === 0) return;

            const file = input.files[0];

            if (!file.type.startsWith("image/")) {
                this.showError("File harus berupa gambar");
                this.resetInput(input);
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                this.showError("Ukuran file maksimal 5MB");
                this.resetInput(input);
                return;
            }

            // Foto hanya ditahan di browser sampai form disubmit. Path lama
            // (dari server) diambil sekali saja, karena setelah preview lokal
            // dipasang dataset slot berisi object URL.
            const staged = this.pendingFiles.find((item) => item.slot === slot);
            // Path lama dibaca dari input file (di blade hanya input yang punya
            // `data-existing-path`), supaya server tahu gambar mana yang
            // diganti — bukan ditambahkan.
            const oldPath = staged
                ? staged.oldPath
                : input.dataset.existingPath ||
                  slot.dataset.existingPath ||
                  "";

            const localUrl = URL.createObjectURL(file);
            this.objectUrls.push(localUrl);

            if (staged) {
                // Pilih ulang pada slot yang sama = ganti berkas.
                URL.revokeObjectURL(staged.path);
                staged.file = file;
                staged.path = localUrl;
            } else {
                this.pendingFiles.push({ file, path: localUrl, oldPath, slot });
            }

            slot.dataset.existing = "1";
            slot.dataset.existingPath = localUrl;
            input.setAttribute("data-existing", "1");
            input.setAttribute("data-existing-path", localUrl);

            this.renderSlotPreview(slot, localUrl);

            const imageIndex = oldPath
                ? this.existingImages.indexOf(oldPath)
                : -1;
            if (imageIndex > -1) {
                this.existingImages[imageIndex] = localUrl;
            } else if (!staged) {
                this.existingImages.push(localUrl);
            }

            this.syncMultipartInput();
            this.syncReplacePaths();
            this.updateHiddenInputs();
            this.rerenderPendingPreview();
            this.resetInput(input);

            const sliderEl = this.wrapper.querySelector("#room-images-upload");
            if (sliderEl && sliderEl.__splide__) sliderEl.__splide__.refresh();
        }

        getUploadUrl() {
            const template =
                window.__ROUTES__?.roomUploadImage ||
                "/dashboard/rooms/__ROOM__/images/upload";

            return template.replace(
                "__ROOM__",
                encodeURIComponent(this.roomId),
            );
        }

        getDeleteUrl() {
            const template =
                window.__ROUTES__?.roomDeleteImage ||
                "/dashboard/rooms/__ROOM__/images";

            return template.replace(
                "__ROOM__",
                encodeURIComponent(this.roomId),
            );
        }

        /** URL publik untuk path relatif di disk `public`. */
        buildImageUrl(path) {
            if (!path) return "";
            if (/^(blob:|data:|https?:)/i.test(path)) return path;

            return (
                window.location.origin +
                "/storage/" +
                String(path).replace(/^\/+/, "")
            );
        }

        /** Tampilkan gambar pada slot, termasuk slot yang masih kosong. */
        renderSlotPreview(slot, src) {
            if (!slot || !src) return;

            const img = slot.querySelector("img");
            if (img) {
                img.src = src;
            } else {
                const placeholder = slot.querySelector(".ri-add-line");
                if (placeholder) {
                    const newImg = document.createElement("img");
                    newImg.src = src;
                    newImg.alt = "Foto ruangan";
                    newImg.className =
                        "w-full h-32 object-cover rounded-lg mb-2";
                    placeholder.replaceWith(newImg);
                }
            }

            const label = slot.querySelector("span");
            if (label) label.textContent = "Klik untuk ganti";
        }

        updateHiddenInputs() {
            if (this.hiddenImagesInput) {
                const value = this.isCreate
                    ? JSON.stringify(
                          this.existingImages.filter(
                              (p) => !p.startsWith("blob:"),
                          ),
                      )
                    : JSON.stringify(this.existingImages);
                this.hiddenImagesInput.value = value;
            }
            if (this.hiddenMainImageInput && this.existingImages.length > 0) {
                const first = this.existingImages[0];
                if (!first.startsWith("blob:")) {
                    this.hiddenMainImageInput.value = first;
                }
            }
        }

        updatePreviewSlider() {
            if (!this.previewSlider) return;
            const list = this.previewSlider.querySelector(".splide__list");
            if (!list) return;

            list.innerHTML = "";

            this.existingImages.forEach((imagePath) => {
                const slide = document.createElement("li");
                slide.className = "splide__slide";

                const imgContainer = document.createElement("div");
                imgContainer.className = "relative group";

                const img = document.createElement("img");
                img.src = this.buildImageUrl(imagePath);
                img.alt = "Foto ruangan";
                img.className =
                    "w-full h-48 object-cover rounded-lg border border-slate-200";

                const removeBtn = document.createElement("button");
                removeBtn.type = "button";
                removeBtn.className =
                    "remove-existing-image absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity";
                removeBtn.innerHTML = '<i class="ri-close-line"></i>';
                removeBtn.dataset.path = imagePath;
                removeBtn.addEventListener("click", (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    this.removeExistingImage(imagePath);
                });

                imgContainer.appendChild(img);
                imgContainer.appendChild(removeBtn);
                slide.appendChild(imgContainer);
                list.appendChild(slide);
            });

            this.mountSlider("#room-images-preview");
        }

        rerenderPendingPreview() {
            if (!this.isCreate) return;
            const slider = this.wrapper.querySelector("#room-images-preview");
            if (!slider) return;
            const list = slider.querySelector(".splide__list");
            if (!list) return;

            list.innerHTML = "";
            this.pendingFiles.forEach((item) => {
                const li = document.createElement("li");
                li.className = "splide__slide";
                li.innerHTML = `
                    <div class="relative group">
                        <img src="${item.path}" alt="Preview" class="w-full h-48 object-cover rounded-lg border border-slate-200">
                        <button type="button" class="remove-existing-image absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity" data-path="${item.path}">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>`;
                li.querySelector(".remove-existing-image").addEventListener(
                    "click",
                    (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        this.pendingFiles = this.pendingFiles.filter(
                            (p) => p.path !== item.path,
                        );
                        this.revokeAllUrls();
                        this.existingImages = this.existingImages.filter(
                            (p) => p !== item.path,
                        );
                        this.syncMultipartInput();
                        this.updateHiddenInputs();
                        this.rerenderPendingPreview();
                    },
                );
                list.appendChild(li);
            });

            if (this.pendingFiles.length > 0)
                this.mountSlider("#room-images-preview");
        }

        revokeAllUrls() {
            this.objectUrls.forEach((u) => URL.revokeObjectURL(u));
            this.objectUrls = [];
        }

        async removeExistingImage(imagePath) {
            if (!this.roomId) return;
            try {
                const response = await fetch(this.getDeleteUrl(), {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]',
                        )?.content,
                    },
                    body: JSON.stringify({ path: imagePath }),
                });
                if (!response.ok) throw new Error("Gagal menghapus gambar");

                const index = this.existingImages.indexOf(imagePath);
                if (index > -1) this.existingImages.splice(index, 1);
                this.updateHiddenInputs();
                this.updatePreviewSlider();
            } catch (error) {
                this.showError(
                    error.message || "Terjadi kesalahan saat menghapus gambar",
                );
            }
        }

        showError(message) {
            const div = document.createElement("div");
            div.className =
                "bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm";
            div.textContent = message;
            this.form.insertBefore(div, this.form.firstChild);
            setTimeout(() => div.remove(), 5000);
        }

        resetInput(input) {
            input.value = "";
        }
    }

    const initRoomUploaders = () => {
        document.querySelectorAll("[data-room-upload]").forEach((wrapper) => {
            if (!wrapper.dataset.roomUploaderReady) {
                wrapper.dataset.roomUploaderReady = "1";
                new RoomImageUploader(wrapper);
            }
        });
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initRoomUploaders);
    } else {
        initRoomUploaders();
    }

    window.RoomImageUploader = RoomImageUploader;
}

const BOOKING_MONTHS = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember",
];

function initBookingDatePicker() {
    const input = document.getElementById("multiDateInput");
    const popover = document.getElementById("multiDateCalendar");
    const summaryEl = document.getElementById("multiDateSummary");
    const hiddenEl = document.getElementById("multiDateHidden");
    if (!input || !popover || !summaryEl || !hiddenEl) {
        return;
    }

    const initialDates = JSON.parse(input.dataset.initial || "[]");

    const syncHidden = (dates) => {
        hiddenEl.innerHTML = "";
        (dates || []).slice().sort().forEach((d) => {
            const el = document.createElement("input");
            el.type = "hidden";
            el.name = "dates[]";
            el.value = d;
            hiddenEl.appendChild(el);
        });
    };

    const updateSummary = (dates) => {
        const list = (dates || []).slice().sort();
        if (list.length === 0) {
            summaryEl.textContent = "Pilih Tanggal";
            summaryEl.classList.remove("text-blue-600");
            summaryEl.classList.add("text-slate-500");
            return;
        }
        summaryEl.textContent =
            list.length +
            " hari: " +
            list
                .map((d) => {
                    const parts = d.split("-");
                    return parseInt(parts[2], 10) + " " + BOOKING_MONTHS[parseInt(parts[1], 10) - 1];
                })
                .join(", ");
        summaryEl.classList.remove("text-slate-500");
        summaryEl.classList.add("text-blue-600");
    };

    const syncState = (self) => {
        syncHidden(self.context.selectedDates);
        updateSummary(self.context.selectedDates);
    };

    let calendar = null;
    const isOpen = () => popover.style.display !== "none";


    const POPOVER_WIDTH = 320;
    const GAP = 8;

    const positionPopover = () => {
        const rect = input.getBoundingClientRect();
        const width = Math.min(POPOVER_WIDTH, window.innerWidth - GAP * 2);
        popover.style.width = width + "px";
        const height = popover.offsetHeight;

        const left = Math.min(
            Math.max(GAP, rect.left),
            window.innerWidth - width - GAP
        );

        const spaceBelow = window.innerHeight - rect.bottom;
        const fitsBelow = spaceBelow >= height + GAP;
        const fitsAbove = rect.top >= height + GAP;

        const top = !fitsBelow && fitsAbove
            ? rect.top - height - GAP
            : rect.bottom + GAP;

        popover.style.width = width + "px";
        popover.style.left = left + "px";
        popover.style.top = Math.max(GAP, top) + "px";
    };

    const open = () => {
        // display:flex wajib — layout internal kalender memakai flex column.
        popover.style.display = "flex";
        input.classList.add("is-open");
        // Angka tanggal terpilih — background biru (theme sistem dari kalender).
        popover.style.setProperty("--vc-date-selected-bg", "#2563eb");
        popover.style.setProperty("--vc-date-selected-color", "#ffffff");
        if (!calendar) {
            calendar = new Calendar(popover, {
                type: "default",
                selectionDatesMode: "multiple",
                disableDatesPast: true,
                locale: "id",
                selectedDates: initialDates,
                selectedTheme: "system",
                onInit: syncState,
                onUpdate: syncState,
                onClickDate: syncState,
            }).init();
        }
        syncState(calendar);
        positionPopover();
    };
    const close = () => {
        popover.style.display = "none";
        input.classList.remove("is-open");
    };

    window.addEventListener("resize", () => {
        if (isOpen()) {
            positionPopover();
        }
    });

    window.addEventListener(
        "scroll",
        () => {
            if (isOpen()) {
                positionPopover();
            }
        },
        true
    );

    input.addEventListener("click", (e) => {
        e.stopPropagation();
        if (isOpen()) {
            close();
        } else {
            open();
        }
    });

    document.addEventListener("click", (e) => {
        if (!isOpen()) {
            return;
        }
        if (e.target !== input && !popover.contains(e.target)) {
            close();
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && isOpen()) {
            close();
        }
    });

    syncHidden(initialDates);
    updateSummary(initialDates);
}

initBookingDatePicker();

/* ------------------------------------------------------------------
   Input date/time native: klik di mana saja dalam field langsung
   membuka picker. Secara default browser hanya membuka picker kalau
   indikator (kalender/jam) bawaan yang diklik, bukan area teksnya.
   Atribut data-picker-skip disediakan untuk input yang perlu dikecualikan.
   Pemilih tanggal di halaman peminjaman ruangan memakai tombol + popover
   sendiri (bukan input date), jadi tidak terkena handler ini. */
const NATIVE_PICKER_SELECTOR =
    'input[type="date"]:not([data-picker-skip]), input[type="time"]:not([data-picker-skip])';

document.addEventListener("click", (event) => {
    let input = event.target.closest?.(NATIVE_PICKER_SELECTOR);

    // Ikon dekoratif di kiri bukan bagian dari <input>, jadi kalau yang
    // diklik ikonnya, ambil input date/time tunggal di wrapper terdekat.
    if (!input) {
        const wrapper = event.target.closest?.(".relative");
        const candidates = wrapper?.querySelectorAll(NATIVE_PICKER_SELECTOR);
        if (candidates?.length === 1) {
            input = candidates[0];
        }
    }

    if (!input || input.disabled || input.readOnly) {
        return;
    }
    if (typeof input.showPicker !== "function") {
        return; // browser lama → perilaku native tetap berlaku
    }

    try {
        input.showPicker(); // no-op bila picker sudah terbuka
    } catch (_) {
        // Bisa gagal tanpa user gesture / pada browser tertentu: abaikan.
    }
}, true);

/* ------------------------------------------------------------------
   Semua input jam memakai timepicker-ui. Picker native diganti supaya
   tampilannya bisa mengikuti tema AstraMU (kuning, rounded-xl) dan jam
   langsung muncul saat field diklik. Nilai yang ditulis tetap "HH:MM"
   sehingga validasi backend `date_format:H:i` tidak berubah.
------------------------------------------------------------------ */
const timePickerInstances = new WeakMap();
const TIME_24_FORMAT = /^([01]\d|2[0-3]):[0-5]\d$/;

const initTimePickers = (root = document) => {
    if (!root || !root.querySelectorAll) {
        return 0;
    }

    const inputs = Array.from(
        root.querySelectorAll("input[data-timepicker]"),
    ).filter((el) => !timePickerInstances.has(el));

    inputs.forEach((input) => {
        const picker = new TimepickerUI(input, {
            clock: { type: "24h" },
            ui: {
                theme: "basic",
                cssClass: "tp-astramu",
                mode: "clock",
                animation: true,
                backdrop: true,
            },
            labels: {
                invalidTimeFormat: "Gunakan format jam 24 jam (HH:MM)",
                ok: "Simpan",
                cancel: "Batal",
                clear: "Hapus",
                clockTitle: "Pilih Jam",
                keyboardTitle: "Masukkan Jam",
                hour: "Jam",
                minute: "Menit",
                second: "Detik",
                valueText: "{value} dari {count}",
            },
            behavior: { returnFocus: true },
        });

        // Terima hanya jam 24 jam (00:00–23:59). Tolak format range
        // ("02:00 – 04:00") maupun 12 jam ("02:00 PM").
        const applyValidity = () => {
            const value = input.value.trim();
            if (value && !TIME_24_FORMAT.test(value)) {
                input.setCustomValidity(
                    "Jam harus format 24 jam (HH:MM), misalnya 14:30",
                );
                return;
            }
            input.setCustomValidity("");
            // Bersihkan pesan error bawaan library bila nilai sudah valid.
            input.classList.remove("tp-ui-invalid-format");
            input.parentElement
                ?.querySelector(".tp-ui-invalid-text")
                ?.remove();
        };
        input.addEventListener("input", applyValidity);

        picker.create();
        timePickerInstances.set(input, picker);

        // Library menulis nilai ke input tanpa event input/change, jadi
        // validitas ikut disinkronkan setiap kali jam dipilih.
        picker.on("confirm", applyValidity);

        // Nilai old()/database sudah terisi → sinkron ke jam & jarum.
        const initialValue = input.value.trim();
        if (/^\d{1,2}:\d{2}$/.test(initialValue)) {
            picker.setValue(initialValue);
        }
        applyValidity();
    });

    return inputs.length;
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => initTimePickers());
} else {
    initTimePickers();
}

window.TimePickerField = { init: initTimePickers };

/* ------------------------------------------------------------------
   Date picker satu tanggal untuk <input data-datepicker> di form.
   Memakai Vanilla Calendar Pro yang sama dengan halaman booking, tapi
   selectionDatesMode: "single" dan popover-nya dibuat otomatis supaya
   Blade cukup mengganti type="date" menjadi type="text".
   Calendar multi-tanggal booking (initBookingDatePicker) tidak diubah.
------------------------------------------------------------------ */
const singleDatePickers = new WeakMap();
const DATE_FORMAT = /^\d{4}-\d{2}-\d{2}$/;

const initSingleDatePickers = (root = document) => {
    if (!root || !root.querySelectorAll) {
        return 0;
    }

    const inputs = Array.from(
        root.querySelectorAll("input[data-datepicker]"),
    ).filter((el) => !singleDatePickers.has(el));

    inputs.forEach((input) => {
        const popover = document.createElement("div");
        popover.style.display = "none";
        popover.style.position = "fixed";
        popover.style.zIndex = "10300";
        popover.style.width = "320px";
        popover.style.background = "#ffffff";
        popover.style.border = "1px solid #e2e8f0";
        popover.style.borderRadius = "0.75rem";
        popover.style.boxShadow = "0 20px 25px -5px rgb(15 23 42 / 0.2)";
        // Tema AstraMU — variabel CSS Vanilla Calendar Pro.
        popover.style.setProperty("--vc-date-selected-bg", "#f59e0b");
        popover.style.setProperty("--vc-date-selected-color", "#0f172a");
        popover.style.setProperty("--vc-date-weekend-selected-bg", "#f59e0b");
        popover.style.setProperty("--vc-date-weekend-selected-color", "#0f172a");
        popover.style.setProperty("--vc-date-today-bg", "#fef3c7");
        popover.style.setProperty("--vc-date-today-color", "#92400e");
        popover.style.setProperty("--vc-date-hover-bg", "#fde68a");
        popover.style.setProperty("--vc-focus-outline-color", "#f59e0b");
        document.body.appendChild(popover);

        let calendar = null;
        const isOpen = () => popover.style.display !== "none";

        const applyValue = (self) => {
            const dates = self?.context?.selectedDates || [];
            input.value = dates[0] || "";
        };

        const positionPopover = () => {
            const rect = input.getBoundingClientRect();
            const gap = 8;
            const width = Math.min(320, window.innerWidth - gap * 2);
            popover.style.width = width + "px";
            const height = popover.offsetHeight;

            const left = Math.min(
                Math.max(gap, rect.left),
                window.innerWidth - width - gap,
            );
            const spaceBelow = window.innerHeight - rect.bottom;
            const fitsBelow = spaceBelow >= height + gap;
            const fitsAbove = rect.top >= height + gap;
            const top = !fitsBelow && fitsAbove
                ? rect.top - height - gap
                : rect.bottom + gap;

            popover.style.left = left + "px";
            popover.style.top = Math.max(gap, top) + "px";
        };

        const close = () => {
            popover.style.display = "none";
            input.classList.remove("is-open");
        };

        const open = () => {
            // display:flex wajib — layout internal kalender memakai flex column.
            popover.style.display = "flex";
            input.classList.add("is-open");
            const initial = DATE_FORMAT.test(input.value.trim())
                ? [input.value.trim()]
                : [];

            if (!calendar) {
                calendar = new Calendar(popover, {
                    type: "default",
                    selectionDatesMode: "single",
                    locale: "id",
                    selectedTheme: "system",
                    selectedDates: initial,
                    onUpdate: applyValue,
                    onClickDate: (self) => {
                        applyValue(self);
                        close();
                    },
                }).init();
            } else {
                calendar.set(
                    { selectedDates: initial },
                    { dates: true },
                );
            }
            positionPopover();
        };

        // Klik ikon kalender ikut membuka picker (ikon bukan bagian input).
        const trigger = input.closest(".relative") || input;
        trigger.addEventListener("click", (event) => {
            if (popover.contains(event.target)) {
                return;
            }
            event.stopPropagation();
            if (isOpen()) {
                close();
            } else {
                open();
            }
        });

        document.addEventListener("click", (event) => {
            if (!isOpen()) {
                return;
            }
            if (trigger.contains(event.target) || popover.contains(event.target)) {
                return;
            }
            close();
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && isOpen()) {
                close();
            }
        });

        window.addEventListener("resize", () => {
            if (isOpen()) {
                positionPopover();
            }
        });

        window.addEventListener(
            "scroll",
            () => {
                if (isOpen()) {
                    positionPopover();
                }
            },
            true,
        );

        singleDatePickers.set(input, { popover });
    });

    return inputs.length;
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => initSingleDatePickers());
} else {
    initSingleDatePickers();
}

window.SingleDatePickerField = { init: initSingleDatePickers };
