    <!-- Section D: Pilih Barang (muncul kalau mode = item atau both) -->
    <section id="section-item"
        class="flex flex-col gap-5 pt-2 border-t border-slate-200 {{ in_array($bookingMode, ['item', 'both']) ? '' : 'hidden' }}">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-archive-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">D. Pilih Barang</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 @error('inventory_ids') field-invalid-group @enderror">
            @forelse ($inventories as $inventory)
                @php
                    $selectedInventoryIds = old(
                        'inventory_ids',
                        $formBooking?->items?->pluck('inventory_id')->toArray() ?? [],
                    );
                @endphp
                <div
                    class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition-all">
                    <label class="flex items-center gap-2 cursor-pointer min-w-0 flex-1">
                        <input class="w-4 h-4 accent-blue-600 cursor-pointer shrink-0 inventory-checkbox"
                            name="inventory_ids[]" type="checkbox" value="{{ $inventory->id }}"
                            @checked(in_array($inventory->id, $selectedInventoryIds)) />
                        <div class="flex flex-col min-w-0">
                            <span
                                class="text-[12px] font-semibold text-slate-900 truncate">{{ $inventory->name }}</span>
                            <span class="text-[10px] capitalize text-slate-500 truncate">{{ $inventory->code }} •
                                {{ $inventory->category }}</span>
                        </div>
                    </label>
                    <div class="flex flex-col gap-1 shrink-0">
                        <label class="text-[10px] text-slate-500 font-medium">Qty</label>
                        <input type="number" min="1" max="1000" step="1" name="inventory_quantities[{{ $inventory->id }}]"
                            value="{{ old('inventory_quantities.' . $inventory->id, 1) }}"
                            class="w-16 h-7 px-2 bg-white border border-slate-200 rounded-md text-[11px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all">
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full bg-slate-50 border border-slate-200 border-dashed rounded-xl p-6 flex flex-col items-center justify-center text-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-200/50 flex items-center justify-center">
                        <i class="ri-archive-2-line text-slate-500 text-[20px]"></i>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-[13px] font-semibold text-slate-800">Belum ada barang tersedia</span>
                    </div>
                </div>
            @endforelse
        </div>
        @error('inventory_ids')
            <span class="text-[11px] text-red-600 block">{{ $message }}</span>
        @enderror
    </section>
