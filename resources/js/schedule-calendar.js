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
          data-period="<academic_period_id>"   → tahun ajaran tampil
          data-unit="<unit_id>"                → filter fakultas (opsional)
          data-slot-min="07:00:00"
          data-slot-max="21:00:00">
     </div>

   Perilaku:
   • Event ditarik lewat axios per rentang tampil; hasil di-cache di
     memori (per periode + fakultas + rentang) supaya pindah-pindah
     minggu/bulan tampil instan.
   • Warna event menunjukkan fakultas (dikirim server per event).
   • Isi event: view bulan KOMPAK (judul + nama fakultas); view
     minggu/agenda berlabel & dibiarkan bungkus ke bawah (tanpa potong
     "…"): Mata Kuliah / Fakultas / Waktu / Ruangan (Code) / Dosen.
     Detail lengkap juga muncul sebagai tooltip saat hover.
   • [data-autosubmit]: form berisi select (mis. filter tahun ajaran
     / fakultas) auto-submit saat nilainya berubah.
------------------------------------------------------------------ */

let calendar = null;

/** Cache event per (periode, fakultas, rentang) supaya navigasi ulang instan. */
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

function initAutoSubmit() {
    document.querySelectorAll('[data-autosubmit]').forEach((form) => {
        const select = form.querySelector('select');

        if (!select) return;

        select.addEventListener('change', () => form.submit());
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

/* Isi event — teks DIBIARKAN bungkus ke bawah (tanpa potong "…").
   View bulan: kompak (judul + nama fakultas tanpa label).
   View minggu/agenda: berlabel penuh. */
function renderEventContent(arg) {
    const props = arg.event.extendedProps || {};
    const isMonth = arg.view.type === 'dayGridMonth';

    const wrap = document.createElement('div');
    wrap.className = isMonth
        ? 'fc-event-custom fc-event-custom--compact'
        : 'fc-event-custom';

    const rows = [
        { label: 'Mata Kuliah', value: arg.event.title, isTitle: true },
        { label: 'Fakultas', value: props.unit, hideLabel: isMonth },
        ...(isMonth
            ? []
            : [
                { label: 'Waktu', value: eventTimeRange(arg.event) },
                { label: 'Ruangan', value: props.room || props.room_code },
                { label: 'Dosen', value: props.lecturer },
            ]),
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

/** Tooltip lengkap saat hover (judul, fakultas, dosen, ruang, hari & jam). */
function attachEventTooltip(arg) {
    const props = arg.event.extendedProps || {};

    const lines = [
        arg.event.title,
        props.unit ? `Fakultas: ${props.unit}` : null,
        props.lecturer ? `Dosen: ${props.lecturer}` : null,
        props.room ? `Ruangan: ${props.room}` : null,
        (props.day && props.time ? `${props.day}, ${props.time}` : null),
    ].filter(Boolean);

    arg.el.title = lines.join('\n');
}

function formatTime(date) {
    return `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;
}

function fetchEvents(fetchInfo, success, failure, listUrl, periodId, unitId) {
    if (!listUrl || !periodId) {
        success([]);
        return;
    }

    const cacheKey = `${periodId}|${unitId}|${fetchInfo.startStr}|${fetchInfo.endStr}`;

    if (eventCache.has(cacheKey)) {
        success(eventCache.get(cacheKey));
        return;
    }

    // Render pertama: pakai event minggu berjalan yang disuntik server
    // supaya jadwal langsung tampil tanpa menunggu request axios.
    if (pendingInitialEvents) {
        const initial = pendingInitialEvents;

        pendingInitialEvents = null;
        window.__SCHEDULES_INITIAL__ = null;
        eventCache.set(cacheKey, initial);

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
                unit: unitId,
            },
        })
        .then((response) => {
            const events = (response.data && response.data.events) || [];

            eventCache.set(cacheKey, events);

            success(events);
        })
        .catch((error) => failure(error))
        .finally(() => setLoading(false));
}

function initScheduleCalendar() {
    const calendarEl = document.getElementById('booking-calendar');

    if (!calendarEl) return;

    const listUrl = calendarEl.getAttribute('data-url');
    const periodId = calendarEl.getAttribute('data-period') || '';
    const unitId = calendarEl.getAttribute('data-unit') || '';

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
        slotMinTime: calendarEl.getAttribute('data-slot-min') || '07:00:00',
        slotMaxTime: calendarEl.getAttribute('data-slot-max') || '21:00:00',
        events: (fetchInfo, success, failure) => {
            fetchEvents(fetchInfo, success, failure, listUrl, periodId, unitId);
        },
        eventContent: renderEventContent,
        eventDidMount: attachEventTooltip,
        eventDisplay: 'block',
    });

    calendar.render();

    window.bookingCalendar = calendar;
}

initAutoSubmit();
initScheduleCalendar();
