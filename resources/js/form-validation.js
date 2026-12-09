/**
 * Validasi client-side terpusat (model hybrid).
 *
 * - Aturan dibaca dari atribut HTML field (required, minlength, maxlength,
 *   pattern, type, min, max) agar tidak diduplikasi manual.
 * - Pesan tampil di bawah input pada slot yang sama dengan @error server,
 *   berbahasa Indonesia, dan fokus pindah ke field salah pertama.
 * - Server tetap authoritative: validasi ini hanya untuk UX.
 */

const MONEY_NAMES = new Set(["price", "total_price", "reserve_price"]);

const FALLBACK_LABELS = {
    verified: "Pernyataan pemeriksaan",
    image_inventory: "Foto inventaris",
    image_supply: "Foto barang",
    image_complaint: "Foto pengaduan",
    image_response: "Foto bukti perbaikan",
    letter_file: "Berkas surat",
    return_image: "Foto bukti pengembalian",
    import_file: "File impor",
    new_images: "Foto ruangan",
    quantity: "Jumlah",
    code_user: "Kode pengguna",
    letter_number: "Nomor surat",
    letter_title: "Judul surat",
    activity_name: "Nama kegiatan",
    reject_reason: "Alasan penolakan",
    message_user: "Pesan pengaduan",
    message_admin: "Pesan balasan",
    reference_url: "URL referensi",
    date_request: "Tanggal pengajuan",
    date_retrieved: "Tanggal diterima",
    academic_year: "Tahun ajaran",
    semester_type: "Jenis semester",
    serial_number: "Nomor seri",
    pic_name: "Nama penanggung jawab",
    chair_total: "Jumlah kursi",
    number_of_students: "Jumlah mahasiswa",
    day_of_week: "Hari",
    start_time: "Jam mulai",
    end_time: "Jam selesai",
    start_date: "Tanggal mulai",
    end_date: "Tanggal selesai",
};

// Pasangan [mulai, selesai] — error ditampilkan pada field selesai.
const FIELD_PAIRS = [
    ["start_date", "end_date"],
    ["start_time", "end_time"],
    ["date_request", "date_retrieved"],
    ["export_start_date", "export_end_date"],
    ["tanggal_awal", "tanggal_akhir"],
];

function baseName(field) {
    return (field.name || "").replace(/\[\]$/, "");
}

function attrSelector(name, value) {
    return `${name}="${String(value).replace(/["\\]/g, "\\$&")}"`;
}

function findFieldContainer(field) {
    let el = field.parentElement;

    while (el && el.tagName !== "FORM") {
        // Input terbungkus <label> (checkbox kartu/radio): wadahnya parent label.
        if (el.tagName === "LABEL") {
            return el.parentElement || el;
        }

        if (el.querySelector(":scope > label")) {
            return el;
        }

        el = el.parentElement;
    }

    return field.parentElement;
}

function cleanLabelText(text) {
    return text
        .replace(/\s+/g, " ")
        .replace(/\*+$/, "")
        .replace(/\(opsional\)$/i, "")
        .replace(/:$/, "")
        .trim();
}

function fieldLabel(field) {
    const name = baseName(field);

    let labelEl = null;

    if (field.id) {
        labelEl = document.querySelector(`label[${attrSelector("for", field.id)}]`);
    }

    if (!labelEl) {
        labelEl = field.closest("label");
    }

    if (!labelEl) {
        labelEl = findFieldContainer(field)?.querySelector("label");
    }

    let labelText = "";

    if (labelEl) {
        // Abaikan isi slot error agar pesan tidak ikut menempel ke teks label
        // dan teks label tidak membesar setiap kali validasi berjalan.
        const clone = labelEl.cloneNode(true);
        clone.querySelectorAll("[data-field-error-for]").forEach((node) => node.remove());
        labelText = cleanLabelText(clone.textContent);
    }

    // Label dropzone/label panjang tidak cocok untuk kalimat pesan.
    if (labelText && labelText.length <= 50) {
        return labelText;
    }

    if (FALLBACK_LABELS[name]) {
        return FALLBACK_LABELS[name];
    }

    if (labelText) {
        return labelText;
    }

    return name.replace(/[_-]+/g, " ").replace(/\b\w/g, (c) => c.toUpperCase());
}

