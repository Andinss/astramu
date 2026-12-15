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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 @error('permissions') field-invalid-group @enderror">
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