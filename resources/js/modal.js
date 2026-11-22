/* ------------------------------------------------------------------
   Modal helper (generik)
   ------------------------------------------------------------------
   Open/close otomatis untuk komponen yang di-tag dengan `data-modal`:
     - Trigger: elemen dengan `data-modal-open="<id-modal>"`.
       Klik → buka modal dengan id tersebut (hapus class `hidden`).
     - Tombol tutup & backdrop yang punya `data-modal-close`
       → klik tambahkan class `hidden` pada modal yang terlampir.
     - Tombol Escape → tutup semua modal yang sedang terbuka.

   Kontrak markup:
     <div id="<id>" data-modal class="... hidden"> ... </div>
     - modal root harus punya `id` + `data-modal`.
     - default state = class `hidden` (tertutup).

   Delegation (event di document) biar handler tetap jalan meski
   script load lebih awal dari elemen modal di halaman.
   ------------------------------------------------------------------ */

document.addEventListener("click", (event) => {
    const openButton = event.target.closest?.("[data-modal-open]");
    if (openButton) {
        const modal = document.getElementById(openButton.dataset.modalOpen);
        if (modal) {
            modal.classList.remove("hidden");
        }
        return;
    }

    const closeElement = event.target.closest?.("[data-modal-close]");
    if (closeElement) {
        const modal = closeElement.closest("[data-modal]");
        if (modal) {
            modal.classList.add("hidden");
        }
    }
});

document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;

    document
        .querySelectorAll("[data-modal]:not(.hidden)")
        .forEach((modal) => modal.classList.add("hidden"));
});
