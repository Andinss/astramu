/* ------------------------------------------------------------------
   Tampilan event kalender yang dipakai bersama oleh kalender dashboard
   (schedule-calendar.js) dan kalender landing (landing-calendar.js):
   isi event + tooltip.

   Modul ini SENGAJA tanpa efek samping:
     • tidak meng-import FullCalendar/CSS;
     • tidak menyentuh DOM saat di-import;
     • tidak menjalankan inisialisasi kalender apa pun.

   Jadi aman di-import dari halaman mana pun tanpa ikut memuat logika
   kalender dashboard.
 ------------------------------------------------------------------ */

const DEFAULT_EVENT_LABELS = {
    title: 'Mata Kuliah',
    prodi: 'Program Studi',
    time: 'Waktu',
    room: 'Ruangan',
    extra: 'Dosen',
};

let activeEventLabels = { ...DEFAULT_EVENT_LABELS };

/**
 * Ganti label bawaan event/tooltip (dipakai dashboard lewat data-labels).
 * Landing cukup memakai label default.
 */
export function setEventLabels(labels) {
    activeEventLabels = { ...DEFAULT_EVENT_LABELS, ...(labels || {}) };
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


export function attachEventTooltip(arg) {
    const el = arg.el;
    const event = arg.event;

    // Warna aksen prodi dipakai CSS mode Bulan untuk memperkuat background
    // event (lihat .fc-daygrid-event.prodi-event di schedule-calendar.css).
    if (event?.borderColor) {
        el.style.setProperty('--event-accent', event.borderColor);
    }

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
