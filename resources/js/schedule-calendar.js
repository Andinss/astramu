import { Calendar } from 'fullcalendar';
import dayGridPlugin from 'fullcalendar/daygrid';
import timeGridPlugin from 'fullcalendar/timegrid';
import listPlugin from 'fullcalendar/list';
import breezyThemePlugin from 'fullcalendar/themes/breezy';
import idLocale from 'fullcalendar/locales/id';

import 'fullcalendar/skeleton.css';
import 'fullcalendar/themes/breezy/theme.css';
import 'fullcalendar/themes/breezy/palettes/indigo.css';
import '../css/schedule-calendar.css'; 

// Tampilan event + tooltip dipakai bersama kalender landing
// (lihat calendar-event-ui.js — tanpa efek samping).
import {
    renderEventContent,
    attachEventTooltip,
    detachEventTooltip,
    setEventLabels,
} from './calendar-event-ui';

let calendar = null;
let calendarMode = 'jadwal';

const eventCache = new Map();

let pendingInitialEvents = Array.isArray(window.__SCHEDULES_INITIAL__)
    ? window.__SCHEDULES_INITIAL__
    : null;

function setLoading(isLoading) {
    const loader = document.getElementById('calendar-loading');

    if (loader) {
        loader.classList.toggle('hidden', !isLoading);
    }
}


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

function renderSummary(payload) {
    const summary = document.getElementById('calendar-summary');

    if (!summary) return;

    const setText = (name, text) => {
        const el = summary.querySelector(`[data-summary="${name}"]`);
        if (el) el.textContent = text;
    };
    const setHidden = (name, hidden) => {
        const el = summary.querySelector(`[data-summary="${name}"]`);
        if (el) el.hidden = hidden;
    };

    const isPeminjaman = calendarMode === 'peminjaman';

    const periodOption = filterOption('period');
    const prodiOption = filterOption('prodi');
    const unitOption = filterOption('unit');

    setText('mode-text', isPeminjaman ? 'Seluruh peminjaman (semua unit)' : 'Jadwal mata kuliah');

    if (!isPeminjaman) {
        if (periodOption) setText('period', optionLabel(periodOption));
        if (prodiOption) setText('prodi', prodiOption.value ? optionLabel(prodiOption) : '');
    } else {
        setText('unit', unitOption && unitOption.value ? optionLabel(unitOption) : 'Semua Unit');
    }

    setHidden(
        'period-line',
        isPeminjaman || !periodOption || !periodOption.value || periodOption.value === 'all'
    );
    setHidden('prodi-line', isPeminjaman || !prodiOption || !prodiOption.value);
    setHidden('unit-line', !isPeminjaman);

    const countEl = summary.querySelector('[data-summary="count"]');

    if (countEl && payload.count !== undefined) {
        countEl.textContent = `· ${payload.count} ${isPeminjaman ? 'peminjaman' : 'jadwal'}`;
    }
}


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

/** Ganti mode Jadwal / Peminjaman tanpa reload halaman. */
function applyCalendarModeUi() {
    document.querySelectorAll('[data-calendar-mode]').forEach((button) => {
        const active = button.dataset.calendarMode === calendarMode;

        button.classList.toggle('text-blue-700', active);
        button.classList.toggle('bg-white', active);
        button.classList.toggle('shadow-sm', active);
        button.classList.toggle('font-semibold', active);
        button.classList.toggle('text-slate-500', !active);
        button.classList.toggle('font-medium', !active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    document.querySelectorAll('[data-filter-mode]').forEach((block) => {
        block.hidden = block.dataset.filterMode !== calendarMode;
    });

    renderSummary({});
}

function initCalendarModeSwitch() {
    const switcher = document.querySelector('[data-calendar-mode-switch]');
    if (!switcher) {
        return;
    }

    switcher.querySelectorAll('[data-calendar-mode]').forEach((button) => {
        button.addEventListener('click', () => {
            const next = button.dataset.calendarMode;
            if (!next || next === calendarMode) {
                return;
            }

            calendarMode = next;

            const calendarEl = document.getElementById('booking-calendar');
            if (calendarEl) {
                calendarEl.dataset.mode = calendarMode;
            }

            applyCalendarModeUi();
            eventCache.clear();

            if (calendar) {
                calendar.refetchEvents();
            }
        });
    });

    applyCalendarModeUi();
}

function fetchEvents(fetchInfo, success, failure, listUrl, periodFallback, prodiFallback) {
    const periodId = filterValue('period', periodFallback);
    const prodiCode = filterValue('prodi', prodiFallback);
    const unitId = calendarMode === 'peminjaman' ? filterValue('unit', '') : '';
    const mode = calendarMode;

    if (!listUrl || (mode === 'jadwal' && !periodId)) {
        success([]);
        return;
    }

    const cacheKey = `${mode}|${unitId}|${periodId}|${prodiCode}|${fetchInfo.startStr}|${fetchInfo.endStr}`;

    if (eventCache.has(cacheKey)) {
        const cached = eventCache.get(cacheKey);

        applySlotRange(cached.payload);
        renderSummary(cached.payload);
        success(cached.events);

        return;
    }

   
    // Data render awal (dari server) hanya untuk mode Jadwal.
    if (pendingInitialEvents && mode === 'jadwal') {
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
                mode,
                unit: unitId,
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

    calendarMode = calendarEl.getAttribute('data-mode') === 'peminjaman' ? 'peminjaman' : 'jadwal';
    initCalendarModeSwitch();

    slotRange = {
        min: calendarEl.getAttribute('data-slot-min') || '07:00:00',
        max: calendarEl.getAttribute('data-slot-max') || '21:00:00',
    };


    const labelsAttr = calendarEl.getAttribute('data-labels');

    if (labelsAttr) {
        try {
            setEventLabels(JSON.parse(labelsAttr));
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
