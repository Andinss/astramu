<!-- Stat Cards -->
    @php
        $totalUnits = $units->count();
        $activeUnits = $units->where('is_active', true)->count();
        $inactiveUnits = $units->where('is_active', false)->count();
        $totalUsers = $units->sum('users_count');
    @endphp

    <div data-summary-cards="unit" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Unit -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Unit</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalUnits }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-building-line text-[14px]"></i>Unit terdaftar
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-building-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Unit Aktif -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Unit Aktif</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $activeUnits }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Beroperasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-checkbox-circle-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Unit Nonaktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Unit Nonaktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $inactiveUnits }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-close-circle-line text-[14px]"></i>Tidak beroperasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-close-circle-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Total Pengguna -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Pengguna</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $totalUsers }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-user-line text-[14px]"></i>Terdaftar di unit
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-group-line text-[24px]"></i>
            </div>
        </div>
    </div>
