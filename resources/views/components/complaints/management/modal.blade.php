<!-- Modal Export / Import -->
<div id="modal-export-import" data-modal class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[1px]" data-modal-close></div>

    <div class="relative flex min-h-full items-start justify-center p-4 sm:p-8">
        <div class="w-full max-w-lg rounded-xl bg-white shadow-xl max-h-[85vh] overflow-y-auto">

            <!-- Header -->
            <div class="flex items-start justify-between gap-4 px-6 py-4 border-b border-slate-100">
                <div class="flex flex-col">
                    <h3 class="text-base font-semibold text-slate-900">Export &amp; Import Data</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unduh atau unggah data dengan filter yang sesuai.</p>
                </div>
                <button type="button" data-modal-close aria-label="Tutup"
                    class="shrink-0 p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                    <i class="ri-close-line text-[20px]"></i>
                </button>
            </div>

            <!-- Tabs: Export / Import -->
            <div class="px-6 pt-4">
                <div class="flex items-center gap-2 border-b border-slate-200">
                    <button type="button" data-tab-btn="export" data-active="true"
                        class="tab-btn px-4 pb-2.5 text-[13px] font-semibold border-b-2 border-blue-600 text-blue-700 transition-all">
                        <i class="ri-download-2-line text-[16px] mr-1.5 align-text-bottom"></i> Export
                    </button>
                    <button type="button" data-tab-btn="import"
                        class="tab-btn px-4 pb-2.5 text-[13px] font-medium border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition-all">
                        <i class="ri-upload-2-line text-[16px] mr-1.5 align-text-bottom"></i> Import
                    </button>
                </div>
            </div>

            <!-- Form -->
            <form id="form-export-import" class="px-6 py-5 flex flex-col gap-5">

                <!-- === TAB EXPORT === -->
                <div data-tab-panel="export" class="flex flex-col gap-4">
                    <!-- Filter Tanggal -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="export_start_date" class="text-xs font-semibold text-slate-600">Tanggal Mulai</label>
                            <div class="relative">
                                <input type="date" id="export_start_date" name="export_start_date"
                                    class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all">
                                <i class="ri-calendar-line text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="export_end_date" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                            <div class="relative">
                                <input type="date" id="export_end_date" name="export_end_date"
                                    class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all">
                                <i class="ri-calendar-line text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Slim Select (Kategori / Filter Tambahan) -->
                    <div class="flex flex-col gap-1.5">
                        <label for="export_category" class="text-xs font-semibold text-slate-600">Pilih Kategori Data</label>
                        <select id="export_category" name="export_category" multiple
                            class="w-full">
                            <option value="all" selected>Semua Kategori</option>
                            <option value="peminjaman">Peminjaman Ruangan</option>
                            <option value="inventaris">Inventaris &amp; Aset</option>
                            <option value="pengaduan">Pengaduan Sarpras</option>
                            <option value="arsip">Arsip Surat</option>
                        </select>
                    </div>

                    <!-- Pilihan Format -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-slate-600">Format File <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <label class="flex flex-col items-center justify-center gap-1.5 h-20 px-3 rounded-xl border cursor-pointer text-[13px] transition-all border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium format-option" data-format="pdf">
                                <input class="sr-only peer" name="export_format" type="radio" value="pdf" checked>
                                <i class="ri-file-pdf-2-line text-[24px] text-rose-500"></i>
                                <span>PDF Document</span>
                            </label>
                            <label class="flex flex-col items-center justify-center gap-1.5 h-20 px-3 rounded-xl border cursor-pointer text-[13px] transition-all border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium format-option" data-format="excel">
                                <input class="sr-only peer" name="export_format" type="radio" value="excel">
                                <i class="ri-file-excel-2-line text-[24px] text-emerald-600"></i>
                                <span>Excel Spreadsheet</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- === TAB IMPORT === -->
                <div data-tab-panel="import" class="hidden flex-col gap-4">
                    <!-- Upload File -->
                    <div class="flex flex-col gap-1.5">
                        <label for="import_file" class="text-xs font-semibold text-slate-600">File Excel / CSV <span class="text-red-500">*</span></label>
                        <label class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group">
                            <input accept=".xlsx,.xls,.csv" class="hidden" id="import_file" name="import_file" type="file">
                            <i class="ri-upload-cloud-2-line text-[32px] text-slate-400 group-hover:text-blue-700 transition-colors mb-1.5"></i>
                            <p class="text-[13px] font-semibold text-slate-900">
                                Tarik file ke sini, atau <span class="text-blue-700 hover:underline">pilih berkas</span>
                            </p>
                            <span class="text-[11px] text-slate-500 mt-1">Mendukung XLSX, XLS, atau CSV (Maksimal 5 MB)</span>
                        </label>
                    </div>

                    <!-- Slim Select (Target Import) -->
                    <div class="flex flex-col gap-1.5">
                        <label for="import_target" class="text-xs font-semibold text-slate-600">Pilih Tabel Target</label>
                        <select id="import_target" name="import_target" class="w-full">
                            <option value="" disabled selected>-- Pilih Tabel --</option>
                            <option value="peminjaman">Data Peminjaman</option>
                            <option value="inventaris">Data Inventaris</option>
                            <option value="pengaduan">Data Pengaduan</option>
                        </select>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 flex items-start gap-3">
                        <i class="ri-information-line text-amber-600 mt-0.5 text-[18px]"></i>
                        <div class="text-[12px] text-amber-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Perhatian</strong>
                            Pastikan format kolom file sesuai dengan template yang disediakan. Data yang diimpor akan menimpa data dengan ID yang sama.
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="pt-4 border-t border-slate-100 flex justify-end gap-2 mt-1">
                    <button type="button" data-modal-close
                        class="px-4 h-10 rounded-xl text-[13px] font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </button>
                    <!-- Tombol Submit Export -->
                    <button type="submit" data-submit-btn="export"
                        class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                        <i class="ri-download-2-line text-[18px]"></i>
                        <span>Proses Export</span>
                    </button>
                    <!-- Tombol Submit Import -->
                    <button type="submit" data-submit-btn="import"
                        class="btn-loading hidden px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                        <i class="ri-upload-2-line text-[18px]"></i>
                        <span>Proses Import</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>