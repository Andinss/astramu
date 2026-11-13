import { Calendar } from 'fullcalendar';
import dayGridPlugin from 'fullcalendar/daygrid';
import timeGridPlugin from 'fullcalendar/timegrid';
import listPlugin from 'fullcalendar/list';
import breezyThemePlugin from 'fullcalendar/themes/breezy';
import idLocale from 'fullcalendar/locales/id';
import axios from 'axios';
import SlimSelect from 'slim-select';

import 'fullcalendar/skeleton.css';
import 'fullcalendar/themes/breezy/theme.css';
import 'fullcalendar/themes/breezy/palettes/indigo.css';
import '../css/schedule-calendar.css';

// Konten event & tooltip dipakai bersama dengan kalender dashboard,
// supaya tampilan landing benar-benar sama (bukan tiruan).
import {
    renderEventContent,
    attachEventTooltip,
    detachEventTooltip,
} from './schedule-calendar';

/* ------------------------------------------------------------------
   Kalender landing — tampil-saja, memakai FullCalendar v7 + theme
   "breezy" yang sama dengan dashboard.

   Kontrak markup:
     <div id="landing-calendar" data-url="route landing.schedule"></div>
     <span id="landing-cal-count">   → "Tahun Ajaran · N jadwal"
     <div id="landing-cal-legend">   → legenda warna per program studi
     <select id="landing-cal-prodi"> → filter program studi, dikerjakan di
          klien saja (event disembunyikan, bukan request ulang / reload)

   Jadwal diambil dari endpoint PUBLIK `landing.schedule` (bukan endpoint
   dashboard yang butuh login) per rentang tampil, lalu di-cache di memori
   supaya pindah minggu/bulan tidak request ulang. Data yang datang sudah
   event bertanggal konkret dari Schedule::calendarEvents().
------------------------------------------------------------------ */

const MAX_LEGEND_ITEMS = 6;

/** Cache event per rentang tampil. */
const eventCache = new Map();

/** Kalender-nya dibuat di initLandingCalendar(); dipakai untuk setOption slot. */
let calendar = null;

/** Rentang jam sudah disetel dari data server? (cukup sekali). */
let slotRangeApplied = false;

/**
 * Filter program studi — murni di sisi klien: event yang tidak cocok hanya
 * disembunyikan (`display: 'none'`), jadi tidak ada reload halaman dan tidak
 * ada request ulang saat pilihan diganti.
 */
let prodiFilter = '';

/** Semua nama prodi yang sudah pernah tampil (opsi dropdown). */
const prodiNames = new Set();

/** Dropdown filter prodi — instance SlimSelect, dibuat di initProdiFilter(). */
let prodiSlim = null;

/** Apakah satu event lolos filter prodi aktif? */
function matchesProdi(event) {
    if (! prodiFilter) {
        return true;
    }

    return (event.extendedProps?.prodi || '') === prodiFilter;
}

/**
 * Event landing selalu ditampilkan versi kompak (tanpa label baris) karena
 * ruangnya lebih sempit daripada kalender dashboard, plus `display` sesuai
 * filter prodi aktif.
 */
function prepare(event) {
    return {
        ...event,
        display: matchesProdi(event) ? 'auto' : 'none',
        extendedProps: { ...(event.extendedProps || {}), compact: true },
    };
}

function prodiSelect() {
    return document.getElementById('landing-cal-prodi');
}

/**
 * Opsi dropdown dibangun dari prodi yang sudah pernah tampil di kalender
 * (akumulatif, jadi pilihan tidak hilang saat pindah minggu/bulan).
 */
function collectProdiOptions(events) {
    events.forEach((event) => {
        const name = event.extendedProps?.prodi;

        if (name) {
            prodiNames.add(name);
        }
    });

    if (! prodiSlim) return;

    prodiSlim.setData([
        { text: 'Semua Program Studi', value: '', selected: ! prodiFilter },
        ...[...prodiNames].sort().map((name) => ({
            text: name,
            value: name,
            selected: name === prodiFilter,
        })),
    ]);

    if (prodiNames.size > 0) {
        prodiSlim.enable();
    } else {
        prodiSlim.disable();
    }
}

/** Sembunyikan/tampilkan event yang sudah ada di kalender tanpa fetch ulang. */
function applyProdiFilter(value) {
    prodiFilter = value || '';

    if (! calendar) return;

    calendar.batchRendering(() => {
        calendar.getEvents().forEach((event) => {
            event.setProp('display', matchesProdi(event) ? 'auto' : 'none');
        });
    });
}

function initProdiFilter() {
    const select = prodiSelect();

    if (! select) return;

    prodiSlim = new SlimSelect({
        select,
        settings: {
            showSearch: true,
            searchPlaceholder: 'Cari program studi...',
        },
        events: {
            afterChange: (selected) => applyProdiFilter(selected?.[0]?.value),
        },
    });

    // Belum ada apa pun untuk dipilih sebelum tarikan data pertama.
    prodiSlim.disable();
}

