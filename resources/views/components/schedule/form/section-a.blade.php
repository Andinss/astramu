    <!-- Section A: Informasi Jadwal -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-calendar-check-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Jadwal</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Tahun Ajaran -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="academic_period_id">
                    Tahun Ajaran <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select id="academic_period_id" name="academic_period_id" required
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('academic_period_id') field-invalid @enderror">
                        <option value="" disabled @selected(!$selectedPeriod)>Pilih Tahun Ajaran
                        </option>
                        @foreach ($academicPeriods as $periodOption)
                            <option value="{{ $periodOption->id }}" data-semester-type="{{ $periodOption->semester_type }}"
                                @selected($selectedPeriod == $periodOption->id)>
                                {{ $periodOption->name }}{{ $periodOption->is_active ? ' (Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i
                        class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('academic_period_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kode Jadwal (readonly — auto-generate) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code">
                    Kode Jadwal
                </label>
                <div class="relative">
                    <input id="code" name="code" type="text" readonly
                        class="w-full h-10 pl-9 pr-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none transition-all @error('code') field-invalid @enderror"
                        placeholder="Otomatis dibuat oleh sistem"
                        value="{{ old('code', $formSchedule?->code ?? ($generatedCode ?? '')) }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Program Studi -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="prodiName">
                    Program Studi <span class="text-[11px] font-normal text-slate-400">(opsional)</span>
                </label>
                <div class="relative">
                    <select id="prodiName"
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('study_program_id') field-invalid @enderror">
                        <option value="" @selected(!$selectedProdiName)>Pilih Program Studi</option>
                        @foreach ($prodiGroups as $prodiName => $prodiOptions)
                            <option value="{{ $prodiName }}" @selected($selectedProdiName === $prodiName)>
                                {{ $prodiName }}
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-graduation-cap-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i
                        class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('study_program_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Semester (mengikuti tipe tahun ajaran) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="semester">
                    Semester
                </label>
                <div class="relative">
                    <input id="study_program_id" name="study_program_id" type="hidden" value="{{ $selectedProdiId }}">
                    <select id="semester" @disabled(!$selectedProdiName)
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all disabled:bg-slate-50 disabled:text-slate-400">
                        <option value="" @selected(!$selectedSemesterId)>Pilih Semester</option>
                        @foreach ($matchingSemesters as $semesterProdi)
                            <option value="{{ $semesterProdi->id }}" @selected($selectedSemesterId === $semesterProdi->id)>
                                Semester {{ $semesterProdi->semester }}
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-calendar-event-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i
                        class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                <p id="semester-warning" class="text-[11px] text-amber-600 mt-1" hidden></p>
            </div>
        </div>
    </section>
