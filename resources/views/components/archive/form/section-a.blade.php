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
