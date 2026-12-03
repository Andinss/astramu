@php
    $semesterFilter = $semesterFilter ?? null;
    $periodSemesterType = $academicPeriod?->semester_type;
    $prodiSemesters = collect();

    if ($prodiFilter) {
        $prodiSemesters = $studyPrograms
            ->filter(fn ($prodi) => $prodi->name === $prodiFilter->name)
            ->pluck('semester')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($periodSemesterType === 'odd') {
            $prodiSemesters = $prodiSemesters->filter(fn ($semester) => (int) $semester % 2 === 1)->values();
        } elseif ($periodSemesterType === 'even') {
            $prodiSemesters = $prodiSemesters->filter(fn ($semester) => (int) $semester % 2 === 0)->values();
        }
    }
@endphp

        <!-- Kalender Jadwal Kuliah -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6">
            <div class="flex flex-col gap-3 px-5 py-4 border-b border-slate-100 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col">
                <span class="text-sm font-semibold text-slate-900">Kalender Jadwal Kuliah</span>
                <span class="text-xs text-slate-500" id="calendar-summary">
                    <span data-summary="period">{{ $academicPeriod?->name ?? 'Belum ada tahun ajaran' }}</span>
                    <span data-summary="active"
                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 ms-1"
                        @if (!($academicPeriod && $activePeriod && $academicPeriod->id === $activePeriod->id)) hidden @endif>Aktif</span>
                    <span data-summary="prodi-line" @if (!$prodiFilter) hidden @endif>&middot; Program Studi
                        <span data-summary="prodi">{{ $prodiFilter?->name }}</span></span>
                    <span data-summary="semester-line" @if (!$semesterFilter) hidden @endif>&middot; Semester
                        <span data-summary="semester">{{ $semesterFilter }}</span></span>
                    <span data-summary="count">&middot; {{ $schedules->count() }} jadwal</span>
                </span>
            </div>

            <!-- Filter kalender: tanpa reload, dibaca langsung oleh
                 schedule-calendar.js (kalender di-refetch via axios). -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <label for="period" class="text-xs font-medium text-slate-500 shrink-0">Tahun Ajaran</label>
                    <div class="relative">
                        <select id="period" name="period" data-slim data-calendar-filter="period"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            @forelse ($academicPeriods as $periodOption)
                                <option value="{{ $periodOption->id }}" data-label="{{ $periodOption->name }}"
                                    data-active="{{ $periodOption->is_active ? 1 : 0 }}"
                                    data-semester-type="{{ $periodOption->semester_type }}"
                                    @selected($academicPeriod?->id === $periodOption->id)>
                                   {{ $periodOption->name }}{{ $periodOption->is_active ? ' (Aktif)' : '' }} | {{ $periodOption->semester_type === 'odd' ? 'Ganjil' : 'Genap' }}
                                </option>
                            @empty
                                <option value="" disabled selected>Belum ada tahun ajaran</option>
                            @endforelse
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <label for="prodi" class="text-xs font-medium text-slate-500 shrink-0">Program Studi</label>
                    <div class="relative">
                        <select id="prodi" name="prodi" data-slim data-calendar-filter="prodi"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" @selected(!$prodiFilter)>Semua Program Studi</option>
                            @foreach ($studyPrograms->unique('name') as $prodiOption)
                                <option value="{{ $prodiOption->name }}" data-label="{{ $prodiOption->name }}"
                                    @selected($prodiFilter?->name === $prodiOption->name)>
                                    {{ $prodiOption->name }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <label for="semester" class="text-xs font-medium text-slate-500 shrink-0">Semester</label>
                    <div class="relative">
                        <select id="semester" name="semester" data-slim data-calendar-filter="semester"
                            @disabled(!$prodiFilter)
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" @selected(!$semesterFilter)>Semua Semester</option>
                            @foreach ($prodiSemesters as $semesterOption)
                                <option value="{{ $semesterOption }}"
                                    @selected((int) $semesterFilter === (int) $semesterOption)>Semester {{ $semesterOption }}</option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4 relative calendar-scroll-x">
            <div id="calendar-loading" class="hidden absolute inset-x-0 top-6 z-20 flex justify-center pointer-events-none">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-white border border-slate-200 px-3.5 py-1.5 text-xs font-medium text-slate-600 shadow-sm">
                    <svg class="animate-spin h-3.5 w-3.5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V4a10 10 0 00-10 10h2z"></path>
                    </svg>
                    Memuat jadwal…
                </span>
            </div>

            <div id="booking-calendar" data-url="{{ route('schedule.list') }}" data-period="{{ $academicPeriod?->id }}"
                data-prodi="{{ $prodiFilter?->name }}" data-slot-min="{{ $slotMinTime }}"
                data-slot-max="{{ $slotMaxTime }}"></div>
        </div>
    </div>

<script type="application/json" id="calendar-prodi-data">
{!! json_encode($studyPrograms->map(fn ($prodi) => [
        'name' => $prodi->name,
        'code' => $prodi->code,
        'semester' => $prodi->semester !== null ? (int) $prodi->semester : null,
    ])->values(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
