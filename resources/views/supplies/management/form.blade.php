@php
    $formSupply = $supply ?? null;
    $isEdit = (bool) $formSupply;
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
    id="formSupply"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Persediaan -->
    @include('components.supplies.form.section-a')
    <!-- Section B: Foto Barang -->
    @include('components.supplies.form.section-b')

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data persediaan telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-supplie') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Persediaan' : 'Simpan Persediaan' }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const rupiahInputs = document.querySelectorAll('.input-rupiah');
        rupiahInputs.forEach(input => {
            input.addEventListener('keyup', function() {
                let value = this.value.replace(/[^0-9]/g, '');
                if (value) {
                    this.value = new Intl.NumberFormat('id-ID').format(value);
                } else {
                    this.value = '';
                }
            });

            input.closest('form').addEventListener('submit', function() {
                input.value = input.value.replace(/\./g, '');
            });
        });
    });
</script>
