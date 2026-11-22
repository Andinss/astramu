<div id="{{ $id }}" data-modal class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[1px]" data-modal-close></div>

    <!-- Posisi modal di tengah layar (sama seperti modal Export & Import) -->
    <div class="relative flex min-h-full items-center justify-center p-4 sm:p-8">
        <div class="w-full max-w-lg rounded-xl bg-white shadow-xl max-h-[85vh] overflow-y-auto">
            <!-- Header Modal -->
            <div class="flex items-start justify-between gap-4 px-6 py-4 border-b border-slate-100">
                <div class="flex flex-col">
                    <h3 class="text-base font-semibold text-slate-900">Export Data</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unduh data dengan filter yang sesuai.</p>
                </div>
                <button type="button" data-modal-close
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <i class="ri-close-line text-[20px]"></i>
                </button>
            </div>

            <!-- Form (uiOnly=true → submit diblokir untuk halaman yang belum aktif) -->
            <form id="form-{{ $id }}" action="{{ $exportAction }}" method="POST" enctype="multipart/form-data"
                onsubmit="{{ $uiOnly ? 'return false;' : 'return true;' }}" class="px-6 py-5 flex flex-col gap-5">
                @csrf

                <!-- Filter per halaman (kolom kategorikal, disesuaikan tiap page) -->
                <div class="flex flex-col gap-4">
                    {{ $exportFilters ?? '' }}
                </div>

                <!-- Pilihan Format -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Format File <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label
                            class="format-option flex flex-col items-center justify-center gap-1.5 h-20 rounded-xl border cursor-pointer border-slate-200 bg-white hover:bg-slate-50 transition-all">
                            <input class="sr-only" name="export_format" type="radio" value="pdf" checked>
                            <i class="ri-file-pdf-2-line text-[24px] text-rose-500"></i>
                            <span class="text-[13px] font-medium">PDF</span>
                        </label>
                        <label
                            class="format-option flex flex-col items-center justify-center gap-1.5 h-20 rounded-xl border cursor-pointer border-slate-200 bg-white hover:bg-slate-50 transition-all">
                            <input class="sr-only" name="export_format" type="radio" value="excel">
                            <i class="ri-file-excel-2-line text-[24px] text-emerald-600"></i>
                            <span class="text-[13px] font-medium">Excel</span>
                        </label>
                    </div>
                </div>

                <!-- Footer -->
                <div class="pt-4 border-t border-slate-100 flex justify-end gap-2 mt-1">
                    <button type="button" data-modal-close
                        class="px-4 h-10 rounded-xl text-[13px] font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">Batal</button>
                    <button type="submit"
                        class="px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center">Export</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalId = "{{ $id }}";
        const form = document.getElementById('form-' + modalId);
        const printUrl = @json($printAction ?? null);
        const formatOptions = document.querySelectorAll(`#${modalId} .format-option`);

        const syncFormatStyles = () => {
            formatOptions.forEach(option => {
                const active = option.querySelector('input[name="export_format"]')?.checked;
                option.classList.toggle('border-blue-600', active);
                option.classList.toggle('bg-blue-50', active);
                option.classList.toggle('text-blue-700', active);
                option.classList.toggle('border-slate-200', !active);
                option.classList.toggle('bg-white', !active);
            });
        };

        document.querySelectorAll(`#${modalId} input[name="export_format"]`).forEach(input => {
            input.addEventListener('change', syncFormatStyles);
        });
        syncFormatStyles();

        // PDF → buka halaman cetak di tab baru (pola QR-to-PDF); Excel → download.
        form.addEventListener('submit', function (event) {
            const format = form.querySelector('input[name="export_format"]:checked')?.value;
            if (format !== 'pdf' || !printUrl) {
                return;
            }

            event.preventDefault();

            const params = new URLSearchParams();
            form.querySelectorAll('[name]').forEach(field => {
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
