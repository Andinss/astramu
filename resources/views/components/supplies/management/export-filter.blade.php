                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Kategori</label>
                    <select name="kategori"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach (\App\Models\Supplie::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category') as $kategoriOption)
                            <option value="{{ $kategoriOption }}">{{ $kategoriOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-awal-supply" class="text-xs font-semibold text-slate-600">Tanggal Awal</label>
                        <input id="export-tanggal-awal-supply" name="tanggal_awal" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-akhir-supply" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                        <input id="export-tanggal-akhir-supply" name="tanggal_akhir" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                </div>