<nav id="navbar" class="fixed top-0 inset-x-0 z-50 border border-transparent bg-white/80 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">

        <a href="#hero" class="flex items-center shrink-0" aria-label="AstraMU — Beranda">
            <img src="{{ asset('logo/logo.webp') }}" alt="AstraMU" class="h-8 md:h-9 w-auto object-contain"
                draggable="false" width="480" height="148" decoding="async">
        </a>

        <div class="hidden md:flex items-center gap-1.5 text-sm text-slate-600 font-medium">
            <a href="#hero"
                class="px-3.5 py-2 rounded-full transition hover:text-brand-700 hover:bg-brand-50">Beranda</a>
            <a href="#about"
                class="px-3.5 py-2 rounded-full transition hover:text-brand-700 hover:bg-brand-50">Tentang</a>
            <a href="#features"
                class="px-3.5 py-2 rounded-full transition hover:text-brand-700 hover:bg-brand-50">Fitur</a>
            <a href="#calendar"
                class="px-3.5 py-2 rounded-full transition hover:text-brand-700 hover:bg-brand-50">Jadwal</a>
            <a href="#cara-kerja"
                class="px-3.5 py-2 rounded-full transition hover:text-brand-700 hover:bg-brand-50">Penggunaan</a>
        </div>

        <div class="hidden md:flex items-center gap-2">
            <a href="{{ auth()->check() ? route('dashboard') : route('login.view') }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 px-4 py-2 rounded-full transition shadow-sm shadow-brand-600/25">
                {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
            </a>
        </div>

        <button id="menuBtn" class="md:hidden text-slate-600 p-2 -mr-2 rounded-lg hover:bg-slate-100 transition"
            aria-label="Buka menu">
            <i class="ri-menu-line text-[24px]"></i>
        </button>
    </div>

    <div id="mobileMenu"
        class="md:hidden hidden absolute top-full left-3 right-3 mt-2 bg-white/95 backdrop-blur border border-slate-100 rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 flex flex-col gap-2 text-sm font-medium">
            <a href="#hero"
                class="mobile-link px-4 py-2.5 rounded-xl text-slate-600 hover:text-brand-700 hover:bg-brand-50 transition">Beranda</a>
            <a href="#about"
                class="mobile-link px-4 py-2.5 rounded-xl text-slate-600 hover:text-brand-700 hover:bg-brand-50 transition">Tentang</a>
            <a href="#features"
                class="mobile-link px-4 py-2.5 rounded-xl text-slate-600 hover:text-brand-700 hover:bg-brand-50 transition">Fitur</a>
            <a href="#calendar"
                class="mobile-link px-4 py-2.5 rounded-xl text-slate-600 hover:text-brand-700 hover:bg-brand-50 transition">Jadwal</a>
            <a href="#cara-kerja"
                class="mobile-link px-4 py-2.5 rounded-xl text-slate-600 hover:text-brand-700 hover:bg-brand-50 transition">Penggunaan</a>

            <hr class="border-slate-100 my-1">
            <a href="{{ auth()->check() ? route('dashboard') : route('login.view') }}"
                class="bg-brand-600 text-white px-4 py-2.5 rounded-xl text-center font-semibold">
                {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
            </a>
        </div>
    </div>
</nav>
