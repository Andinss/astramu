    <!-- Section A: Informasi Pengajuan -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-shopping-cart-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Pengajuan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unitName">
        Unit / Lembaga <span class="text-red-600">*</span>
    </label>
    <div class="relative">
        <input
            class="w-full h-10 pl-9 pr-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[13px] text-slate-900 cursor-not-allowed @error('unit_id') field-invalid @enderror"
            id="unitName" type="text" disabled
            value="{{ $formComplaint?->unit?->name ?? auth()->user()?->unit?->name ?? '-' }}">
        <i class="ri-building-2-line text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
    </div>

    {{-- Hidden input untuk kirim unit_id --}}
    <input type="hidden" name="unit_id"
        value="{{ old('unit_id', $formComplaint?->unit_id ?? auth()->user()?->unit_id) }}">

    @error('unit_id')
        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
    @enderror
</div>

            <!-- Kode (otomatis) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code">
                    Kode Pengajuan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[13px] text-slate-900 cursor-not-allowed focus:outline-none @error('code') field-invalid @enderror"
                        id="code" name="code" type="text" readonly
                        value="{{ old('code', $formRequest?->code ?? $suggestedCode ?? '') }}">
                    <i class="ri-hashtag text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kode dibuat otomatis oleh sistem (contoh: 01/BAUK-UM/P/IX/2026).</span>
                @enderror
            </div>

            <!-- Nama Barang -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="name">
                    Nama Barang <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') field-invalid @enderror"
                        id="name" name="name" type="text" required minlength="1" maxlength="150" placeholder="Contoh: Laptop Lenovo ThinkPad"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        value="{{ old('name', $formRequest?->name) }}">
                    <i class="ri-box-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nama barang yang diajukan.</span>
                @enderror
            </div>

            <!-- Merk -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="brand">
                    Merk <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('brand') field-invalid @enderror"
                        id="brand" name="brand" type="text" maxlength="100" placeholder="Contoh: Lenovo"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        value="{{ old('brand', $formRequest?->brand) }}">
                    <i class="ri-award-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('brand')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Merk barang (akan terbawa ke inventaris).</span>
                @enderror
            </div>

            <!-- Spesifikasi (Kategori) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="spesification">
                    Spesifikasi / Kategori Barang <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('spesification') field-invalid @enderror"
                        id="spesification" name="spesification" required>
                        <option value="" disabled @selected(!old('spesification', $formRequest?->spesification))>Pilih Spesifikasi</option>
                        @foreach ($spesificationOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('spesification', $formRequest?->spesification) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-list-check-2 text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('spesification')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kategori barang yang diajukan.</span>
                @enderror
            </div>

            <!-- Item Type -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="itemType">
                    Jenis Pengajuan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('item_type') field-invalid @enderror"
                        id="itemType" name="item_type" required>
                        <option value="" disabled @selected(!old('item_type', $formRequest?->item_type))>Pilih Jenis Pengajuan</option>
                        @foreach ($itemTypeOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('item_type', $formRequest?->item_type) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-exchange-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('item_type')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Functional -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="functional">
                    Fungsi / Kegunaan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('functional') field-invalid @enderror"
                        id="functional" name="functional" type="text" required minlength="3" maxlength="255" placeholder="Contoh: Untuk ruang kelas 201"
                        value="{{ old('functional', $formRequest?->functional) }}">
                    <i class="ri-tools-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('functional')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>
