@php
    $formInventory = $inventory ?? null;
    $isEdit = (bool) $formInventory;
    $conditionValue = old('condition', $formInventory?->condition ?? 'baik');

    $buildingOptions = ['A' => 'Gedung Lama', 'B' => 'Gedung Baru'];

    $oldRoomId = old('room_id');
    $selectedRoom = $oldRoomId !== null
        ? $rooms->firstWhere('id', $oldRoomId)
        : $formInventory?->room;

    $selectedBuilding = old('inventory_building', $selectedRoom?->building);
    $selectedRoomId = $selectedRoom?->id;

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

    $currentUnit = old('unit', $formInventory?->unit);
    if ($currentUnit && !array_key_exists($currentUnit, $unitOptions)) {
        $unitOptions[$currentUnit] = $currentUnit;
    }
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
    id="formInventory"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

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
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code') border-red-400 @enderror"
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
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                        id="name" name="name" type="text" required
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
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('category') border-red-400 @enderror"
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
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('brand') border-red-400 @enderror"
                        id="brand" name="brand" type="text" required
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
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('quantity') border-red-400 @enderror"
                        id="quantity" name="quantity" type="number" min="1" required placeholder="Contoh: 2"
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
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('unit') border-red-400 @enderror"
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
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('serial_number') border-red-400 @enderror"
                        id="serial_number" name="serial_number" type="text"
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
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('acquired_at') border-red-400 @enderror"
                        id="acquired_at" name="acquired_at" type="text" data-datepicker required autocomplete="off" placeholder="YYYY-MM-DD"
                        value="{{ old('acquired_at', $formInventory?->acquired_at?->format('Y-m-d')) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('acquired_at')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Nilai Aset -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="price">
                    Nilai Perolehan Aset (IDR) <span class="text-red-600">*</span>
                </label>
                <div class="relative flex items-center">
                    <span
                        class="absolute left-0 top-0 bottom-0 px-3.5 bg-slate-50 border-r border-slate-200 flex items-center justify-center text-[13px] text-slate-900 font-semibold rounded-l-xl">Rp</span>
                    <input
                        class="input-rupiah w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('price') border-red-400 @enderror"
                        id="price" name="price" type="text" required
                        placeholder="0"
                        value="{{ old('price', $formInventory ? number_format($formInventory->price, 0, '', '.') : '') }}">
                </div>
                @error('price')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <!-- Section B: Penempatan & Kondisi -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-map-pin-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Penempatan &amp; Kondisi</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Gedung -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="inventory_building">
                    Gedung
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all"
                        id="inventory_building" name="inventory_building">
                        <option value="" @selected(!$selectedBuilding)>Pilih Gedung</option>
                        @foreach ($buildingOptions as $value => $label)
                            <option value="{{ $value }}" @selected($selectedBuilding === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <i class="ri-building-4-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">Pilih gedung terlebih dahulu untuk memfilter ruangan.</p>
            </div>

            <!-- Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="room_id">
                    Lokasi Ruangan
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('room_id') border-red-400 @enderror"
                        id="room_id" name="room_id" @disabled(!$selectedBuilding)>
                        <option value="">{{ $selectedBuilding ? 'Tanpa Ruangan' : 'Pilih gedung terlebih dahulu' }}</option>
                        @foreach ($rooms->where('building', $selectedBuilding) as $room)
                            <option value="{{ $room->id }}" @selected((string) $selectedRoomId === (string) $room->id)>
                                {{ $room->code }} | {{ $room->type_label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-map-pin-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                <p id="inventory-room-hint" class="mt-1.5 text-[11px] text-slate-500">
                    {{ $selectedBuilding ? $rooms->where('building', $selectedBuilding)->count().' ruangan tersedia untuk gedung ini. Pilih "Tanpa Ruangan" jika aset tidak ditempatkan di ruangan.' : 'Pilih gedung terlebih dahulu untuk melihat daftar ruangan, atau biarkan kosong untuk "Tanpa Ruangan".' }}
                </p>
                @error('room_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- PIC -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="pic_name">
                    Penanggung Jawab / PIC
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('pic_name') border-red-400 @enderror"
                        id="pic_name" name="pic_name" type="text"
                        placeholder="Nama PIC atau unit penanggung jawab"
                        value="{{ old('pic_name', $formInventory?->pic_name) }}">
                    <i class="ri-user-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('pic_name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kondisi -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Kondisi Aset <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-3 gap-2.5 pt-0.5">
                    <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $conditionValue == 'baik' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="condition" type="radio" value="baik"
                            @checked($conditionValue == 'baik') />
                        <span>Baik</span>
                    </label>

                    <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $conditionValue == 'diperbaiki' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="condition" type="radio" value="diperbaiki"
                            @checked($conditionValue == 'diperbaiki') />
                        <span>Diperbaiki</span>
                    </label>

                    <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $conditionValue == 'rusak' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="condition" type="radio" value="rusak"
                            @checked($conditionValue == 'rusak') />
                        <span>Rusak</span>
                    </label>
                </div>
                @error('condition')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <!-- Section C: Foto Pendukung -->
    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-attachment-2 text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">C. Foto Pendukung</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional</span>
        </div>

        <div class="flex flex-col gap-4" data-image-upload data-image-alt="Foto {{ $formInventory?->name ?? 'aset' }}">
            @if ($isEdit && $formInventory?->image_inventory)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="flex items-center gap-3 min-w-0">
                        <img alt="{{ $formInventory->name }}"
                            class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0"
                            src="{{ asset('storage/' . $formInventory->image_inventory) }}">
                        <div class="flex flex-col min-w-0">
                            <span class="text-[13px] font-semibold text-slate-900 truncate">{{ basename($formInventory->image_inventory) }}</span>
                            <span class="text-[11px] text-slate-500">Foto saat ini • Akan diganti jika upload baru</span>
                        </div>
                    </div>
                </div>
            @endif

            <label class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group @error('image_inventory') border-red-400 @enderror" data-image-dropzone>
                <input accept="image/*" class="hidden" id="imageInventory" name="image_inventory" type="file" data-image-input/>
                <i class="ri-upload-cloud-2-line text-[32px] text-slate-500 group-hover:text-blue-700 transition-colors mb-1.5"></i>
                <p class="text-[13px] font-semibold text-slate-900">
                    Tarik file foto aset ke sini, atau <span class="text-blue-700 hover:underline">pilih berkas</span>
                </p>
                <span class="text-[11px] text-slate-500 mt-1">Mendukung JPG, PNG, atau WEBP (Maksimal 5 MB)</span>
            </label>
            @error('image_inventory')
                <span class="text-[11px] text-red-600 block">{{ $message }}</span>
            @enderror
        </div>
    </section>

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data inventaris telah diverifikasi sebelum disimpan ke basis data kampus.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-inventory') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Data Aset' : 'Simpan Data Aset' }}</span>
            </button>
        </div>
    </div>
</form>

<script type="application/json" id="inventory-form-data">
{!! json_encode([
    'rooms' => $rooms->map(fn ($room) => [
        'id' => $room->id,
        'code' => $room->code,
        'type_label' => $room->type_label,
        'building' => $room->building,
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const rupiahInputs = document.querySelectorAll('.input-rupiah');
        rupiahInputs.forEach(input => {
            input.addEventListener('keyup', function() {
                let value = this.value.replace(/[^0-9]/g, '');
                if (value) {
                    this.value = new Intl.NumberFormat('id-ID').format(value);
                } else {
                    this.value = '';
                }
            });

            input.closest('form').addEventListener('submit', function() {
                input.value = input.value.replace(/\./g, '');
            });
        });

        const conditionRadios = document.querySelectorAll('input[name="condition"]');
        
        if (conditionRadios.length > 0) {
            const updateConditionHighlight = (selectedValue) => {
                conditionRadios.forEach(radio => {
                    const label = radio.closest('label');
                    if (!label) return;

                    if (radio.value === selectedValue) {
                        // Highlight aktif
                        label.classList.remove('border-slate-200', 'bg-white', 'text-slate-900', 'font-medium');
                        label.classList.add('border-blue-600', 'bg-blue-50', 'text-blue-700', 'font-semibold');
                    } else {
                        // Hapus highlight
                        label.classList.remove('border-blue-600', 'bg-blue-50', 'text-blue-700', 'font-semibold');
                        label.classList.add('border-slate-200', 'bg-white', 'text-slate-900', 'font-medium');
                    }
                });
            };

            conditionRadios.forEach(radio => {
                radio.addEventListener('change', function () {
                    if (this.checked) {
                        updateConditionHighlight(this.value);
                    }
                });
            });

            const checkedRadio = document.querySelector('input[name="condition"]:checked');
            if (checkedRadio) {
                updateConditionHighlight(checkedRadio.value);
            }
        }
    });
</script>