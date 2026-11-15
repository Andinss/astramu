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
     <select id="landing-cal-prodi"> → filter program studi; opsi sudah
          dirender server (nama + semester, nilai = kode prodi), penyaringan
          di klien

   Jadwal diambil dari endpoint PUBLIK `landing.schedule` (bukan endpoint
   dashboard yang butuh login) per rentang tampil, lalu di-cache di memori
   supaya pindah minggu/bulan tidak request ulang. Data yang datang sudah
   event bertanggal konkret dari Schedule::calendarEvents().
   Endpoint hanya mengembalikan jadwal periode akademik yang sedang aktif.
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

/** Dropdown filter prodi — instance SlimSelect, dibuat di initProdiFilter(). */
let prodiSlim = null;

/** Apakah satu event lolos filter prodi aktif? (dicocokkan lewat kode prodi) */
function matchesProdi(event) {
    if (! prodiFilter) {
        return true;
    }

    return (event.extendedProps?.prodi_code || '') === prodiFilter;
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
 * Opsi prodi sudah dirender server (nama + semester prodi), jadi tidak perlu
 * dibangun ulang dari event. Filter tetap murni di sisi klien.
 */
function setProdiOptionsState() {
    if (! prodiSlim) return;

    if (prodiSelect()?.options.length > 1) {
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

    prodiFilter = select.value || '';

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

    setProdiOptionsState();
}

/** Judul kecil di atas kalender: periode aktif + jumlah jadwal. */
function renderSummary(payload) {
    const countEl = document.getElementById('landing-cal-count');

    if (! countEl) return;

    const semesterLabel = payload.semester_type === 'odd'
        ? 'Ganjil'
        : payload.semester_type === 'even' ? 'Genap' : '';

    countEl.textContent = payload.period
        ? `${payload.period}${semesterLabel ? ` (${semesterLabel})` : ''} · ${payload.count} jadwal`
        : 'Belum ada periode aktif';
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
        const props = event.extendedProps || {};
        const name = props.prodi;

        if (! name) {
            return;
        }

        // Kunci per kode prodi: dua prodi boleh bernama sama (beda semester).
        const key = props.prodi_code || name;

        if (seen.has(key)) {
            return;
        }

        seen.set(key, {
            name,
            semester: props.prodi_semester,
            bg: event.backgroundColor || '#eff6ff',
            border: event.borderColor || '#2563eb',
        });
    });

    const entries = [...seen.values()];

    // Nama prodi yang muncul lebih dari sekali dibedakan dengan semester.
    const nameCounts = new Map();

    entries.forEach(({ name }) => nameCounts.set(name, (nameCounts.get(name) || 0) + 1));

    const chips = entries.slice(0, MAX_LEGEND_ITEMS).map(({ name, semester, bg, border }) => {
        const item = document.createElement('span');
        item.className = 'flex items-center gap-1.5';

        const dot = document.createElement('span');
        dot.className = 'w-2.5 h-2.5 rounded-sm';
        dot.style.backgroundColor = bg;
        dot.style.borderColor = border;
        dot.style.borderStyle = 'solid';
        dot.style.borderWidth = '1px';

        const label = document.createTextNode(
            (nameCounts.get(name) || 0) > 1 && semester ? `${name} · Smt ${semester}` : name,
        );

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
