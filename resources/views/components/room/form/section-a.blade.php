 <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-door-open-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Ruangan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nama Ruangan -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="name">
                    Nama Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                        id="name" name="name" type="text" required placeholder="Contoh: Smart Classroom 201"
                        value="{{ old('name', $formRoom?->name) }}">
                    <i
                        class="ri-building-2-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nama ruangan yang akan ditampilkan.</span>
                @enderror
            </div>

            <!-- Gedung -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="building">
                    Gedung <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-12 pr-10 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('building') border-red-400 @enderror"
                        id="building" name="building" required>
                        <option value="" disabled @selected(!old('building', $formRoom?->building))>Pilih Gedung</option>
                        @foreach ($buildingOptions as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('building', $formRoom?->building) === (string) $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-building-4-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('building')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Pilih gedung, mis. A (Gedung Baru) atau B (Gedung
                        Lama).</span>
                @enderror
            </div>

            <!-- Tipe Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="typeCode">
                    Tipe Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-12 pr-10 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('type_code') border-red-400 @enderror"
                        id="typeCode" name="type_code" required>
                        <option value="" disabled @selected(!old('type_code', $formRoom?->type_code))>Pilih Tipe</option>
                        @foreach ($typeCodeOptions as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('type_code', $formRoom?->type_code) === (string) $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-layout-grid-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('type_code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Menentukan bagian kedua pada kode ruangan.</span>
                @enderror
            </div>
            <!-- Pratinjau Kode Ruangan -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code-preview">
                    Kode Ruangan
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[13px]  font-semibold text-slate-900 placeholder:font-sans placeholder:font-normal placeholder:text-slate-400 focus:outline-none transition-all @error('code') border-red-400 @enderror"
                        id="code-preview" name="code_preview" type="text" readonly
                        placeholder="Pilih gedung dan tipe ruangan" data-endpoint="{{ route('rooms.preview-code') }}"
                        value="{{ old('code_preview', $formRoom?->code) }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Dibuat otomatis: gedung + tipe + nomor urut
                        (contoh: A201).</span>
                @enderror
            </div>

            <!-- Status Aktif -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Status Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == 1 ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="1"
                            @checked($statusValue == 1) />
                        <span>Aktif</span>
                    </label>
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == 0 ? 'border-slate-400 bg-slate-100 text-slate-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="0"
                            @checked($statusValue == 0) />
                        <span>Nonaktif</span>
                    </label>
                </div>
                @error('is_active')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Ruangan nonaktif tidak muncul di pilihan
                        peminjaman.</span>
                @enderror
            </div>

            <!-- Panjang Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="length">
                    Panjang Ruangan (m)
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-12 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('length') border-red-400 @enderror"
                        id="length" name="length" type="number" step="0.01" min="0"
                        placeholder="Contoh: 8.50" value="{{ old('length', $formRoom?->length) }}">
                    <i class="ri-ruler-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <span
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] text-slate-400 font-medium pointer-events-none">m</span>
                </div>
                @error('length')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Panjang ruangan dalam satuan meter
                        (opsional).</span>
                @enderror
            </div>

            <!-- Lebar Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="width">
                    Lebar Ruangan (m)
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-12 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('width') border-red-400 @enderror"
                        id="width" name="width" type="number" step="0.01" min="0"
                        placeholder="Contoh: 12.50" value="{{ old('width', $formRoom?->width) }}">
                    <i
                        class="ri-arrow-left-right-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <span
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] text-slate-400 font-medium pointer-events-none">m</span>
                </div>
                @error('width')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Lebar ruangan dalam satuan meter (opsional).</span>
                @enderror
            </div>

            <!-- Tinggi Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="height">
                    Tinggi Ruangan (m)
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-12 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('height') border-red-400 @enderror"
                        id="height" name="height" type="number" step="0.01" min="0"
                        placeholder="Contoh: 3.75" value="{{ old('height', $formRoom?->height) }}">
                    <i
                        class="ri-arrow-up-down-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <span
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] text-slate-400 font-medium pointer-events-none">m</span>
                </div>
                @error('height')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Tinggi ruangan dalam satuan meter
                        (opsional).</span>
                @enderror
            </div>

            <!-- Jumlah Kursi -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="chairTotal">
                    Jumlah Kursi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('chair_total') border-red-400 @enderror"
                        id="chairTotal" name="chair_total" type="number" step="1" min="0" required
                        placeholder="Contoh: 40" value="{{ old('chair_total', $formRoom?->chair_total ?? 0) }}">
                    <i
                        class="ri-armchair-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('chair_total')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Total kursi yang tersedia di dalam ruangan.</span>
                @enderror
            </div>
        </div>
    </section>
