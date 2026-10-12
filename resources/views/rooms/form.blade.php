@php
    $formRoom = $room ?? null;
    $isEdit = (bool) $formRoom;
    $statusValue = old('is_active', $formRoom?->is_active ?? true);
    $selectedFacilities = old('facilities', $formRoom?->facilities?->pluck('id')->toArray() ?? []);
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formRoom"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Ruangan -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-door-open-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Ruangan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kode Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code">
                    Kode Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code') border-red-400 @enderror"
                        id="code" name="code" type="text" required placeholder="Contoh: R-201-A"
                        value="{{ old('code', $formRoom?->code) }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kode unik ruangan, tidak boleh sama dengan ruangan
                        lain.</span>
                @enderror
            </div>

            <!-- Nama Gedung / Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="nameBuilding">
                    Nama Gedung / Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name_building') border-red-400 @enderror"
                        id="nameBuilding" name="name_building" type="text" required
                        placeholder="Contoh: Smart Classroom 201"
                        value="{{ old('name_building', $formRoom?->name_building) }}">
                    <i
                        class="ri-building-2-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name_building')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nama gedung atau ruangan yang akan
                        ditampilkan.</span>
                @enderror
            </div>

            <!-- Lebar Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="width">
                    Lebar Ruangan (m) <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-12 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('width') border-red-400 @enderror"
                        id="width" name="width" type="number" step="0.01" min="0" required
                        placeholder="Contoh: 12.50" value="{{ old('width', $formRoom?->width) }}">
                    <i
                        class="ri-arrow-left-right-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <span
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] text-slate-400 font-medium pointer-events-none">m</span>
                </div>
                @error('width')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Lebar ruangan dalam satuan meter (boleh
                        desimal).</span>
                @enderror
            </div>

            <!-- Tinggi Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="height">
                    Tinggi Ruangan (m) <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-12 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('height') border-red-400 @enderror"
                        id="height" name="height" type="number" step="0.01" min="0" required
                        placeholder="Contoh: 3.75" value="{{ old('height', $formRoom?->height) }}">
                    <i
                        class="ri-arrow-up-down-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <span
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] text-slate-400 font-medium pointer-events-none">m</span>
                </div>
                @error('height')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Tinggi ruangan dalam satuan meter (boleh
                        desimal).</span>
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
                    <i class="ri-armchair-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('chair_total')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Total kursi yang tersedia di dalam ruangan.</span>
                @enderror
            </div>

            <!-- Status Aktif -->
            <div>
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
        </div>
    </section>

    <!-- Section B: Fasilitas Ruangan (CHECKBOX) -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-tools-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Fasilitas Ruangan</h2>
            </div>
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input class="w-4 h-4 accent-blue-600 cursor-pointer" id="checkAllFacilities" type="checkbox">
                <span class="text-[12px] font-semibold text-slate-700">Pilih Semua</span>
            </label>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2">
            @forelse ($facilities as $facility)
                <label
                    class="flex items-center gap-2 px-2.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition-all">
                    <input class="w-3.5 h-3.5 accent-blue-600 cursor-pointer facility-checkbox shrink-0"
                        name="facilities[]" type="checkbox" value="{{ $facility->id }}"
                        @checked(in_array($facility->id, $selectedFacilities)) />
                    <div class="flex flex-col min-w-0">
                        <span class="text-[12px] font-semibold text-slate-900 truncate">{{ $facility->name }}</span>
                        <span class="text-[10px] text-slate-500 truncate">{{ $facility->code }}</span>
                    </div>
                </label>
            @empty
                <div class="col-span-full bg-slate-50 border border-slate-200 rounded-lg p-3 flex items-start gap-2">
                    <i class="ri-information-line text-slate-500 text-[14px] mt-0.5"></i>
                    <div class="text-[11px] text-slate-600 leading-relaxed">
                        Belum ada data fasilitas. <a href="{{ route('facility.create') }}"
                            class="text-blue-700 hover:underline font-semibold">Tambahkan fasilitas</a> terlebih
                        dahulu.
                    </div>
                </div>
            @endforelse
        </div>

        @error('facilities')
            <span class="text-[11px] text-red-600 block">{{ $message }}</span>
        @else
            <span class="text-[11px] text-slate-500 block">Centang fasilitas yang tersedia di ruangan ini
                (opsional).</span>
        @enderror
    </section>

    <!-- Section C: Foto Ruangan -->
    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-image-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">C. Foto Ruangan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional</span>
        </div>

        <div class="flex flex-col gap-4" data-image-upload
            data-image-alt="Foto {{ $formRoom?->name_building ?? 'ruangan' }}">
            <!-- Preview foto lama (edit) -->
            @if ($isEdit && $formRoom?->image_room)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="flex items-center gap-3 min-w-0">
                        <img alt="{{ $formRoom->name_building }}"
                            class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0"
                            src="{{ asset('storage/' . $formRoom->image_room) }}">
                        <div class="flex flex-col min-w-0">
                            <span
                                class="text-[13px] font-semibold text-slate-900 truncate">{{ basename($formRoom->image_room) }}</span>
                            <span class="text-[11px] text-slate-500">Foto saat ini • Akan diganti jika upload
                                baru</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Upload Dropzone -->
            <label
                class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group @error('image_room') border-red-400 @enderror"
                data-image-dropzone>
                <input accept="image/*" class="hidden" id="imageRoom" name="image_room" type="file"
                    data-image-input />
                <i
                    class="ri-upload-cloud-2-line text-[32px] text-slate-500 group-hover:text-blue-700 transition-colors mb-1.5"></i>
                <p class="text-[13px] font-semibold text-slate-900">
                    Tarik file foto ruangan ke sini, atau <span class="text-blue-700 hover:underline">pilih
                        berkas</span>
                </p>
                <span class="text-[11px] text-slate-500 mt-1">Mendukung JPG, PNG, atau WEBP (Maksimal 5 MB)</span>
            </label>
            @error('image_room')
                <span class="text-[11px] text-red-600 block">{{ $message }}</span>
            @else
                <span class="text-[11px] text-slate-500 block">Kosongkan jika tidak ingin mengubah foto ruangan.</span>
            @enderror
        </div>
    </section>

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data ruangan telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-room') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Ruangan' : 'Simpan Ruangan' }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    // Checkbox "Pilih Semua" fasilitas
    const checkAll = document.getElementById('checkAllFacilities');
    const facilityCheckboxes = document.querySelectorAll('.facility-checkbox');

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            facilityCheckboxes.forEach(cb => cb.checked = this.checked);
        });

        // Sync: kalau semua dicentang manual, "Pilih Semua" ikut tercentang
        facilityCheckboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const total = facilityCheckboxes.length;
                const checked = document.querySelectorAll('.facility-checkbox:checked').length;
                checkAll.checked = total === checked;
            });
        });
    }
</script>
