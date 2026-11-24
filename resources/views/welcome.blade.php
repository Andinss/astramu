<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstraMU</title>
    <script>
        (function () {
            var nav = window.performance && performance.getEntriesByType
                ? performance.getEntriesByType('navigation')[0]
                : null;
            var isReload = nav
                ? nav.type === 'reload'
                : !!(performance.navigation && performance.navigation.type === 1);

            if (!isReload) return;

            window.__astramuReload = true;

            if ('scrollRestoration' in history) {
                history.scrollRestoration = 'manual';
            }

            if (location.hash) {
                history.replaceState(null, '', location.pathname + location.search);
            }

            var toTop = function () {
                if (window.lenis && typeof window.lenis.scrollTo === 'function') {
                    window.lenis.scrollTo(0, { immediate: true });
                }

                var root = document.documentElement;
                var previous = root.style.scrollBehavior;
                root.style.scrollBehavior = 'auto';
                window.scrollTo(0, 0);
                root.style.scrollBehavior = previous;
            };

            document.addEventListener('DOMContentLoaded', toTop, { once: true });
            window.addEventListener('load', toTop, { once: true });
            window.addEventListener('pageshow', function (event) {
                if (!event.persisted) toTop();
            });
        })();
    </script>

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>


    <link rel="preload" href="{{ asset('logo/hero-img.webp') }}" as="image" type="image/webp" fetchpriority="high">

    <link rel="preload" href="{{ asset('asset/vanta/p5.min.js') }}" as="script"
          media="(prefers-reduced-motion: no-preference)">
    <link rel="preload" href="{{ asset('asset/vanta/vanta.topology.min.js') }}" as="script"
          media="(prefers-reduced-motion: no-preference)">

    <link rel="stylesheet" href="{{ asset('asset/css/landing.css') }}">
    @vite(['resources/css/welcome.css', 'resources/js/landing-loader.js'])

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

   
    <script src="{{ asset('asset/lenis/lenis.min.js') }}" defer></script>
    <script src="{{ asset('asset/gsap/gsap.min.js') }}" defer></script>
    <script src="{{ asset('asset/gsap/ScrollTrigger.min.js') }}" defer></script>
</head>

<body class="bg-white text-slate-800 font-sans antialiased selection:bg-brand-100 selection:text-brand-900">
    
    <div id="landing-progress" class="landing-progress" role="progressbar"
         aria-label="Memuat halaman AstraMU" aria-valuemin="0" aria-valuemax="100" aria-valuenow="8">
        <span class="landing-progress__bar"></span>
    </div>
    <noscript><style>.landing-progress { display: none !important; }</style></noscript>
    <script>
        (function () {
            var bar = document.getElementById('landing-progress');
            if (!bar) return;

            var fill = bar.querySelector('.landing-progress__bar');
            var value = 8;
            var finished = false;

            function set(next) {
                if (finished) return;
                value = Math.max(value, Math.min(100, next));
                fill.style.transform = 'scaleX(' + (value / 100) + ')';
                bar.setAttribute('aria-valuenow', Math.round(value));
            }

            function finish() {
                if (finished) return;
                set(100);
                finished = true;
                bar.classList.add('is-complete');
                window.setTimeout(function () { bar.remove(); }, 900);
            }

            // Dipakai hero-vanta.js untuk menandai progres unduhan p5/Vanta.
            window.__landingProgress = set;
            window.__landingProgressDone = finish;

            set(8);

            document.addEventListener('DOMContentLoaded', function () {
                set(38);

                var heroImg = document.querySelector('#hero img');
                if (!heroImg) return;

                if (heroImg.complete) {
                    set(64);
                } else {
                    heroImg.addEventListener('load', function () { set(64); }, { once: true });
                }
            }, { once: true });

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function () { set(52); });
            }

            window.addEventListener('load', function () { set(72); }, { once: true });

            // Jaring pengaman: bar tidak boleh tersangkut kalau animasi gagal.
            window.setTimeout(finish, 10000);
        })();
    </script>

    @include('components.navbar')
    <main>
        @include('components.landing.hero')
        @include('components.landing.about')
        @include('components.landing.features')
        @include('components.landing.calendar')
        @include('components.landing.steps')
    </main>

    <!-- Float button: kembali ke hero section (muncul saat hero sudah kita lewati) -->
    <button type="button" id="floatToHeroBtn"
        class="fixed right-4 bottom-6 z-40 h-10 w-10 rounded-full bg-white/90 border border-slate-200 shadow-lg text-brand-700 flex items-center justify-center transition-opacity hover:bg-brand-50 active:scale-[0.97]"
        aria-label="Kembali ke Hero" title="Kembali ke Hero">
        <i class="ri-arrow-up-line text-[20px]"></i>
    </button>

    @include('components.footer-landing')


    <script src="{{ asset('asset/js/landing.js') }}" defer></script>
 
    <script src="{{ asset('asset/js/hero-vanta.js') }}" defer></script>

</body>

</html>
