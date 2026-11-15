
(function () {
    'use strict';

    var el = document.getElementById('hero-vanta');
    if (!el) return;

    var setProgress = window.__landingProgress || function () {};
    var finishProgress = window.__landingProgressDone || function () {};

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    // Mouse/trackpad asli. Di layar sentuh (HP & tablet) kontrol mouse dan
    // listener scroll Vanta tidak berguna, jadi dimatikan.
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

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

    /**
     * Batasi kerapatan piksel kanvas p5.
     *
     * Instance p5 baru dibuat Vanta saat setup() berjalan di frame pertama,
     * jadi effect.p5 belum ada tepat setelah VANTA.TOPOLOGY() dipanggil.
     * Karena itu tunggu sampai instance-nya siap, baru atur density.
     * Tanpa ini kanvas memakai devicePixelRatio penuh (3x di HP) — 9x lebih
     * banyak piksel daripada yang terlihat, dan itu sumber utama frame drop.
     */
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
                    // Bukan masalah: hanya optimasi tambahan.
                }
            }
        }

        apply();
    }

    function start() {
        if (typeof VANTA === 'undefined' || !VANTA.TOPOLOGY) {
            throw new Error('VANTA.TOPOLOGY tidak tersedia');
        }

        var effect = VANTA.TOPOLOGY({
            el: el,
            // Di layar sentuh tidak ada kursor mouse. Mematikan mouseControls
            // juga menghapus listener scroll Vanta yang membaca rect kanvas
            // pada setiap scroll — salah satu sumber patah-patah di mobile.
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

        // Perangkat sentuh (HP/tablet): 1x. Desktop HiDPI: maksimal 1.5x.
        // Animasi tetap sama, jumlah piksel yang digambar turun drastis.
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
