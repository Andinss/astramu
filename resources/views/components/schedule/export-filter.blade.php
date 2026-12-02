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