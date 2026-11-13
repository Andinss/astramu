import { Calendar } from 'fullcalendar';
import dayGridPlugin from 'fullcalendar/daygrid';
import timeGridPlugin from 'fullcalendar/timegrid';
import listPlugin from 'fullcalendar/list';
import breezyThemePlugin from 'fullcalendar/themes/breezy';
import idLocale from 'fullcalendar/locales/id';

import 'fullcalendar/skeleton.css';
import 'fullcalendar/themes/breezy/theme.css';
import 'fullcalendar/themes/breezy/palettes/indigo.css';
import '../css/schedule-calendar.css'; // override (tombol biru→kuning + isi event berlabel)

/* ------------------------------------------------------------------
   Kalender jadwal kuliah (FullCalendar v7) — TAMPIL-SAJA.

   Kalender hanya menampilkan data jadwal. Penambahan & penghapusan
   jadwal dilakukan lewat halaman "Penjadwalan" (form + tabel).

   Kontrak markup:
     <div id="calendar-loading" ...>           → indikator saat tarik data
     <div id="booking-calendar"
          data-url="route schedule.list"       → endpoint JSON event (axios)
          data-period="<academic_period_id>"   → nilai awal tahun ajaran
          data-prodi="<kode prodi>"            → nilai awal filter prodi
          data-slot-min="07:00:00"
          data-slot-max="21:00:00"
           data-labels='{"title":"Kegiatan","unit":"Unit","time":"Waktu","room":"Peminjaman","extra":"Status"}'>
     </div>
     <select data-calendar-filter="period|prodi"> → filter hidup; opsinya
          bisa membawa data-label & data-active untuk ringkasan
     <span id="calendar-summary">[data-summary="period|active|prodi|
          prodi-line|count"]                      → ringkasan di header kartu

   Perilaku:
   • Event ditarik lewat axios per rentang tampil; hasil di-cache di
     memori (per periode + program studi + rentang) supaya pindah-pindah
     minggu/bulan tampil instan.
   • Ganti filter TIDAK memuat ulang halaman: nilai dibaca langsung dari
     <select> tiap tarikan, lalu kalender di-refetch (jadwal baru datang
     dari endpoint yang sama) + ringkasan & rentang jam ikut diperbarui.
   • Warna event menunjukkan program studi (dikirim server per event).
   • Isi event: view bulan KOMPAK (judul saja); view minggu/agenda
     berlabel & dibiarkan bungkus ke bawah (tanpa potong
     "…"): Waktu / Ruangan (Code). Program Studi TIDAK ditulis di
     badan event — hanya muncul di tooltip saat hover.
------------------------------------------------------------------ */

let calendar = null;

/** Label baris event bawaan (jadwal kuliah) — bisa dioverride per halaman
    lewat atribut data-labels (JSON) pada #booking-calendar. */
const DEFAULT_EVENT_LABELS = {
    title: 'Mata Kuliah',
    prodi: 'Program Studi',
    time: 'Waktu',
    room: 'Ruangan',
    extra: 'Dosen',
};

/** Label aktif untuk halaman yang sedang dibuka. */
let activeEventLabels = { ...DEFAULT_EVENT_LABELS };

/** Cache event per (periode, prodi, rentang) supaya navigasi ulang instan. */
const eventCache = new Map();

/** Event minggu berjalan yang disuntik server — dipakai render pertama. */
let pendingInitialEvents = Array.isArray(window.__SCHEDULES_INITIAL__)
    ? window.__SCHEDULES_INITIAL__
    : null;

function setLoading(isLoading) {
    const loader = document.getElementById('calendar-loading');

    if (loader) {
        loader.classList.toggle('hidden', !isLoading);
    }
}

/**
 * Nilai filter hidup — dibaca dari <select> tiap tarikan data, bukan dari
 * atribut data-* saat init. Atribut itu hanya jadi nilai awal untuk halaman
 * yang tidak punya dropdown (mis. saat embed kalender di tempat lain).
 */
function filterValue(kind, fallback) {
    const control = document.querySelector(`[data-calendar-filter="${kind}"]`);

    return control ? control.value : fallback;
}

function filterOption(kind) {
    const control = document.querySelector(`[data-calendar-filter="${kind}"]`);

    return control ? control.options[control.selectedIndex] : null;
}

/** Teks bersih sebuah opsi — data-label bila ada (tanpa imbuhan "(Aktif)"). */
function optionLabel(option) {
    if (!option) return '';

    return (option.dataset.label || option.textContent).trim();
}

