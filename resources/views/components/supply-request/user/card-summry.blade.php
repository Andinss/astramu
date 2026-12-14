<!-- Stat Cards -->
@php
    $countPending = $requests->where('status', 'Pending')->count();
    $countCompleted = $requests->where('status', 'Completed')->count();
    $totalRequests = $requests->count();
    $totalQty = $requests->sum('quantity');
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Card 1: Menunggu -->
    <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Menunggu</span>
            <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $countPending }}</span>
            <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-time-line text-[14px]"></i>Belum diproses
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
            <i class="ri-time-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 2: Selesai -->
    <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Selesai</span>
            <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $countCompleted }}</span>
            <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-checkbox-circle-line text-[14px]"></i>Sudah selesai
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
            <i class="ri-checkbox-circle-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 3: Total Permintaan -->
    <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Permintaan</span>
            <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalRequests }}</span>
            <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-file-list-3-line text-[14px]"></i>Seluruh data
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
            <i class="ri-file-list-3-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 4: Barang Diminta -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Barang Diminta</span>
            <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $totalQty }}</span>
            <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                <i class="ri-stack-line text-[14px]"></i>Total kuantitas
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
            <i class="ri-stack-line text-[24px]"></i>
        </div>
    </div>
</div>