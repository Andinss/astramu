@php
    $formSchedule = $schedule ?? null;
    $isEdit = (bool) $formSchedule;

    $selectedPeriod = old('academic_period_id', $formSchedule?->academic_period_id ?? $academicPeriod?->id);
    $selectedDay = old('day_of_week', $formSchedule?->day_of_week);
    $startTime = old('start_time', $formSchedule?->start_time?->format('H:i'));
    $endTime = old('end_time', $formSchedule?->end_time?->format('H:i'));

    $oldProdiId = old('study_program_id');
    $selectedProdi =
        $oldProdiId !== null
            ? $studyPrograms->firstWhere('id', $oldProdiId)
            : $formSchedule?->studyProgram ?? $studyPrograms->firstWhere('code', request('prodi'));

    if ($selectedProdi && !$studyPrograms->contains('id', $selectedProdi->id)) {
        $studyPrograms = $studyPrograms->push($selectedProdi);
    }

    $selectedProdiId = $selectedProdi?->id;
    $selectedProdiName = $selectedProdi?->name;
    $prodiGroups = $studyPrograms->groupBy('name');

    $oldRoomId = old('room_id');
    $selectedRoom = $oldRoomId !== null ? $rooms->firstWhere('id', $oldRoomId) : $formSchedule?->room;

    if ($selectedRoom && !$rooms->contains('id', $selectedRoom->id)) {
        $rooms = $rooms->push($selectedRoom);
    }

    $selectedRoomId = $selectedRoom?->id;
    $selectedBuilding = old('building', $selectedRoom?->building);

    $periodType = $academicPeriod?->semester_type;
    $matchesPeriod = function ($prodi) use ($periodType) {
        $semester = (int) $prodi->semester;

        if (!$periodType || $semester <= 0) {
            return $semester > 0;
        }

        return $periodType === 'even' ? $semester % 2 === 0 : $semester % 2 === 1;
    };

    $matchingSemesters = $selectedProdiName
        ? $prodiGroups->get($selectedProdiName, collect())->filter($matchesPeriod)->values()
        : collect();

    // Pertahankan prodi yang sudah tersimpan walaupun semesternya tidak cocok
    // dengan tipe periode (mis. data lama), supaya tidak hilang saat edit.
    if ($selectedProdi && $selectedProdi->semester && !$matchingSemesters->contains('id', $selectedProdi->id)) {
        $matchingSemesters->push($selectedProdi);
    }

    $selectedSemesterId = $selectedProdiId;
    if (!$matchingSemesters->contains('id', $selectedSemesterId)) {
        $selectedSemesterId = $matchingSemesters->count() === 1 ? $matchingSemesters->first()->id : '';
    }

    $visibleRooms = $selectedBuilding ? $rooms->where('building', $selectedBuilding) : collect();

    $buildingOptions = ['A' => 'Gedung Lama', 'B' => 'Gedung Baru'];

    $backUrl = route(
        'data-schedule',
        array_filter([
            'period' => $formSchedule?->academic_period_id ?? $academicPeriod?->id,
            'prodi' => $formSchedule?->studyProgram?->code ?? request('prodi'),
        ]),
    );
@endphp

<form id="formSchedule" method="POST" action="{{ $action }}"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    @include('components.schedule.form.section-a')
    @include('components.schedule.form.section-b')
    @include('components.schedule.form.section-c')

    @include('components.schedule.form.footer')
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
                'building' => $room->building,
                'chair_total' => (int) $room->chair_total,
            ])->values(),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
