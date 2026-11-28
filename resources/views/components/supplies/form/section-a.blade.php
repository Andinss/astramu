@php
    $spesificationOptions = [
        'Elektronik'              => 'Elektronik – komputer, laptop, printer, proyektor, AC, TV',
        'Mebel/Furnitur'          => 'Mebel / Furnitur – meja, kursi, lemari, rak, sofa',
        'ATK'                     => 'Alat Tulis Kantor (ATK) – kertas, pulpen, tinta, staples',
        'Peralatan Laboratorium'  => 'Peralatan Laboratorium – mikroskop, tabung reaksi, centrifuge, reagen',
        'Peralatan Praktikum'     => 'Peralatan Praktikum / Bengkel – mesin, tool kit, alat ukur',
        'Buku & Media'            => 'Buku & Media Pembelajaran – buku pustaka, jurnal, media ajar',
        'Kendaraan'               => 'Kendaraan – mobil, motor, sepeda operasional',
        'Alat Kebersihan'         => 'Alat Kebersihan – sapu, mesin pembersih, tempat sampah',
        'Peralatan Keamanan'      => 'Peralatan Keamanan – CCTV, APAR, alarm',
        'Komputer & Jaringan'     => 'Komputer & Jaringan – server, router, switch, access point',
        'Perlengkapan Medis'      => 'Perlengkapan Medis – klinik / rumah sakit kampus',
    ];
@endphp

<section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-archive-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Persediaan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kode Barang -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code">
                    Kode Barang
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code') border-red-400 @enderror"
                        id="code" name="code" type="text" readonly
                        placeholder="Otomatis dibuat oleh sistem"
                        value="{{ old('code', $formSupply?->code ?? $generatedCode ?? '') }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kode dibuat otomatis oleh sistem.</span>
                @enderror
            </div>

            <!-- Nama Barang -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="name">
                    Nama Barang <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                        id="name" name="name" type="text" required
                        placeholder="Contoh: Kertas HVS A4"
                        value="{{ old('name', $formSupply?->name) }}">
                    <i class="ri-archive-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nama barang yang akan ditampilkan.</span>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="category">
                    Kategori <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('category') border-red-400 @enderror"
                        id="category" name="category" required>
                        <option value="" disabled @selected(!old('category', $formSupply?->category))>Pilih Kategori</option>
                        @foreach ($spesificationOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', $formSupply?->category) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-list-check-2 text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('category')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kategori barang persediaan.</span>
                @enderror
            </div>

            <!-- Merk / Brand -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="brand">
                    Merk / Brand
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('brand') border-red-400 @enderror"
                        id="brand" name="brand" type="text"
                        placeholder="Contoh: Sinar Dunia"
                        value="{{ old('brand', $formSupply?->brand) }}">
                    <i class="ri-price-tag-2-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('brand')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Merk atau brand barang (opsional).</span>
                @enderror
            </div>

            <!-- Jumlah / Stok -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="quantity">
                    Jumlah / Stok <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('quantity') border-red-400 @enderror"
                        id="quantity" name="quantity" type="number" step="1" min="0" required
                        placeholder="Contoh: 100"
                        value="{{ old('quantity', $formSupply ? $formSupply->availableStock() : '') }}">
                    <i class="ri-stack-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('quantity')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">
                        @if($isEdit)
                            Ubah angka ini untuk menambah stok masuk.
                        @else
                            Jumlah total stok yang tersedia.
                        @endif
                    </span>
                @enderror
            </div>

            <!-- Satuan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unit">
                    Satuan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('unit') border-red-400 @enderror"
                        id="unit" name="unit" required>
                        <option value="" disabled @selected(!old('unit', $formSupply?->unit))>Pilih Satuan</option>
                        @php
                            $unitOptions = [
                                'Unit'    => 'Unit – barang utuh (laptop, AC)',
                                'Buah'    => 'Buah (bh) – barang satuan per item',
                                'Pcs'     => 'Pcs / Piece – alat tulis / elektronik kecil',
                                'Set'     => 'Set – terdiri dari beberapa komponen',
                                'Paket'   => 'Paket – pengadaan gabungan',
                                'Rim'     => 'Rim – kertas (1 rim = 500 lembar)',
                                'Lusin'   => 'Lusin – 12 buah',
                                'Box'     => 'Box / Dus – barang kemasan',
                                'Roll'    => 'Roll – kabel, selotip, tinta pita',
                                'Meter'   => 'Meter (m) – kain, kabel, karpet',
                                'Meter2'  => 'Meter persegi (m²) – karpet, lantai',
                                'Liter'   => 'Liter (L) – cairan',
                                'Mililiter'=> 'Mililiter (ml) – cairan',
                                'Kilogram'=> 'Kilogram (kg) – bahan kimia, material',
                                'Gram'    => 'Gram (g) – bahan kimia, material',
                                'Lembar'  => 'Lembar – dokumen, papan tulis, kaca',
                                'Tablet'  => 'Tablet / Kapsul – farmasi/klinik',
                                'Botol'   => 'Botol – cairan farmasi',
                                'Tabung'  => 'Tabung – gas, APAR',
                                'Pasang'  => 'Pasang – sepatu, sarung tangan',
                            ];
                            $currentUnit = old('unit', $formSupply?->unit);
                            if ($currentUnit && !array_key_exists($currentUnit, $unitOptions)) {
                                $unitOptions[$currentUnit] = $currentUnit;
                            }
                        @endphp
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
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Satuan pengukuran barang.</span>
                @enderror
            </div>

            <!-- Harga Barang -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="price">
                    {{ $isEdit ? 'Harga Beli Baru (Rp)' : 'Harga Barang (Rp)' }} <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[13px] text-slate-500 font-medium">Rp</span>
                    <input
                        class="input-rupiah w-full h-10 pl-10 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('price') border-red-400 @enderror"
                        id="price" name="price" type="text" required
                        placeholder="Contoh: 50.000"
                        value="{{ old('price', $formSupply ? number_format($formSupply->price, 0, '', '.') : '') }}">
                </div>
                @error('price')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">
                        @if($isEdit)
                            Jika stok ditambah, harga rata-rata akan dihitung ulang otomatis.
                        @else
                            Harga satuan barang dalam Rupiah.
                        @endif
                    </span>
                @enderror
            </div>

            <!-- Tanggal Perolehan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="acquired_at">
                    Tanggal Perolehan
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('acquired_at') border-red-400 @enderror"
                        id="acquired_at" name="acquired_at" type="date"
                        value="{{ old('acquired_at', $formSupply?->acquired_at?->format('Y-m-d')) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('acquired_at')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Tanggal barang diperoleh (opsional).</span>
                @enderror
            </div>

            <!-- Deskripsi (Full width) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="description">
                    Deskripsi Persediaan
                </label>
                <div class="relative">
                    <textarea
                        class="w-full min-h-[100px] pl-9 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('description') border-red-400 @enderror"
                        id="description" name="description"
                        placeholder="Contoh: Kertas HVS A4 80gr, isi 500 lembar per rim">{{ old('description', $formSupply?->description) }}</textarea>
                    <i class="ri-file-text-line text-[18px] text-slate-500 absolute left-3 top-3"></i>
                </div>
                @error('description')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Keterangan tambahan tentang barang (opsional).</span>
                @enderror
            </div>
        </div>
    </section>