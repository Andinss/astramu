{{-- ============ ABOUT (BIRU) ============ --}}
<section id="about" class="stack-section bg-brand-600 text-white">
    <div class="stack-inner">
        <div class="section-shell max-w-6xl mx-auto px-6 py-24 w-full">
            <div class="grid md:grid-cols-2 gap-16 items-center">

                {{-- KIRI --}}
                <div>
                    <div class="reveal inline-flex items-center gap-2 text-xs font-bold text-sun-300 mb-4 tracking-widest uppercase">
                        Tentang Kami
                    </div>

                    <h2 class="reveal text-3xl md:text-4xl font-bold mb-6 leading-tight">
                        Satu Sistem untuk Aset, Sarana &amp; <span class="text-sun-300">Tata Ruang Kampus.</span>
                    </h2>

                    <p class="reveal text-brand-100 text-base mb-5 leading-relaxed">
                        <strong class="text-white">AstraMU</strong> adalah platform pengelolaan aset, sarana, dan tata ruang
                        Ma'soem University. Kami menggantikan pencatatan manual dan spreadsheet yang tersebar dengan
                        satu data terpusat yang bisa diakses kapan saja.
                    </p>

                    <p class="reveal text-brand-100 mb-8 leading-relaxed">
                        Mulai dari inventaris sarana, peminjaman ruangan, hingga pemeliharaan semuanya tercatat rapi,
                        transparan, dan bisa ditelusuri lewat QR code serta audit log.
                    </p>

         
                </div>

                {{-- KANAN: FOTO GEDUNG KAMPUS --}}
                <div class="reveal relative">
                    <div class="absolute -inset-3 bg-sun-400/20 rounded-3xl blur-2xl"></div>

                    <figure class="relative overflow-hidden rounded-2xl border border-white/20 shadow-xl">
                        <img src="{{ asset('logo/about.jpg') }}"
                             alt="Gedung Ma'soem University — kampus yang aset, sarana, dan tata ruangnya dikelola lewat AstraMU"
                             class="about-img w-full h-[320px] md:h-[420px] object-cover"
                             width="2560" height="1011"
                             loading="lazy" decoding="async">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/15 to-transparent"></div>

                    </figure>
                </div>

            </div>
        </div>
    </div>
</section>
