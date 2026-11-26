@php
    $formArchive = $archive ?? null;
    $isEdit = (bool) $formArchive;

    // Opsi Tipe Surat
    $typeOptions = [
        'SK' => 'Surat Keputusan (SK)',
        'Usulan' => 'Usulan',
        'Pengadaan' => 'Pengadaan',
        'PCM' => 'PCM',
        'Ujian/Skripsi' => 'Ujian / Skripsi',
        'Legalitas' => 'Legalitas & Perijinan',
    ];
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formArchive"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Surat -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-mail-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Surat</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nomor Surat -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="letterNumber">
                    Nomor Surat <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('letter_number') border-red-400 @enderror"
                        id="letterNumber" name="letter_number" type="text" required
                        placeholder="Contoh: 001/ASTRA/2024"
                        value="{{ old('letter_number', $formArchive?->letter_number) }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('letter_number')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nomor surat sesuai dokumen asli.</span>
                @enderror
            </div>

            <!-- Tanggal Arsip -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="dateArchive">
                    Tanggal Arsip <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('date_archive') border-red-400 @enderror"
                        id="dateArchive" name="date_archive" type="text" data-datepicker required autocomplete="off" placeholder="YYYY-MM-DD"
                        value="{{ old('date_archive', $formArchive?->date_archive?->format('Y-m-d')) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('date_archive')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Tanggal surat diarsipkan.</span>
                @enderror
            </div>

            <!-- Tipe Surat (Full Width) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="letterType">
                    Tipe Surat <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('letter_type') border-red-400 @enderror"
                        id="letterType" name="letter_type" required>
                        <option value="" disabled @selected(!old('letter_type', $formArchive?->letter_type))>Pilih Tipe Surat</option>
                        @foreach ($typeOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('letter_type', $formArchive?->letter_type) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-mail-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('letter_type')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Pilih kategori tipe surat.</span>
                @enderror
            </div>

            <!-- Judul Surat (Full width) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="letterTitle">
                    Judul Surat <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('letter_title') border-red-400 @enderror"
                        id="letterTitle" name="letter_title" type="text" required
                        placeholder="Contoh: Undangan Rapat Koordinasi Sarpras"
                        value="{{ old('letter_title', $formArchive?->letter_title) }}">
                    <i class="ri-file-text-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('letter_title')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Judul atau perihal surat.</span>
                @enderror
            </div>
        </div>
    </section>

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

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data arsip surat telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-archive') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Arsip' : 'Simpan Arsip' }}</span>
            </button>
        </div>
    </div>
</form>