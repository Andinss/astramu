@php
    $formUnit = $unit ?? null;
    $isEdit = (bool) $unit;

    $rawStatus = old('is_active', $formUnit?->is_active);

    // Default form tambah = Aktif (mengikuti default kolom is_active di DB).
    $statusValue = $rawStatus === null
        ? 'true'
        : (($rawStatus === 1 || $rawStatus === true || $rawStatus === '1' || $rawStatus === 'true') ? 'true' : 'false');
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
    @include('components.unit.form.footer')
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
