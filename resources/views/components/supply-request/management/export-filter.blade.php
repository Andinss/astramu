        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-slate-600">Status</label>
            <select name="status"
                class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                <option value="">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
                <option value="Rejected">Rejected</option>
            </select>
        </div>
        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-slate-600">Unit</label>
            <select name="unit"
                class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                <option value="">Semua Unit</option>
                @foreach (\App\Models\Unit::orderBy('name')->pluck('name') as $unitOption)
                    <option value="{{ $unitOption }}">{{ $unitOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="flex flex-col gap-1.5">
                <label for="export-tanggal-awal-supply-request" class="text-xs font-semibold text-slate-600">Tanggal Awal</label>
                <input id="export-tanggal-awal-supply-request" name="tanggal_awal" type="date"
                    class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="export-tanggal-akhir-supply-request" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                <input id="export-tanggal-akhir-supply-request" name="tanggal_akhir" type="date"
                    class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
            </div>
        </div>