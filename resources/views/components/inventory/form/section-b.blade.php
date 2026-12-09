 <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-map-pin-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Penempatan &amp; Kondisi</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Gedung -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="inventory_building">
                    Gedung
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all"
                        id="inventory_building" name="inventory_building">
                        <option value="" @selected(!$selectedBuilding)>Pilih Gedung</option>
                        @foreach ($buildingOptions as $value => $label)
                            <option value="{{ $value }}" @selected($selectedBuilding === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <i class="ri-building-4-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-500">Pilih gedung terlebih dahulu untuk memfilter ruangan.</p>
            </div>

            <!-- Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="room_id">
                    Lokasi Ruangan
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('room_id') field-invalid @enderror"
                        id="room_id" name="room_id" @disabled(!$selectedBuilding)>
                        <option value="">{{ $selectedBuilding ? 'Tanpa Ruangan' : 'Pilih gedung terlebih dahulu' }}</option>
                        @foreach ($rooms->where('building', $selectedBuilding) as $room)
                            <option value="{{ $room->id }}" @selected((string) $selectedRoomId === (string) $room->id)>
                                {{ $room->code }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ri-map-pin-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                <p id="inventory-room-hint" class="mt-1.5 text-[11px] text-slate-500">
                    {{ $selectedBuilding ? $rooms->where('building', $selectedBuilding)->count().' ruangan tersedia untuk gedung ini. Pilih "Tanpa Ruangan" jika aset tidak ditempatkan di ruangan.' : 'Pilih gedung terlebih dahulu untuk melihat daftar ruangan, atau biarkan kosong untuk "Tanpa Ruangan".' }}
                </p>
                @error('room_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- PIC -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="pic_name">
                    Penanggung Jawab / PIC
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('pic_name') field-invalid @enderror"
                        id="pic_name" name="pic_name" type="text" minlength="2" maxlength="100"
                        placeholder="Nama PIC atau unit penanggung jawab"
                        value="{{ old('pic_name', $formInventory?->pic_name) }}">
                    <i class="ri-user-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('pic_name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kondisi -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Kondisi Aset <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-3 gap-2.5 pt-0.5 @error('condition') field-invalid-group @enderror">
                    <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $conditionValue == 'baik' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="condition" type="radio" value="baik"
                            @checked($conditionValue == 'baik') />
                        <span>Baik</span>
                    </label>

                    <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $conditionValue == 'diperbaiki' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="condition" type="radio" value="diperbaiki"
                            @checked($conditionValue == 'diperbaiki') />
                        <span>Diperbaiki</span>
                    </label>

                    <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $conditionValue == 'rusak' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="condition" type="radio" value="rusak"
                            @checked($conditionValue == 'rusak') />
                        <span>Rusak</span>
                    </label>
                </div>
                @error('condition')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>
