@extends('layouts.layout')
@section('title', 'AstraMU | Jadwal')
@section('content')
    <x-page-header title="Jadwal"
        description="Kelola jadwal kuliah per tahun ajaran: program studi, mata kuliah, dosen, kelas, hari, dan jam pelaksanaan."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Jadwal', 'url']]">
        @php
            $canExportSchedule = auth()->user()?->hasPermission('schedule.export');
            $canImportSchedule = auth()->user()?->hasPermission('schedule.import');
            $canCreateSchedule = auth()->user()?->hasPermission('schedule.create');
        @endphp
        @if ($canExportSchedule || $canImportSchedule || $canCreateSchedule)

            <div class="flex-item-center gap-2">
                @if ($canExportSchedule || $canImportSchedule)
                    <button type="button" data-modal-open="modal-schedule"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                        <i class="ri-upload-cloud-2-line text-[18px]"></i>
                        <span>Export / Import</span>
                    </button>
                @endif
                @if ($canCreateSchedule)
                    <a href="{{ route('schedule.create', array_filter(['period' => $academicPeriod?->id, 'prodi' => $prodiFilter?->code])) }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]">
                        <i class="ri-add-line text-[18px] text-[#facc15]"></i>
                        <span>Tambah Jadwal</span>
                    </a>
                @endif
            </div>
        @endif
    </x-page-header>

    <!-- Stat Cards -->
    @php
        $periodSchedules = $schedules->where('academic_period_id', $academicPeriod?->id);
        $totalJadwal = $periodSchedules->count();
        $totalProdi = $periodSchedules->pluck('study_program_id')->filter()->unique()->count();
        $totalRuangan = $periodSchedules->pluck('room_id')->unique()->count();
        $totalDosen = $periodSchedules->pluck('lecturer')->filter()->unique()->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Jadwal -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Jadwal</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalJadwal }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-calendar-todo-line text-[14px]"></i>Jadwal aktif
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-calendar-todo-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Program Studi -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Program Studi</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $totalProdi }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-graduation-cap-line text-[14px]"></i>Prodi terlibat
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-graduation-cap-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Ruangan Terpakai -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Ruangan Terpakai</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $totalRuangan }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-door-line text-[14px]"></i>Kelas digunakan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-door-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Total Dosen -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Dosen</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $totalDosen }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-user-voice-line text-[14px]"></i>Dosen mengajar
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-user-voice-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <div data-table-filters class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <div class="relative">
                <select id="period" name="period" data-slim data-table-filter="period"
                    class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    @forelse ($academicPeriods as $periodOption)
                        <option value="{{ $periodOption->id }}" @selected($academicPeriod?->id === $periodOption->id)>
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
            <div class="relative">
                <select id="prodi" name="prodi" data-slim data-table-filter="prodi"
                    class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    <option value="" @selected(!$prodiFilter)>Semua Program Studi</option>
                    @foreach ($studyPrograms as $prodiOption)
                        <option value="{{ $prodiOption->code }}" @selected($prodiFilter?->code === $prodiOption->code)>
                            {{ $prodiOption->name }} | {{ $prodiOption->semester }}
                        </option>
                    @endforeach
                </select>
                <i
                    class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
            </div>
        </div>
    </div>

    <table data-table data-search-placeholder="Cari mata kuliah, program studi, dosen, ruangan ..." data-label="data-jadwal"
        data-total-label="Jadwal" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">Hari</th>
                <th class="py-3.5 px-5">Jam</th>
                <th class="py-3.5 px-5">Mata Kuliah</th>
                <th class="py-3.5 px-5">Program Studi</th>
                <th class="py-3.5 px-5">Dosen</th>
                <th class="py-3.5 px-5">Kelas / Ruangan</th>
                <th class="py-3.5 px-5 text-right w-20">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @foreach ($schedules as $schedule)
                @php($dayColor = \App\Models\Schedule::DAY_COLORS[$schedule->day_of_week] ?? ['bg' => '#eff6ff', 'fg' => '#1e40af', 'border' => '#2563eb'])
                @php($prodiColor = \App\Models\Schedule::prodiColor($schedule->study_program_id))
                <tr class="hover:bg-slate-50/60 transition-colors" data-filter-period="{{ $schedule->academic_period_id }}"
                    data-filter-prodi="{{ $schedule->studyProgram?->code }}"
                    @if ($academicPeriod && $schedule->academic_period_id !== $academicPeriod->id) hidden @endif>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border"
                            style="background-color: {{ $dayColor['bg'] }}; color: {{ $dayColor['fg'] }}; border-color: {{ $dayColor['border'] }};">
                            {{ ucfirst($schedule->day_of_week) }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                        {{ $schedule->start_time->format('H:i') }} – {{ $schedule->end_time->format('H:i') }}
                    </td>
                    <td class="py-3.5 px-5">
                        <span class="font-semibold text-slate-900 leading-snug">{{ $schedule->course }}</span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        @if ($schedule->studyProgram)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border"
                                style="background-color: {{ $prodiColor['bg'] }}; color: {{ $prodiColor['fg'] }}; border-color: {{ $prodiColor['border'] }};">
                                {{ $schedule->studyProgram->name }}
                            </span>
                        @else
                            <span class="text-xs text-slate-400">—</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5 text-slate-700">{{ $schedule->lecturer ?? '-' }}</td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span
                                class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">{{ $schedule->room?->code ?? '-' }}</span>
                            <span class="text-xs text-slate-500">{{ $schedule->room?->name }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1">
                            @if (auth()->user()?->hasPermission('schedule.edit'))
                                <a href="{{ route('schedule.edit', $schedule) }}"
                                    class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"
                                    title="Ubah">
                                    <i class="ri-edit-line text-[18px]"></i>
                                </a>
                            @endif
                            @if (auth()->user()?->hasPermission('schedule.delete'))
                                <button
                                    class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                    title="Hapus" type="button" data-url="{{ route('schedule.destroy', $schedule) }}"
                                    data-confirm-message="Hapus jadwal &quot;{{ $schedule->course }}&quot; ({{ ucfirst($schedule->day_of_week) }}, {{ $schedule->start_time->format('H:i') }} – {{ $schedule->end_time->format('H:i') }}) di {{ $schedule->room?->code ?? '-' }}?">
                                    <i class="ri-delete-bin-line text-[18px]"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach

            {{-- Empty state: selalu ada di DOM, ditampilkan/disembunyikan oleh data-table.js --}}
            <tr data-table-empty @if ($schedules->isNotEmpty()) hidden @endif>
                <td colspan="7" class="py-16 px-5">
                    <div class="flex flex-col items-center justify-center text-center gap-3">
                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                            <i class="ri-calendar-todo-line text-[32px] text-slate-400"></i>
                        </div>
                        <div class="flex flex-col">
                            @if ($schedules->isEmpty())
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada jadwal di tahun
                                    ajaran ini</span>
                                <span class="text-[12px] text-slate-500">Tambahkan jadwal lewat tombol
                                    "Tambah Jadwal" di atas.</span>
                            @else
                                <span class="text-[14px] font-semibold text-slate-900">Tidak ada jadwal yang
                                    cocok</span>
                                <span class="text-[12px] text-slate-500">Coba ubah kata kunci atau filter tahun
                                    ajaran/program studi.</span>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

      @if ($canExportSchedule || $canImportSchedule)
      <x-export-import-modal id="modal-schedule" exportAction="{{ route('schedule.export') }}" importAction="{{ route('schedule.import') }}" printAction="{{ route('schedule.print') }}" :canExport="$canExportSchedule" :canImport="$canImportSchedule">
        <x-slot:exportFilters>
            <div class="flex flex-col gap-1.5 mb-4">
                <label class="text-xs font-semibold text-slate-600">Tahun Ajaran</label>
                <select name="period_id" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                    <option value="">Semua Tahun Ajaran</option>
                    @foreach ($academicPeriods as $periodOption)
                        <option value="{{ $periodOption->id }}" @selected($academicPeriod?->id === $periodOption->id)>
                            {{ $periodOption->name }}{{ $periodOption->is_active ? ' (Aktif)' : '' }} | {{ $periodOption->semester_type === 'odd' ? 'Ganjil' : 'Genap' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5 mb-4">
                <label class="text-xs font-semibold text-slate-600">Program Studi</label>
                <select name="prodi" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                    <option value="">Semua Program Studi</option>
                    @foreach ($studyPrograms as $prodiOption)
                        <option value="{{ $prodiOption->code }}" @selected($prodiFilter?->code === $prodiOption->code)>
                            {{ $prodiOption->code }} | {{ $prodiOption->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </x-slot:exportFilters>

        <x-slot:importFilters>
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600">Petunjuk Import</span>
                    <a href="{{ route('schedule.template') }}" class="text-[12px] font-semibold text-blue-600 hover:underline">
                        Unduh Template Excel
                    </a>
                </div>
                <p class="text-[12px] text-slate-500">
                    Isi kolom <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">KODE</code> kosong agar sistem
                    generate otomatis; <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">JAM_MULAI</code> &
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">JAM_SELESAI</code> pakai format
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">08:00–09:40</code>.
                </p>
            </div>
        </x-slot:importFilters>
    </x-export-import-modal>
      @endif
@endsection
