@php
    $formRequest = $itemRequest ?? null;
    $isEdit = (bool) $formRequest;

    $uomOptions = [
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

    $spesificationOptions = [
        'Elektronik'              => 'Elektronik – komputer, laptop, printer, proyektor, AC, TV',
        'Mebel/Furnitur'          => 'Mebel / Furnitur – meja, kursi, lemari, rak, sofa',
        'ATK'                     => 'Alat Tulis Kantor (ATK) – kertas, pulpen, tinta, staples',
        'Peralatan Laboratorium'  => 'Peralatan Laboratorium – mikroskop, tabung reaksi, centrifuge, reagen',
        'Peralatan Praktikum'     => 'Peralatan Praktikum / Bengkel – mesin, tool kit, alat ukur',
        'Buku & Media'            => 'Buku & Media Pembelajaran – buku pustaka, jurnal, media ajar',
        'Kendaraan'               => 'Kendaraan – mobil, motor, sepeda operasional',
        'Alat Kebersihan'         => 'Alat Kebersihan – sapu, mesin pembersih, tempat sampah',
        'Peralatan Keamanan'      => 'Peralatan Keamanan – CCTV, APAR, alarm',
        'Komputer & Jaringan'     => 'Komputer & Jaringan – server, router, switch, access point',
        'Perlengkapan Medis'      => 'Perlengkapan Medis – klinik / rumah sakit kampus',
    ];

    $itemTypeOptions = [
        'new'         => 'Baru (New)',
        'replacement' => 'Penggantian (Replacement)',
    ];

    $urgencyOptions = [
        'urgent_important'              => 'Urgent & Penting',
        'important'                     => 'Penting',
        'urgent'                        => 'Urgent',
        'neither_urgent_not_important'  => 'Biasa (Tidak Urgent & Tidak Penting)',
    ];
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
    id="formRequestItem"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    @include('components.item-request.user.form.section-a')
    @include('components.item-request.user.form.section-b')
    @include('components.item-request.user.form.section-c')
    @include('components.item-request.user.form.section-d')

    @include('components.item-request.user.form.footer')
</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const priceInput = document.getElementById('price');
        const qtyInput = document.getElementById('quantity');
        const totalInput = document.getElementById('totalPrice');

        // Format angka ke ribuan: 14850000 → "14.850.000"
        function formatRibuan(value) {
            const number = String(value).replace(/\D/g, ''); // buang semua non-digit
            if (!number) return '';
            return parseInt(number, 10).toLocaleString('id-ID'); // 14.850.000
        }

        // Ambil angka murni dari input: "14.850.000" → 14850000
        function parseRibuan(value) {
            const cleaned = String(value).replace(/\D/g, '');
            return cleaned ? parseInt(cleaned, 10) : 0;
        }

        // Hitung total = price × quantity
        function hitungTotal() {
            const price = parseRibuan(priceInput.value);
            const qty = parseRibuan(qtyInput.value);
            const total = price * qty;

            totalInput.value = total > 0 ? formatRibuan(total) : '';
        }

        // Format saat input price
        priceInput.addEventListener('input', function () {
            const raw = parseRibuan(this.value);
            this.value = raw > 0 ? formatRibuan(raw) : '';
            hitungTotal();
        });

        // Format saat input quantity + hitung total
        qtyInput.addEventListener('input', function () {
            const raw = parseRibuan(this.value);
            this.value = raw > 0 ? formatRibuan(raw) : '';
            hitungTotal();
        });

        // Format nilai awal (saat edit / old input)
        if (priceInput.value) {
            priceInput.value = formatRibuan(parseRibuan(priceInput.value));
        }
        if (qtyInput.value) {
            qtyInput.value = formatRibuan(parseRibuan(qtyInput.value));
        }
        if (totalInput.value) {
            totalInput.value = formatRibuan(parseRibuan(totalInput.value));
        }

        // Hitung ulang saat load (kalau price & qty sudah ada)
        hitungTotal();
    });
</script>
@endpush
