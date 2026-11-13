// ===== Navbar Mobile =====
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
document.querySelectorAll('.mobile-link').forEach(link => {
    link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
});

// ===== Lenis =====
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let lenis = null;

if (!reduceMotion && typeof Lenis !== 'undefined') {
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
    gsap.utils.toArray('.reveal').forEach((el) => {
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

    // ===== HERO: logo Astra mengambang + parallax kursor =====
    const heroLogoWrap = document.getElementById('heroLogoWrap');

    if (heroLogoWrap && !reduceMotion) {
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
    const timelineProgress = document.querySelectorAll('.timeline-progress');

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

    // ===== FIT CHECK: kalau setelah dirapatkan masih ada section yang lebih
    // tinggi dari viewport (mis. jendela sangat pendek / zoom besar), SEMUA
    // section dibuat mengalir normal. Jangan campur static + sticky: section
    // sticky akan menimpa section static di bawahnya (background terlihat
    // hilang/tertumpuk). Animasi scale/opacity tetap dikelola GSAP. =====
    const flowCheck = () => {
        const sections = Array.from(document.querySelectorAll('.stack-section'));

        // Ukur tinggi natural dulu (lepas is-flow dari semua section)
        sections.forEach((section) => section.classList.remove('is-flow'));

        // Mobile/tablet sudah static lewat CSS, tidak perlu fallback ini.
        if (window.innerWidth < 1024) {
            if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
            return;
        }

        const taller = sections.some((section) => {
            const inner = section.querySelector('.stack-inner');
            return inner && inner.scrollHeight > window.innerHeight + 2;
        });

        sections.forEach((section) => section.classList.toggle('is-flow', taller));

        if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
    };

    let flowT;
    window.addEventListener('resize', () => {
        clearTimeout(flowT);
        flowT = setTimeout(flowCheck, 150);
    });
    window.addEventListener('load', flowCheck);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(flowCheck);
    flowCheck();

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

