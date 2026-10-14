@php
    $formRequest = $itemRequest ?? null;
    $isEdit = (bool) $formRequest;

    $uomOptions = [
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

    $itemTypeOptions = [
        'new'         => 'Baru (New)',
        'replacement' => 'Penggantian (Replacement)',
    ];

    $urgencyOptions = [
        'urgent_important'              => 'Urgent & Penting',
        'important'                     => 'Penting',
        'urgent'                        => 'Urgent',
        'neither_urgent_not_important'  => 'Biasa (Tidak Urgent & Tidak Penting)',
    ];
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
    id="formRequestItem"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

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
            <!-- Unit -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unitId">
                    Unit / Lembaga <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('unit_id') border-red-400 @enderror"
                        id="unitId" name="unit_id" required>
                        <option value="" disabled @selected(!old('unit_id', $formRequest?->unit_id))>-- Pilih Unit --</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_id', $formRequest?->unit_id) == $unit->id)>
                                {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('unit_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kode -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code">
                    Kode Pengajuan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code') border-red-400 @enderror"
                        id="code" name="code" type="text" required placeholder="Contoh: REQ-2024-001"
                        value="{{ old('code', $formRequest?->code) }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kode unik pengajuan barang.</span>
                @enderror
            </div>

            <!-- Spesifikasi (Kategori) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="spesification">
                    Spesifikasi / Kategori Barang <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('spesification') border-red-400 @enderror"
                        id="spesification" name="spesification" required>
                        <option value="" disabled @selected(!old('spesification', $formRequest?->spesification))>-- Pilih Spesifikasi --</option>
                        @foreach ($spesificationOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('spesification', $formRequest?->spesification) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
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
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('item_type') border-red-400 @enderror"
                        id="itemType" name="item_type" required>
                        @foreach ($itemTypeOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('item_type', $formRequest?->item_type) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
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
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('functional') border-red-400 @enderror"
                        id="functional" name="functional" type="text" required placeholder="Contoh: Untuk ruang kelas 201"
                        value="{{ old('functional', $formRequest?->functional) }}">
                    <i class="ri-tools-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('functional')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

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
                    <input class="w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('price') border-red-400 @enderror"
                        id="price" name="price" type="text" required placeholder="0"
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
                    <input class="w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('total_price') border-red-400 @enderror"
                        id="totalPrice" name="total_price" type="text" required placeholder="0"
                        value="{{ old('total_price', $formRequest?->total_price) }}">
                </div>
                @error('total_price')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Quantity -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="quantity">
                    Jumlah (Quantity) <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('quantity') border-red-400 @enderror"
                        id="quantity" name="quantity" type="text" required placeholder="Contoh: 10"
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
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('uom') border-red-400 @enderror"
                        id="uom" name="uom" required>
                        <option value="" disabled @selected(!old('uom', $formRequest?->uom))>-- Pilih Satuan --</option>
                        @foreach ($uomOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('uom', $formRequest?->uom) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('uom')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <!-- Section C: Jadwal & Prioritas -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-calendar-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">C. Jadwal &amp; Prioritas</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Date Request -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="dateRequest">
                    Tanggal Pengajuan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('date_request') border-red-400 @enderror"
                        id="dateRequest" name="date_request" type="date" required
                        value="{{ old('date_request', $formRequest?->date_request?->format('Y-m-d')) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('date_request')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Date Retrieved -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="dateRetrieved">
                    Tanggal Diambil <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('date_retrieved') border-red-400 @enderror"
                        id="dateRetrieved" name="date_retrieved" type="date" required
                        value="{{ old('date_retrieved', $formRequest?->date_retrieved?->format('Y-m-d')) }}">
                    <i class="ri-calendar-check-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('date_retrieved')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Urgency Level -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="urgencyLevel">
                    Tingkat Urgensi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('urgency_level') border-red-400 @enderror"
                        id="urgencyLevel" name="urgency_level" required>
                        <option value="" disabled @selected(!old('urgency_level', $formRequest?->urgency_level))>-- Pilih Tingkat Urgensi --</option>
                        @foreach ($urgencyOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('urgency_level', $formRequest?->urgency_level) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('urgency_level')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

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
            <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('reference_url') border-red-400 @enderror"
                id="referenceUrl" name="reference_url" type="url"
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

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data pengajuan telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-my-item-request') }}">
                Batal
            </a>
            <button class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Pengajuan' : 'Simpan Pengajuan' }}</span>
            </button>
        </div>
    </div>
</form>