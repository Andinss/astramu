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
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-building-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Unit</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kode Unit (Readonly) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kodeUnit">
                    Kode Unit
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code_unit') border-red-400 @enderror"
                        id="kodeUnit" name="code_unit" type="text" readonly
                        placeholder="Otomatis dibuat oleh sistem"
                        value="{{ old('code_unit', $formUnit?->code_unit ?? $generatedCode ?? '') }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code_unit')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kode dibuat otomatis oleh sistem.</span>
                @enderror
            </div>

            <!-- Nama Unit -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="namaUnit">
                    Nama Unit <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                        id="namaUnit" name="name" type="text" required
                        placeholder="Contoh: Fakultas Teknik"
                        value="{{ old('name', $formUnit?->name) }}">
                    <i class="ri-building-2-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nama unit yang akan ditampilkan di sistem.</span>
                @enderror
            </div>

            <!-- Deskripsi (full width) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="deskripsiUnit">
                    Deskripsi Unit
                </label>
                <div class="relative">
                    <textarea
                        class="w-full pl-9 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all resize-none @error('description') border-red-400 @enderror"
                        id="deskripsiUnit" name="description" rows="3"
                        placeholder="Contoh: Unit pengelola sarana dan prasarana fakultas">{{ old('description', $formUnit?->description) }}</textarea>
                    <i class="ri-file-text-line text-[18px] text-slate-500 absolute left-3 top-3"></i>
                </div>
                @error('description')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Penjelasan singkat tentang unit ini (opsional).</span>
                @enderror
            </div>

            <!-- Status (Radio) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Status Unit <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue === 'true' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="true"
                            @checked($statusValue === 'true') />
                        <span>Aktif</span>
                    </label>
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue === 'false' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="false"
                            @checked($statusValue === 'false') />
                        <span>Nonaktif</span>
                    </label>
                </div>
                @error('is_active')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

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