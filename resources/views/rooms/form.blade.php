@php
    $formRoom = $room ?? null;
    $isEdit = (bool) $formRoom;
    $statusValue = old('is_active', $formRoom?->is_active ?? true);

    // Opsi value dikirim apa adanya dari <select>; backend tidak menentukan prefix kode.
    $buildingOptions = ['A' => 'Gedung Baru', 'B' => 'Gedung Lama'];
    $typeCodeOptions = [
        '1' => 'Ruang Kelas',
        'R' => 'Ruang Rektor',
        '3' => 'Ruang Fakultas',
        '4' => 'Ruang Laboratorium',
    ];
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formRoom"
    enctype="multipart/form-data" data-room-id="{{ $formRoom?->id ?? '' }}">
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

    <!-- Section B: Foto Ruangan -->
    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-image-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Foto Ruangan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional (Maksimal 7 gambar, 5 MB/gambar)</span>
        </div>

        <div
            class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl text-[13px] flex items-start gap-2">
            <i class="ri-information-line text-[18px] mt-0.5"></i>
            <span>Foto akan diunggah bersamaan saat Anda menekan
                <strong>{{ $isEdit ? 'Perbarui Ruangan' : 'Simpan Ruangan' }}</strong>. Menekan
                <strong>Batal</strong> tidak mengubah foto.</span>
        </div>

        @php
            $existingImages = $formRoom?->image_room ?? [];
            if (is_string($existingImages)) {
                $existingImages = json_decode($existingImages, true) ?: [];
            }
            if (!is_array($existingImages)) {
                $existingImages = [];
            }
        @endphp

        <div class="flex flex-col gap-4" data-room-upload data-room-id="{{ $formRoom?->id ?? '' }}"
            data-room-code="{{ $formRoom?->code ?? '' }}" data-room-name="{{ $formRoom?->name ?? '' }}">

            <!-- Upload slots -->
            <div class="relative">
                <div class="splide room-images-upload" id="room-images-upload">
                    <div class="splide__track">
                        <ul class="splide__list">
                            @foreach ($existingImages as $index => $image)
                                <li class="splide__slide">
                                    <div class="relative group border-2 border-dashed border-slate-200 rounded-xl p-4 
                                                bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer
                                                image-upload-slot"
                                        data-index="{{ $index }}" data-existing="1">

                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <img src="{{ asset('storage/' . $image) }}"
                                                alt="Foto ruangan {{ $formRoom?->name }}"
                                                class="w-full h-32 object-cover rounded-lg mb-2">
                                            <span class="text-[12px] text-slate-600">Klik untuk ganti</span>
                                            <input type="file" class="hidden room-image-input" accept="image/*"
                                                data-index="{{ $index }}" data-existing="1"
                                                data-existing-path="{{ $image }}">
                                        </div>
                                    </div>
                                </li>
                            @endforeach

                            @for ($i = count($existingImages); $i < 7; $i++)
                                <li class="splide__slide">
                                    <div class="border-2 border-dashed border-slate-200 rounded-xl p-4
                                                bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer
                                                image-upload-slot"
                                        data-index="{{ $i }}" data-existing="0">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <i class="ri-add-line text-[32px] text-slate-400"></i>
                                            <span class="text-[12px] text-slate-600">Tambah foto</span>
                                            <input type="file" class="hidden room-image-input" accept="image/*"
                                                data-index="{{ $i }}" data-existing="0">
                                        </div>
                                    </div>
                                </li>
                            @endfor
                        </ul>
                    </div>
                </div>
            </div>

            @error('new_images.*')
                <div class="text-[11px] text-red-600 mt-1"><span class="block">{{ $message }}</span></div>
            @enderror

            <div class="text-[11px] text-slate-500 mt-1">
                <p>Maksimal 7 foto. Disimpan dalam folder berdasarkan kode ruangan ({{ $formRoom?->code ?? 'KODE' }}).
                </p>
                <p class="mt-1">Nama file: <code class="bg-slate-100 px-1 rounded">kode_index.extensi</code></p>
            </div>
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
    (() => {
        const building = document.getElementById('building');
        const typeCode = document.getElementById('typeCode');
        const preview = document.getElementById('code-preview');

        if (!building || !typeCode || !preview) return;

        const defaultPlaceholder = 'Pilih gedung dan tipe ruangan';
        let debounceTimer = null;
        let requestController = null;

        const resetPreview = () => {
            clearTimeout(debounceTimer);

            if (requestController) {
                requestController.abort();
                requestController = null;
            }

            preview.value = '';
            preview.placeholder = defaultPlaceholder;
        };

        const requestPreview = () => {
            const buildingValue = building.value;
            const typeValue = typeCode.value;

            // Reset jika salah satu select belum dipilih.
            if (!buildingValue || !typeValue) {
                resetPreview();
                return;
            }

            preview.value = '';
            preview.placeholder = 'Memuat kode...';

            // Debounce 200ms agar tidak memanggil endpoint pada setiap perubahan.
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(async () => {
                if (requestController) requestController.abort();
                requestController = new AbortController();

                const url = new URL(preview.dataset.endpoint, window.location.origin);
                url.searchParams.set('building', buildingValue);
                url.searchParams.set('type_code', typeValue);

                try {
                    const response = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: requestController.signal,
                    });

                    if (!response.ok) throw new Error('Gagal memuat kode');

                    const data = await response.json();
                    preview.value = data.code ?? '';
                    preview.placeholder = defaultPlaceholder;
                } catch (error) {
                    if (error.name === 'AbortError') return;

                    preview.value = '';
                    preview.placeholder = 'Gagal memuat kode';
                }
            }, 200);
        };

        building.addEventListener('change', requestPreview);
        typeCode.addEventListener('change', requestPreview);

        // Setelah validasi gagal: kombinasi sudah dipilih, tetapi preview belum terisi.
        if (building.value && typeCode.value && !preview.value) {
            requestPreview();
        }
    })();
</script>
