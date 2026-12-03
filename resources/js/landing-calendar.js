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
// supaya tampilan landing benar-benar sama (bukan tiruan), tanpa ikut
// memuat/menjalankan inisialisasi kalender dashboard.
import {
    renderEventContent,
    attachEventTooltip,
    detachEventTooltip,
} from './calendar-event-ui';



const eventCache = new Map();
let calendar = null;
let slotRangeApplied = false;
let prodiFilter = '';
let prodiSlim = null;
let semesterFilter = '';
let semesterSlim = null;
let prodiData = [];

function readProdiData() {
    const el = document.getElementById('landing-cal-prodi-data');
    if (!el) return [];

    try {
        const parsed = JSON.parse(el.textContent || '[]');

        return Array.isArray(parsed) ? parsed : [];
    } catch (error) {
        if (window.console && window.console.warn) {
            console.warn('[AstraMU] Data program studi kalender tidak valid.', error);
        }

        return [];
    }
}

function semesterType() {
    return document.getElementById('landing-calendar')?.dataset.semesterType || '';
}

function semesterValues() {
    if (! prodiFilter) return [];

    const type = semesterType();
    const values = new Set();

    prodiData
        .filter((prodi) => prodi.name === prodiFilter)
        .forEach((prodi) => {
            const semester = Number(prodi.semester);

            if (Number.isFinite(semester) && semester > 0) {
                values.add(semester);
            }
        });

    let list = Array.from(values).sort((a, b) => a - b);

    if (type === 'odd') {
        list = list.filter((semester) => semester % 2 === 1);
    } else if (type === 'even') {
        list = list.filter((semester) => semester % 2 === 0);
    }

    return list;
}

function matchesFilters(event) {
    const props = event.extendedProps || {};

    if (prodiFilter && (props.prodi || '') !== prodiFilter) {
        return false;
    }

    if (semesterFilter && String(props.prodi_semester ?? '') !== semesterFilter) {
        return false;
    }

    return true;
}


function prepare(event) {
    return {
        ...event,
        display: matchesFilters(event) ? 'auto' : 'none',
    };
}

function prodiSelect() {
    return document.getElementById('landing-cal-prodi');
}


function setProdiOptionsState() {
    if (! prodiSlim) return;

    if (prodiSelect()?.options.length > 1) {
        prodiSlim.enable();
    } else {
        prodiSlim.disable();
    }
}


function applyFilters() {
    if (! calendar) return;

    calendar.batchRendering(() => {
        calendar.getEvents().forEach((event) => {
            event.setProp('display', matchesFilters(event) ? 'auto' : 'none');
        });
    });
}

function semesterSelect() {
    return document.getElementById('landing-cal-semester');
}

/** Bangun ulang opsi Semester saat Prodi berubah. */
function rebuildSemesterOptions() {
    if (! semesterSlim) return;

    const items = [{ text: 'Semua Semester', value: '' }];

    if (prodiFilter) {
        semesterValues().forEach((semester) => {
            items.push({ text: `Semester ${semester}`, value: String(semester) });
        });
    }

    semesterFilter = '';
    semesterSlim.setData(items);
    semesterSlim.setSelected('', false);

    if (prodiFilter) {
        semesterSlim.enable();
    } else {
        semesterSlim.disable();
    }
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
            afterChange: (selected) => {
                prodiFilter = selected?.[0]?.value || '';
                rebuildSemesterOptions();
                applyFilters();
            },
        },
    });

    setProdiOptionsState();
}

function initSemesterFilter() {
    const select = semesterSelect();

    if (! select) return;

    semesterSlim = new SlimSelect({
        select,
        settings: {
            showSearch: false,
        },
        events: {
            afterChange: (selected) => {
                semesterFilter = selected?.[0]?.value || '';
                applyFilters();
            },
        },
    });

    rebuildSemesterOptions();
}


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

    prodiData = readProdiData();
    initProdiFilter();
    initSemesterFilter();

    calendar = new Calendar(el, {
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
