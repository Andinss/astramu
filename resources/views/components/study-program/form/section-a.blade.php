<!-- Section A: Informasi Program Studi -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-book-open-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Program Studi</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nama Prodi -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="namaProdi">
                    Nama Program Studi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') field-invalid @enderror"
                        id="namaProdi" name="name" type="text" required minlength="2" maxlength="150"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        placeholder="Contoh: Teknik Informatika"
                        value="{{ old('name', $formStudyProgram?->name) }}">
                    <i class="ri-graduation-cap-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kode Prodi -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kodeProdi">
                    Kode Program Studi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code') field-invalid @enderror"
                        id="kodeProdi" name="code" type="text" required minlength="2" maxlength="50"
                        pattern="[A-Za-z0-9._/-]{2,50}"
                        placeholder="Contoh: TI-01"
                        value="{{ old('code', $formStudyProgram?->code) }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Semester -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="semester">
                    Semester <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('semester') field-invalid @enderror"
                        id="semester" name="semester" required>
                        <option value="" disabled @selected(!old('semester', $formStudyProgram?->semester))>Pilih Semester</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" @selected(old('semester', $formStudyProgram?->semester) == $i)>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                    <i class="ri-calendar-event-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line text-[18px] text-slate-500 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('semester')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Unit (Fakultas / Lembaga) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unitId">
                    Unit / Fakultas <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('unit_id') field-invalid @enderror"
                        id="unitId" name="unit_id" required>
                        <option value="" disabled @selected(!old('unit_id', $formStudyProgram?->unit_id))>Pilih Unit</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}"
                                @selected(old('unit_id', $formStudyProgram?->unit_id) == $unit->id)>
                                {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-building-2-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('unit_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Status Aktif -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Status Program Studi <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2.5 pt-0.5 @error('is_active') field-invalid-group @enderror">
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == '1' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="1"
                            @checked($statusValue == '1') />
                        <span>Aktif</span>
                    </label>
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == '0' ? 'border-slate-400 bg-slate-100 text-slate-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="0"
                            @checked($statusValue == '0') />
                        <span>Nonaktif</span>
                    </label>
                </div>
                @error('is_active')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>