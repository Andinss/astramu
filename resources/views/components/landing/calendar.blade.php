{{-- ============ CALENDAR (BIRU GELAP) ============ --}}
<section id="calendar" class="stack-section bg-brand-800 text-white">
    <div class="stack-inner">
        <div class="section-shell max-w-6xl mx-auto px-6 py-24 w-full">

            <div class="section-head-sm text-center mb-12">
                <div class="reveal text-xs font-bold text-brand-300 mb-3 tracking-widest uppercase">Demo Interaktif</div>
                <h2 class="reveal text-3xl md:text-4xl font-bold mb-4 text-white">
                    Mulai Atur Jadwal Anda
                </h2>
                <p class="reveal text-brand-200 text-base max-w-xl mx-auto">
                    Pilih tanggal pada kalender untuk menambahkan agenda baru.
                </p>
            </div>

            <div class="reveal grid lg:grid-cols-3 gap-6">

                {{-- Kalender --}}
                <div class="cal-panel lg:col-span-2 bg-white text-slate-800 rounded-2xl p-6 md:p-8 shadow-xl">
                    <div class="flex items-center justify-between mb-6">
                        <button id="prevMonth" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 grid place-items-center transition">
                            <i class="ri-arrow-left-s-line text-[18px]"></i>
                        </button>
                        <h3 id="monthLabel" class="text-lg font-bold text-slate-900"></h3>
                        <button id="nextMonth" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 grid place-items-center transition">
                            <i class="ri-arrow-right-s-line text-[18px]"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-7 gap-1 mb-2 text-center text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        @foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)
                            <div class="py-2">{{ $day }}</div>
                        @endforeach
                    </div>

                    <div id="calendarGrid" class="grid grid-cols-7 gap-1"></div>
                </div>

                {{-- Form --}}
                <div class="cal-aside bg-brand-900/50 border border-brand-700 rounded-2xl p-6 shadow-lg backdrop-blur-sm">
                    <h3 class="font-bold text-lg text-white mb-1">Tambah Agenda</h3>
                    <p class="text-sm text-brand-200 mb-5">
                        Tanggal: <span id="selectedDate" class="text-white font-semibold">—</span>
                    </p>

                    <form id="scheduleForm" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-brand-200 mb-1.5">Judul Agenda</label>
                            <input type="text" name="title" required maxlength="100" placeholder="Meeting Klien"
                                   class="w-full bg-brand-800/50 border border-brand-600 rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-brand-400 focus:ring-1 focus:ring-white focus:border-white outline-none transition-all">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-brand-200 mb-1.5">Mulai</label>
                                <input type="time" name="start_time" required
                                       class="w-full bg-brand-800/50 border border-brand-600 rounded-lg px-3.5 py-2.5 text-sm text-white focus:ring-1 focus:ring-white outline-none transition-all [color-scheme:dark]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-brand-200 mb-1.5">Selesai</label>
                                <input type="time" name="end_time"
                                       class="w-full bg-brand-800/50 border border-brand-600 rounded-lg px-3.5 py-2.5 text-sm text-white focus:ring-1 focus:ring-white outline-none transition-all [color-scheme:dark]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-brand-200 mb-1.5">Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" maxlength="300" placeholder="Lokasi, link meeting, dll."
                                      class="w-full bg-brand-800/50 border border-brand-600 rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-brand-400 focus:ring-1 focus:ring-white outline-none resize-none transition-all"></textarea>
                        </div>

                        <input type="hidden" name="date" id="dateInput">

                        <button type="submit" class="w-full bg-white text-brand-800 hover:bg-brand-50 py-2.5 rounded-lg text-sm font-bold transition shadow-md">
                            Simpan Agenda
                        </button>
                    </form>

                    <div class="cal-events mt-6 pt-5 border-t border-brand-700">
                        <h4 class="text-xs font-bold text-brand-300 uppercase tracking-wider mb-3">Daftar Agenda:</h4>
                        <div id="dayEvents" class="space-y-2 text-sm text-brand-200">
                            Belum ada agenda.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
