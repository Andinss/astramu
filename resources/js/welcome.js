import Lenis from "lenis";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

// Sinkronkan Lenis dengan ScrollTrigger supaya sticky-stacking stabil.
const lenis = new Lenis();
lenis.on("scroll", ScrollTrigger.update);
gsap.ticker.add((time) => lenis.raf(time * 1000));
gsap.ticker.lagSmoothing(0);

// Efek stack: section yang tertutup section berikutnya menyusut sedikit.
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
