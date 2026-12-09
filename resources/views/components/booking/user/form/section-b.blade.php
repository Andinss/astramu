    <!-- Section B: Jenis Booking -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-layout-grid-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Jenis Booking</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 @error('booking_mode') field-invalid-group @enderror" id="booking-mode-group">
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
