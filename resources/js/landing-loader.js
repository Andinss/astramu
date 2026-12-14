// Lazy-load kalender
const target = document.getElementById('landing-calendar');

let requested = false;

function loadCalendar() {
    if (requested) return;
    requested = true;

    import('./landing-calendar.js').catch((error) => {
        if (window.console && console.warn) {
            console.warn('[AstraMU] Kalender gagal dimuat:', error);
        }
    });
}

if (target) {
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                observer.disconnect();
                loadCalendar();
            }
        }, { rootMargin: '800px 0px' });

        observer.observe(target);
    } else {
        window.addEventListener('load', loadCalendar, { once: true });
    }
}
