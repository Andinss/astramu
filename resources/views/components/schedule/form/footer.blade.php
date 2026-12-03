    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Jadwal tampil berulang setiap minggu pada tahun ajaran terpilih. Ruangan dengan hari & jam yang
            tabrakan akan ditolak.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a href="{{ $backUrl }}"
                class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors">
                Batal
            </a>
            <button type="submit"
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                <i class="ri-save-3-line text-[18px] text-[#facc15]"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}</span>
            </button>
        </div>
    </div>
