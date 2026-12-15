        <!-- Footer -->
        <div
            class="sm:col-span-2 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100 mt-1">
            <a href="{{ $backUrl }}"
                class="inline-flex items-center justify-center gap-2 px-5 h-10 rounded-xl text-[13px] font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-all">

                Batal
            </a>
            <button type="submit"
                class="btn-loading inline-flex items-center justify-center gap-2 px-6 h-10 rounded-xl text-[13px] font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all active:scale-[0.99]">
                <i class="ri-save-3-line text-[18px]"></i>
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
            </button>
        </div>