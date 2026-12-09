<!-- Stat Cards -->
    @php
        $totalRooms = $rooms->count();
        $activeRooms = $rooms->where('is_active', true)->count();
        $inactiveRooms = $rooms->where('is_active', false)->count();
        $totalCapacity = $rooms->sum('chair_total');
    @endphp

    <div data-summary-cards="room" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Ruangan -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Ruangan</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalRooms }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-door-open-line text-[14px]"></i>Ruangan terdaftar
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-door-open-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Ruangan Aktif -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Ruangan Aktif</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $activeRooms }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Siap digunakan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-checkbox-circle-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Ruangan Nonaktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Ruangan Nonaktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $inactiveRooms }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-close-circle-line text-[14px]"></i>Sedang dinonaktifkan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-close-circle-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Total Kapasitas -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Kapasitas</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $totalCapacity }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-armchair-line text-[14px]"></i>Total seluruh kursi
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-armchair-line text-[24px]"></i>
            </div>
        </div>
    </div>
