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

        @php
            $hasNewImageError = collect($errors->keys())->contains(fn ($key) => str_starts_with($key, 'new_images'));
        @endphp

        <div class="flex flex-col gap-4 {{ $hasNewImageError ? 'field-invalid-group' : '' }}" data-room-upload data-room-id="{{ $formRoom?->id ?? '' }}"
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
                                            <input type="file" class="hidden room-image-input" accept="image/png,image/jpeg,image/webp"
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
                                            <input type="file" class="hidden room-image-input" accept="image/png,image/jpeg,image/webp"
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
                <p class="mt-1">Nama file dibuat otomatis oleh sistem (tidak memakai nama asli upload).</p>
            </div>
        </div>
    </section>
