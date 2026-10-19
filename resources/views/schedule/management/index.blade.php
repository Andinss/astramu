@extends('layouts.layout')
@section('content')
    <x-page-header title="Jadwal"
        description="Kelola jadwal kuliah per tahun ajaran: fakultas, mata kuliah, dosen, kelas, hari, dan jam pelaksanaan."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Jadwal', 'url']]" />

    <!-- Form Tambah Jadwal -->
    @if (auth()->user()?->hasPermission('schedule.create'))
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-slate-100">
                <span class="text-sm font-semibold text-slate-900">Tambah Jadwal Kuliah</span>
                <span class="block text-xs text-slate-500 mt-0.5">Jadwal tampil berulang setiap minggu pada tahun
                    ajaran terpilih, dan langsung muncul di kalender Peminjaman. Ruangan dengan hari & jam yang
                    tabrakan akan ditolak.</span>
            </div>

            <form method="POST" action="{{ route('schedule.store') }}"
                class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf

                <!-- Tahun Ajaran -->
                <div class="flex flex-col gap-1.5">
                    <label for="academic_period_id" class="text-xs font-semibold text-slate-600">
                        Tahun Ajaran <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select id="academic_period_id" name="academic_period_id" required
                            class="w-full h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" disabled @selected(!old('academic_period_id', $academicPeriod?->id))>-- Pilih Tahun Ajaran --
                            </option>
                            @foreach ($academicPeriods as $periodOption)
                                <option value="{{ $periodOption->id }}" @selected(old('academic_period_id', $academicPeriod?->id) == $periodOption->id)>
                                    {{ $periodOption->name }}{{ $periodOption->is_active ? ' (Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                    @error('academic_period_id')
                        <span class="text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Fakultas / Unit (opsional) -->
                <div class="flex flex-col gap-1.5">
                    <label for="unit_id" class="text-xs font-semibold text-slate-600">
                        Fakultas / Unit <span class="text-[11px] font-normal text-slate-400">(opsional)</span>
                    </label>
                    <div class="relative">
                        <select id="unit_id" name="unit_id"
                            class="w-full h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" @selected(!old('unit_id'))>Tanpa Fakultas</option>
                            @foreach ($units as $unitOption)
                                <option value="{{ $unitOption->id }}" @selected(old('unit_id') == $unitOption->id)>
                                    {{ $unitOption->name }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                    @error('unit_id')
                        <span class="text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Kelas / Ruangan -->
                <div class="flex flex-col gap-1.5">
                    <label for="room_id" class="text-xs font-semibold text-slate-600">
                        Kelas / Ruangan <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select id="room_id" name="room_id" required
                            class="w-full h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" disabled @selected(!old('room_id'))>-- Pilih Kelas / Ruangan --
                            </option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                                    {{ $room->code }} — {{ $room->name_building }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                    @error('room_id')
                        <span class="text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Mata Kuliah / Kegiatan -->
                <div class="flex flex-col gap-1.5">
                    <label for="course" class="text-xs font-semibold text-slate-600">
                        Mata Kuliah / Kegiatan <span class="text-red-500">*</span>
                    </label>
                    <input id="course" name="course" type="text" required maxlength="255"
                        value="{{ old('course') }}" placeholder="Contoh: Basis Data"
                        class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" />
                    @error('course')
                        <span class="text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Dosen Pengampu -->
                <div class="flex flex-col gap-1.5">
                    <label for="lecturer" class="text-xs font-semibold text-slate-600">
                        Dosen Pengampu <span class="text-red-500">*</span>
                    </label>
                    <input id="lecturer" name="lecturer" type="text" required maxlength="255"
                        value="{{ old('lecturer') }}" placeholder="Contoh: Dr. Andi Nugroho, S.Kom., M.T."
                        class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" />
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
                            class="w-full h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" disabled @selected(!old('day_of_week'))>-- Pilih Hari --</option>
                            @foreach (\App\Models\Schedule::DAYS as $dayOption)
                                <option value="{{ $dayOption }}" @selected(old('day_of_week') === $dayOption)>
                                    {{ ucfirst($dayOption) }}
                                </option>
                            @endforeach
                        </select>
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
                    <input id="start_time" name="start_time" type="time" required value="{{ old('start_time') }}"
                        class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" />
                    @error('start_time')
                        <span class="text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Jam Selesai -->
                <div class="flex flex-col gap-1.5">
                    <label for="end_time" class="text-xs font-semibold text-slate-600">
                        Jam Selesai <span class="text-red-500">*</span>
                    </label>
                    <input id="end_time" name="end_time" type="time" required value="{{ old('end_time') }}"
                        class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" />
                    @error('end_time')
                        <span class="text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Footer -->
                <div class="sm:col-span-2 flex justify-end gap-2 pt-4 border-t border-slate-100 mt-1">
                    <button type="submit"
                        class="btn-loading inline-flex items-center gap-2 px-6 h-10 rounded-xl text-[13px] font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all active:scale-[0.99]">
                        <i class="ri-save-3-line text-[18px] text-[#facc15]"></i>
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Daftar Jadwal -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="flex flex-col gap-3 px-5 py-4 border-b border-slate-100 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col">
                <span class="text-sm font-semibold text-slate-900">Daftar Jadwal Kuliah</span>
                <span class="text-xs text-slate-500">
                    {{ $academicPeriod?->name ?? 'Belum ada tahun ajaran' }}
                    @if ($academicPeriod && $activePeriod && $academicPeriod->id === $activePeriod->id)
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 ms-1">
                            Aktif
                        </span>
                    @endif
                    @if ($unitFilter)
                        &middot; Fakultas {{ $unitFilter->name }}
                    @endif
                    &middot; {{ $schedules->count() }} jadwal
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('data-schedule') }}" data-autosubmit
                    class="flex items-center gap-2">
                    <input type="hidden" name="unit" value="{{ $unitFilter?->code_unit }}">
                    <label for="period" class="text-xs font-medium text-slate-500 shrink-0">Tahun Ajaran</label>
                    <div class="relative">
                        <select id="period" name="period"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            @forelse ($academicPeriods as $periodOption)
                                <option value="{{ $periodOption->id }}" @selected($academicPeriod?->id === $periodOption->id)>
                                    {{ $periodOption->name }}{{ $periodOption->is_active ? ' (Aktif)' : '' }}
                                </option>
                            @empty
                                <option value="" disabled selected>Belum ada tahun ajaran</option>
                            @endforelse
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </form>

                <form method="GET" action="{{ route('data-schedule') }}" data-autosubmit
                    class="flex items-center gap-2">
                    <input type="hidden" name="period" value="{{ $academicPeriod?->id }}">
                    <label for="unit" class="text-xs font-medium text-slate-500 shrink-0">Fakultas</label>
                    <div class="relative">
                        <select id="unit" name="unit"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" @selected(!$unitFilter)>Semua Fakultas</option>
                            @foreach ($units as $unitOption)
                                <option value="{{ $unitOption->code_unit }}" @selected($unitFilter?->id === $unitOption->id)>
                                    {{ $unitOption->name }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </form>
            </div>
        </div>

        <table data-table data-search-placeholder="Cari mata kuliah, fakultas, dosen, ruangan ..."
            data-label="data-jadwal" data-total-label="Jadwal" data-page-size="10" data-page-sizes="10,25,50,100"
            class="w-full text-left border-collapse">
            <thead>
                <tr
                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3.5 px-5">Hari</th>
                    <th class="py-3.5 px-5">Jam</th>
                    <th class="py-3.5 px-5">Mata Kuliah</th>
                    <th class="py-3.5 px-5">Fakultas</th>
                    <th class="py-3.5 px-5">Dosen</th>
                    <th class="py-3.5 px-5">Kelas / Ruangan</th>
                    <th class="py-3.5 px-5 text-right w-20">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse ($schedules as $schedule)
                    @php($dayColor = \App\Models\Schedule::DAY_COLORS[$schedule->day_of_week]
                        ?? ['bg' => '#eff6ff', 'fg' => '#1e40af', 'border' => '#2563eb'])
                    @php($unitColor = \App\Models\Schedule::unitColor($schedule->unit_id))
                    <tr class="hover:bg-slate-50/60 transition-colors">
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
                            @if ($schedule->unit)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border"
                                    style="background-color: {{ $unitColor['bg'] }}; color: {{ $unitColor['fg'] }}; border-color: {{ $unitColor['border'] }};">
                                    {{ $schedule->unit->name }}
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
                                <span class="text-xs text-slate-500">{{ $schedule->room?->name_building }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            @if (auth()->user()?->hasPermission('schedule.delete'))
                                <button
                                    class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                    title="Hapus" type="button"
                                    data-url="{{ route('schedule.destroy', $schedule) }}"
                                    data-confirm-message="Hapus jadwal &quot;{{ $schedule->course }}&quot; ({{ ucfirst($schedule->day_of_week) }}, {{ $schedule->start_time->format('H:i') }} – {{ $schedule->end_time->format('H:i') }}) di {{ $schedule->room?->code ?? '-' }}?">
                                    <i class="ri-delete-bin-line text-[18px]"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-16 px-5">
                            <div class="flex flex-col items-center justify-center text-center gap-3">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                    <i class="ri-calendar-todo-line text-[32px] text-slate-400"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[14px] font-semibold text-slate-900">Belum ada jadwal di tahun
                                        ajaran ini</span>
                                    <span class="text-[12px] text-slate-500">Tambahkan jadwal lewat form di
                                        atas.</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
