@php
    $formRole = $role ?? null;
    $hasOldInput = session()->hasOldInput();
    $selectedPermissions = $hasOldInput ? (array) old('permissions', []) : (array) $selected;
    $totalActions = collect($modules)->sum(fn ($module) => count($module['actions']));
     $statusValue = old('is_active', $formRole?->is_active ? 'true' : 'false');
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formRole">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Peran -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-shield-user-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Peran</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nama Peran -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="namaRole">
                    Nama Peran / Role <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                        id="namaRole" name="name" placeholder="Contoh: Admin Sarpras" required type="text"
                        value="{{ old('name', $formRole?->name) }}" />
                    <i class="ri-shield-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nama unik peran yang akan ditampilkan di
                        sistem.</span>
                @enderror
            </div>

            <!-- Kode Peran -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kodeRole">
                    Kode Peran (Slug) <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('slug') border-red-400 @enderror"
                        id="kodeRole" name="slug" placeholder="Otomatis dibuat oleh sistem" readonly
                        pattern="[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*"
                        title="Huruf (besar/kecil), angka, dan tanda minus saja"
                        value="{{ old('slug', $formRole?->slug ?? $generatedCode ?? '') }}" />
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('slug')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kode unik internal untuk keperluan sistem &amp;
                        middleware — otomatis dari sistem, tidak bisa diubah di sini.</span>
                @enderror
            </div>

            <!-- Deskripsi (Full width) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="deskripsiRole">
                    Deskripsi Peran
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('description') border-red-400 @enderror"
                        id="deskripsiRole" name="description"
                        placeholder="Contoh: Pengelola inventaris, peminjaman, dan keluhan sarpras" type="text"
                        value="{{ old('description', $formRole?->description) }}" />
                    <i
                        class="ri-file-text-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('description')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Penjelasan singkat tentang tanggung jawab peran
                        ini.</span>
                @enderror
            </div>

            <!-- Status Aktif (Radio Buttons) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Status Peran <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue === 'aktif' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="status" type="radio" value="aktif"
                            @checked($statusValue === 'true') />
                        <span>Aktif</span>
                    </label>
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue === 'nonaktif' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="status" type="radio" value="nonaktif"
                            @checked($statusValue === 'false') />
                        <span>Nonaktif</span>
                    </label>
                </div>
                @error('status')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </section>

    <!-- Section B: Hak Akses Aksi (Permission) -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-lock-password-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Hak Akses Halaman</h2>
            </div>
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input class="w-4 h-4 accent-blue-600 cursor-pointer" id="checkAll" type="checkbox"
                    @checked($totalActions > 0 && count($selectedPermissions) === $totalActions)>
                <span class="text-[12px] font-semibold text-slate-700">Pilih Semua</span>
            </label>
        </div>

        @error('permissions')
            <span class="text-[12px] text-red-600 -mt-2 block">{{ $message }}</span>
        @enderror

        @if ($formRole?->isSuperAdmin())
            <div class="bg-blue-50 border border-blue-200 rounded-xl px-3.5 py-2.5 flex items-start gap-2 text-[12px] text-blue-800">
                <i class="ri-information-line mt-0.5 text-blue-600"></i>
                <span>SuperAdmin otomatis memiliki seluruh izin (termasuk modul Izin). Semua checkbox di bawah akan tersimpan aktif.</span>
            </div>
        @endif

        @if (count($modules) === 0)
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-start gap-3">
                <i class="ri-error-warning-line text-amber-600 mt-0.5"></i>
                <div class="text-[12px] text-slate-600 leading-relaxed">
                    Belum ada data permission pada sistem. Jalankan seeder permission terlebih dahulu.
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
            @foreach ($modules as $module)
                @php
                    $moduleChecked = count($module['actions']) > 0
                        && collect($module['actions'])->every(fn ($action) => in_array($action['name'], $selectedPermissions, true));
                @endphp
                <div
                    class="flex flex-col gap-2.5 px-4 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition-all">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <i class="{{ $module['icon'] }} text-blue-600 text-[18px]"></i>
                            <div class="flex flex-col min-w-0">
                                <span class="text-[13px] font-semibold text-slate-900">{{ $module['label'] }}</span>
                                <span class="text-[11px] text-slate-500 truncate">{{ $module['description'] }}</span>
                            </div>
                        </div>
                        <label
                            class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 cursor-pointer select-none shrink-0"
                            title="Pilih semua aksi untuk {{ $module['label'] }}">
                            <input class="module-checkbox w-4 h-4 accent-blue-600 cursor-pointer" type="checkbox"
                                data-module="{{ $module['key'] }}" @checked($moduleChecked) />
                            <span>Semua</span>
                        </label>
                    </div>

                    <div class="flex items-center flex-wrap gap-1.5">
                        @foreach ($module['actions'] as $action)
                            <label
                                class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition-all">
                                <input class="permission-checkbox w-3.5 h-3.5 accent-blue-600 cursor-pointer"
                                    name="permissions[]" type="checkbox" value="{{ $action['name'] }}"
                                    data-module="{{ $module['key'] }}"
                                    @checked(in_array($action['name'], $selectedPermissions, true)) />
                                <span class="text-[11px] font-medium text-slate-700">{{ $action['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Catatan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-start gap-3">
            <i class="ri-information-line text-blue-600 mt-0.5"></i>
            <div class="text-[12px] text-slate-600 leading-relaxed">
                <strong class="font-semibold text-slate-800 block mb-0.5">Catatan:</strong>
                Centang aksi yang boleh dilakukan peran pada tiap halaman. Misalnya: hanya <strong>Lihat</strong>
                (read-only), <strong>Lihat + Tambah</strong> (create), atau <strong>Lihat + Ubah</strong> (update).
                Pastikan aksi <strong>Lihat</strong> ikut dicentang bila memilih aksi lain, agar halaman tetap bisa
                diakses.
            </div>
        </div>
    </section>

    <!-- Form Footer Action Bar -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan nama peran dan hak akses telah diverifikasi sebelum disimpan ke basis data kampus.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-role') }}">
                Batal
            </a>
            <button
                class="px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $formRole ? 'Perbarui Hak Akses' : 'Simpan Hak Akses' }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    const permissionCheckboxes = () => Array.from(document.querySelectorAll('.permission-checkbox'));
    const moduleCheckboxes = () => Array.from(document.querySelectorAll('.module-checkbox'));

    function getModuleCheckboxes(module) {
        return permissionCheckboxes().filter((cb) => cb.dataset.module === module);
    }

    function syncModuleCheck() {
        moduleCheckboxes().forEach((mc) => {
            const total = getModuleCheckboxes(mc.dataset.module);
            const checked = total.filter((cb) => cb.checked);
            mc.checked = total.length > 0 && total.length === checked.length;
        });
    }

    function syncGlobalCheck() {
        const all = permissionCheckboxes();
        const checked = all.filter((cb) => cb.checked);
        document.getElementById('checkAll').checked = all.length > 0 && all.length === checked.length;
    }

    // Checkbox "Pilih Semua" (semua halaman & semua aksi)
    document.getElementById('checkAll').addEventListener('change', function() {
        permissionCheckboxes().forEach((cb) => {
            cb.checked = this.checked;
        });
        syncModuleCheck();
    });

    // Checkbox "Semua" per halaman
    moduleCheckboxes().forEach((mc) => {
        mc.addEventListener('change', function() {
            getModuleCheckboxes(mc.dataset.module).forEach((cb) => {
                cb.checked = mc.checked;
            });
            syncGlobalCheck();
        });
    });

    // Checkbox aksi per halaman
    permissionCheckboxes().forEach((cb) => {
        cb.addEventListener('change', function() {
            // Bila memilih aksi lain, pastikan "Lihat" halaman itu ikut aktif.
            if (this.checked && !this.value.endsWith('.view')) {
                const view = permissionCheckboxes().find(
                    (c) => c.dataset.module === this.dataset.module && c.value.endsWith('.view')
                );
                if (view && !view.checked) {
                    view.checked = true;
                }
            }
            syncModuleCheck();
            syncGlobalCheck();
        });
    });
</script>