let slotCounter = 0;

function ensureErrorSlot(field) {
    if (field._fieldErrorSlot && field._fieldErrorSlot.isConnected) {
        return field._fieldErrorSlot;
    }

    const name = baseName(field);
    const container = findFieldContainer(field);

    let slot = container?.querySelector(`[${attrSelector("data-field-error-for", name)}]`);

    if (!slot && container) {
        const candidates = container.querySelectorAll(
            "span.text-red-600, p.text-red-600, div.text-red-600"
        );

        for (const candidate of candidates) {
            if (candidate.id && candidate.id.endsWith("-warning")) {
                continue;
            }

            // Jangan pakai elemen di dalam <label> (mis. span asterisk merah
            // penanda wajib) — error harus tampil di bawah input, bukan di label.
            if (candidate.closest("label") || candidate.textContent.trim() === "*") {
                continue;
            }

            // Slot custom konfirmasi password & pesan error server (@error)
            // dipakai ulang agar tidak dobel.
            if (candidate.id === "confirm-error" || candidate.textContent.trim() !== "") {
                slot = candidate;
                break;
            }
        }
    }

    if (!slot) {
        slot = document.createElement("span");
        slot.className = "text-[11px] font-normal text-red-600 mt-1";
        slot.style.display = "none";

        const parent = field.parentElement;

        if (container && parent && parent !== container && container.contains(parent)) {
            parent.after(slot);
        } else {
            field.after(slot);
        }
    }

    if (slot.id === "confirm-error" && slot.dataset.defaultText === undefined) {
        slot.dataset.defaultText = slot.textContent.trim();
    }

    const isServerError = slot.textContent.trim() !== "" && slot.style.display !== "none";
    slot.dataset.fieldErrorFor = name;
    slot.setAttribute("aria-live", "polite");

    if (isServerError && slot.id !== "confirm-error") {
        slot.dataset.serverError = "1";
    }

    if (!slot.id) {
        slotCounter += 1;
        slot.id = `error-${slotCounter}-${name.replace(/[^a-zA-Z0-9_-]/g, "-")}`;
    }

    const describedBy = (field.getAttribute("aria-describedby") || "")
        .split(/\s+/)
        .filter(Boolean);

    if (!describedBy.includes(slot.id)) {
        describedBy.push(slot.id);
        field.setAttribute("aria-describedby", describedBy.join(" "));
    }

    field._fieldErrorSlot = slot;
    field._fieldErrorShown = Boolean(isServerError && slot.id !== "confirm-error");

    return slot;
}

function isCandidate(field) {
    if (!field.name || field.closest("[data-no-validate]")) {
        return false;
    }

    const type = (field.type || "").toLowerCase();

    if (["hidden", "submit", "button", "reset", "image", "search", "radio"].includes(type)) {
        return false;
    }

    if (type === "checkbox") {
        return Boolean(field.required);
    }

    return true;
}

function isValidCalendarDate(value) {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);

    if (!match) {
        return false;
    }

    const date = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));

    return (
        date.getFullYear() === Number(match[1]) &&
        date.getMonth() === Number(match[2]) - 1 &&
        date.getDate() === Number(match[3])
    );
}

function pairStartFor(form, endName) {
    const pair = FIELD_PAIRS.find(([, end]) => end === endName);

    if (!pair) {
        return null;
    }

    return {
        start: form.querySelector(`[${attrSelector("name", pair[0])}]`),
        strict: pair[0] === "start_time",
    };
}

