@php
    $formSchedule = $schedule ?? null;
    $isEdit = (bool) $formSchedule;

    $selectedPeriod = old('academic_period_id', $formSchedule?->academic_period_id ?? $academicPeriod?->id);
    $selectedDay = old('day_of_week', $formSchedule?->day_of_week);
    $startTime = old('start_time', $formSchedule?->start_time?->format('H:i'));
    $endTime = old('end_time', $formSchedule?->end_time?->format('H:i'));

    $oldProdiId = old('study_program_id');
    $selectedProdi = $oldProdiId !== null
        ? $studyPrograms->firstWhere('id', $oldProdiId)
        : ($formSchedule?->studyProgram ?? $studyPrograms->firstWhere('code', request('prodi')));

    if ($selectedProdi && ! $studyPrograms->contains('id', $selectedProdi->id)) {
        $studyPrograms = $studyPrograms->push($selectedProdi);
    }

    $selectedProdiId = $selectedProdi?->id;
    $selectedProdiName = $selectedProdi?->name;
    $prodiGroups = $studyPrograms->groupBy('name');

    $oldRoomId = old('room_id');
    $selectedRoom = $oldRoomId !== null
        ? $rooms->firstWhere('id', $oldRoomId)
        : $formSchedule?->room;

    if ($selectedRoom && ! $rooms->contains('id', $selectedRoom->id)) {
        $rooms = $rooms->push($selectedRoom);
    }

    $selectedRoomId = $selectedRoom?->id;
    $selectedBuilding = old('building', $selectedRoom?->building);

    $periodType = $academicPeriod?->semester_type;
    $matchesPeriod = function ($prodi) use ($periodType) {
        $semester = (int) $prodi->semester;

        if (! $periodType || $semester <= 0) {
            return $semester > 0;
        }

        return $periodType === 'even' ? $semester % 2 === 0 : $semester % 2 === 1;
    };

    $matchingSemesters = $selectedProdiName
        ? $prodiGroups->get($selectedProdiName, collect())->filter($matchesPeriod)->values()
        : collect();

    // Pertahankan prodi yang sudah tersimpan walaupun semesternya tidak cocok
    // dengan tipe periode (mis. data lama), supaya tidak hilang saat edit.
    if ($selectedProdi && $selectedProdi->semester && ! $matchingSemesters->contains('id', $selectedProdi->id)) {
        $matchingSemesters->push($selectedProdi);
    }

    $selectedSemesterId = $selectedProdiId;
    if (! $matchingSemesters->contains('id', $selectedSemesterId)) {
        $selectedSemesterId = $matchingSemesters->count() === 1 ? $matchingSemesters->first()->id : '';
    }

    $visibleRooms = $selectedBuilding
        ? $rooms->where('building', $selectedBuilding)
        : collect();

    $buildingOptions = ['A' => 'Gedung Baru', 'B' => 'Gedung Lama'];

    $backUrl = route(
        'data-schedule',
        array_filter([
            'period' => $formSchedule?->academic_period_id ?? $academicPeriod?->id,
            'prodi' => $formSchedule?->studyProgram?->code ?? request('prodi'),
        ]),
    );
@endphp

