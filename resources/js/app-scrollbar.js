// Scrollbar halaman versi app.
//
// Tampilan sengaja disamakan dengan landing (public/asset/js/landing.js):
// track 10px transparan, thumb 6px membulat yang digeser 2px ke dalam,
// warna slate-300 dan menjadi slate-400 saat hover/drag. Native scrollbar
// html/body disembunyikan lewat class `app-custom-scrollbars` selama JS
// aktif, jadi kalau JS gagal dimuat native 6px di app.css tetap dipakai.

const ROOT_CLASS = "app-custom-scrollbars";
const LAYER_ID = "app-scrollbars";

let instance = null;

export function initAppScrollbars() {
    if (instance || typeof document === "undefined") {
        return instance;
    }

    const doc = document.scrollingElement || document.documentElement;
    if (!doc || !document.body) {
        return null;
    }

    const layer = document.createElement("div");
    layer.id = LAYER_ID;

    const track = document.createElement("div");
    track.className = "app-sb-track app-sb-track-y";

    const thumb = document.createElement("div");
    thumb.className = "app-sb-thumb";

    track.appendChild(thumb);
    layer.appendChild(track);
    document.body.appendChild(layer);

    document.documentElement.classList.add(ROOT_CLASS);

    const observers = [];
    let trackLen = 0;
    let thumbLen = 0;
    let ticking = false;

    const setRect = (el, x, y, w, h) => {
        el.style.left = x + "px";
        el.style.top = y + "px";
        el.style.width = w + "px";
        el.style.height = h + "px";
    };

    const hide = () => track.classList.remove("is-visible");

    // Body dikunci (`overflow-hidden`) saat sidebar mobile terbuka atau
    // area lain memanggil scroll lock — scrollbar ikut disembunyikan.
    const isPageScrollable = () => {
        if (getComputedStyle(document.body).overflowY === "hidden") {
            return false;
        }

        return doc.scrollHeight - window.innerHeight > 0;
    };

    const update = () => {
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const maxPage = doc.scrollHeight - vh;

        if (!isPageScrollable() || maxPage <= 0) {
            hide();
            return;
        }

        const trackTop = 6;
        const trackH = Math.max(0, vh - 12);
        const thumbH = Math.min(
            trackH,
            Math.max(40, (vh / doc.scrollHeight) * trackH),
        );

        setRect(track, vw - 10, trackTop, 10, trackH);
        thumb.style.height = thumbH + "px";

        trackLen = trackH;
        thumbLen = thumbH;

        const span = Math.max(0, trackLen - thumbLen);
        const offset = Math.min(
            span,
            Math.max(0, (doc.scrollTop / maxPage) * span),
        );
        thumb.style.transform = "translateY(" + offset + "px)";

        track.classList.add("is-visible");
    };

    const schedule = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            ticking = false;
            update();
        });
    };

    // Drag thumb — sama seperti scrollbar landing.
    thumb.addEventListener("pointerdown", (event) => {
        event.preventDefault();

        const startY = event.clientY;
        const startScroll = doc.scrollTop;
        const usable = trackLen - thumbLen;
        const maxScroll = doc.scrollHeight - window.innerHeight;

        if (usable <= 0 || maxScroll <= 0) {
            return;
        }

        track.classList.add("is-dragging");
        document.body.style.userSelect = "none";

        const onMove = (ev) => {
            const delta = ev.clientY - startY;
            doc.scrollTop = startScroll + (delta / usable) * maxScroll;
            schedule();
        };

        const onUp = () => {
            track.classList.remove("is-dragging");
            document.body.style.userSelect = "";
            window.removeEventListener("pointermove", onMove);
            window.removeEventListener("pointerup", onUp);
            window.removeEventListener("pointercancel", onUp);
        };

        window.addEventListener("pointermove", onMove);
        window.addEventListener("pointerup", onUp);
        window.addEventListener("pointercancel", onUp);
    });

    window.addEventListener("scroll", schedule, { passive: true });
    document.addEventListener("scroll", schedule, {
        passive: true,
        capture: true,
    });
    window.addEventListener("resize", schedule);
    window.addEventListener("orientationchange", schedule);
    window.addEventListener("load", schedule);

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(schedule).catch(() => {});
    }

    // Tinggi dokumen berubah saat konten/tabel/kalender selesai render
    // atau saat sidebar mengubah lebar konten.
    if ("ResizeObserver" in window) {
        const ro = new ResizeObserver(schedule);
        ro.observe(document.body);
        ro.observe(document.documentElement);
        observers.push(ro);
    }

    if ("MutationObserver" in window) {
        // Konten dinamis (tabel, kalender, modal).
        const contentObserver = new MutationObserver(schedule);
        contentObserver.observe(document.body, {
            childList: true,
            subtree: true,
        });
        observers.push(contentObserver);

        // Scroll lock sidebar menambah/menghapus class di body.
        const lockObserver = new MutationObserver(schedule);
        lockObserver.observe(document.body, {
            attributes: true,
            attributeFilter: ["class", "style"],
        });
        observers.push(lockObserver);
    }

    const api = {
        update,
        schedule,
        destroy() {
            observers.forEach((observer) => observer.disconnect());
            window.removeEventListener("scroll", schedule);
            window.removeEventListener("resize", schedule);
            window.removeEventListener("orientationchange", schedule);
            window.removeEventListener("load", schedule);
            document.documentElement.classList.remove(ROOT_CLASS);
            layer.remove();
            instance = null;
        },
    };

    instance = api;

    update();
    schedule();

    return api;
}
