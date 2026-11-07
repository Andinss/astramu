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
        <div class="relative">
            <button id="notif-menu-button" type="button" aria-controls="notif-menu" aria-expanded="false"
                aria-haspopup="true" aria-label="Notifikasi"
                class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <i class="ri-notification-3-line text-[22px]"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full ring-2 ring-white"></span>
            </button>

            <!-- Dropdown Notifikasi (data dummy) -->
            <div id="notif-menu"
                class="hidden fixed inset-x-2 top-[68px] w-auto rounded-xl bg-white border border-slate-200 shadow-lg shadow-slate-900/5 overflow-hidden z-50 sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80">
                <!-- Header -->
                <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-900">Notifikasi</h3>
                        <span
                            class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">2</span>
                    </div>
                    <button type="button"
                        class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-colors">Tandai
                        dibaca</button>
                </div>

                <!-- Daftar -->
                <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                    <a href="#"
                        class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors relative">
                        <span
                            class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 bg-amber-50 text-amber-600 border-amber-200">
                            <i class="ri-time-line text-[18px]"></i>
                        </span>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[13px] font-semibold text-slate-900 leading-snug">Pengajuan menunggu
                                persetujuan</span>
                            <span class="text-[11px] text-slate-500 leading-snug mt-0.5">Pengajuan #REQ-1024 (Laptop)
                                dari Biro Umum menunggu review Anda.</span>
                            <span class="text-[10px] text-slate-400 mt-1">5 menit lalu</span>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0 mt-1.5"></span>
                    </a>

                    <a href="#"
                        class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors relative">
                        <span
                            class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 bg-red-50 text-red-600 border-red-200">
                            <i class="ri-close-circle-line text-[18px]"></i>
                        </span>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[13px] font-semibold text-slate-900 leading-snug">Pengajuan
                                ditolak</span>
                            <span class="text-[11px] text-slate-500 leading-snug mt-0.5">Pengajuan #REQ-1019 ditolak.
                                Lihat alasan penolakan.</span>
                            <span class="text-[10px] text-slate-400 mt-1">1 jam lalu</span>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0 mt-1.5"></span>
                    </a>

                    <a href="#"
                        class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors relative">
                        <span
                            class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 bg-blue-50 text-blue-600 border-blue-200">
                            <i class="ri-checkbox-circle-line text-[18px]"></i>
                        </span>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[13px] font-semibold text-slate-700 leading-snug">Peminjaman ruangan
                                disetujui</span>
                            <span class="text-[11px] text-slate-500 leading-snug mt-0.5">Ruangan R-203 disetujui untuk
                                20 Okt 2026.</span>
                            <span class="text-[10px] text-slate-400 mt-1">3 jam lalu</span>
                        </div>
                    </a>

                    <a href="#"
                        class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors relative">
                        <span
                            class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 bg-orange-50 text-orange-600 border-orange-200">
                            <i class="ri-stack-line text-[18px]"></i>
                        </span>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[13px] font-semibold text-slate-700 leading-snug">Stok menipis</span>
                            <span class="text-[11px] text-slate-500 leading-snug mt-0.5">Persediaan "HVS A4" tersisa 12
                                rim. Segera restok.</span>
                            <span class="text-[10px] text-slate-400 mt-1">Kemarin</span>
                        </div>
                    </a>

                    <a href="#"
                        class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors relative">
                        <span
                            class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 bg-slate-100 text-slate-600 border-slate-200">
                            <i class="ri-archive-line text-[18px]"></i>
                        </span>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[13px] font-semibold text-slate-700 leading-snug">Arsip surat
                                ditambahkan</span>
                            <span class="text-[11px] text-slate-500 leading-snug mt-0.5">Surat dengan kode ARS-0451
                                berhasil diarsipkan.</span>
                            <span class="text-[10px] text-slate-400 mt-1">2 hari lalu</span>
                        </div>
                    </a>
                </div>

                <!-- Footer -->
                <div class="p-1.5 border-t border-slate-100">
                    <a href="#"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-[13px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                        <i class="ri-eye-line text-[16px]"></i>
                        <span>Lihat Semua Notifikasi</span>
                    </a>
                </div>
            </div>
        </div>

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