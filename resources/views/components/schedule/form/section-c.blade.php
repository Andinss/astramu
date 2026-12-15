    <!-- Section C: Detail Perkuliahan -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-book-open-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">C. Detail Perkuliahan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Mata Kuliah / Kegiatan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="course">
                    Mata Kuliah / Kegiatan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input id="course" name="course" type="text" required minlength="1" maxlength="150"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        value="{{ old('course', $formSchedule?->course) }}" placeholder="Contoh: Basis Data"
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('course') field-invalid @enderror" />
                    <i
                        class="ri-book-open-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('course')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Dosen Pengampu -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="lecturer">
                    Dosen Pengampu <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input id="lecturer" name="lecturer" type="text" required minlength="2" maxlength="150"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        value="{{ old('lecturer', $formSchedule?->lecturer) }}"
                        placeholder="Contoh: Dr. Andi Nugroho, S.Kom., M.T."
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('lecturer') field-invalid @enderror" />
                    <i
                        class="ri-user-star-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('lecturer')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Hari -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="day_of_week">
                    Hari <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select id="day_of_week" name="day_of_week" required
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('day_of_week') field-invalid @enderror">
                        <option value="" disabled @selected(!$selectedDay)>Pilih Hari</option>
                        @foreach (\App\Models\Schedule::DAYS as $dayOption)
                            <option value="{{ $dayOption }}" @selected($selectedDay === $dayOption)>
                                {{ ucfirst($dayOption) }}
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-calendar-2-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i
                        class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('day_of_week')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jumlah Mahasiswa -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="number_of_students">
                    Jumlah Mahasiswa <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input id="number_of_students" name="number_of_students" type="number" min="1" max="10000" step="1" required
                        placeholder="Contoh: 40"
                        value="{{ old('number_of_students', $formSchedule?->number_of_students) }}"
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('number_of_students') field-invalid @enderror" />
                    <i
                        class="ri-group-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                <p id="student-capacity-warning" class="text-[11px] text-red-600 mt-1" hidden></p>
                @error('number_of_students')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jam Mulai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="start_time">
                    Jam Mulai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input id="start_time" name="start_time" type="text" data-timepicker required autocomplete="off"
                        placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]"
                        title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30" value="{{ $startTime }}"
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('start_time') field-invalid @enderror" />
                    <i
                        class="ri-time-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('start_time')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jam Selesai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="end_time">
                    Jam Selesai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input id="end_time" name="end_time" type="text" data-timepicker required autocomplete="off"
                        placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]"
                        title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30" value="{{ $endTime }}"
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('end_time') field-invalid @enderror" />
                    <i
                        class="ri-time-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('end_time')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>