function validateField(field) {
    if (field.disabled) {
        return "";
    }

    const form = field.form;
    const type = (field.type || "").toLowerCase();
    const name = baseName(field);
    const label = fieldLabel(field);
    const rawValue = typeof field.value === "string" ? field.value : "";
    const value = rawValue.trim();

    if (type === "checkbox") {
        const group = form?.querySelectorAll(`input[type="checkbox"][${attrSelector("name", field.name)}]`);
        if ((group?.length || 0) > 1) {
            return "";
        }

        return field.required && !field.checked ? `${label} wajib dicentang.` : "";
    }

    if (type === "file") {
        if (field.required && field.files.length === 0) {
            return `${label} wajib diunggah.`;
        }

        const maxBytes = (name.includes("import") ? 2 : 5) * 1024 * 1024;
        const acceptTokens = (field.getAttribute("accept") || "")
            .split(",")
            .map((token) => token.trim().toLowerCase())
            .filter(Boolean);

        for (const file of field.files) {
            if (file.size > maxBytes) {
                return `Ukuran ${label.toLowerCase()} maksimal ${name.includes("import") ? 2 : 5} MB.`;
            }

            if (acceptTokens.length > 0) {
                const fileName = file.name.toLowerCase();
                const fileType = (file.type || "").toLowerCase();
                const accepted = acceptTokens.some((token) => {
                    if (token.startsWith(".")) {
                        return fileName.endsWith(token);
                    }

                    if (token.endsWith("/*")) {
                        return fileType.startsWith(token.slice(0, -1));
                    }

                    return (
                        fileType === token ||
                        (token === "image/png" && fileType === "image/png") ||
                        (token === "image/jpeg" && fileType === "image/jpeg") ||
                        (token === "image/webp" && fileType === "image/webp")
                    );
                });

                if (!accepted) {
                    return `Tipe ${label.toLowerCase()} tidak didukung.`;
                }
            }
        }

        return "";
    }

    if (field.required && value === "") {
        return `${label} wajib diisi.`;
    }

    if (value === "") {
        return "";
    }

    if (name.endsWith("_confirmation")) {
        const targetName = name.slice(0, -"_confirmation".length);
        const target = form?.querySelector(`[${attrSelector("name", targetName)}]`);

        if (target && rawValue !== target.value) {
            return "Konfirmasi kata sandi tidak cocok.";
        }
    }

    if (type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        return `${label} harus berupa alamat email yang valid.`;
    }

    if (type === "url") {
        let parsed = null;

        try {
            parsed = new URL(value);
        } catch {
            parsed = null;
        }

        if (!parsed || !["http:", "https:"].includes(parsed.protocol)) {
            return `${label} harus berupa URL yang valid.`;
        }
    }

    if (type === "number") {
        const numeric = Number(value);

        if (Number.isNaN(numeric)) {
            return `${label} harus berupa angka.`;
        }

        if (field.hasAttribute("min") && field.min !== "" && numeric < Number(field.min)) {
            return `${label} minimal bernilai ${field.min}.`;
        }

        if (field.hasAttribute("max") && field.max !== "" && numeric > Number(field.max)) {
            return `${label} maksimal bernilai ${field.max}.`;
        }

        if (field.getAttribute("step") === "1" && !Number.isInteger(numeric)) {
            return `${label} harus berupa bilangan bulat.`;
        }
    }

    if (MONEY_NAMES.has(name) || field.classList.contains("input-rupiah")) {
        if (!/^[0-9]+(?:\.[0-9]+)*$/.test(value)) {
            return `Format ${label.toLowerCase()} tidak valid. Gunakan angka, misalnya 50.000.`;
        }
    }

    if (name === "quantity" && type === "text") {
        if (!/^[0-9]+(?:\.[0-9]+)*$/.test(value)) {
            return `${label} harus berupa angka.`;
        }

        if (Number(value.replace(/\./g, "")) < 1) {
            return `${label} minimal bernilai 1.`;
        }
    }

    if (
        (type === "date" || field.hasAttribute("data-datepicker")) &&
        !isValidCalendarDate(value)
    ) {
        return `${label} harus berupa tanggal yang valid (YYYY-MM-DD).`;
    }

    if (field.hasAttribute("minlength")) {
        const minLength = Number(field.getAttribute("minlength"));

        if (minLength > 0 && value.length < minLength) {
            return `${label} minimal ${minLength} karakter.`;
        }
    }

    if (field.hasAttribute("maxlength")) {
        const maxLength = Number(field.getAttribute("maxlength"));

        if (maxLength > 0 && value.length > maxLength) {
            return `${label} maksimal ${maxLength} karakter.`;
        }
    }

    if (field.hasAttribute("pattern")) {
        let regex = null;

        try {
            regex = new RegExp(`^(?:${field.getAttribute("pattern")})$`);
        } catch {
            regex = null;
        }

        if (regex && !regex.test(value)) {
            return field.hasAttribute("data-timepicker")
                ? `${label} harus berformat HH:MM (24 jam).`
                : `${label} formatnya tidak valid.`;
        }
    }

    const pair = form ? pairStartFor(form, name) : null;

    if (pair?.start && typeof pair.start.value === "string" && pair.start.value.trim() !== "") {
        const startValue = pair.start.value.trim();
        const invalid = pair.strict ? value <= startValue : value < startValue;

        if (invalid) {
            const startLabel = fieldLabel(pair.start).toLowerCase();
            return pair.strict
                ? `${label} harus setelah ${startLabel}.`
                : `${label} harus setelah atau sama dengan ${startLabel}.`;
        }
    }

    return "";
}

