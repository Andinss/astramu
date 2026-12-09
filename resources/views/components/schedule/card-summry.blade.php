    <!-- Stat Cards -->
    @php
        $periodSchedules = $schedules->where('academic_period_id', $academicPeriod?->id);
        $totalJadwal = $periodSchedules->count();
        $totalProdi = $periodSchedules->pluck('study_program_id')->filter()->unique()->count();
        $totalRuangan = $periodSchedules->pluck('room_id')->unique()->count();
        $totalDosen = $periodSchedules->pluck('lecturer')->filter()->unique()->count();
    @endphp

    <div data-summary-cards="schedule" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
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