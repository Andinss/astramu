<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Card 1: Total Barang -->
    <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Barang</span>
            <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalBarang }}</span>
            <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-archive-2-line text-[14px]"></i>Item terdaftar
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
            <i class="ri-archive-2-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 2: Total Stok -->
    <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Stok</span>
            <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $totalStok }}</span>
            <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-stack-line text-[14px]"></i>Unit tersedia
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
            <i class="ri-stack-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 3: Barang Tersedia -->
    <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Barang Tersedia</span>
            <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $totalTersedia }}</span>
            <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-checkbox-circle-line text-[14px]"></i>Siap diminta
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
            <i class="ri-checkbox-circle-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 4: Barang Habis -->
    <div class="bg-white rounded-xl border border-rose-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Barang Habis</span>
            <span class="text-2xl font-bold text-rose-700 tracking-tight">{{ $totalHabis }}</span>
            <span class="text-[11px] text-rose-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-close-circle-line text-[14px]"></i>Tidak ada stok
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-200">
            <i class="ri-close-circle-line text-[24px]"></i>
        </div>
    </div>
</div>