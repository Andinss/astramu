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
            class="w-full min-h-[100px] px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('notes') field-invalid @enderror"
            id="notes" name="notes" maxlength="500" placeholder="Contoh: Mimbar diletakkan di atas panggung utama, penataan kursi panitia di sisi kiri dan kanan panggung.">{{ old('notes', $formBooking?->notes) }}</textarea>
        @error('notes')
            <span class="text-[11px] text-red-600 block">{{ $message }}</span>
        @enderror
    </section>
