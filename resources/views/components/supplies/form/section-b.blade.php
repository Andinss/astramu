    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-image-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Foto Barang</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional</span>
        </div>

        <div class="flex flex-col gap-4" data-image-upload data-image-alt="Foto {{ $formSupply?->name ?? 'barang' }}">
            @if ($isEdit && $formSupply?->image_supply)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="flex items-center gap-3 min-w-0">
                        <img alt="{{ $formSupply->name }}"
                            class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0"
                            src="{{ Str::startsWith($formSupply->image_supply, 'http') ? $formSupply->image_supply : asset('storage/' . $formSupply->image_supply) }}">
                        <div class="flex flex-col min-w-0">
                            <span class="text-[13px] font-semibold text-slate-900 truncate">{{ basename($formSupply->image_supply) }}</span>
                            <span class="text-[11px] text-slate-500">Foto saat ini • Akan diganti jika upload baru</span>
                        </div>
                    </div>
                </div>
            @endif

            <label class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group @error('image_supply') border-red-400 @enderror" data-image-dropzone>
                <input accept="image/*" class="hidden" id="imageSupply" name="image_supply" type="file" data-image-input/>
                <i class="ri-upload-cloud-2-line text-[32px] text-slate-500 group-hover:text-blue-700 transition-colors mb-1.5"></i>
                <p class="text-[13px] font-semibold text-slate-900">
                    Tarik file foto barang ke sini, atau <span class="text-blue-700 hover:underline">pilih berkas</span>
                </p>
                <span class="text-[11px] text-slate-500 mt-1">Mendukung JPG, PNG, atau WEBP (Maksimal 5 MB)</span>
            </label>
            @error('image_supply')
                <span class="text-[11px] text-red-600 block">{{ $message }}</span>
            @else
                <span class="text-[11px] text-slate-500 block">Kosongkan jika tidak ingin mengubah foto barang.</span>
            @enderror
        </div>
    </section>
