    <!-- Section C: Pilih Ruangan (muncul kalau mode = room atau both) -->
    <section id="section-room"
        class="flex flex-col gap-5 pt-2 border-t border-slate-200 {{ in_array($bookingMode, ['room', 'both']) ? '' : 'hidden' }}">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-door-open-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">C. Pilih Ruangan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        @php
            $selectedRoomId = old('room_id', $formBooking?->rooms?->first()?->room_id);
        @endphp

        <div>
            <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="roomId">
                Ruangan <span class="text-red-600">*</span>
            </label>
            <div class="relative">
                <select id="roomId" name="room_id" data-slim-search
                    class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('room_id') border-red-400 @enderror">
                    <option value="" disabled @selected(!$selectedRoomId)>Pilih Ruangan</option>
                    @forelse ($rooms as $room)
                        <option value="{{ $room->id }}" @selected($selectedRoomId == $room->id)>
                            {{ $room->code }} — {{ $room->name }} ({{ $room->chair_total }} kursi)
                        </option>
                    @empty
                        <option value="" disabled>Belum ada data ruangan</option>
                    @endforelse
                </select>
                <i class="ri-door-open-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
            @error('room_id')
                <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
            @enderror
            <span class="text-[11px] text-slate-500 mt-1 block">Satu ruangan per peminjaman — gunakan kolom pencarian
                untuk mencari ruangan.</span>
        </div>
    </section>
