<!-- Section B: Berkas Surat -->
    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-attachment-2 text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Berkas Surat</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional</span>
        </div>

        <div class="flex flex-col gap-4" data-file-upload data-file-alt="Berkas {{ $formArchive?->letter_title ?? 'surat' }}">
            <!-- Preview file lama (edit) -->
            @if ($isEdit && $formArchive?->letter_file)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-red-50 border border-red-200 text-red-600 flex items-center justify-center shrink-0">
                            <i class="ri-file-pdf-2-line text-[20px]"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-[13px] font-semibold text-slate-900 truncate">{{ basename($formArchive->letter_file) }}</span>
                            <span class="text-[11px] text-slate-500">Berkas saat ini • Akan diganti jika upload baru</span>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $formArchive->letter_file) }}" target="_blank"
                        class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg hover:bg-slate-100 transition-colors"
                        title="Lihat Berkas">
                        <i class="ri-external-link-line text-[18px]"></i>
                    </a>
                </div>
            @endif

            <!-- Upload Dropzone -->
            <label
                class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group @error('letter_file') border-red-400 @enderror"
                data-file-dropzone>
                <input accept=".pdf,.doc,.docx" class="hidden" id="letterFile" name="letter_file" type="file"
                    data-file-input />
                <i class="ri-upload-cloud-2-line text-[32px] text-slate-500 group-hover:text-blue-700 transition-colors mb-1.5"></i>
                <p class="text-[13px] font-semibold text-slate-900">
                    Tarik file surat ke sini, atau <span class="text-blue-700 hover:underline">pilih berkas</span>
                </p>
                <span class="text-[11px] text-slate-500 mt-1">Mendukung PDF, DOC, atau DOCX (Maksimal 5 MB)</span>
            </label>
            @error('letter_file')
                <span class="text-[11px] text-red-600 block">{{ $message }}</span>
            @else
                <span class="text-[11px] text-slate-500 block">Kosongkan jika tidak ingin mengubah berkas surat.</span>
            @enderror
        </div>
    </section>