<form id="formSchedule" method="POST" action="{{ $action }}" class="bg-white rounded-xl border border-slate-200 shadow-sm">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <div class="px-5 py-4 border-b border-slate-100">
        <span class="text-sm font-semibold text-slate-900">
            {{ $isEdit ? 'Ubah Jadwal Kuliah' : 'Tambah Jadwal Kuliah' }}
        </span>
        <span class="block text-xs text-slate-500 mt-0.5">Jadwal tampil berulang setiap minggu pada tahun
            ajaran terpilih, dan langsung muncul di kalender Peminjaman. Ruangan dengan hari & jam yang
            tabrakan akan ditolak.</span>
    </div>

    <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Kode Jadwal (readonly — auto-generate) -->
        <div class="flex flex-col gap-1.5">
            <label for="code" class="text-xs font-semibold text-slate-600">
                Kode Jadwal
            </label>
            <div class="relative">
                <input id="code" name="code" type="text" readonly
                    class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none transition-all"
                    placeholder="Otomatis dibuat oleh sistem"
                    value="{{ old('code', $formSchedule?->code ?? ($generatedCode ?? '')) }}">
                <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
            </div>
            @error('code')
                <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
            @else
                <span class="text-[11px] text-slate-500 mt-1 block">Kode dibuat otomatis oleh sistem.</span>
            @enderror
        </div>

        <!-- Tahun Ajaran -->
        <div class="flex flex-col gap-1.5">
            <label for="academic_period_id" class="text-xs font-semibold text-slate-600">
                Tahun Ajaran <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select id="academic_period_id" name="academic_period_id" required
                    class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('academic_period_id') border-red-400 @enderror">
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
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Program Studi -->
        <div class="flex flex-col gap-1.5">
            <label for="prodiName" class="text-xs font-semibold text-slate-600">
                Program Studi <span class="text-[11px] font-normal text-slate-400">(opsional)</span>
            </label>
            <div class="relative">
                <select id="prodiName"
                    class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('study_program_id') border-red-400 @enderror">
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
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Semester (mengikuti tipe tahun ajaran) -->
        <div class="flex flex-col gap-1.5">
            <label for="semester" class="text-xs font-semibold text-slate-600">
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
            <p id="semester-warning" class="text-[11px] text-amber-600" hidden></p>
        </div>

        <!-- Gedung -->
        <div class="flex flex-col gap-1.5">
            <label for="building" class="text-xs font-semibold text-slate-600">
                Gedung <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select id="building" name="building" required
                    class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('building') border-red-400 @enderror">
                    <option value="" @selected(!$selectedBuilding)>Pilih Gedung</option>
                    @foreach ($buildingOptions as $buildingValue => $buildingLabel)
                        <option value="{{ $buildingValue }}" @selected((string) $selectedBuilding === (string) $buildingValue)>
                            {{ $buildingLabel }} ({{ $buildingValue }})
                        </option>
                    @endforeach
                </select>
                <i
                    class="ri-building-4-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <i
                    class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
            </div>
            @error('building')
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Kelas / Ruangan -->
        <div class="flex flex-col gap-1.5">
            <label for="room_id" class="text-xs font-semibold text-slate-600">
                Kelas / Ruangan <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select id="room_id" name="room_id" required @disabled(!$selectedBuilding)
                    class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all disabled:bg-slate-50 disabled:text-slate-400 @error('room_id') border-red-400 @enderror">
                    <option value="" disabled @selected(!$selectedRoomId)>
                        {{ $selectedBuilding ? 'Pilih Kelas / Ruangan' : 'Pilih gedung terlebih dahulu' }}
                    </option>
                    @foreach ($visibleRooms as $room)
                        <option value="{{ $room->id }}" @selected($selectedRoomId === $room->id)>
                            {{ $room->code }} | {{ $room->name }}
                        </option>
                    @endforeach
                </select>
                <i
                    class="ri-door-open-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <i
                    class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
            </div>
            @error('room_id')
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
            <p id="room-hint" class="text-[11px] text-slate-500">
                {{ $selectedBuilding ? $visibleRooms->count().' ruangan tersedia untuk gedung ini.' : 'Pilih gedung terlebih dahulu untuk melihat daftar ruangan.' }}
            </p>
        </div>
        <!-- Mata Kuliah / Kegiatan -->
        <div class="flex flex-col gap-1.5">
            <label for="course" class="text-xs font-semibold text-slate-600">
                Mata Kuliah / Kegiatan <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <input id="course" name="course" type="text" required maxlength="255"
                    value="{{ old('course', $formSchedule?->course) }}" placeholder="Contoh: Basis Data"
                    class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('course') border-red-400 @enderror" />
                <i
                    class="ri-book-open-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
            @error('course')
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Dosen Pengampu -->
        <div class="flex flex-col gap-1.5">
            <label for="lecturer" class="text-xs font-semibold text-slate-600">
                Dosen Pengampu <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <input id="lecturer" name="lecturer" type="text" required maxlength="255"
                    value="{{ old('lecturer', $formSchedule?->lecturer) }}"
                    placeholder="Contoh: Dr. Andi Nugroho, S.Kom., M.T."
                    class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('lecturer') border-red-400 @enderror" />
                <i
                    class="ri-user-star-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
            @error('lecturer')
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Hari -->
        <div class="flex flex-col gap-1.5">
            <label for="day_of_week" class="text-xs font-semibold text-slate-600">
                Hari <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select id="day_of_week" name="day_of_week" required
                    class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('day_of_week') border-red-400 @enderror">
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
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Jam Mulai -->
        <div class="flex flex-col gap-1.5">
            <label for="start_time" class="text-xs font-semibold text-slate-600">
                Jam Mulai <span class="text-red-500">*</span>
            </label>
            <input id="start_time" name="start_time" type="text" data-timepicker required autocomplete="off" placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30"
                value="{{ $startTime }}"
                class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('start_time') border-red-400 @enderror" />
            @error('start_time')
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Jam Selesai -->
        <div class="flex flex-col gap-1.5">
            <label for="end_time" class="text-xs font-semibold text-slate-600">
                Jam Selesai <span class="text-red-500">*</span>
            </label>
            <input id="end_time" name="end_time" type="text" data-timepicker required autocomplete="off" placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30"
                value="{{ $endTime }}"
                class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('end_time') border-red-400 @enderror" />
            @error('end_time')
                <span class="text-[11px] text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <!-- Footer -->
        <div
            class="sm:col-span-2 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100 mt-1">
            <a href="{{ $backUrl }}"
                class="inline-flex items-center justify-center gap-2 px-5 h-10 rounded-xl text-[13px] font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-all">

                Batal
            </a>
            <button type="submit"
                class="btn-loading inline-flex items-center justify-center gap-2 px-6 h-10 rounded-xl text-[13px] font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all active:scale-[0.99]">
                <i class="ri-save-3-line text-[18px] text-[#facc15]"></i>
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
            </button>
        </div>
    </div>
</form>

<script type="application/json" id="schedule-form-data">
    {!! json_encode([
            'studyPrograms' => $studyPrograms->map(fn ($prodi) => [
                'id' => $prodi->id,
                'name' => $prodi->name,
                'code' => $prodi->code,
                'semester' => $prodi->semester !== null ? (int) $prodi->semester : null,
            ])->values(),
            'rooms' => $rooms->map(fn ($room) => [
                'id' => $room->id,
                'code' => $room->code,
                'name' => $room->name,
                'building' => $room->building,
            ])->values(),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
