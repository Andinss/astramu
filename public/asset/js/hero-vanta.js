
(function () {
    'use strict';

    var el = document.getElementById('hero-vanta');
    if (!el) return;

    var setProgress = window.__landingProgress || function () {};
    var finishProgress = window.__landingProgressDone || function () {};

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;


    if (reduceMotion) {
        finishProgress();
        return;
    }

    var p5Url = el.getAttribute('data-p5') || '/asset/vanta/p5.min.js';
    var vantaUrl = el.getAttribute('data-vanta') || '/asset/vanta/vanta.topology.min.js';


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

    /** Tunggu dua frame supaya elemen hero sudah punya ukuran final. */
    function afterPaint() {
        return new Promise(function (resolve) {
            requestAnimationFrame(function () {
                requestAnimationFrame(resolve);
            });
        });
    }

    function start() {
        if (typeof VANTA === 'undefined' || !VANTA.TOPOLOGY) {
            throw new Error('VANTA.TOPOLOGY tidak tersedia');
        }

        var effect = VANTA.TOPOLOGY({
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


        try {
            var p5 = effect && effect.p5;
            var dpr = window.devicePixelRatio || 1;

            if (p5 && p5.pixelDensity && dpr > 1.5) {
                p5.pixelDensity(1.5);
            }
        } catch (error) {
     
        }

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
