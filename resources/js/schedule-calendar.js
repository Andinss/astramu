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

    const periodOption = filterOption('period');
    const periodEl = summary.querySelector('[data-summary="period"]');

    if (periodEl && periodOption) {
        periodEl.textContent = optionLabel(periodOption);
    }

    const activeEl = summary.querySelector('[data-summary="active"]');

    if (activeEl && periodOption) {
        activeEl.hidden = periodOption.dataset.active !== '1';
    }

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
