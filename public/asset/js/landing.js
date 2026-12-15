// Navbar mobile
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
document.querySelectorAll('.mobile-link').forEach(link => {
    link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
});

// Lenis
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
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

// Tombol kembali ke atas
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

// Anchor scroll
const absoluteTop = (element) => {
    let top = 0;
    let node = element;

    while (node) {
        top += node.offsetTop || 0;
        node = node.offsetParent;
    }

    return top;
};

document.querySelectorAll('a[href^="#"]').forEach((link) => {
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

// Navbar pill saat scroll
const nav = document.getElementById('navbar');
const togglePill = (y) => {
    nav.classList.toggle('is-pill', y > 60);
};
const onScroll = ({ scroll }) => togglePill(scroll);
const onScrollFallback = () => togglePill(window.scrollY || document.documentElement.scrollTop);

if (lenis) lenis.on('scroll', onScroll);
window.addEventListener('scroll', onScrollFallback, { passive: true });
onScrollFallback();

// Fallback tanpa GSAP
if (typeof gsap === 'undefined') {
    document.querySelectorAll('.reveal').forEach(el => {
        el.style.opacity = 1;
        el.style.transform = 'none';
    });
} else {
    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Sinkronkan scrub setelah refresh
        ScrollTrigger.addEventListener('refresh', () => {
            ScrollTrigger.getAll().forEach((st) => {
                if (st.animation && st.vars && st.vars.scrub) {
                    st.animation.totalProgress(st.progress, true);
                }
            });
        });
    }

    // Reveal saat scroll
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

    // Hero: logo mengambang + parallax
    const heroLogoWrap = document.getElementById('heroLogoWrap');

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

    // Garis timeline
    const timelineSection = document.getElementById('cara-kerja');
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

    // Sesuaikan section ke satu layar
    const NAV_BAND = 64;
    const MIN_SCALE = 0.72;

    const fitSections = () => {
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

        if (window.innerWidth < 1024) {
            clear();
            return;
        }

        clear();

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
            sections.forEach((section) => section.classList.add('is-flow'));
        } else {
            shells.forEach((shell, i) => {
                if (scales[i] < 1) shell.style.setProperty('--shell-scale', scales[i].toFixed(4));
            });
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

    if (typeof ResizeObserver !== 'undefined') {
        const fitRO = new ResizeObserver(scheduleFit);
        document.querySelectorAll('.stack-inner, .landing-cal-holder').forEach((el) => fitRO.observe(el));
    }

    fitSections();

    const stackMM = gsap.matchMedia();

    // Stacking section (desktop)
    stackMM.add('(min-width: 1024px)', () => {
        gsap.utils.toArray('.stack-section').forEach((section) => {
            // Lewati sibling non-section
            let next = section.nextElementSibling;
            while (next && next.tagName !== 'SECTION') {
                next = next.nextElementSibling;
            }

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

    if (typeof ScrollTrigger !== 'undefined') {
        window.addEventListener('load', () => ScrollTrigger.refresh());
    }
}

// Scrollbar custom (halaman + kalender)
(() => {
    const doc = document.scrollingElement || document.documentElement;
    const holder = document.querySelector('.landing-cal-holder');
    if (!doc || !holder) return;

    let calScroller = null;
    let ticking = false;

    const layer = document.createElement('div');
    layer.id = 'landing-scrollbars';
    document.body.appendChild(layer);
    document.documentElement.classList.add('landing-custom-scrollbars');

    const makeBar = (axis) => {
        const track = document.createElement('div');
        track.className = 'ls-track ls-track-' + axis;
        const thumb = document.createElement('div');
        thumb.className = 'ls-thumb';
        track.appendChild(thumb);
        layer.appendChild(track);
        return { track, thumb, axis, scroller: null, trackLen: 0, thumbLen: 0 };
    };

    const pageBar = makeBar('y');
    const calVBar = makeBar('y');
    const calHBar = makeBar('x');
    pageBar.scroller = doc;

    const setRect = (el, x, y, w, h) => {
        el.style.left = x + 'px';
        el.style.top = y + 'px';
        el.style.width = w + 'px';
        el.style.height = h + 'px';
    };

    const paint = (bar, trackLen, thumbLen, progress) => {
        bar.trackLen = trackLen;
        bar.thumbLen = thumbLen;
        const span = Math.max(0, trackLen - thumbLen);
        const offset = Math.min(span, Math.max(0, progress * span));
        if (bar.axis === 'y') bar.thumb.style.transform = 'translateY(' + offset + 'px)';
        else bar.thumb.style.transform = 'translateX(' + offset + 'px)';
        bar.track.classList.add('is-visible');
    };

    const hide = (bar) => bar.track.classList.remove('is-visible');

    const findCalScroller = () => {
        for (const el of holder.querySelectorAll('*')) {
            const cs = getComputedStyle(el);
            if (cs.overflowY === 'auto' && el.scrollHeight > el.clientHeight + 2) return el;
        }
        return null;
    };

    const bindCalScroller = () => {
        if (calScroller && calScroller.isConnected && calScroller.scrollHeight > calScroller.clientHeight + 2) return;
        const next = findCalScroller();
        if (next && next !== calScroller) {
            calScroller = next;
            calVBar.scroller = next;
            next.addEventListener('scroll', schedule, { passive: true });
        }
    };

    const update = () => {
        bindCalScroller();
        const vw = window.innerWidth;
        const vh = window.innerHeight;

        // Halaman (vertikal)
        const maxPage = doc.scrollHeight - vh;
        if (maxPage > 0) {
            const trackTop = 6;
            const trackH = Math.max(0, vh - 12);
            const thumbH = Math.min(trackH, Math.max(40, (vh / doc.scrollHeight) * trackH));
            setRect(pageBar.track, vw - 10, trackTop, 10, trackH);
            pageBar.thumb.style.height = thumbH + 'px';
            paint(pageBar, trackH, thumbH, doc.scrollTop / maxPage);
        } else {
            hide(pageBar);
        }

        // Kalender
        const hr = holder.getBoundingClientRect();
        const onScreen = hr.bottom > 0 && hr.top < vh;
        if (!onScreen) {
            hide(calVBar);
            hide(calHBar);
            return;
        }

        // Section sticky bisa tertimpa section berikutnya (mis. "Penggunaan"
        // yang naik menutupi kalender). Karena layer scrollbar berada di atas
        // semua section, scrollbar kalender harus ikut disembunyikan begitu
        // section berikutnya mulai menimpa kartunya — kalau tidak, bar
        // vertikal/horizontal kalender ikut tergambar di atas section itu.
        const calendarSection = holder.closest('.stack-section');
        let covered = false;

        if (calendarSection) {
            for (let node = calendarSection.nextElementSibling; node; node = node.nextElementSibling) {
                const rect = node.getBoundingClientRect();
                if (rect.width <= 0 && rect.height <= 0) continue; // <script>, dll.
                if (rect.top < hr.bottom) {
                    covered = true;
                }
                break;
            }
        }

        if (covered) {
            hide(calVBar);
            hide(calHBar);
            return;
        }

        // Kalender (horizontal)
        const maxH = holder.scrollWidth - holder.clientWidth;
        if (maxH > 2) {
            const trackW = hr.width;
            const thumbW = Math.min(trackW, Math.max(36, (holder.clientWidth / holder.scrollWidth) * trackW));
            setRect(calHBar.track, hr.left, hr.top + hr.height - 10, trackW, 10);
            calHBar.thumb.style.width = thumbW + 'px';
            paint(calHBar, trackW, thumbW, holder.scrollLeft / maxH);
        } else {
            hide(calHBar);
        }

        // Kalender (vertikal)
        if (calScroller) {
            const maxV = calScroller.scrollHeight - calScroller.clientHeight;
            const sr = calScroller.getBoundingClientRect();
            if (maxV > 2) {
                const trackH = Math.min(sr.height, hr.height);
                const top = Math.max(sr.top, hr.top);
                const x = Math.min(sr.right, hr.right) - 10;
                const thumbH = Math.min(trackH, Math.max(28, (calScroller.clientHeight / calScroller.scrollHeight) * trackH));
                setRect(calVBar.track, x, top, 10, trackH);
                calVBar.thumb.style.height = thumbH + 'px';
                paint(calVBar, trackH, thumbH, calScroller.scrollTop / maxV);
            } else {
                hide(calVBar);
            }
        } else {
            hide(calVBar);
        }
    };

    const schedule = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            ticking = false;
            update();
        });
    };

    // Drag thumb
    const bindDrag = (bar) => {
        bar.thumb.addEventListener('pointerdown', (event) => {
            if (!bar.scroller) return;
            event.preventDefault();
            const axis = bar.axis;
            const startPos = axis === 'y' ? event.clientY : event.clientX;
            const startScroll = axis === 'y' ? bar.scroller.scrollTop : bar.scroller.scrollLeft;
            const usable = bar.trackLen - bar.thumbLen;
            const maxScroll = axis === 'y'
                ? bar.scroller.scrollHeight - bar.scroller.clientHeight
                : bar.scroller.scrollWidth - bar.scroller.clientWidth;
            if (usable <= 0 || maxScroll <= 0) return;

            bar.track.classList.add('is-dragging');
            document.body.style.userSelect = 'none';

            const onMove = (ev) => {
                const delta = (axis === 'y' ? ev.clientY : ev.clientX) - startPos;
                const next = startScroll + (delta / usable) * maxScroll;
                if (axis === 'y') bar.scroller.scrollTop = next;
                else bar.scroller.scrollLeft = next;
                schedule();
            };
            const onUp = () => {
                bar.track.classList.remove('is-dragging');
                document.body.style.userSelect = '';
                window.removeEventListener('pointermove', onMove);
                window.removeEventListener('pointerup', onUp);
                window.removeEventListener('pointercancel', onUp);
            };

            window.addEventListener('pointermove', onMove);
            window.addEventListener('pointerup', onUp);
            window.addEventListener('pointercancel', onUp);
        });
    };

    calHBar.scroller = holder;
    bindDrag(pageBar);
    bindDrag(calHBar);
    bindDrag(calVBar);

    // Pantau scroller kalender
    const attachCalScroller = () => {
        const next = findCalScroller();
        if (next && next !== calScroller) {
            calScroller = next;
            calVBar.scroller = next;
            next.addEventListener('scroll', schedule, { passive: true });
        }
        update();
    };

    const calendarRoot = document.getElementById('landing-calendar');
    if (calendarRoot && 'MutationObserver' in window) {
        new MutationObserver(attachCalScroller)
            .observe(calendarRoot, { childList: true, subtree: true });
    }

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    window.addEventListener('orientationchange', schedule);
    holder.addEventListener('scroll', schedule, { passive: true });
    document.addEventListener('scroll', schedule, { passive: true, capture: true });
    if (typeof lenis !== 'undefined' && lenis) lenis.on('scroll', schedule);

    attachCalScroller();

    if (calendarRoot && 'ResizeObserver' in window) {
        const ro = new ResizeObserver(() => {
            bindCalScroller();
            schedule();
        });
        ro.observe(calendarRoot);
        ro.observe(holder);
    }

    let bindPoll = 0;
    const bindTimer = setInterval(() => {
        bindCalScroller();
        schedule();
        if (calScroller || ++bindPoll > 20) clearInterval(bindTimer);
    }, 400);

    if (typeof ScrollTrigger !== 'undefined') {
        window.addEventListener('load', () => {
            update();
            ScrollTrigger.refresh();
        });
    }
})();
