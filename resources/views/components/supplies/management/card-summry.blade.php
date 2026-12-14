    <div data-summary-cards="supplies" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Barang</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $supplies->count() }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-archive-2-line text-[14px]"></i>Item terdaftar
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Stok</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">
                    {{ $supplies->sum(fn($s) => $s->availableStock()) }}
                </span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-stack-line text-[14px]"></i>Unit tersedia
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-stack-line text-[24px]"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Nilai</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">
                    Rp {{ number_format($supplies->sum(fn($s) => (float) $s->price), 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-money-cny-circle-line text-[14px]"></i>Nilai persediaan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-money-cny-circle-line text-[24px]"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Kategori</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $supplies->pluck('category')->unique()->count() }}
                </span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-price-tag-3-line text-[14px]"></i>Jenis kategori
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-price-tag-3-line text-[24px]"></i>
            </div>
        </div>
    </div>