/** Judul kecil di atas kalender: tahun ajaran + jumlah jadwal. */
function renderSummary(payload) {
    const countEl = document.getElementById('landing-cal-count');

    if (! countEl) return;

    countEl.textContent = payload.period
        ? `${payload.period} · ${payload.count} jadwal`
        : 'Belum ada tahun ajaran';
}

/**
 * Legenda warna program studi, diambil dari event yang sedang tampil
 * (warnanya dikirim server per event, jadi tidak perlu palet kedua di sisi
 * klien). Dibatasi MAX_LEGEND_ITEMS agar kartu tidak memanjang ke bawah.
 */
function renderLegend(events) {
    const holder = document.getElementById('landing-cal-legend');

    if (! holder) return;

    const seen = new Map();

    events.forEach((event) => {
        const name = event.extendedProps?.prodi;

        if (! name || seen.has(name)) {
            return;
        }

        seen.set(name, {
            bg: event.backgroundColor || '#eff6ff',
            border: event.borderColor || '#2563eb',
        });
    });

    const entries = [...seen.entries()];

    const chips = entries.slice(0, MAX_LEGEND_ITEMS).map(([name, color]) => {
        const item = document.createElement('span');
        item.className = 'flex items-center gap-1.5';

        const dot = document.createElement('span');
        dot.className = 'w-2.5 h-2.5 rounded-sm';
        dot.style.backgroundColor = color.bg;
        dot.style.borderColor = color.border;
        dot.style.borderStyle = 'solid';
        dot.style.borderWidth = '1px';

        const label = document.createTextNode(name);

        item.append(dot, label);

        return item;
    });

    if (entries.length > MAX_LEGEND_ITEMS) {
        const more = document.createElement('span');
        more.className = 'text-slate-400 font-normal';
        more.textContent = `+${entries.length - MAX_LEGEND_ITEMS} lagi`;
        chips.push(more);
    }

    holder.replaceChildren(...chips);

    holder.classList.toggle('hidden', chips.length === 0);
}

/** Lebar kolom jam mengikuti jadwal paling pagi / paling malam. */
function applySlotRange(payload) {
    if (slotRangeApplied || ! calendar || ! payload.slotMinTime || ! payload.slotMaxTime) {
        return;
    }

    slotRangeApplied = true;

    calendar.batchRendering(() => {
        calendar.setOption('slotMinTime', payload.slotMinTime);
        calendar.setOption('slotMaxTime', payload.slotMaxTime);
    });
}

function fetchEvents(fetchInfo, success, failure, listUrl) {
    if (! listUrl) {
        success([]);
        return;
    }

    const cacheKey = `${fetchInfo.startStr}|${fetchInfo.endStr}`;

    if (eventCache.has(cacheKey)) {
        const cached = eventCache.get(cacheKey);

        renderSummary(cached.summary);
        renderLegend(cached.events);
        success(cached.events.map(prepare));

        return;
    }

    axios
        .get(listUrl, {
            params: {
                start: fetchInfo.startStr,
                end: fetchInfo.endStr,
            },
        })
        .then((response) => {
            const payload = response.data || {};
            const events = payload.events || [];

            eventCache.set(cacheKey, { events, summary: payload });

            applySlotRange(payload);
            renderSummary(payload);
            renderLegend(events);
            collectProdiOptions(events);
            success(events.map(prepare));
        })
        .catch((error) => {
            const countEl = document.getElementById('landing-cal-count');

            if (countEl) {
                countEl.textContent = 'Jadwal gagal dimuat';
            }

            failure(error);
        });
}

function initLandingCalendar() {
    const el = document.getElementById('landing-calendar');

    if (! el) return;

    const listUrl = el.getAttribute('data-url');

    initProdiFilter();

    calendar = new Calendar(el, {
        plugins: [
            dayGridPlugin,
            timeGridPlugin,
            listPlugin,
            breezyThemePlugin,
        ],
        // Selalu tampilan minggu, termasuk di layar kecil: kolom hari
        // dilebarkan lalu kartunya di-scroll horizontal (lihat
        // .landing-cal-holder di public/asset/css/landing.css).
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
        height: '100%',
        expandRows: true,
        allDaySlot: false,
        nowIndicator: true,
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
            meridiem: false,
        },
        slotMinTime: '07:00:00',
        slotMaxTime: '17:00:00',
        events: (fetchInfo, success, failure) => fetchEvents(fetchInfo, success, failure, listUrl),
        eventContent: renderEventContent,
        eventDidMount: attachEventTooltip,
        eventWillUnmount: detachEventTooltip,
        eventDisplay: 'block',
    });

    calendar.render();

    window.landingCalendar = calendar;
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLandingCalendar, { once: true });
} else {
    initLandingCalendar();
}
