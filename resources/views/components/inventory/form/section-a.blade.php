<!-- Section A: Identitas Aset -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-archive-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Identitas Aset</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kode Aset (Readonly) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code">
                    Kode Aset
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code') field-invalid @enderror"
                        id="code" name="code" type="text" readonly
                        placeholder="Otomatis dibuat oleh sistem"
                        value="{{ old('code', $formInventory?->code ?? $generatedCode ?? '') }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Nama Barang -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="name">
                    Nama Aset <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') field-invalid @enderror"
                        id="name" name="name" type="text" required minlength="1" maxlength="150"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        placeholder="Contoh: Proyektor Laser Epson EB-L210W"
                        value="{{ old('name', $formInventory?->name) }}">
                    <i class="ri-archive-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kategori Aset -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="category">
                    Kategori Aset <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('category') field-invalid @enderror"
                        id="category" name="category" required>
                        <option value="" disabled @selected(!old('category', $formInventory?->category))>Pilih Kategori</option>
                        <option value="elektronik" @selected(old('category', $formInventory?->category) == 'elektronik')>Peralatan Elektronik & IT</option>
                        <option value="furnitur" @selected(old('category', $formInventory?->category) == 'furnitur')>Furnitur & Meubelair Kampus</option>
                        <option value="laboratorium" @selected(old('category', $formInventory?->category) == 'laboratorium')>Sarana Laboratorium & Riset</option>
                        <option value="kendaraan" @selected(old('category', $formInventory?->category) == 'kendaraan')>Kendaraan Operasional Dinas</option>
                        <option value="utilitas" @selected(old('category', $formInventory?->category) == 'utilitas')>Mesin, HVAC & Utilitas Bangunan</option>
                    </select>
                    <i class="ri-price-tag-3-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('category')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Merk & Spesifikasi -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="brand">
                    Merk / Spesifikasi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('brand') field-invalid @enderror"
                        id="brand" name="brand" type="text" required minlength="1" maxlength="100"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        placeholder="Contoh: Epson EB-L210W (Laser 3LCD)"
                        value="{{ old('brand', $formInventory?->brand) }}">
                    <i class="ri-price-tag-3-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('brand')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jumlah -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="quantity">
                    Jumlah <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('quantity') field-invalid @enderror"
                        id="quantity" name="quantity" type="number" min="1" max="100000" step="1" required placeholder="Contoh: 2"
                        value="{{ old('quantity', $formInventory?->quantity) }}">
                    <i class="ri-stack-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('quantity')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Satuan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unit">
                    Satuan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('unit') field-invalid @enderror"
                        id="unit" name="unit" required>
                        <option value="" disabled @selected(!$currentUnit)>Pilih Satuan</option>
                        @foreach ($unitOptions as $key => $label)
                            <option value="{{ $key }}" @selected($currentUnit == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-ruler-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('unit')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Nomor Seri -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="serial_number">
                    Nomor Seri Pabrikan (Serial Number)
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('serial_number') field-invalid @enderror"
                        id="serial_number" name="serial_number" type="text" minlength="2" maxlength="100"
                        placeholder="Contoh: SN-9821387491-X"
                        value="{{ old('serial_number', $formInventory?->serial_number) }}">
                    <i class="ri-barcode-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('serial_number')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal Masuk -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="acquired_at">
                    Tanggal Pembelian / Masuk <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('acquired_at') field-invalid @enderror"
                        id="acquired_at" name="acquired_at" type="text" data-datepicker required autocomplete="off" placeholder="YYYY-MM-DD"
                        value="{{ old('acquired_at', $formInventory?->acquired_at?->format('Y-m-d')) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('acquired_at')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Harga Beli -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="price">
                    Harga Beli / Nilai Aset (IDR) <span class="text-red-600">*</span>
                </label>
                <div class="relative flex items-center">
                    <span
                        class="absolute left-0 top-0 bottom-0 px-3.5 bg-slate-50 border-r border-slate-200 flex items-center justify-center text-[13px] text-slate-900 font-semibold rounded-l-xl">Rp</span>
                    <input
                        class="input-rupiah w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('price') field-invalid @enderror"
                        id="price" name="price" type="text" required maxlength="30" inputmode="numeric"
                        data-allow="[0-9.]"
                        placeholder="0"
                        value="{{ $priceValue }}">
                </div>
                @error('price')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Biaya Lain-lain -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="other_expenses">
                    Biaya Lain-lain (IDR)
                </label>
                <div class="relative flex items-center">
                    <span
                        class="absolute left-0 top-0 bottom-0 px-3.5 bg-slate-50 border-r border-slate-200 flex items-center justify-center text-[13px] text-slate-900 font-semibold rounded-l-xl">Rp</span>
                    <input
                        class="input-rupiah w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('other_expenses') field-invalid @enderror"
                        id="other_expenses" name="other_expenses" type="text" maxlength="30" inputmode="numeric"
                        data-allow="[0-9.]"
                        placeholder="0"
                        value="{{ $otherExpensesValue }}">
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">Pengiriman, pemasangan, atau biaya lain saat pengadaan.</p>
                @error('other_expenses')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Umur Ekonomis -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="use_life_months">
                    Umur Ekonomis <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('use_life_months') field-invalid @enderror"
                        id="use_life_months" name="use_life_months" required>
                        @foreach ($useLifeOptions as $months => $label)
                            <option value="{{ $months }}" @selected((string) $currentUseLife === (string) $months)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-time-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">Dipakai untuk menghitung depresiasi garis lurus.</p>
                @error('use_life_months')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Harga Perolehan (otomatis) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Harga Perolehan (Otomatis)
                </label>
                <div class="relative flex items-center h-10 bg-slate-50 border border-slate-200 rounded-xl">
                    <span
                        class="absolute left-0 top-0 bottom-0 px-3.5 bg-slate-100 border-r border-slate-200 flex items-center justify-center text-[13px] text-slate-900 font-semibold rounded-l-xl">Rp</span>
                    <span id="acquisition-cost-preview"
                        class="w-full pl-14 pr-3.5 text-[13px] text-slate-900 font-semibold">{{ number_format($acquisitionPreview, 0, '', '.') }}</span>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">Harga beli + biaya lain-lain.</p>
            </div>
        </div>
    </section>
