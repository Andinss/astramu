  <!-- Table Card Container -->
    <div data-summary-cards="booking-management" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Peminjaman -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Peminjaman</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $stats['total'] }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-line-chart-line text-[14px]"></i>Semua pengajuan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-bookmark-3-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Menunggu Persetujuan -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Menunggu Persetujuan</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $stats['pending'] }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Perlu review
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-hourglass-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Disetujui / Aktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Disetujui / Aktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $stats['approved'] }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-check-double-line text-[14px]"></i>Jadwal berjalan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-calendar-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Selesai / Arsip -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Selesai / Arsip</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $stats['completed'] }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-archive-line text-[14px]"></i>Telah dikembalikan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>
    </div>
