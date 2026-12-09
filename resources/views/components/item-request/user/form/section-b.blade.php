    <!-- Section B: Detail Barang & Harga -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-price-tag-3-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Detail Barang &amp; Harga</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    
    <!-- Price -->
    <div>
        <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="price">
            Harga Satuan (IDR) <span class="text-red-600">*</span>
        </label>
        <div class="relative flex items-center">
            <span class="absolute left-0 top-0 bottom-0 px-3.5 bg-slate-50 border-r border-slate-200 flex items-center justify-center text-[13px] text-slate-900 font-semibold rounded-l-xl">Rp</span>
            <input class="w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('price') field-invalid @enderror"
                id="price" name="price" type="text" required placeholder="0" maxlength="30"
                data-allow="[0-9.]"
                inputmode="numeric"
                value="{{ old('price', $formRequest?->price) }}">
        </div>
        @error('price')
            <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <!-- Total Price -->
    <div>
        <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="totalPrice">
            Total Harga (IDR) <span class="text-red-600">*</span>
        </label>
        <div class="relative flex items-center">
            <span class="absolute left-0 top-0 bottom-0 px-3.5 bg-slate-50 border-r border-slate-200 flex items-center justify-center text-[13px] text-slate-900 font-semibold rounded-l-xl">Rp</span>
            <input class="w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('total_price') field-invalid @enderror"
                id="totalPrice" name="total_price" type="text" required placeholder="0" maxlength="30"
                inputmode="numeric" readonly
                value="{{ old('total_price', $formRequest?->total_price) }}">
        </div>
        @error('total_price')
            <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
        @else
            <span class="text-[11px] text-slate-500 mt-1 block">Otomatis dihitung dari harga satuan × jumlah.</span>
        @enderror
    </div>

    <!-- Quantity -->
    <div>
        <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="quantity">
            Jumlah (Quantity) <span class="text-red-600">*</span>
        </label>
        <div class="relative">
            <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('quantity') field-invalid @enderror"
                id="quantity" name="quantity" type="text" required placeholder="Contoh: 10" maxlength="10"
                data-allow="[0-9.]"
                inputmode="numeric"
                value="{{ old('quantity', $formRequest?->quantity) }}">
            <i class="ri-stack-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
        </div>
        @error('quantity')
            <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <!-- UOM -->
    <div>
        <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="uom">
            Satuan (UOM) <span class="text-red-600">*</span>
        </label>
        <div class="relative">
            <select class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('uom') field-invalid @enderror"
                id="uom" name="uom" required>
                <option value="" disabled @selected(!old('uom', $formRequest?->uom))>Pilih Satuan</option>
                @foreach ($uomOptions as $key => $label)
                    <option value="{{ $key }}" @selected(old('uom', $formRequest?->uom) == $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <i class="ri-ruler-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
        </div>
        @error('uom')
            <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
        @enderror
    </div>
</div>
    </section>
