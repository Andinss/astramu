/* ==================================================================
   LAZY LANDING CALENDAR
   ------------------------------------------------------------------
   FullCalendar + SlimSelect hanya dipakai di section "Jadwal" yang
   jauh di bawah lipatan. Dulu bundelnya ikut diunduh & diparse saat
   halaman pertama dibuka, padahal belum terlihat.

   Sekarang modul kalender baru di-import saat section-nya mendekati
   viewport (rootMargin 800px), sehingga:
     - HTML, hero, dan animasi tampil lebih cepat
     - tidak ada request jadwal (axios) saat halaman baru dibuka
     - saat pengguna scroll/jump ke #calendar, kalender tetap siap
   ================================================================== */
const target = document.getElementById('landing-calendar');

let requested = false;

function loadCalendar() {
    if (requested) return;
    requested = true;

    import('./landing-calendar.js').catch((error) => {
        // Kalau chunk gagal diunduh (mis. offline), biarkan teks
        // "Memuat jadwal…" dan jangan sampai error memblokir halaman.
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
        // Browser lama: muat setelah halaman selesai, tetap tidak
        // menahan render pertama.
        window.addEventListener('load', loadCalendar, { once: true });
    }
}
