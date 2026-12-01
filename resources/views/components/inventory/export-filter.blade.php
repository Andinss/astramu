                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Kategori</label>
                    <select name="kategori"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Kategori</option>
                        <option value="elektronik">Peralatan Elektronik &amp; IT</option>
                        <option value="furnitur">Furnitur &amp; Meubelair Kampus</option>
                        <option value="laboratorium">Sarana Laboratorium &amp; Riset</option>
                        <option value="kendaraan">Kendaraan Operasional Dinas</option>
                        <option value="utilitas">Mesin, HVAC &amp; Utilitas Bangunan</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Lokasi</label>
                    <select name="lokasi"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Lokasi</option>
                        @foreach (\App\Models\Room::orderBy('code')->get() as $roomOption)
                            <option value="{{ $roomOption->code }}">{{ $roomOption->code }} — {{ $roomOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Kondisi</label>
                    <select name="kondisi"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Kondisi</option>
                        <option value="baik">Baik</option>
                        <option value="diperbaiki">Diperbaiki</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>