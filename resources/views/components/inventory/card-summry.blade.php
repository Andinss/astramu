<!-- Stat Cards -->
    <div data-summary-cards="inventory" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Aset -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Aset</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $inventories->count() }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-archive-2-line text-[14px]"></i>Item terdaftar
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Kondisi Baik -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Kondisi Baik</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">
                    {{ $inventories->where('condition', 'baik')->count() }}
                </span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-shield-check-line text-[14px]"></i>Siap pakai
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-shield-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Diperbaiki -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Diperbaiki</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">
                    {{ $inventories->where('condition', 'diperbaiki')->count() }}
                </span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-tools-line text-[14px]"></i>Sedang diperbaiki
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-tools-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Rusak -->
        <div class="bg-white rounded-xl border border-red-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Rusak</span>
                <span class="text-2xl font-bold text-red-700 tracking-tight">
                    {{ $inventories->where('condition', 'rusak')->count() }}
                </span>
                <span class="text-[11px] text-red-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-close-circle-line text-[14px]"></i>Tidak dapat dipakai
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0 border border-red-200">
                <i class="ri-close-circle-line text-[24px]"></i>
            </div>
        </div>
    </div>