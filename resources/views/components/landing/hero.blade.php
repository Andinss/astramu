{{-- ============ HERO ============ --}}
<section id="hero" class="relative min-h-screen flex items-center overflow-hidden bg-white pt-16">

    {{-- Background: Vanta Topology --}}
    <div id="hero-vanta" class="absolute inset-0 z-0" aria-hidden="true"></div>

    {{-- Overlay agar teks tetap kontras di atas animasi --}}
    <div class="pointer-events-none absolute inset-0 z-[1] bg-gradient-to-r from-white via-white/85 to-white/10"></div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 z-[1] h-40 bg-gradient-to-t from-white via-white/60 to-transparent"></div>

    <div class="hero-shell relative z-10 w-full max-w-7xl mx-auto px-6 py-16 lg:py-24">
        <div class="grid lg:grid-cols-[1.05fr_1fr] gap-14 lg:gap-10 items-center">

            {{-- ===== KIRI: copy ===== --}}
            <div>
             
 
                <h1 class="reveal text-[2.15rem] text-sun-300 leading-[1.12] md:text-5xl xl:text-[3.4rem] font-extrabold tracking-tight  mb-6">
                     Manajemen Sarana &amp; Prasarana, Kampus <br class="hidden sm:block">
                    <span class="relative inline-block mt-1">
                        <span class="relative z-10 text-brand-700 ">Lebih Terorganisir.</span>
                             </span>
                </h1>

                <p class="reveal text-base md:text-lg text-slate-600 max-w-lg mb-8 leading-relaxed">
                    Satu sistem terpusat untuk inventaris sarana, peminjaman ruangan, pengaduan sarana dan prasarana, penjadwalan kegiatan, dan manajemen aset kampus. Semua jadi lebih
                    transparan, cepat, dan rapi untuk seluruh unit kampus.
                </p>

                <div class="reveal flex flex-col sm:flex-row gap-3 mb-9">
                    <a href="{{ route('login.view') }}"
                       class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white px-7 py-3.5 rounded-xl font-semibold transition shadow-lg shadow-brand-600/25">
                        Masuk
                     
                    </a>
                    <a href="#about"
                       class="inline-flex items-center justify-center gap-2 bg-white/80 hover:bg-white border border-slate-200 text-slate-700 px-7 py-3.5 rounded-xl font-semibold transition shadow-sm">
                        Tentang AstraMU
                    </a>
                </div>

               
            </div>

            {{-- ===== KANAN: screenshot dashboard AstraMU ===== --}}
            <div class="reveal relative">
                <div class="pointer-events-none absolute -inset-6 rounded-full bg-brand-400/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-8 right-4 w-48 h-48 rounded-full bg-sun-400/20 blur-3xl"></div>

                <div id="heroLogoWrap" class="relative z-10 w-full">
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-2 shadow-2xl shadow-slate-900/15">
                        {{-- Bar jendela --}}
                        <div class="flex items-center gap-2 px-2 pb-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            <div class="ml-2 flex-1 truncate rounded-md bg-slate-100 px-3 py-1 text-[10px] font-medium text-slate-400">
                                astra.masoemuniversity.ac.id/dashboard
                            </div>
                        </div>

                        <img src="{{ asset('logo/hero-img.png') }}"
                             alt="Tampilan dashboard AstraMU — ringkasan peminjaman, statistik ruangan, dan pengaduan sarpras"
                             class="w-full rounded-xl border border-slate-100"
                             width="1915" height="941"
                             fetchpriority="high" decoding="async">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
