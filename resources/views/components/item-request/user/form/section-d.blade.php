    <!-- Section D: URL Referensi / Berkas -->
    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-link text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">D. URL Referensi Barang</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional</span>
        </div>

        <div class="relative">
            <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('reference_url') field-invalid @enderror"
                id="referenceUrl" name="reference_url" type="url" maxlength="500"
                placeholder="https://contoh.com/produk/barang"
                value="{{ old('reference_url', $formRequest?->reference_url) }}">
            <i class="ri-global-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
        </div>
        @error('reference_url')
            <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
        @else
            <span class="text-[11px] text-slate-500 mt-1 block">Link referensi produk (e-katalog, marketplace, dsb) — opsional.</span>
        @enderror
    </section>