function markFileDropzone(field, invalid) {
    const dropzone = field.closest("[data-image-dropzone], [data-file-dropzone], label");

    if (dropzone) {
        dropzone.classList.toggle("field-invalid", invalid);
    }
}

function renderFieldError(field, message) {
    const slot = ensureErrorSlot(field);
    const isConfirmSlot = slot.id === "confirm-error";
    const isServerError = slot.dataset.serverError === "1" && !isConfirmSlot;

    if (message) {
        slot.textContent = message;
        slot.style.display = "block";
        slot.classList.remove("hidden");
        field.classList.add("field-invalid");
        field.setAttribute("aria-invalid", "true");
        field._fieldErrorShown = true;
        markFileDropzone(field, true);
    } else if (!isServerError) {
        slot.textContent = isConfirmSlot ? slot.dataset.defaultText || "" : "";
        slot.style.display = isConfirmSlot ? "" : "none";
        slot.classList.toggle("hidden", isConfirmSlot);
        field.classList.remove("field-invalid");
        field.removeAttribute("aria-invalid");
        field._fieldErrorShown = false;
        markFileDropzone(field, false);
    }
}

function revalidateField(field) {
    if (!isCandidate(field)) {
        return "";
    }

    field.dataset.touched = "true";
    const message = validateField(field);
    renderFieldError(field, message);

    return message;
}

function associatedPairFields(field) {
    const fields = [];
    const name = baseName(field);

    for (const [start, end] of FIELD_PAIRS) {
        if (name === start || name === end) {
            const other = field.form?.querySelector(
                `[${attrSelector("name", name === start ? end : start)}]`
            );

            if (other) {
                fields.push(other);
            }
        }
    }

    return fields;
}

function shouldRevalidateOnInput(field) {
    return Boolean(
        field._fieldErrorShown ||
            field.dataset.touched === "true" ||
            baseName(field).endsWith("_confirmation") ||
            (field.type || "").toLowerCase() === "file"
    );
}

/* =====================================================================
 * Blokir karakter di luar whitelist (field dengan atribut data-allow).
 * Server tetap memeriksa ulang; ini hanya agar karakter terlarang tidak
 * sempat diketik/ditempel.
 * ================================================================== */

function allowRegex(field) {
    if (!field.dataset.allow) {
        return null;
    }

    if (field._allowRegex === undefined) {
        try {
            field._allowRegex = new RegExp(`^(?:${field.dataset.allow})$`, "u");
        } catch {
            field._allowRegex = null;
        }
    }

    return field._allowRegex;
}

function isCharAllowed(field, char) {
    const regex = allowRegex(field);

    return !regex || regex.test(char);
}

function filterAllowedChars(field, text) {
    const regex = allowRegex(field);

    if (!regex) {
        return text;
    }

    return [...text].filter((char) => regex.test(char)).join("");
}

function notifyBlockedChars(field, chars) {
    const unique = [...new Set(chars)];

    if (unique.length === 0 || !field.isConnected) {
        return;
    }

    const names = unique.map((char) => `'${char}'`).join(", ");
    const slot = ensureErrorSlot(field);

    slot.textContent = `Karakter ${names} tidak diizinkan pada ${fieldLabel(field)}.`;
    slot.style.display = "block";
    slot.classList.remove("hidden");
    field.classList.add("field-invalid");

    clearTimeout(field._allowTimer);
    field._allowTimer = setTimeout(() => revalidateField(field), 2200);
}