/**
 * Ringkasan di header kartu ("Tahun Ajaran · Program Studi X · N jadwal").
 * Ikut ditulis ulang dari payload AJAX karena halaman tidak di-reload.
 */
function renderSummary(payload) {
    const summary = document.getElementById('calendar-summary');

    if (!summary) return;

    const periodOption = filterOption('period');
    const periodEl = summary.querySelector('[data-summary="period"]');

    if (periodEl && periodOption) {
        periodEl.textContent = optionLabel(periodOption);
    }

    const activeEl = summary.querySelector('[data-summary="active"]');

    if (activeEl && periodOption) {
        activeEl.hidden = periodOption.dataset.active !== '1';
    }

    // Baris "· Tahun Ajaran X" hanya perlu saat pilihan bukan SEMUA.
    const periodLine = summary.querySelector('[data-summary="period-line"]');

    if (periodLine) {
        periodLine.hidden = !periodOption || !periodOption.value || periodOption.value === 'all';
    }

    const prodiOption = filterOption('prodi');
    const prodiLabel = prodiOption && prodiOption.value ? optionLabel(prodiOption) : '';
    const prodiEl = summary.querySelector('[data-summary="prodi"]');

    if (prodiEl) {
        prodiEl.textContent = prodiLabel;
    }

    const prodiLine = summary.querySelector('[data-summary="prodi-line"]');

    if (prodiLine) {
        prodiLine.hidden = prodiLabel === '';
    }

    const countEl = summary.querySelector('[data-summary="count"]');

    if (countEl && payload.count !== undefined) {
        countEl.textContent = `· ${payload.count} jadwal`;
    }
}

/** Lebar kolom jam mengikuti jadwal paling pagi / paling malam. */
let slotRange = { min: '', max: '' };

function applySlotRange(payload) {
    if (!calendar || !payload.slotMinTime || !payload.slotMaxTime) return;

    if (slotRange.min === payload.slotMinTime && slotRange.max === payload.slotMaxTime) {
        return;
    }

    slotRange = { min: payload.slotMinTime, max: payload.slotMaxTime };

    calendar.batchRendering(() => {
        calendar.setOption('slotMinTime', slotRange.min);
        calendar.setOption('slotMaxTime', slotRange.max);
    });
}

/** Ganti filter = tarik ulang kalender (tanpa submit form / reload halaman). */
function initCalendarFilters() {
    document.querySelectorAll('[data-calendar-filter]').forEach((control) => {
        control.addEventListener('change', () => {
            if (calendar) {
                calendar.refetchEvents();
            }
        });
    });
}

/** "08:00" atau "08:00 – 09:40" dari waktu mulai/selesai event. */
function eventTimeRange(event) {
    if (!event.start) return '';

    const start = formatTime(event.start);

    if (!event.end || event.end.getTime() === event.start.getTime()) {
        return start;
    }

    return `${start} – ${formatTime(event.end)}`;
}

/* Isi event di kalender — DIBATASI ringkas: hanya Waktu, Ruangan, dan
   Unit (label khusus event booking). Program Studi jadwal sengaja TIDAK
   ditampilkan di sini — hanya lewat tooltip hover. Detail lengkap
   (mata kuliah/kegiatan, dosen, status, kode booking) juga tetap
   tersedia di tooltip hover.
   View bulan: kompak tanpa label (nilai saja).
   View minggu/agenda: berlabel.
   Label baris per event bisa dioverride lewat props.labels (JSON dari
   server) — dipakai saat satu kalender mencampur jenis event berbeda
   (mis. jadwal kuliah + booking user di halaman Peminjaman Saya). */
export function renderEventContent(arg) {
    const props = arg.event.extendedProps || {};
    const isMonth = arg.view.type === 'dayGridMonth' || props.compact === true;
    const labels = { ...activeEventLabels, ...(props.labels || {}) };

    const wrap = document.createElement('div');
    wrap.className = isMonth
        ? 'fc-event-custom fc-event-custom--compact'
        : 'fc-event-custom';

    const rows = [
        { label: labels.time, value: eventTimeRange(arg.event), hideLabel: isMonth },
        { label: labels.room, value: props.room || props.room_code, hideLabel: isMonth },
        { label: labels.unit, value: props.unit, hideLabel: isMonth },
    ];

    rows.forEach(({ label, value, isTitle, hideLabel }) => {
        const text = typeof value === 'string' ? value.trim() : '';

        if (!text || text === '-') return;

        const line = document.createElement('div');
        line.className = `fc-event-custom__line ${isTitle ? 'fc-event-custom__title' : 'fc-event-custom__meta'}`;

        if (!hideLabel) {
            const labelEl = document.createElement('span');
            labelEl.className = 'fc-event-custom__label';
            labelEl.textContent = `${label}: `;

            line.appendChild(labelEl);
        }

        line.appendChild(document.createTextNode(text));

        wrap.appendChild(line);
    });

    return { domNodes: [wrap] };
}

