@php
    $formUnit = $unit ?? null;
    $isEdit = (bool) $unit;

    $rawStatus = old('is_active', $formUnit?->is_active);

    $statusValue = ($rawStatus === 1 || $rawStatus === true || $rawStatus === '1' || $rawStatus === 'true') ? 'true' : 'false';
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
    id="formUnit">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Unit -->
 @include('components.unit.form.section-a')

    <!-- Footer Action Bar -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan nama dan kode unit telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-unit') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Unit' : 'Simpan Unit' }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const radios = document.querySelectorAll('input[name="is_active"]');
        radios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                radios.forEach(r => {
                    const label = r.closest('label');
                    label.classList.remove('border-blue-600', 'bg-blue-50', 'text-blue-700', 'font-semibold');
                    label.classList.add('border-slate-200', 'bg-white', 'text-slate-900', 'font-medium');
                });

                const selectedLabel = e.target.closest('label');
                selectedLabel.classList.remove('border-slate-200', 'bg-white', 'text-slate-900', 'font-medium');
                selectedLabel.classList.add('border-blue-600', 'bg-blue-50', 'text-blue-700', 'font-semibold');
            });
        });
    });
</script>
