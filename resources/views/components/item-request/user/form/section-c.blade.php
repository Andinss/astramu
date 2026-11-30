    <!-- Section C: Jadwal & Prioritas -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-calendar-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">C. Jadwal &amp; Prioritas</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Date Request -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="dateRequest">
                    Tanggal Pengajuan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('date_request') border-red-400 @enderror"
                        id="dateRequest" name="date_request" type="text" data-datepicker required autocomplete="off" placeholder="YYYY-MM-DD"
                        value="{{ old('date_request', $formRequest?->date_request?->format('Y-m-d')) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('date_request')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Date Retrieved -->
            <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="urgencyLevel">
                    Tingkat Urgensi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('urgency_level') border-red-400 @enderror"
                        id="urgencyLevel" name="urgency_level" required>
                        <option value="" disabled @selected(!old('urgency_level', $formRequest?->urgency_level))>Pilih Tingkat Urgensi</option>
                        @foreach ($urgencyOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('urgency_level', $formRequest?->urgency_level) == $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-alarm-warning-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('urgency_level')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

      
        </div>
    </section>
