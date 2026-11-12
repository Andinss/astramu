<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstraMU</title>
    <link rel="stylesheet" href="{{ asset('asset/css/landing.css') }}">
    @vite(['resources/css/welcome.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="{{ asset('asset/lenis/lenis.min.js') }}"></script>
    <script src="{{ asset('asset/gsap/gsap.min.js') }}"></script>
    <script src="{{ asset('asset/gsap/ScrollTrigger.min.js') }}"></script>


</head>

<body class="bg-white text-slate-800 font-sans antialiased selection:bg-brand-100 selection:text-brand-900">
    @include('components.navbar')
    <main>
        @include('components.landing.hero')
        @include('components.landing.about')
        @include('components.landing.features')
        @include('components.landing.calendar')
        @include('components.landing.steps')
    </main>
    @include('components.footer-landing')


    <script src="{{ asset('asset/js/landing.js') }}"></script>

    {{-- Vanta: dimuat tanpa defer tepat sebelum init, supaya p5 & VANTA
         sudah pasti tersedia saat halaman pertama kali dibuka. --}}
    <script src="{{ asset('asset/vanta/p5.min.js') }}"></script>
    <script src="{{ asset('asset/vanta/vanta.topology.min.js') }}"></script>
    <script>
        (function () {
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var booted = false;
            var ticks = 0;

            function initVanta() {
                var el = document.getElementById('hero-vanta');

                if (booted || reduceMotion || !el) return;

                if (typeof VANTA === 'undefined' || !VANTA.TOPOLOGY) {
                    if (ticks++ < 100) setTimeout(initVanta, 50);
                    return;
                }

                // Tunggu sampai container punya ukuran (CSS sudah diterapkan).
                if (!el.clientWidth || !el.clientHeight) {
                    if (ticks++ < 100) {
                        requestAnimationFrame(initVanta);
                    } else {
                        el.style.minHeight = '100vh';
                        booted = true;
                        startVanta(el);
                    }
                    return;
                }

                booted = true;
                startVanta(el);
            }

            function startVanta(el) {
                VANTA.TOPOLOGY({
                    el: el,
                    mouseControls: true,
                    touchControls: true,
                    gyroControls: false,
                    minHeight: 200.00,
                    minWidth: 200.00,
                    scale: 1.00,
                    scaleMobile: 1.00,
                    color: 0x2563eb,
                    backgroundColor: 0xffffff
                });

                // Sesuaikan canvas dengan ukuran final setelah font/layout selesai.
                requestAnimationFrame(function () {
                    window.dispatchEvent(new Event('resize'));
                });
                window.addEventListener('load', function () {
                    window.dispatchEvent(new Event('resize'));
                });
            }

            initVanta();
        })();
    </script>

</body>

</html>
