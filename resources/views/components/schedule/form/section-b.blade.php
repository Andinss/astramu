    <!-- Section B: Lokasi & Kelas -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-building-4-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Lokasi & Kelas</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Gedung -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="building">
                    Gedung <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select id="building" name="building" required
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('building') border-red-400 @enderror">
                        <option value="" @selected(!$selectedBuilding)>Pilih Gedung</option>
                        @foreach ($buildingOptions as $buildingValue => $buildingLabel)
                            <option value="{{ $buildingValue }}" @selected((string) $selectedBuilding === (string) $buildingValue)>
                                {{ $buildingLabel }} ({{ $buildingValue }})
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-building-4-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i
                        class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('building')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kelas / Ruangan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="room_id">
                    Kelas / Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select id="room_id" name="room_id" required @disabled(!$selectedBuilding)
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all disabled:bg-slate-50 disabled:text-slate-400 @error('room_id') border-red-400 @enderror">
                        <option value="" disabled @selected(!$selectedRoomId)>
                            {{ $selectedBuilding ? 'Pilih Kelas / Ruangan' : 'Pilih gedung terlebih dahulu' }}
                        </option>
                        @foreach ($visibleRooms as $room)
                            <option value="{{ $room->id }}" @selected($selectedRoomId === $room->id)>
                                {{ $room->code }} | ({{ (int) $room->chair_total }} kursi)
                            </option>
                        @endforeach
                    </select>
                    <i
                        class="ri-door-open-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i
                        class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('room_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>
