<div id="{{ $id }}" data-modal class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[1px]" data-modal-close></div>

    <!-- Ubah items-start menjadi items-center agar posisi modal di tengah layar -->
    <div class="relative flex min-h-full items-center justify-center p-4 sm:p-8">
        <div class="w-full max-w-lg rounded-xl bg-white shadow-xl max-h-[85vh] overflow-y-auto">
            <!-- Header Modal -->
            <div class="flex items-start justify-between gap-4 px-6 py-4 border-b border-slate-100">
                <div class="flex flex-col">
                    <h3 class="text-base font-semibold text-slate-900">Export &amp; Import Data</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unduh atau unggah data dengan filter yang sesuai.</p>
                </div>
                <button type="button" data-modal-close class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <i class="ri-close-line text-[20px]"></i>
                </button>
            </div>

            <!-- Tabs (hanya tampil bila role berhak) -->
            @if ($canExport || $canImport)
                <div class="px-6 pt-4">
                    <div class="flex items-center gap-2 border-b border-slate-200">
                        @if ($canExport)
                            <button type="button" data-tab-btn="export"
                                class="tab-btn px-4 pb-2.5 text-[13px] font-semibold border-b-2 border-blue-600 text-blue-700 transition-all">Export</button>
                        @endif
                        @if ($canImport)
                            <button type="button" data-tab-btn="import"
                                class="tab-btn px-4 pb-2.5 text-[13px] transition-all {{ $canExport ? 'font-medium border-b-2 border-transparent text-slate-500 hover:text-slate-800' : 'font-semibold border-b-2 border-blue-600 text-blue-700' }}">Import</button>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form id="form-{{ $id }}" action="{{ $canExport ? $exportAction : $importAction }}" method="POST" enctype="multipart/form-data" onsubmit="{{ $uiOnly ? 'return false;' : 'return true;' }}" class="px-6 py-5 flex flex-col gap-5">
                @csrf
                
                <!-- TAB EXPORT -->
                @if ($canExport)
                    <div data-tab-panel="export" class="flex flex-col gap-4">
                        {{-- SLOT UNTUK FILTER KHUSUS HALAMAN INI --}}
                        {{ $exportFilters ?? '' }}
                        
                        <!-- Pilihan Format -->
                        <div class="flex flex-col gap-1.5 mt-1">
                            <label class="text-xs font-semibold text-slate-600">Format File <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <label class="format-option flex flex-col items-center justify-center gap-1.5 h-20 rounded-xl border cursor-pointer border-slate-200 bg-white hover:bg-slate-50 transition-all">
                                    <input class="sr-only" name="export_format" type="radio" value="pdf" checked>
                                    <i class="ri-file-pdf-2-line text-[24px] text-rose-500"></i>
                                    <span class="text-[13px] font-medium">PDF</span>
                                </label>
                                <label class="format-option flex flex-col items-center justify-center gap-1.5 h-20 rounded-xl border cursor-pointer border-slate-200 bg-white hover:bg-slate-50 transition-all">
                                    <input class="sr-only" name="export_format" type="radio" value="excel">
                                    <i class="ri-file-excel-2-line text-[24px] text-emerald-600"></i>
                                    <span class="text-[13px] font-medium">Excel</span>
                                </label>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- TAB IMPORT -->
                @if ($canImport)
                    <div data-tab-panel="import" class="{{ $canExport ? 'hidden' : 'flex' }} flex-col gap-4">
                        {{-- SLOT UNTUK FILTER/PETUNJUK KHUSUS IMPORT --}}
                        {{ $importFilters ?? '' }}
                        
                        <!-- File Upload -->
                        <div class="flex flex-col gap-1.5" data-file-upload data-file-alt="File import">
                            <label class="text-xs font-semibold text-slate-600">File Excel / CSV <span class="text-red-500">*</span></label>
                            <!-- File Upload — mirip upload berkas di archives/form (data-file-upload) -->
                            <label class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors" data-file-dropzone>
                                <input accept=".xlsx,.xls,.csv" class="hidden" name="import_file" type="file" data-file-input />
                                <i class="ri-upload-cloud-2-line text-[32px] text-slate-400 mb-1.5"></i>
                                <p class="text-[13px] font-semibold text-slate-900">
                                    Tarik file Excel/CSV ke sini, atau <span class="text-blue-700 hover:underline">pilih berkas</span>
                                </p>
                                <span class="text-[11px] text-slate-500 mt-1">File Excel/CSV akan tampil setelah dipilih</span>
                            </label>
                        </div>
                    </div>
                @endif

                <!-- Footer -->
                <div class="pt-4 border-t border-slate-100 flex justify-end gap-2 mt-1">
                    <button type="button" data-modal-close class="px-4 h-10 rounded-xl text-[13px] font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">Batal</button>
                    
                    @if ($canExport)
                        <!-- Tombol Export -->
                        <button type="submit" data-submit-btn="export" class="px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center">Export</button>
                    @endif
                    
                    @if ($canImport)
                        <!-- Tombol Import (default aktif bila user tidak boleh export) -->
                        <button type="submit" data-submit-btn="import" class="{{ $canExport ? 'hidden' : 'flex' }} px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold items-center justify-center">Import</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalId = "{{ $id }}";
        const form = document.getElementById('form-' + modalId);
        const tabBtns = document.querySelectorAll(`#${modalId} .tab-btn`);
        const tabPanels = document.querySelectorAll(`#${modalId} [data-tab-panel]`);
        const submitBtns = document.querySelectorAll(`#${modalId} [data-submit-btn]`);

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const target = this.dataset.tabBtn;
                
                // Ganti Action Form otomatis
                form.action = target === 'import' ? "{{ $importAction }}" : "{{ $exportAction }}";

                tabBtns.forEach(b => {
                    b.classList.remove('border-blue-600', 'text-blue-700', 'font-semibold');
                    b.classList.add('border-transparent', 'text-slate-500', 'font-medium');
                });
                this.classList.remove('border-transparent', 'text-slate-500', 'font-medium');
                this.classList.add('border-blue-600', 'text-blue-700', 'font-semibold');

                tabPanels.forEach(panel => {
                    panel.dataset.tabPanel === target ? panel.classList.replace('hidden', 'flex') : panel.classList.replace('flex', 'hidden');
                });

                submitBtns.forEach(btn => {
                    btn.dataset.submitBtn === target ? btn.classList.replace('hidden', 'flex') : btn.classList.replace('flex', 'hidden');
                });
            });
        });

        // Format Option Styling — sinkronkan tampilan dengan radio yang aktif.
        const formatOptions = document.querySelectorAll(`#${modalId} .format-option`);
        const submitExportBtn = form.querySelector('[data-submit-btn="export"]');
        const printUrl = @json($printAction ?? null);

        const syncFormatStyles = () => {
            formatOptions.forEach(option => {
                const active = option.querySelector('input[name="export_format"]')?.checked;
                option.classList.toggle('border-blue-600', active);
                option.classList.toggle('bg-blue-50', active);
                option.classList.toggle('text-blue-700', active);
                option.classList.toggle('border-slate-200', !active);
                option.classList.toggle('bg-white', !active);
            });

            // Hanya ganti label tombol pada halaman yang punya halaman cetak.
            if (submitExportBtn && printUrl) {
                const format = form.querySelector('input[name="export_format"]:checked')?.value;
                submitExportBtn.textContent = format === 'pdf' ? 'Cetak PDF' : 'Unduh Excel';
            }
        };

        document.querySelectorAll(`#${modalId} input[name="export_format"]`).forEach(input => {
            input.addEventListener('change', syncFormatStyles);
        });
        syncFormatStyles();

        // Export PDF → buka halaman cetak di tab baru (mirip QR-to-PDF di
        // halaman ruangan); Excel → submit form & langsung unduh.
        form.addEventListener('submit', function (event) {
            const exportPanel = form.querySelector('[data-tab-panel="export"]');
            const isExportTab = exportPanel && !exportPanel.classList.contains('hidden');
            const format = form.querySelector('input[name="export_format"]:checked')?.value;

            if (!isExportTab || format !== 'pdf' || !printUrl) {
                return;
            }

            event.preventDefault();

            // Bawa filter yang dipilih ke halaman cetak (GET query string).
            const params = new URLSearchParams();
            exportPanel.querySelectorAll('[name]').forEach(field => {
                if (!field.name || field.name === '_token' || field.name === 'export_format') {
                    return;
                }
                if (field.type === 'file' || field.value === '') {
                    return;
                }
                params.set(field.name, field.value);
            });

            const url = printUrl + (params.toString() ? '?' + params.toString() : '');
            window.open(url, '_blank', 'noopener');
            form.closest('[data-modal]')?.classList.add('hidden');
        });
    });
</script>