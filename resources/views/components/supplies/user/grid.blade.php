<!-- Toolbar: Search & Filter -->
<div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-4 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex flex-1 items-center gap-3">
        <div class="relative flex-1 max-w-md">
            <i class="ri-search-2-line absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-[19px] text-slate-400"></i>
            <input id="searchSupply"
                class="w-full h-10 pl-10 pr-4 bg-slate-50 text-slate-800 rounded-xl border border-slate-200 placeholder:text-slate-400 text-sm focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all font-medium"
                placeholder="Cari nama barang, kode, kategori..." type="text">
        </div>
    </div>

    <div class="flex items-center gap-2 text-sm text-slate-600 font-medium self-start md:self-auto shrink-0">
        <span class="w-2 h-2 rounded-full bg-amber-500 inline-block"></span>
        <span>Total: <strong class="text-slate-900 font-semibold">{{ $supplies->count() }} Barang</strong></span>
    </div>
</div>

<!-- Grid Item Cards -->
<div id="supplyGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

    @forelse ($supplies as $supply)
        @php
            $stock = $supply->availableStock();
            $hasStock = $stock > 0;
        @endphp
        <div class="supply-card bg-white rounded-xl border border-slate-200/80 hover:border-slate-300 hover:shadow-sm transition-all p-4 flex flex-col justify-between group"
             data-search="{{ strtolower($supply->name . ' ' . $supply->code . ' ' . $supply->category) }}">

            <div>
                <!-- Image -->
                <div class="relative w-full h-40 bg-slate-50 rounded-lg overflow-hidden flex items-center justify-center p-3 mb-3 border border-slate-100">
                    @if ($supply->image_supply)
                        <img alt="{{ $supply->name }}"
                            class="w-full h-full object-contain transition-transform duration-200 group-hover:scale-105"
                            src="{{ Str::startsWith($supply->image_supply, 'http') ? $supply->image_supply : asset('storage/' . $supply->image_supply) }}">
                    @else
                        <div class="flex flex-col items-center justify-center text-slate-400">
                            <i class="ri-image-2-line text-[40px]"></i>
                            <span class="text-[11px] mt-1">Tanpa foto</span>
                        </div>
                    @endif

                    @if ($hasStock)
                        <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-white/90 text-emerald-700 shadow-sm border border-slate-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Tersedia
                        </span>
                    @else
                        <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-white/90 text-rose-700 shadow-sm border border-slate-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Habis
                        </span>
                    @endif
                </div>

                <!-- Category + Code -->
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-[11px] font-medium text-slate-400 uppercase tracking-wider truncate">{{ $supply->category }}</span>
                    <span class=" text-slate-400 text-[11px] shrink-0">{{ $supply->code }}</span>
                </div>

                <!-- Name -->
                <h3 class="text-sm font-semibold text-slate-800 line-clamp-1 group-hover:text-blue-600 transition-colors"
                    title="{{ $supply->name }}">{{ $supply->name }}</h3>

                <!-- Price + Stock -->
                <div class="flex items-baseline justify-between mt-2 pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-sm font-bold text-slate-900">{{ $supply->formatted_price }}</span>
                        <span class="text-xs text-slate-400 font-normal">/ {{ $supply->unit }}</span>
                    </div>
                    <span class="text-xs font-medium text-slate-600 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded-md">
                        Sisa: {{ $stock }} {{ $supply->unit }}
                    </span>
                </div>

                <!-- Brand/Lokasi -->
                <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-2">
                    <i class="ri-price-tag-2-line text-[15px]"></i>
                    <span class="truncate">{{ $supply->brand ?? '-' }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('my-supply.show', $supply) }}"
                   class="flex-1 py-1.5 px-3 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors text-center">
                    Detail
                </a>

                @if ($hasStock)
                    <button type="button"
                        class="btn-minta flex-1 py-1.5 px-3 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-colors inline-flex items-center justify-center gap-1 shadow-sm"
                        data-id="{{ $supply->id }}"
                        data-code="{{ $supply->code }}"
                        data-name="{{ $supply->name }}"
                        data-unit="{{ $supply->unit }}"
                        data-stock="{{ $stock }}"
                        data-price="{{ $supply->formatted_price }}"
                        data-action="{{ route('my-supply.request', $supply) }}">
                        <i class="ri-add-line text-[15px]"></i>
                        <span>Minta</span>
                    </button>
                @else
                    <button type="button" disabled
                        class="flex-1 py-1.5 px-3 rounded-lg text-xs font-semibold text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed inline-flex items-center justify-center gap-1">
                        <i class="ri-forbid-line text-[15px]"></i>
                        <span>Habis</span>
                    </button>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-xl border border-slate-200 p-10 flex flex-col items-center justify-center text-center gap-3">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[14px] font-semibold text-slate-900">Belum ada data persediaan</span>
                <span class="text-[12px] text-slate-500">Data barang persediaan akan muncul di sini setelah ditambahkan admin.</span>
            </div>
        </div>
    @endforelse
</div>

<!-- Empty state untuk hasil search kosong -->
<div id="emptySearch" class="hidden col-span-full bg-white rounded-xl border border-slate-200 p-10 flex-col items-center justify-center text-center gap-3 mt-5">
    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
        <i class="ri-search-line text-[32px] text-slate-400"></i>
    </div>
    <span class="text-[13px] text-slate-500">Tidak ada barang yang cocok dengan pencarian.</span>
</div>