/* ------------------------------------------------------------------
   Tooltip detail — muncul mengikuti kursor saat hover sebuah event
   (menggantikan atribut title native yang lambat & polos). Isinya
   judul, kode booking (bila ada), program studi/unit, waktu, ruangan, dan
   dosen/status — label mengikuti jenis event (props.labels).
------------------------------------------------------------------ */
let eventTooltipEl = null;

function getEventTooltipEl() {
    if (eventTooltipEl && eventTooltipEl.isConnected) {
        return eventTooltipEl;
    }

    eventTooltipEl = document.createElement('div');
    eventTooltipEl.id = 'fc-event-tooltip';
    eventTooltipEl.setAttribute('aria-hidden', 'true');
    document.body.appendChild(eventTooltipEl);

    return eventTooltipEl;
}

/** Susun isi tooltip satu event (header berjudul + baris label: nilai). */
function buildTooltipContent(event) {
    const props = event.extendedProps || {};
    const labels = { ...activeEventLabels, ...(props.labels || {}) };
    const extraValue = props.extra ?? props.lecturer;
    const timeValue = [props.day, props.time || eventTimeRange(event)].filter(Boolean).join(', ');

    const rows = [
        { label: labels.prodi, value: props.prodi },
        { label: labels.unit, value: props.unit },
        { label: labels.time, value: timeValue },
        { label: labels.room, value: props.room || props.room_code },
        { label: labels.extra, value: extraValue },
    ].filter(({ value }) => typeof value === 'string' && value.trim() !== '' && value.trim() !== '-');

    const frag = document.createDocumentFragment();

    const header = document.createElement('div');
    header.className = 'fc-event-tooltip__header';

    const dot = document.createElement('span');
    dot.className = 'fc-event-tooltip__dot';
    dot.style.backgroundColor = event.borderColor || event.backgroundColor || '#64748b';

    const title = document.createElement('span');
    title.className = 'fc-event-tooltip__title';
    title.textContent = event.title;

    header.append(dot, title);
    frag.appendChild(header);

    if (props.booking_code) {
        const code = document.createElement('div');
        code.className = 'fc-event-tooltip__code';
        code.textContent = props.booking_code;
        frag.appendChild(code);
    }

    rows.forEach(({ label, value }) => {
        const row = document.createElement('div');
        row.className = 'fc-event-tooltip__row';

        const labelEl = document.createElement('span');
        labelEl.className = 'fc-event-tooltip__label';
        labelEl.textContent = `${label}:`;

        const valueEl = document.createElement('span');
        valueEl.className = 'fc-event-tooltip__value';
        valueEl.textContent = value.trim();

        row.append(labelEl, valueEl);
        frag.appendChild(row);
    });

    return frag;
}

/** Posisi tooltip di samping kursor — dibalik bila melewati tepi layar. */
function positionEventTooltip(mouseEvent) {
    if (!eventTooltipEl || !mouseEvent) return;

    const gap = 14;
    const rect = eventTooltipEl.getBoundingClientRect();

    let left = mouseEvent.clientX + gap;
    let top = mouseEvent.clientY + gap;

    if (left + rect.width > window.innerWidth - 8) {
        left = mouseEvent.clientX - rect.width - gap;
    }

    if (top + rect.height > window.innerHeight - 8) {
        top = mouseEvent.clientY - rect.height - gap;
    }

    eventTooltipEl.style.left = `${Math.max(8, left)}px`;
    eventTooltipEl.style.top = `${Math.max(8, top)}px`;
}

function showEventTooltip(event, mouseEvent) {
    const el = getEventTooltipEl();

    el.replaceChildren(buildTooltipContent(event));
    positionEventTooltip(mouseEvent);
    el.classList.add('is-visible');
}

function hideEventTooltip() {
    if (eventTooltipEl) {
        eventTooltipEl.classList.remove('is-visible');
    }
}

