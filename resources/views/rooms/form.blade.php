@php
    $formRoom = $room ?? null;
    $isEdit = (bool) $formRoom;
    $statusValue = old('is_active', $formRoom?->is_active ?? true);

    // Opsi value dikirim apa adanya dari <select>; backend tidak menentukan prefix kode.
    $buildingOptions = ['A' => 'Gedung Baru', 'B' => 'Gedung Lama'];
    $typeCodeOptions = [
        '1' => 'Ruang Kelas',
        'R' => 'Ruang Rektor',
        '3' => 'Ruang Fakultas',
        '4' => 'Ruang Laboratorium',
    ];
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formRoom"
    enctype="multipart/form-data" data-room-id="{{ $formRoom?->id ?? '' }}">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Ruangan -->
        @include('components.room.form.section-a')

        <!-- Section B: Foto Ruangan -->
        @include('components.room.form.section-b')

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data ruangan telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-room') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Ruangan' : 'Simpan Ruangan' }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    (() => {
        const building = document.getElementById('building');
        const typeCode = document.getElementById('typeCode');
        const preview = document.getElementById('code-preview');

        if (!building || !typeCode || !preview) return;

        const defaultPlaceholder = 'Pilih gedung dan tipe ruangan';
        let debounceTimer = null;
        let requestController = null;

        const resetPreview = () => {
            clearTimeout(debounceTimer);

            if (requestController) {
                requestController.abort();
                requestController = null;
            }

            preview.value = '';
            preview.placeholder = defaultPlaceholder;
        };

        const requestPreview = () => {
            const buildingValue = building.value;
            const typeValue = typeCode.value;

            // Reset jika salah satu select belum dipilih.
            if (!buildingValue || !typeValue) {
                resetPreview();
                return;
            }

            preview.value = '';
            preview.placeholder = 'Memuat kode...';

            // Debounce 200ms agar tidak memanggil endpoint pada setiap perubahan.
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(async () => {
                if (requestController) requestController.abort();
                requestController = new AbortController();

                const url = new URL(preview.dataset.endpoint, window.location.origin);
                url.searchParams.set('building', buildingValue);
                url.searchParams.set('type_code', typeValue);

                try {
                    const response = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: requestController.signal,
                    });

                    if (!response.ok) throw new Error('Gagal memuat kode');

                    const data = await response.json();
                    preview.value = data.code ?? '';
                    preview.placeholder = defaultPlaceholder;
                } catch (error) {
                    if (error.name === 'AbortError') return;

                    preview.value = '';
                    preview.placeholder = 'Gagal memuat kode';
                }
            }, 200);
        };

        building.addEventListener('change', requestPreview);
        typeCode.addEventListener('change', requestPreview);

        // Setelah validasi gagal: kombinasi sudah dipilih, tetapi preview belum terisi.
        if (building.value && typeCode.value && !preview.value) {
            requestPreview();
        }
    })();
</script>
