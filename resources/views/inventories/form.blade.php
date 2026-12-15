@php
    $formInventory = $inventory ?? null;
    $isEdit = (bool) $formInventory;
    $conditionValue = old('condition', $formInventory?->condition ?? 'baik');

    $buildingOptions = ['A' => 'Gedung Lama', 'B' => 'Gedung Baru'];

    $oldRoomId = old('room_id');
    $selectedRoom = $oldRoomId !== null
        ? $rooms->firstWhere('id', $oldRoomId)
        : $formInventory?->room;

    $selectedBuilding = old('inventory_building', $selectedRoom?->building);
    $selectedRoomId = $selectedRoom?->id;

    $unitOptions = [
        'Unit'    => 'Unit – barang utuh (laptop, AC)',
        'Buah'    => 'Buah (bh) – barang satuan per item',
        'Pcs'     => 'Pcs / Piece – alat tulis / elektronik kecil',
        'Set'     => 'Set – terdiri dari beberapa komponen',
        'Paket'   => 'Paket – pengadaan gabungan',
        'Rim'     => 'Rim – kertas (1 rim = 500 lembar)',
        'Lusin'   => 'Lusin – 12 buah',
        'Box'     => 'Box / Dus – barang kemasan',
        'Roll'    => 'Roll – kabel, selotip, tinta pita',
        'Meter'   => 'Meter (m) – kain, kabel, karpet',
        'Meter2'  => 'Meter persegi (m²) – karpet, lantai',
        'Liter'   => 'Liter (L) – cairan',
        'Mililiter'=> 'Mililiter (ml) – cairan',
        'Kilogram'=> 'Kilogram (kg) – bahan kimia, material',
        'Gram'    => 'Gram (g) – bahan kimia, material',
        'Lembar'  => 'Lembar – dokumen, papan tulis, kaca',
        'Tablet'  => 'Tablet / Kapsul – farmasi/klinik',
        'Botol'   => 'Botol – cairan farmasi',
        'Tabung'  => 'Tabung – gas, APAR',
        'Pasang'  => 'Pasang – sepatu, sarung tangan',
    ];

    $currentUnit = old('unit', $formInventory?->unit);
    if ($currentUnit && !array_key_exists($currentUnit, $unitOptions)) {
        $unitOptions[$currentUnit] = $currentUnit;
    }

    $useLifeOptions = \App\Models\Inventory::USE_LIFE_OPTIONS;
    $currentUseLife = old('use_life_months', $formInventory?->use_life_months ?? 48);

    $priceValue = old('price', $formInventory ? number_format((float) $formInventory->price, 0, '', '.') : '');
    $otherExpensesValue = old('other_expenses', $formInventory ? number_format((float) $formInventory->other_expenses, 0, '', '.') : '');

    $acquisitionPreview = (int) preg_replace('/\D/', '', (string) $priceValue)
        + (int) preg_replace('/\D/', '', (string) $otherExpensesValue);
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
    id="formInventory"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Identitas Aset -->
    @include('components.inventory.form.section-a')

    <!-- Section B: Penempatan & Kondisi -->
    @include('components.inventory.form.section-b')

    <!-- Section C: Foto Pendukung -->
    @include('components.inventory.form.section-c')

    <!-- Footer -->
    @include('components.inventory.form.footer')
</form>

<script type="application/json" id="inventory-form-data">
{!! json_encode([
    'rooms' => $rooms->map(fn ($room) => [
        'id' => $room->id,
        'code' => $room->code,
        'type_label' => $room->type_label,
        'building' => $room->building,
    ])->values(),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>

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

        // Harga perolehan = harga beli + biaya lain-lain (preview saja;
        // server tetap menghitung ulang saat disimpan).
        const acquisitionPreview = document.getElementById('acquisition-cost-preview');
        const priceInput = document.getElementById('price');
        const otherExpensesInput = document.getElementById('other_expenses');

        if (acquisitionPreview && priceInput) {
            const digitsOf = (value) => (value || '').replace(/[^0-9]/g, '');
            const updateAcquisitionPreview = () => {
                const total = (parseInt(digitsOf(priceInput.value), 10) || 0)
                    + (parseInt(digitsOf(otherExpensesInput?.value ?? ''), 10) || 0);
                acquisitionPreview.textContent = new Intl.NumberFormat('id-ID').format(total);
            };

            ['input', 'keyup'].forEach((eventName) => {
                priceInput.addEventListener(eventName, updateAcquisitionPreview);
                otherExpensesInput?.addEventListener(eventName, updateAcquisitionPreview);
            });

            updateAcquisitionPreview();
        }

        const conditionRadios = document.querySelectorAll('input[name="condition"]');

        if (conditionRadios.length > 0) {
            const updateConditionHighlight = (selectedValue) => {
                conditionRadios.forEach(radio => {
                    const label = radio.closest('label');
                    if (!label) return;

                    if (radio.value === selectedValue) {
                        // Highlight aktif
                        label.classList.remove('border-slate-200', 'bg-white', 'text-slate-900', 'font-medium');
                        label.classList.add('border-blue-600', 'bg-blue-50', 'text-blue-700', 'font-semibold');
                    } else {
                        // Hapus highlight
                        label.classList.remove('border-blue-600', 'bg-blue-50', 'text-blue-700', 'font-semibold');
                        label.classList.add('border-slate-200', 'bg-white', 'text-slate-900', 'font-medium');
                    }
                });
            };

            conditionRadios.forEach(radio => {
                radio.addEventListener('change', function () {
                    if (this.checked) {
                        updateConditionHighlight(this.value);
                    }
                });
            });

            const checkedRadio = document.querySelector('input[name="condition"]:checked');
            if (checkedRadio) {
                updateConditionHighlight(checkedRadio.value);
            }
        }
    });
</script>
