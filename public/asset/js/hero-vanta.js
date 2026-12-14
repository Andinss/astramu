(function () {
    'use strict';

    var el = document.getElementById('hero-vanta');
    if (!el) return;

    var setProgress = window.__landingProgress || function () {};
    var finishProgress = window.__landingProgressDone || function () {};

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    if (reduceMotion) {
        finishProgress();
        return;
    }

    var p5Url = el.getAttribute('data-p5') || '/asset/vanta/p5.min.js';
    var vantaUrl = el.getAttribute('data-vanta') || '/asset/vanta/vanta.topology.min.js';

    // Loader script
    function loadScript(src) {
        return new Promise(function (resolve, reject) {
            var existing = document.querySelector('script[data-hero-src="' + src + '"]');

            if (existing) {
                if (existing.dataset.loaded === '1') {
                    resolve();
                } else {
                    existing.addEventListener('load', resolve, { once: true });
                    existing.addEventListener('error', reject, { once: true });
                }
                return;
            }

            var script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.dataset.heroSrc = src;
            script.addEventListener('load', function () {
                script.dataset.loaded = '1';
                resolve();
            }, { once: true });
            script.addEventListener('error', reject, { once: true });
            document.head.appendChild(script);
        });
    }

    function afterPaint() {
        return new Promise(function (resolve) {
            requestAnimationFrame(function () {
                requestAnimationFrame(resolve);
            });
        });
    }

    // Batasi pixel density
    function capPixelDensity(effect, maxDensity) {
        var tries = 0;

        function apply() {
            var p5 = effect && effect.p5;

            if (!p5 || typeof p5.pixelDensity !== 'function') {
                if (tries++ < 120) requestAnimationFrame(apply);
                return;
            }

            var dpr = window.devicePixelRatio || 1;

            if (dpr > maxDensity) {
                try {
                    p5.pixelDensity(maxDensity);
                } catch (error) {
                }
            }
        }

        apply();
    }

    // Jalankan Vanta
    function start() {
        if (typeof VANTA === 'undefined' || !VANTA.TOPOLOGY) {
            throw new Error('VANTA.TOPOLOGY tidak tersedia');
        }

        var effect = VANTA.TOPOLOGY({
            el: el,
            mouseControls: finePointer,
            touchControls: true,
            gyroControls: false,
            minHeight: 200.00,
            minWidth: 200.00,
            scale: 1.00,
            scaleMobile: 1.00,
            color: 0x2563eb,
            backgroundColor: 0xffffff
        });

        capPixelDensity(effect, finePointer ? 1.5 : 1);

        window.__heroVanta = effect;


        requestAnimationFrame(function () {
            el.classList.add('is-ready');
        });

        setProgress(96);
        requestAnimationFrame(function () {
            window.dispatchEvent(new Event('resize'));
        });

        window.setTimeout(finishProgress, 450);
    }

    loadScript(p5Url)
        .then(function () {
            setProgress(78);
            return loadScript(vantaUrl);
        })
        .then(function () {
            setProgress(88);
            return afterPaint();
        })
        .then(start)
        .catch(function (error) {

            if (window.console && console.warn) {
                console.warn('[AstraMU] Animasi hero dilewati:', error);
            }
            finishProgress();
        });
})();
