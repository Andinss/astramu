import Lenis from "lenis";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

// Lenis + ScrollTrigger
const lenis = new Lenis({
    anchors: { offset: -80 },
});
lenis.on("scroll", ScrollTrigger.update);
gsap.ticker.add((time) => lenis.raf(time * 1000));
gsap.ticker.lagSmoothing(0);

// Navbar aktif
function updateNavActive() {
    document.querySelectorAll("#navbar a[href^='#']").forEach((link) => {
        const href = link.getAttribute("href");
        const targetId = href.slice(1);
        const targetEl = targetId ? document.getElementById(targetId) : null;
        const rect = targetEl ? targetEl.getBoundingClientRect() : null;
        const inView = rect ? rect.top <= 64 && rect.bottom > 0 : false;
        const isActive = location.hash === href || (targetId && inView);

        link.classList.toggle("text-brand-700", Boolean(isActive));
        link.classList.toggle("bg-brand-50", Boolean(isActive));
        link.setAttribute("aria-current", isActive ? "true" : "false");
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", updateNavActive, { once: true });
} else {
    updateNavActive();
}
window.addEventListener("hashchange", updateNavActive);
window.addEventListener("scroll", updateNavActive, { passive: true });
lenis.on("scroll", updateNavActive);

// Tombol ke atas
const floatToHeroBtn = document.getElementById("floatToHeroBtn");
const heroEl = document.getElementById("hero");

if (floatToHeroBtn && heroEl) {
    const updateFloatBtn = () => {
    };

    updateFloatBtn();
    window.addEventListener("scroll", updateFloatBtn, { passive: true });
    window.addEventListener("resize", updateFloatBtn);
    lenis.on("scroll", updateFloatBtn);

    floatToHeroBtn.addEventListener("click", () => {
        if (lenis) {
            lenis.scrollTo(0);
        } else {
            heroEl.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    });
}

// Stacking section
document.querySelectorAll(".stack-section").forEach((section) => {
    gsap.to(section, {
        scale: 0.85,
        ease: "none",
        scrollTrigger: {
            trigger: section,
            start: "top top",
            end: "bottom top",
            scrub: true,
        },
    });
});