/** Pasang hover listener di elemen event (eventDidMount). */
export function attachEventTooltip(arg) {
    const el = arg.el;
    const event = arg.event;

    const onEnter = (mouseEvent) => showEventTooltip(event, mouseEvent);
    const onMove = (mouseEvent) => positionEventTooltip(mouseEvent);
    const onLeave = () => hideEventTooltip();

    el.addEventListener('mouseenter', onEnter);
    el.addEventListener('mousemove', onMove);
    el.addEventListener('mouseleave', onLeave);

    el.fcEventTooltipDetach = () => {
        el.removeEventListener('mouseenter', onEnter);
        el.removeEventListener('mousemove', onMove);
        el.removeEventListener('mouseleave', onLeave);
        hideEventTooltip();
    };
}

/** Lepas listener & sembunyikan tooltip saat event dilepas (eventWillUnmount). */
export function detachEventTooltip(arg) {
    if (typeof arg.el.fcEventTooltipDetach === 'function') {
        arg.el.fcEventTooltipDetach();
    } else {
        hideEventTooltip();
    }
}

function formatTime(date) {
    return `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;
}

function fetchEvents(fetchInfo, success, failure, listUrl, periodFallback, prodiFallback) {
    const periodId = filterValue('period', periodFallback);
    const prodiCode = filterValue('prodi', prodiFallback);

    if (!listUrl || !periodId) {
        success([]);
        return;
    }

    const cacheKey = `${periodId}|${prodiCode}|${fetchInfo.startStr}|${fetchInfo.endStr}`;

    if (eventCache.has(cacheKey)) {
        const cached = eventCache.get(cacheKey);

        applySlotRange(cached.payload);
        renderSummary(cached.payload);
        success(cached.events);

        return;
    }

    // Render pertama: pakai event minggu berjalan yang disuntik server
    // supaya jadwal langsung tampil tanpa menunggu request axios. Ringkasan
    // biarkan seperti yang ditulis Blade — angkanya sudah benar.
    if (pendingInitialEvents) {
        const initial = pendingInitialEvents;

        pendingInitialEvents = null;
        window.__SCHEDULES_INITIAL__ = null;
        eventCache.set(cacheKey, { events: initial, payload: {} });

        success(initial);

        return;
    }

    setLoading(true);

    window.axios
        .get(listUrl, {
            params: {
                start: fetchInfo.startStr,
                end: fetchInfo.endStr,
                period: periodId,
                prodi: prodiCode,
            },
        })
        .then((response) => {
            const payload = response.data || {};
            const events = payload.events || [];

            eventCache.set(cacheKey, { events, payload });

            applySlotRange(payload);
            renderSummary(payload);

            success(events);
        })
        .catch((error) => failure(error))
        .finally(() => setLoading(false));
}

function initScheduleCalendar() {
    const calendarEl = document.getElementById('booking-calendar');

    if (!calendarEl) return;

    const listUrl = calendarEl.getAttribute('data-url');
    const periodFallback = calendarEl.getAttribute('data-period') || '';
    const prodiFallback = calendarEl.getAttribute('data-prodi') || '';

    slotRange = {
        min: calendarEl.getAttribute('data-slot-min') || '07:00:00',
        max: calendarEl.getAttribute('data-slot-max') || '21:00:00',
    };

    // Label baris event (opsional) — halaman booking mengirim label
    // sendiri; tanpa atribut ini tetap memakai label jadwal kuliah.
    const labelsAttr = calendarEl.getAttribute('data-labels');

    if (labelsAttr) {
        try {
            activeEventLabels = { ...DEFAULT_EVENT_LABELS, ...JSON.parse(labelsAttr) };
        } catch (error) {
            console.warn('data-labels tidak valid, memakai label default.', error);
        }
    }

    calendar = new Calendar(calendarEl, {
        plugins: [
            dayGridPlugin,
            timeGridPlugin,
            listPlugin,
            breezyThemePlugin,
        ],
        initialView: 'timeGridWeek',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek',
        },
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            week: 'Minggu',
            list: 'Daftar',
        },
        locale: 'id',
        locales: [idLocale],
        firstDay: 1,
        height: 'auto',
        expandRows: true,
        allDaySlot: false,
        nowIndicator: true,
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
            meridiem: false,
        },
        slotMinTime: slotRange.min,
        slotMaxTime: slotRange.max,
        events: (fetchInfo, success, failure) => {
            fetchEvents(fetchInfo, success, failure, listUrl, periodFallback, prodiFallback);
        },
        eventContent: renderEventContent,
        eventDidMount: attachEventTooltip,
        eventWillUnmount: detachEventTooltip,
        eventDisplay: 'block',
    });

    calendar.render();

    initCalendarFilters();

    window.bookingCalendar = calendar;
}

initScheduleCalendar();
