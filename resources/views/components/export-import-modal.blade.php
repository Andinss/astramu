<div id="{{ $id }}" data-modal class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[1px]" data-modal-close></div>

    <!-- Ubah items-start menjadi items-center agar posisi modal di tengah layar -->
    <div class="relative flex min-h-full items-center justify-center p-4 sm:p-8">
        <div data-modal-card class="w-full max-w-lg rounded-xl bg-white shadow-xl max-h-[85vh] overflow-y-auto">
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

                        @if ($validateAction)
                            <!-- Hasil validasi / pratinjau -->
                            <div data-import-feedback class="hidden rounded-xl border px-3.5 py-3 text-[12px] leading-relaxed"></div>

                            <div data-import-preview class="hidden flex-col gap-2.5">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <span class="text-[12px] font-semibold text-slate-700">Hasil Validasi</span>
                                    <span data-preview-summary class="text-[12px] text-slate-500"></span>
                                </div>
                                <div class="max-h-72 overflow-auto rounded-xl border border-slate-200">
                                    <table class="min-w-full text-[11px]">
                                        <thead class="sticky top-0 z-10 bg-slate-50 text-slate-600" data-preview-head></thead>
                                        <tbody class="divide-y divide-slate-100 bg-white" data-preview-body></tbody>
                                    </table>
                                </div>
                                <p class="text-[11px] text-slate-500">
                                    Hanya baris berstatus <span class="font-semibold text-emerald-700">Aman</span> yang akan disimpan.
                                    Perbaiki baris berstatus <span class="font-semibold text-rose-600">Error</span>, lalu validasi ulang.
                                </p>
                            </div>
                        @endif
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
                        @if ($validateAction)
                            <!-- Validasi file dulu; Import hanya aktif bila 100% aman -->
                            <button type="button" data-submit-btn="import" data-validate-btn
                                class="{{ $canExport ? 'hidden' : 'flex' }} px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-semibold items-center justify-center gap-2 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                                <i class="ri-shield-check-line text-[18px] text-emerald-600"></i>
                                <span data-validate-label>Validasi File</span>
                            </button>
                            <button type="submit" data-submit-btn="import" data-import-submit disabled
                                class="hidden px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-600">
                                <i class="ri-upload-2-line text-[18px]"></i>
                                <span>Import Sekarang</span>
                            </button>
                        @else
                            <!-- Tombol Import (default aktif bila user tidak boleh export) -->
                            <button type="submit" data-submit-btn="import" class="{{ $canExport ? 'hidden' : 'flex' }} px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold items-center justify-center">Import</button>
                        @endif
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
        const modalCard = document.querySelector(`#${modalId} [data-modal-card]`);
        const tabBtns = document.querySelectorAll(`#${modalId} .tab-btn`);
        const tabPanels = document.querySelectorAll(`#${modalId} [data-tab-panel]`);
        const submitBtns = document.querySelectorAll(`#${modalId} [data-submit-btn]`);

        // ---------------------------------------------------------------
        // Pratinjau / validasi file import (opsional per halaman)
        // ---------------------------------------------------------------
        const validateUrl = @json($validateAction ?? null);
        const validateBtn = document.querySelector(`#${modalId} [data-validate-btn]`);
        const validateLabel = document.querySelector(`#${modalId} [data-validate-label]`);
        const importSubmitBtn = document.querySelector(`#${modalId} [data-import-submit]`);
        const fileInput = form.querySelector('[data-file-input]');
        const feedbackBox = document.querySelector(`#${modalId} [data-import-feedback]`);
        const previewBox = document.querySelector(`#${modalId} [data-import-preview]`);
        const previewHead = document.querySelector(`#${modalId} [data-preview-head]`);
        const previewBody = document.querySelector(`#${modalId} [data-preview-body]`);
        const previewSummaryEl = document.querySelector(`#${modalId} [data-preview-summary]`);

        let isValidated = false;
        let validatedFileKey = null;

        const fileKey = (file) => file ? `${file.name}|${file.size}|${file.lastModified}` : null;

        const setModalWidth = (wide) => {
            if (!modalCard) return;
            modalCard.classList.toggle('max-w-4xl', wide);
            modalCard.classList.toggle('max-w-lg', !wide);
        };

        const hideFeedback = () => {
            if (!feedbackBox) return;
            feedbackBox.classList.add('hidden');
            feedbackBox.textContent = '';
        };

        const showFeedback = (type, message) => {
            if (!feedbackBox) return;

            const styles = {
             error: ['border-red-600', 'bg-red-500', 'text-white'],


  success: [ 'bg-green-500', 'text-white'],
  info: ['bg-emerald-500', 'text-white'],
            };

            feedbackBox.classList.remove(
                 'hidden',

   'bg-red-500', 'text-white',

 'bg-emerald-500', 'text-white',

  'bg-slate-500', 'text-white',
            );
            feedbackBox.classList.add(...(styles[type] || styles.info));
            feedbackBox.textContent = message;
        };

        const resetPreview = () => {
            isValidated = false;
            validatedFileKey = null;

            if (importSubmitBtn) {
                importSubmitBtn.disabled = true;
                importSubmitBtn.classList.add('hidden');
                importSubmitBtn.classList.remove('flex');
            }

            if (previewHead) previewHead.innerHTML = '';
            if (previewBody) previewBody.innerHTML = '';
            if (previewSummaryEl) previewSummaryEl.textContent = '';
            if (previewBox) {
                previewBox.classList.add('hidden');
                previewBox.classList.remove('flex');
            }

            setModalWidth(false);
        };

        const resetValidation = () => {
            resetPreview();
            hideFeedback();
        };

        const setValidating = (loading) => {
            if (validateBtn) validateBtn.disabled = loading;
            if (validateLabel) validateLabel.textContent = loading ? 'Memvalidasi...' : 'Validasi File';

            if (importSubmitBtn) {
                importSubmitBtn.disabled = loading || !isValidated;
            }
        };

        const firstValidationError = (payload) => {
            const errors = payload?.errors || {};
            const first = Object.values(errors)[0];

            return Array.isArray(first) && first.length ? first[0] : null;
        };

        const badge = (row) => {
            const span = document.createElement('span');
            const safe = row.status === 'valid';

          span.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold text-white ' +
    (safe ? 'bg-emerald-500 ' : 'bg-red-600 ');
span.textContent = safe ? 'Aman' : 'Error';

            return span;
        };

        const renderPreview = (payload) => {
            if (!previewHead || !previewBody) return;

            const columns = Array.isArray(payload.columns) ? payload.columns : [];
            const rows = Array.isArray(payload.rows) ? payload.rows : [];

            previewHead.innerHTML = '';
            previewBody.innerHTML = '';

            const headRow = document.createElement('tr');
            const headings = ['Baris', 'Status', ...columns];

            headings.forEach(label => {
                const th = document.createElement('th');
                th.className = 'px-3 py-2 text-left font-semibold whitespace-nowrap';
                th.textContent = label;
                headRow.appendChild(th);
            });

            previewHead.appendChild(headRow);

            rows.forEach(row => {
                const tr = document.createElement('tr');
                if (row.status === 'error') tr.className = 'bg-rose-50/60';

                const lineCell = document.createElement('td');
                lineCell.className = 'px-3 py-2 text-slate-500 whitespace-nowrap';
                lineCell.textContent = row.line ?? '-';
                tr.appendChild(lineCell);

                const statusCell = document.createElement('td');
                statusCell.className = 'px-3 py-2 whitespace-nowrap';
                statusCell.appendChild(badge(row));
                tr.appendChild(statusCell);

                columns.forEach((_, index) => {
                    const td = document.createElement('td');
                    td.className = 'px-3 py-2 text-slate-700 whitespace-nowrap max-w-[220px] truncate';
                    td.textContent = row.cells?.[index] ?? '-';
                    td.title = row.cells?.[index] ?? '-';
                    tr.appendChild(td);
                });

                previewBody.appendChild(tr);

                // Pesan error ditampilkan selebar tabel agar tidak perlu
                // scroll horizontal untuk membacanya.
                if (row.status === 'error' && row.message) {
                    const messageRow = document.createElement('tr');
                    messageRow.className = 'bg-rose-50/60';

                    const messageCell = document.createElement('td');
                    messageCell.colSpan = headings.length;
                    messageCell.className = 'px-3 pb-2.5 pt-0 text-rose-700 whitespace-pre-line';
                    messageCell.textContent = `Baris ${row.line}: ${row.message}`;

                    messageRow.appendChild(messageCell);
                    previewBody.appendChild(messageRow);
                }
            });

            const summary = payload.summary || {};
            const total = Number(summary.total || rows.length);
            const valid = Number(summary.valid || 0);
            const invalid = Number(summary.invalid || 0);
            const safe = Boolean(summary.safe) && total > 0 && invalid === 0;

            if (previewSummaryEl) {
                previewSummaryEl.textContent = `${total} baris • ${valid} aman • ${invalid} error`;
            }

            isValidated = safe;
            validatedFileKey = safe ? fileKey(fileInput?.files?.[0]) : null;

            if (importSubmitBtn) {
                importSubmitBtn.disabled = !safe;
                importSubmitBtn.classList.toggle('hidden', !safe);
                importSubmitBtn.classList.toggle('flex', safe);
            }

            if (previewBox) {
                previewBox.classList.remove('hidden');
                previewBox.classList.add('flex');
                previewBox.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }

            setModalWidth(true);

            if (safe) {
                showFeedback('success', 'Semua baris aman. Import Sekarang sudah bisa dijalankan.');
            } else {
                showFeedback('error', `${invalid} baris error. Perbaiki file lalu klik Validasi lagi.`);
            }
        };

        if (validateUrl && validateBtn && fileInput) {
            // File berubah / dihapus → hasil validasi lama tidak berlaku lagi.
            fileInput.addEventListener('change', resetValidation);
            fileInput.closest('[data-file-upload]')?.addEventListener('file:change', resetValidation);

            validateBtn.addEventListener('click', async () => {
                const file = fileInput.files?.[0];

                if (!file) {
                    resetValidation();
                    showFeedback('error', 'Pilih file Excel/CSV terlebih dahulu.');
                    return;
                }

                resetPreview();
                setValidating(true);
                showFeedback('info', 'Memvalidasi isi file, tidak ada data yang disimpan...');

                try {
                    const body = new FormData();
                    body.append('import_file', file);

                    const token = form.querySelector('input[name="_token"]')?.value;
                    if (token) body.append('_token', token);

                    const response = await fetch(validateUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body,
                    });

                    const payload = await response.json().catch(() => ({}));

                    if (!response.ok || !payload.ok) {
                        const message = payload.message
                            || firstValidationError(payload)
                            || 'File tidak dapat divalidasi. Periksa format lalu coba lagi.';
                        resetPreview();
                        showFeedback('error', message);
                        return;
                    }

                    renderPreview(payload);
                } catch (error) {
                    resetPreview();
                    showFeedback('error', 'Gagal memvalidasi file. Periksa koneksi lalu coba lagi.');
                } finally {
                    setValidating(false);
                }
            });

            // Import hanya boleh jalan untuk file yang sudah divalidasi & aman.
            form.addEventListener('submit', function (event) {
                const importPanel = form.querySelector('[data-tab-panel="import"]');
                const isImportTab = importPanel && !importPanel.classList.contains('hidden');
                if (!isImportTab) return;

                const file = fileInput.files?.[0];

                if (!isValidated || !file || validatedFileKey !== fileKey(file)) {
                    event.preventDefault();
                    showFeedback('error', 'Validasi file terlebih dahulu. Import hanya bisa dijalankan setelah semua baris aman.');
                    return;
                }

                if (importSubmitBtn) importSubmitBtn.disabled = true;
            });
        }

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
                    const isImportSubmit = btn === importSubmitBtn;
                    const show = btn.dataset.submitBtn === target && (!isImportSubmit || isValidated);

                    btn.classList.toggle('hidden', !show);
                    btn.classList.toggle('flex', show);
                });
                setModalWidth(target === 'import' && previewBox && !previewBox.classList.contains('hidden'));
            });
        });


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
