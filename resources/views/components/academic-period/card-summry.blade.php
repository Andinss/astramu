 <!-- 4 Kartu Ringkasan -->
    <div data-summary-cards="academic-period" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Periode -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Periode</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalPeriods ?? 0 }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-bookmark-3-line text-[14px]"></i>Sepanjang waktu
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-calendar-2-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Periode Aktif -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Periode Aktif</span>
                <span class="text-2xl font-bold text-emerald-800 tracking-tight">{{ $activePeriods ?? 0 }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Sedang berjalan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-play-circle-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Periode Nonaktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Periode Nonaktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $inactivePeriods ?? 0 }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-pause-circle-line text-[14px]"></i>Sudah selesai
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-calendar-close-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Tahun Akademik Terkini -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Tahun Akademik</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $currentYear ?? date('Y') }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Tahun berjalan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-calendar-line text-[24px]"></i>
            </div>
        </div>
    </div>