// Cegah karakter terlarang masuk lewat ketikan biasa.
document.addEventListener(
    "beforeinput",
    (event) => {
        const field = event.target;

        if (
            !(field instanceof Element) ||
            !field.dataset.allow ||
            !isCandidate(field) ||
            event.isComposing ||
            event.inputType !== "insertText" ||
            !event.data
        ) {
            return;
        }

        const blocked = [...event.data].filter((char) => !isCharAllowed(field, char));

        if (blocked.length === 0) {
            return;
        }

        event.preventDefault();
        setTimeout(() => notifyBlockedChars(field, blocked), 0);
    },
    true
);

// Tempel: buang karakter terlarang, sisanya tetap dimasukkan.
document.addEventListener(
    "paste",
    (event) => {
        const field = event.target;

        if (!(field instanceof Element) || !field.dataset.allow || !isCandidate(field)) {
            return;
        }

        const clipboard = event.clipboardData || window.clipboardData;
        const text = clipboard ? clipboard.getData("text") : "";

        if (!text) {
            return;
        }

        event.preventDefault();

        const singleLine = text.replace(/[\r\n]+/g, " ");
        const cleaned = filterAllowedChars(field, singleLine);
        const blocked = [...text].filter(
            (char) => !["\r", "\n"].includes(char) && !isCharAllowed(field, char)
        );

        if (cleaned) {
            const start = field.selectionStart ?? field.value.length;
            const end = field.selectionEnd ?? field.value.length;

            field.setRangeText(cleaned, start, end, "end");
            field.dispatchEvent(new Event("input", { bubbles: true }));
        }

        if (blocked.length > 0) {
            setTimeout(() => notifyBlockedChars(field, blocked), 0);
        }
    },
    true
);

// Cadangan: autofill / IME / jalur lain yang lolos sebeluminput.
document.addEventListener(
    "input",
    (event) => {
        const field = event.target;

        if (!(field instanceof Element) || !field.dataset.allow || !isCandidate(field)) {
            return;
        }

        const original = field.value;
        const cleaned = filterAllowedChars(field, original);

        if (cleaned === original) {
            return;
        }

        const caret = field.selectionStart ?? original.length;
        const blocked = [...original].filter((char) => !isCharAllowed(field, char));
        const removedBeforeCaret =
            original.slice(0, caret).length -
            filterAllowedChars(field, original.slice(0, caret)).length;

        field.value = cleaned;

        const position = Math.max(0, caret - removedBeforeCaret);
        field.setSelectionRange(position, position);

        if (blocked.length > 0) {
            setTimeout(() => notifyBlockedChars(field, blocked), 0);
        }
    },
    true
);

document.addEventListener("focusout", (event) => {
    const field = event.target;

    if (field instanceof Element && isCandidate(field)) {
        revalidateField(field);
    }
});

document.addEventListener("input", (event) => {
    const field = event.target;

    if (!(field instanceof Element) || !isCandidate(field) || !shouldRevalidateOnInput(field)) {
        return;
    }

    revalidateField(field);

    for (const partner of associatedPairFields(field)) {
        if (partner._fieldErrorShown || partner.dataset.touched === "true") {
            revalidateField(partner);
        }
    }
});

document.addEventListener("change", (event) => {
    const field = event.target;

    if (!(field instanceof Element) || !isCandidate(field) || !shouldRevalidateOnInput(field)) {
        return;
    }

    revalidateField(field);

    for (const partner of associatedPairFields(field)) {
        if (partner._fieldErrorShown || partner.dataset.touched === "true") {
            revalidateField(partner);
        }
    }
});

