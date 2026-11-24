// ===== Navbar Mobile =====
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
document.querySelectorAll('.mobile-link').forEach(link => {
    link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
});

// ===== Lenis =====
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
// Smooth-scroll hanya untuk perangkat dengan kursor presisi (mouse/trackpad).
// Di layar sentuh, Lenis menambah satu loop rAF + transform tiap frame;
// scroll native jauh lebih ringan dan tidak terasa "patah-patah".
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
let lenis = null;

if (!reduceMotion && finePointer && typeof Lenis !== 'undefined') {
    lenis = new Lenis({
        duration: 1.1,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });
    window.lenis = lenis;

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

// ===== Float button: kembali ke hero =====
const floatToHeroBtn = document.getElementById('floatToHeroBtn');
if (floatToHeroBtn) {
    floatToHeroBtn.addEventListener('click', () => {
        if (lenis) {
            lenis.scrollTo(0);
        } else {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
}

// ===== Anchor navbar: scroll dua arah (atas <-> bawah) =====
// Posisi dihitung dari layout (offsetTop), bukan getBoundingClientRect,
// karena section memakai position: sticky — kalau pakai rect, Lenis bisa
// berhenti di tengah dan butuh klik berkali-kali.
const absoluteTop = (element) => {
    let top = 0;
    let node = element;

    while (node) {
        top += node.offsetTop || 0;
        node = node.offsetParent;
    }

    return top;
};

document.querySelectorAll('#navbar a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const href = link.getAttribute('href');
        const target = href && href !== '#' ? document.querySelector(href) : null;

        if (!target) {
            return;
        }

        event.preventDefault();

        const y = Math.max(0, absoluteTop(target));

        if (lenis) {
            lenis.scrollTo(y);
        } else {
            window.scrollTo({ top: y, behavior: 'smooth' });
        }
    });
});

// ===== Navbar scroll effect: dock di atas → pill saat scroll =====
const nav = document.getElementById('navbar');
const togglePill = (y) => {
    nav.classList.toggle('is-pill', y > 60);
};
const onScroll = ({ scroll }) => togglePill(scroll);
const onScrollFallback = () => togglePill(window.scrollY || document.documentElement.scrollTop);

if (lenis) lenis.on('scroll', onScroll);
window.addEventListener('scroll', onScrollFallback, { passive: true });
onScrollFallback();

// ===== Fallback kalau GSAP gagal load =====
if (typeof gsap === 'undefined') {
    document.querySelectorAll('.reveal').forEach(el => {
        el.style.opacity = 1;
        el.style.transform = 'none';
    });
} else {
    // ScrollTrigger harus terdaftar walau Lenis tidak aktif
    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // ===== Reveal on scroll =====
    // Langkah timeline punya markup terpisah untuk mobile (lg:hidden) dan
    // desktop (hidden lg:block). Elemen yang display:none tidak perlu diberi
    // ScrollTrigger sama sekali — animasinya tidak akan pernah terlihat dan
    // hanya menambah pengukuran layout. gsap.matchMedia membuat ulang daftar
    // saat breakpoint berubah, jadi tidak ada elemen yang tertinggal opacity 0.
    const bindReveal = () => {
        gsap.utils.toArray('.reveal').forEach((el) => {
            if (el.offsetParent === null) return;

            gsap.fromTo(el,
                { opacity: 0, y: 24 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 90%',
                        toggleActions: 'play none none none',
                    },
                }
            );
        });
    };

    const revealMM = gsap.matchMedia();
    revealMM.add('(min-width: 1024px)', bindReveal);
    revealMM.add('(max-width: 1023px)', bindReveal);

    // ===== HERO: logo Astra mengambang + parallax kursor =====
    const heroLogoWrap = document.getElementById('heroLogoWrap');

    // Animasi mengambang berjalan terus-menerus. Di layar sentuh efek ini
    // memaksa repaint besar tiap frame tanpa kursor yang mengendalikannya,
    // jadi cukup dijalankan di perangkat dengan mouse.
    if (heroLogoWrap && !reduceMotion && finePointer) {
        gsap.to(heroLogoWrap, {
            y: -14,
            rotate: 1.2,
            duration: 3.2,
            ease: 'sine.inOut',
            yoyo: true,
            repeat: -1,
        });

        gsap.utils.toArray('.hero-chip').forEach((chip, i) => {
            gsap.to(chip, {
                y: i % 2 === 0 ? -9 : 7,
                duration: 2.6 + i * 0.7,
                ease: 'sine.inOut',
                yoyo: true,
                repeat: -1,
                delay: i * 0.45,
            });
        });

        const hero = document.getElementById('hero');
        if (hero) {
            const moveX = gsap.quickTo(heroLogoWrap, 'x', { duration: 0.9, ease: 'power3.out' });
            const moveY = gsap.quickTo(heroLogoWrap, 'yPercent', { duration: 0.9, ease: 'power3.out' });

            hero.addEventListener('mousemove', (e) => {
                moveX((e.clientX / window.innerWidth - 0.5) * 26);
                moveY((e.clientY / window.innerHeight - 0.5) * 14);
            });

            hero.addEventListener('mouseleave', () => {
                moveX(0);
                moveY(0);
            });
        }
    }

    // ===== TIMELINE: garis progresif mengikuti scroll =====
    const timelineSection = document.getElementById('cara-kerja');
    // Hanya garis pada timeline yang tampil (mobile atau desktop).
    const timelineProgress = gsap.utils.toArray('.timeline-progress')
        .filter((line) => line.offsetParent !== null);

    if (timelineSection && timelineProgress.length && !reduceMotion) {
        timelineProgress.forEach((line) => {
            gsap.set(line, { scaleY: 0, transformOrigin: 'top center' });
        });

        gsap.to(timelineProgress, {
            scaleY: 1,
            ease: 'none',
            scrollTrigger: {
                trigger: timelineSection,
                start: 'top 70%',
                end: 'bottom 80%',
                scrub: 0.4,
            },
        });
    }

    // ===== FIT: About / Fitur / Jadwal = satu layar pada semua tinggi viewport =====
    // CSS mengunci tiap .stack-section ke 100svh. Kalau isi section lebih
    // tinggi dari layar (laptop pendek, zoom browser, font sistem besar),
    // sisinya tidak dipotong dan sticky tidak dimatikan — isinya diperkecil
    // lewat --shell-scale. offsetHeight tidak dipengaruhi transform, jadi yang
    // terukur selalu tinggi natural isi. Hero & timeline tidak ikut: keduanya
    // memang mengalir sesuai content sendiri.
    const NAV_BAND = 64;    // navbar (h-16) menutupi bagian atas layar
    const MIN_SCALE = 0.72; // di bawah ini teks terlalu kecil untuk dibaca

    const fitSections = () => {
        // Di bawah 1024px semua .stack-section sudah mengalir statis lewat
        // CSS: tidak ada yang perlu diukur atau diskalakan, dan
        // ScrollTrigger.refresh() memaksa layout seluruh halaman (mahal saat
        // scroll). Jadi berhenti lebih awal.
        if (window.innerWidth < 1024) return;

        const sections = Array.from(document.querySelectorAll('.stack-section'));
        const shells = [];
        sections.forEach((section) => {
            const shell = section.querySelector('.section-shell');
            if (shell) shells.push(shell);
        });

        const clear = () => {
            sections.forEach((section) => section.classList.remove('is-flow'));
            shells.forEach((shell) => shell.style.removeProperty('--shell-scale'));
        };

        clear();

        // Mobile/tablet: section sudah static lewat CSS, biarkan mengalir.
        if (window.innerWidth >= 1024) {
            const available = window.innerHeight - NAV_BAND;
            let worst = 1;

            const scales = shells.map((shell) => {
                const natural = shell.offsetHeight;
                if (!natural) return 1;

                const scale = available / natural;
                worst = Math.min(worst, scale);
                return scale;
            });

            if (worst < MIN_SCALE) {
                // Semua section sekaligus: mencampur static + sticky membuat
                // background saling menimpa, dan isi yang dipaksa menyusut di
                // bawah batas baca hanya menghasilkan teks kecil yang tetap
                // meluber. Jadi biarkan section ini mengalir penuh.
                sections.forEach((section) => section.classList.add('is-flow'));
            } else {
                shells.forEach((shell, i) => {
                    if (scales[i] < 1) shell.style.setProperty('--shell-scale', scales[i].toFixed(4));
                });
            }
        }

        if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
    };

    let fitT;
    const scheduleFit = () => {
        clearTimeout(fitT);
        fitT = setTimeout(fitSections, 150);
    };

    window.addEventListener('resize', scheduleFit);
    window.addEventListener('orientationchange', scheduleFit);
    window.addEventListener('load', fitSections);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitSections);

    // Kalender, SlimSelect, dan foto bisa mengubah tinggi isi setelah paint
    // pertama → ukur ulang (debounce: pergantian is-flow juga memicu observer,
    // keputusan keduanya idempoten jadi tidak berputar terus).
    if (typeof ResizeObserver !== 'undefined') {
        const fitRO = new ResizeObserver(scheduleFit);
        document.querySelectorAll('.stack-inner, .landing-cal-holder').forEach((el) => fitRO.observe(el));
    }

    fitSections();

    // ===== STACKING: background mengecil saat scroll (desktop) =====
    const stackMM = gsap.matchMedia();

    stackMM.add('(min-width: 1024px)', () => {
        gsap.utils.toArray('.stack-section').forEach((section) => {
            const next = section.nextElementSibling; // termasuk section non-stack (cara-kerja)
            const inner = section.querySelector('.stack-inner');
            if (!next || !inner) return;

            gsap.to(inner, {
                scale: 0.9,
                opacity: 0.45,
                borderRadius: '2rem',
                ease: 'none',
                scrollTrigger: {
                    trigger: next,
                    start: 'top 80%',
                    end: 'top top',
                    scrub: 0.6,
                },
            });
        });
    });

    // Hitung ulang posisi trigger setelah font/gambar selesai dimuat
    if (typeof ScrollTrigger !== 'undefined') {
        window.addEventListener('load', () => ScrollTrigger.refresh());
    }
}
