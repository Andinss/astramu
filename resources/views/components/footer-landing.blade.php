{{-- ============ FOOTER ============ --}}
<footer id="footer" class="bg-white border-t border-slate-200">
    <div class="max-w-6xl mx-auto px-6 py-16">
        <div class="flex flex-col items-center text-center mb-12">
            <a href="#hero" class="inline-flex items-center mb-4">
                <img src="{{ asset('logo/logo.webp') }}"
                     alt="AstraMU — Aset, Sarana & Tata Ruang Ma'soem University"
                     class="h-9 w-auto"
                     width="480" height="148"
                     loading="lazy" decoding="async">
            </a>
            <p class="text-slate-500 text-sm max-w-md leading-relaxed">
                Platform pengelolaan aset, sarana, dan tata ruang Ma'soem University. Satu data terpusat
                untuk inventaris, peminjaman ruangan, pengaduan sarpras, dan penjadwalan kampus.
            </p>

            {{-- Logo institusi --}}
            <div class="mt-8 flex flex-col items-center">
                <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400 mb-3">
                    Didukung oleh
                </div>
                <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-4">
                    <img src="{{ asset('logo/ftek-logo.webp') }}"
                         alt="Fakultas Teknik Ma'soem University"
                         class="h-10 w-auto opacity-90"
                         width="303" height="96"
                         loading="lazy" decoding="async">
                    <span class="h-8 w-px bg-slate-200" aria-hidden="true"></span>
                    <img src="{{ asset('logo/mu-logo.webp') }}"
                         alt="Ma'soem University"
                         class="h-10 w-auto opacity-90"
                         width="396" height="96"
                         loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-100 flex flex-col items-center justify-center gap-4 text-xs text-slate-400 text-center">
            <p>&copy; {{ date('Y') }} Astra Ma'soem University. Version 1 All rights reserved.</p>
            <div class="flex gap-6">
                <a href="" class="hover:text-brand-600 transition">Developer</a>
            </div>
        </div>
    </div>
</footer>