// Capture di document agar berjalan sebelum handler submit form lain
// (mis. login AJAX) — submit hanya dihentikan bila ada field tidak valid.
document.addEventListener(
    "submit",
    (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || form.method === "get" || form.hasAttribute("data-no-validate")) {
            return;
        }

        let firstInvalid = null;

        for (const field of form.querySelectorAll("input, select, textarea")) {
            if (!isCandidate(field) || field.disabled) {
                continue;
            }

            const message = revalidateField(field);

            if (message && !firstInvalid) {
                firstInvalid = field;
            }
        }

        if (firstInvalid) {
            event.preventDefault();
            event.stopPropagation();
            firstInvalid.scrollIntoView({ block: "center", behavior: "smooth" });
            firstInvalid.focus({ preventScroll: true });
        }
    },
    true
);

function readServerErrorKeys() {
    const holder = document.getElementById("server-error-keys");

    if (!holder) {
        return [];
    }

    try {
        const parsed = JSON.parse(holder.textContent || "[]");
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

function normalizedErrorKey(key) {
    return String(key)
        .replace(/\.\d+$/, "")
        .replace(/\.\*$/, "");
}

/**
 * Tandai field grup (radio/checkbox/file/hidden) yang tidak punya satu
 * kotak input — memakai daftar key error dari server.
 */
function markGroupErrors(keys) {
    for (const rawKey of keys) {
        const key = normalizedErrorKey(rawKey);

        // Key khusus yang tidak punya input bernama sama.
        if (key === "dates") {
            document.getElementById("multiDateInput")?.classList.add("field-invalid");
            continue;
        }

        if (key === "new_images") {
            document.querySelector("[data-room-upload]")?.classList.add("field-invalid-group");
            continue;
        }

        // File/dropzone.
        const fileInput = document.querySelector(
            `input[type="file"][${attrSelector("name", key)}], input[type="file"][${attrSelector("name", key + "[]")}]`
        );

        if (fileInput) {
            markFileDropzone(fileInput, true);
            continue;
        }

        // Radio / checkbox group.
        const group = [
            ...document.querySelectorAll(
                `[${attrSelector("name", key)}], [${attrSelector("name", key + "[]")}]`
            ),
        ];

        if (group.length > 0) {
            const typed = group.filter((el) =>
                ["radio", "checkbox"].includes((el.type || "").toLowerCase())
            );

            if (typed.length > 0) {
                const labels = new Set();

                for (const el of typed) {
                    const label = el.closest("label");

                    if (label) {
                        labels.add(label);
                    }
                }

                labels.forEach((label) => label.classList.add("field-invalid"));

                const container =
                    typed[0].closest("[data-error-group]") || typed[0].closest("label")?.parentElement;

                container?.classList.add("field-invalid-group");
                continue;
            }

            const hidden = group.find((el) => (el.type || "").toLowerCase() === "hidden");

            if (hidden) {
                const container = findFieldContainer(hidden);
                container?.classList.add("field-invalid-group");
                container
                    ?.querySelector("input:not([type=hidden]), select, textarea")
                    ?.classList.add("field-invalid");
                continue;
            }
        }
    }
}

function initFormValidation() {
    markGroupErrors(readServerErrorKeys());

    let firstServerErrorField = null;

    document.querySelectorAll("form").forEach((form) => {
        if (form.method === "get" || form.hasAttribute("data-no-validate")) {
            return;
        }

        const fields = [...form.querySelectorAll("input, select, textarea")].filter(isCandidate);

        if (fields.length === 0) {
            return;
        }

        // Pesan kustom di bawah input menggantikan bubble native browser.
        form.noValidate = true;

        for (const field of fields) {
            ensureErrorSlot(field);

            if (field._fieldErrorShown) {
                markFileDropzone(field, true);
                field.classList.add("field-invalid");
                field.setAttribute("aria-invalid", "true");

                if (!firstServerErrorField) {
                    firstServerErrorField = field;
                }
            }
        }
    });

    if (firstServerErrorField) {
        firstServerErrorField.focus();
        return;
    }

    const firstInvalid =
        document.querySelector(".field-invalid:not([type='hidden'])") ||
        document.querySelector(
            ".field-invalid-group input:not([type='hidden']), .field-invalid-group select, .field-invalid-group textarea"
        );

    firstInvalid?.focus();
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initFormValidation, { once: true });
} else {
    initFormValidation();
}
