
@php
    $landingProdis = ($studyPrograms ?? collect())->unique('name')->values();
@endphp

<section id="calendar" class="stack-section bg-brand-800 text-white">
    <div class="stack-inner">
        <div class="section-shell max-w-6xl mx-auto px-6 py-24 w-full">

            <div class="section-head-sm text-center mb-12">
                  <div class="reveal inline-flex items-center text-white gap-2 text-xs font-bold text-brand-600 mb-3 tracking-widest uppercase">
                   Jadwal
                </div>
                <h2 class="reveal text-3xl md:text-4xl font-bold mb-4 text-white">
                       Jadwal kuliah dan ruangan dalam satu kalender akademik.
                </h2>

            </div>


            <div class="reveal landing-cal-card bg-white text-slate-800 rounded-2xl shadow-xl overflow-hidden">

                <div class="flex flex-col items-center gap-3 px-5 py-4 text-center border-b border-slate-100 md:flex-row md:items-center md:justify-between md:text-left">
                    <div class="flex flex-col">
                        <span class="text-sm font-semibold text-slate-900">Kalender Jadwal Kuliah</span>
                        <span class="text-xs text-slate-500">

                            <span id="landing-cal-count">Memuat jadwal…</span>
                        </span>
                    </div>


                    <div class="flex flex-wrap items-center justify-center gap-2 md:justify-end">
                        <div class="relative">
                            <label for="landing-cal-prodi" class="sr-only">Program Studi</label>

                            <select id="landing-cal-prodi"
                                class="h-9 w-full max-w-[260px] pl-3 pr-8 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-700 appearance-none cursor-pointer transition-colors focus:outline-none focus:border-brand-600">
                                <option value="">Semua Program Studi</option>
                                @foreach ($landingProdis as $prodi)
                                    {{-- Nilai = nama prodi; semester dipilih terpisah. --}}
                                    <option value="{{ $prodi->name }}">
                                        {{ $prodi->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="relative">
                            <label for="landing-cal-semester" class="sr-only">Semester</label>

                            <select id="landing-cal-semester" disabled
                                class="h-9 w-full max-w-[180px] pl-3 pr-8 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-700 appearance-none cursor-pointer transition-colors focus:outline-none focus:border-brand-600">
                                <option value="">Semua Semester</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-3 sm:p-4 relative">
                    <div class="landing-cal-holder" data-lenis-prevent>
                        <div id="landing-calendar" data-url="{{ route('landing.schedule') }}"
                            data-semester-type="{{ $activePeriod?->semester_type }}"></div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<script type="application/json" id="landing-cal-prodi-data">
{!! json_encode(($studyPrograms ?? collect())->map(fn ($prodi) => [
        'name' => $prodi->name,
        'code' => $prodi->code,
        'semester' => $prodi->semester !== null ? (int) $prodi->semester : null,
    ])->values(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
