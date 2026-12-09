    <!-- Section A: Informasi Booking -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-calendar-check-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Booking</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Unit -->
            @php
                $canChooseUnit = auth()->user()?->hasPermission('bookings.create')
                    || auth()->user()?->hasPermission('bookings.edit');
                $selectedUnitId = old('unit_id', $formBooking?->unit_id ?? auth()->user()?->unit_id);
            @endphp
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unitName">
                    Unit / Lembaga <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    @if ($canChooseUnit)
                        <select id="unitName" name="unit_id" required data-slim
                            class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('unit_id') field-invalid @enderror">
                            <option value="" disabled @selected(!$selectedUnitId)>Pilih Unit / Lembaga</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" @selected($selectedUnitId == $unit->id)>
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-building-2-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    @else
                        <input
                            class="w-full h-10 pl-9 pr-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[13px] text-slate-900 cursor-not-allowed @error('unit_id') field-invalid @enderror"
                            id="unitName" type="text" disabled
                            value="{{ auth()->user()?->unit?->name ?? '-' }}">
                        <i
                            class="ri-building-2-line text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>

                        {{-- Hidden input untuk kirim unit_id --}}
                        <input type="hidden" name="unit_id"
                            value="{{ old('unit_id', auth()->user()?->unit_id) }}">
                    @endif
                </div>

                @error('unit_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @elseif ($canChooseUnit)
                    <span class="text-[11px] text-slate-500 mt-1 block">Pilih unit yang mengajukan peminjaman.</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Unit mengikuti akun Anda yang sedang login.</span>
                @enderror
            </div>

            <!-- Nama Kegiatan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="activityName">
                    Nama Kegiatan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('activity_name') field-invalid @enderror"
                        id="activityName" name="activity_name" type="text" required minlength="3" maxlength="255"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        placeholder="Contoh: Rapat Kerja BEM FEB"
                        value="{{ old('activity_name', $formBooking?->activity_name) }}">
                    <i
                        class="ri-file-text-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('activity_name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="multiDateInput">
                    Tanggal <span class="text-red-600">*</span>
                </label>

                <div class="relative">
                    <button type="button" id="multiDateInput"
                        data-initial='{{ json_encode(old('dates', $formBooking?->dates ?? [])) }}'
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 flex items-center justify-between gap-3 cursor-pointer focus:outline-none transition-all @error('dates') field-invalid @enderror">
                        <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <span id="multiDateSummary"
                            class="truncate flex-1 text-left text-[13px] text-slate-500">Pilih Tanggal</span>
                        <i class="ri-chevron-down-line text-[18px] text-slate-500"></i>
                    </button>

                    <div id="multiDateCalendar"
                        style="display: none; position: fixed; z-index: 999;"
                        class="bg-white border border-slate-200 rounded-xl shadow-2xl"></div>
                </div>
                <div id="multiDateHidden"></div>
                @php
                    $defaultBag = $errors->getBag('default');
                @endphp
                @foreach ($defaultBag->keys() as $errorKey)
                    @if (str_starts_with((string) $errorKey, 'dates'))
                        @foreach ($defaultBag->get($errorKey) as $message)
                            <span class="text-[11px] text-red-600 block mt-1">{{ $message }}</span>
                        @endforeach
                    @endif
                @endforeach
            </div>

            <!-- Jumlah Peserta -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="participants">
                    Jumlah Peserta <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('participants') field-invalid @enderror"
                        id="participants" name="participants" type="number" min="1" max="1000" step="1" required
                        placeholder="Contoh: 50" value="{{ old('participants', $formBooking?->participants) }}">
                    <i class="ri-group-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('participants')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jam Mulai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="startTime">
                    Jam Mulai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('start_time') field-invalid @enderror"
                        id="startTime" name="start_time" type="text" data-timepicker required autocomplete="off" placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30"
                        value="{{ substr((string) old('start_time', $formBooking?->start_time), 0, 5) }}">
                    <i class="ri-time-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('start_time')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jam Selesai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="endTime">
                    Jam Selesai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('end_time') field-invalid @enderror"
                        id="endTime" name="end_time" type="text" data-timepicker required autocomplete="off" placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30"
                        value="{{ substr((string) old('end_time', $formBooking?->end_time), 0, 5) }}">
                    <i class="ri-time-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('end_time')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <p class="md:col-span-2 text-[11px] text-slate-500 -mt-2">
                Antar peminjaman ruangan yang sama diberi jeda minimal 1 jam untuk persiapan.
            </p>
        </div>
    </section>
