@php
    $formBooking = $booking ?? null;
    $isEdit = (bool) $formBooking;

    // Mode: room, item, atau both
    $bookingMode = old('booking_mode', $formBooking->booking_mode ?? 'both');
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formBooking"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Booking -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-calendar-check-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Booking</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Unit -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unitName">
                    Unit / Lembaga <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[13px] text-slate-900 cursor-not-allowed @error('unit_id') border-red-400 @enderror"
                        id="unitName" type="text" disabled
                        value="{{ $formComplaint?->unit?->name ?? (auth()->user()?->unit?->name ?? '-') }}">
                    <i
                        class="ri-building-2-line text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>

                {{-- Hidden input untuk kirim unit_id --}}
                <input type="hidden" name="unit_id"
                    value="{{ old('unit_id', $formComplaint?->unit_id ?? auth()->user()?->unit_id) }}">

                @error('unit_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Unit mengikuti akun Anda yang sedang login.</span>
                @enderror
            </div>

            <!-- Nama Kegiatan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="activityName">
                    Nama Kegiatan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('activity_name') border-red-400 @enderror"
                        id="activityName" name="activity_name" type="text" required
                        placeholder="Contoh: Rapat Kerja BEM FEB"
                        value="{{ old('activity_name', $formBooking?->activity_name) }}">
                    <i
                        class="ri-file-text-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('activity_name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="multiDateInput">
                    Tanggal <span class="text-red-600">*</span>
                </label>

                <div class="relative">
                    <button type="button" id="multiDateInput"
                        data-initial='{{ json_encode(old('dates', $formBooking?->dates ?? [])) }}'
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 flex items-center justify-between gap-3 cursor-pointer focus:outline-none transition-all @error('dates') border-red-400 @enderror">
                        <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <span id="multiDateSummary"
                            class="truncate flex-1 text-left text-[13px] text-slate-500">Pilih Tanggal</span>
                        <i class="ri-chevron-down-line text-[18px] text-slate-500"></i>
                    </button>

                    <div id="multiDateCalendar"
                        style="display: none; position: fixed; z-index: 999;"
                        class="bg-white border border-slate-200 rounded-xl shadow-2xl"></div>
                </div>
                <div id="multiDateHidden"></div>
                @php
                    $defaultBag = $errors->getBag('default');
                @endphp
                @foreach ($defaultBag->keys() as $errorKey)
                    @if (str_starts_with((string) $errorKey, 'dates'))
                        @foreach ($defaultBag->get($errorKey) as $message)
                            <span class="text-[11px] text-red-600 block mt-1">{{ $message }}</span>
                        @endforeach
                    @endif
                @endforeach
            </div>

            <!-- Jumlah Peserta -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="participants">
                    Jumlah Peserta <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('participants') border-red-400 @enderror"
                        id="participants" name="participants" type="number" min="1" required
                        placeholder="Contoh: 50" value="{{ old('participants', $formBooking?->participants) }}">
                    <i class="ri-group-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('participants')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jam Mulai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="startTime">
                    Jam Mulai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('start_time') border-red-400 @enderror"
                        id="startTime" name="start_time" type="text" data-timepicker required autocomplete="off" placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30"
                        value="{{ substr((string) old('start_time', $formBooking?->start_time), 0, 5) }}">
                    <i class="ri-time-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('start_time')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jam Selesai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="endTime">
                    Jam Selesai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('end_time') border-red-400 @enderror"
                        id="endTime" name="end_time" type="text" data-timepicker required autocomplete="off" placeholder="HH:MM" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" title="Gunakan format jam 24 jam (HH:MM), misalnya 14:30"
                        value="{{ substr((string) old('end_time', $formBooking?->end_time), 0, 5) }}">
                    <i class="ri-time-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('end_time')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <!-- Section B: Jenis Booking -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-layout-grid-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Jenis Booking</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5" id="booking-mode-group">
            <!-- Ruangan Saja -->
            <label
                class="booking-mode-card relative flex flex-col items-center justify-center gap-1.5 h-24 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $bookingMode == 'room' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                <input class="sr-only peer" name="booking_mode" type="radio" value="room"
                    @checked($bookingMode == 'room') />
                <i class="ri-door-open-line text-[24px]"></i>
                <span>Ruangan Saja</span>
                <span class="booking-mode-check absolute top-2 right-2 opacity-0 transition-opacity">
                    <i class="ri-checkbox-circle-fill text-blue-600 text-[16px]"></i>
                </span>
            </label>

            <!-- Barang Saja -->
            <label
                class="booking-mode-card relative flex flex-col items-center justify-center gap-1.5 h-24 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $bookingMode == 'item' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                <input class="sr-only peer" name="booking_mode" type="radio" value="item"
                    @checked($bookingMode == 'item') />
                <i class="ri-archive-2-line text-[24px]"></i>
                <span>Barang Saja</span>
                <span class="booking-mode-check absolute top-2 right-2 opacity-0 transition-opacity">
                    <i class="ri-checkbox-circle-fill text-blue-600 text-[16px]"></i>
                </span>
            </label>

            <!-- Ruangan & Barang -->
            <label
                class="booking-mode-card relative flex flex-col items-center justify-center gap-1.5 h-24 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $bookingMode == 'both' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                <input class="sr-only peer" name="booking_mode" type="radio" value="both"
                    @checked($bookingMode == 'both') />
                <i class="ri-apps-2-line text-[24px]"></i>
                <span>Ruangan &amp; Barang</span>
                <span class="booking-mode-check absolute top-2 right-2 opacity-0 transition-opacity">
                    <i class="ri-checkbox-circle-fill text-blue-600 text-[16px]"></i>
                </span>
            </label>
        </div>
        @error('booking_mode')
            <span class="text-[11px] text-red-600 block">{{ $message }}</span>
        @enderror
    </section>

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

    <!-- Section D: Pilih Barang (muncul kalau mode = item atau both) -->
    <section id="section-item"
        class="flex flex-col gap-5 pt-2 border-t border-slate-200 {{ in_array($bookingMode, ['item', 'both']) ? '' : 'hidden' }}">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-archive-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">D. Pilih Barang</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            @forelse ($inventories as $inventory)
                @php
                    $selectedInventoryIds = old(
                        'inventory_ids',
                        $formBooking?->items?->pluck('inventory_id')->toArray() ?? [],
                    );
                @endphp
                <div
                    class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition-all">
                    <label class="flex items-center gap-2 cursor-pointer min-w-0 flex-1">
                        <input class="w-4 h-4 accent-blue-600 cursor-pointer shrink-0 inventory-checkbox"
                            name="inventory_ids[]" type="checkbox" value="{{ $inventory->id }}"
                            @checked(in_array($inventory->id, $selectedInventoryIds)) />
                        <div class="flex flex-col min-w-0">
                            <span
                                class="text-[12px] font-semibold text-slate-900 truncate">{{ $inventory->name }}</span>
                            <span class="text-[10px] capitalize text-slate-500 truncate">{{ $inventory->code }} •
                                {{ $inventory->category }}</span>
                        </div>
                    </label>
                    <div class="flex flex-col gap-1 shrink-0">
                        <label class="text-[10px] text-slate-500 font-medium">Qty</label>
                        <input type="number" min="1" name="inventory_quantities[{{ $inventory->id }}]"
                            value="{{ old('inventory_quantities.' . $inventory->id, 1) }}"
                            class="w-16 h-7 px-2 bg-white border border-slate-200 rounded-md text-[11px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all">
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full bg-slate-50 border border-slate-200 border-dashed rounded-xl p-6 flex flex-col items-center justify-center text-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-200/50 flex items-center justify-center">
                        <i class="ri-archive-2-line text-slate-500 text-[20px]"></i>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-[13px] font-semibold text-slate-800">Belum ada barang tersedia</span>
                    </div>
                </div>
            @endforelse
        </div>
        @error('inventory_ids')
            <span class="text-[11px] text-red-600 block">{{ $message }}</span>
        @enderror
    </section>

    <!-- Section E: Catatan Tambahan -->
    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-file-text-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">E. Catatan & Kebutuhan Layout </h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional</span>
        </div>

        <textarea
            class="w-full min-h-[100px] px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('notes') border-red-400 @enderror"
            id="notes" name="notes" placeholder="Contoh: Mimbar diletakkan di atas panggung utama, penataan kursi panitia di sisi kiri dan kanan panggung.">{{ old('notes', $formBooking?->notes) }}</textarea>
        @error('notes')
            <span class="text-[11px] text-red-600 block">{{ $message }}</span>
        @enderror
    </section>

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data booking telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-my-booking') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Peminjaman' : 'Ajukan Peminjaman' }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    function applyBookingMode(mode) {
        const sectionRoom = document.getElementById('section-room');
        const sectionItem = document.getElementById('section-item');
        const roomSelect = document.getElementById('roomId');

        sectionRoom.classList.toggle('hidden', !(mode === 'room' || mode === 'both'));
        sectionItem.classList.toggle('hidden', !(mode === 'item' || mode === 'both'));

        // Ruangan hanya satu — required diatur sesuai mode, supaya select
        // ruangan yang tersembunyi (mode Barang Saja) tidak memblokir submit.
        if (roomSelect) {
            roomSelect.required = (mode === 'room' || mode === 'both');
        }
    }

    document.querySelectorAll('input[name="booking_mode"]').forEach(radio => {
        radio.addEventListener('change', function() {
            applyBookingMode(this.value);
        });

        // Terapkan mode awal saat halaman dimuat (mis. edit booking).
        if (radio.checked) {
            applyBookingMode(radio.value);
        }
    });
</script>
