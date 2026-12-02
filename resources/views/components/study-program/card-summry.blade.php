<!-- 3 Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <!-- Card 1: Total Prodi -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Program Studi</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalStudyPrograms ?? 0 }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-book-open-line text-[14px]"></i>Data terdaftar
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-book-open-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Prodi Aktif -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Prodi Aktif</span>
                <span class="text-2xl font-bold text-emerald-800 tracking-tight">{{ $activeStudyPrograms ?? 0 }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Beroperasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-check-double-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Prodi Nonaktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Prodi Nonaktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $inactiveStudyPrograms ?? 0 }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-pause-circle-line text-[14px]"></i>Tidak aktif
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-bookmark-3-line text-[24px]"></i>
            </div>
        </div>
    </div>