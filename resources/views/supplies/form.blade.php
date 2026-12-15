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
    @include('components.supplies.management.form.section-a')

    <!-- Section B: Foto Barang -->
    @include('components.supplies.management.form.section-b')

    <!-- Footer -->
    @include('components.supplies.management.form.footer')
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
