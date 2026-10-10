<header id="app-topbar"
    class="fixed top-0 left-0 right-0 h-16 bg-white border-b border-slate-200/80 z-40 flex items-center gap-3 px-4 sm:px-8">
    <!-- Tombol buka / tutup sidebar -->
    <button type="button" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false"
        aria-label="Buka atau tutup menu navigasi"
        class="shrink-0 p-2 -ml-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
        <i class="ri-menu-line text-[22px]"></i>
    </button>

    <div class="flex items-center gap-4 ml-auto">
        <!-- Tombol Notifikasi -->
        <button aria-label="Notifikasi"
            class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors"
            type="button">
            <i class="ri-notification-3-line text-[22px]"></i>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full ring-2 ring-white"></span>
        </button>

        <!-- Divider -->
        <div class="h-6 w-px bg-slate-200"></div>

        <!-- Profil User -->
        <div class="relative">
            <button id="profile-menu-button" type="button" aria-controls="profile-menu" aria-expanded="false"
                aria-haspopup="true"
                class="flex items-center gap-3 cursor-pointer py-1 pl-1.5 pr-2 rounded-lg hover:bg-slate-50 transition-colors">
                <img alt="Biro Sarpras"
                    class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDf4BPKDciCrdXCl1Jx6Sqt-3i_FbDGJaaxA-FiHgNd5OZ1DtfRaMJr-AeUmkaWE1Z5lM87jWvG9S9W5gogDe7d9hcrj31_qtkfMLJfqdeEHL5YQG1nkqaLMxK_1_NBWD1g2GCnuhVgnwOL_jIe0i1NJHNXl3xLNF1khmPkR0LE-idjVJQmJDKN10fsI0jAAyNUXFHeiqfR4rwMuvZC3bLEaJzRyCPAdIXe7ixTHAApHYhWcRsYoo8aA0zQVSL3zOSU">
                <div class="flex flex-col text-left hidden sm:flex">
                    <span class="text-sm font-semibold text-slate-800 leading-tight">   {{ auth()->user()->name }}</span>
                    <span class="text-[11px] text-slate-500 leading-tight">Ma'soem University</span>
                </div>
                <i class="ri-arrow-down-s-line text-slate-400 text-[18px]"></i>
            </button>

            <!-- Dropdown -->
            <div id="profile-menu"
                class="hidden absolute right-0 mt-2 w-60 rounded-xl bg-white border border-slate-200 shadow-lg shadow-slate-900/5 overflow-hidden">
                <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-100">
                    <img alt="Biro Sarpras"
                        class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDf4BPKDciCrdXCl1Jx6Sqt-3i_FbDGJaaxA-FiHgNd5OZ1DtfRaMJr-AeUmkaWE1Z5lM87jWvG9S9W5gogDe7d9hcrj31_qtkfMLJfqdeEHL5YQG1nkqaLMxK_1_NBWD1g2GCnuhVgnwOL_jIe0i1NJHNXl3xLNF1khmPkR0LE-idjVJQmJDKN10fsI0jAAyNUXFHeiqfR4rwMuvZC3bLEaJzRyCPAdIXe7ixTHAApHYhWcRsYoo8aA0zQVSL3zOSU">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 leading-tight truncate">   {{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-500 leading-tight truncate">Ma'soem University</p>
                    </div>
                </div>

                <div class="p-1.5 space-y-0.5">
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                        <i class="ri-user-line text-[18px]"></i>
                        <span>Profil Saya</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                        <i class="ri-settings-3-line text-[18px]"></i>
                        <span>Pengaturan</span>
                    </a>
                </div>

                <div class="p-1.5 border-t border-slate-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="btn-loading w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                            <i class="ri-logout-box-r-line text-[18px]"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>