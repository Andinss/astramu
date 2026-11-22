
@php
    $formUser = $user ?? null;
    $isEdit = (bool) $user;
    $statusValue = old('is_active', $user?->is_active ? 'true' : 'false');
@endphp

    <form action="{{ $action }}" method="POST"
        class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
        id="formUser"
        enctype="multipart/form-data">
        @csrf
        @if (strtoupper($method) !== 'POST')
            <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
        @endif

        <!-- Section A: Informasi Akun -->
        <section class="flex flex-col gap-5">
            <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="ri-user-line text-blue-700 text-[22px]"></i>
                    <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Akun</h2>
                </div>
                <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="namaUser">
                        Nama Lengkap <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input
                            class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                            id="namaUser" name="name" type="text" required
                            placeholder="Contoh: Ahmad Fauzi, S.Kom"
                            value="{{ old('name', $formUser?->name) }}">
                        <i class="ri-user-3-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>
                    @error('name')
                        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                    @else
                        <span class="text-[11px] text-slate-500 mt-1 block">Nama lengkap pengguna.</span>
                    @enderror
                </div>

                <!-- Kode User -->
                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kodeUser">
                        Kode User <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input
                            class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code_user') border-red-400 @enderror"
                            id="kodeUser" name="code_user" type="text" required
                            placeholder="Contoh: 2024001"
                            value="{{ old('code_user', $formUser?->code_user) }}">
                        <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>
                    @error('code_user')
                        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                    @else
                        <span class="text-[11px] text-slate-500 mt-1 block">Kode unik internal pengguna.</span>
                    @enderror
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="username">
                        Username <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input
                            class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('username') border-red-400 @enderror"
                            id="username" name="username" type="text" required readonly
                            placeholder="Contoh: ahmad.fauzi"
                            value="{{ old('username', $formUser?->username) }}">
                        <i class="ri-id-card-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>
                    @error('username')
                        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                    @else
                        <span class="text-[11px] text-slate-500 mt-1 block">Username untuk login (tanpa spasi).</span>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="email">
                        Email <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input
                            class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('email') border-red-400 @enderror"
                            id="email" name="email" type="email" required
                            placeholder="Contoh: ahmad.fauzi@kampus.ac.id"
                            value="{{ old('email', $formUser?->email) }}">
                        <i class="ri-mail-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>
                    @error('email')
                        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                    @else
                        <span class="text-[11px] text-slate-500 mt-1 block">Email aktif untuk notifikasi & login.</span>
                    @enderror
                </div>
            </div>

            <!-- Info Password -->
            <div class="bg-yellow-500   rounded-xl p-3.5 flex items-start gap-3">
                <i class="ri-lock-password-line text-white mt-0.5"></i>
                <div class="text-[12px] text-white leading-relaxed">
                    <strong class="font-semibold block mb-0.5">Password Akun</strong>
                    @if ($isEdit)
                        Password tidak dapat diubah dari halaman ini. Gunakan fitur <strong>Reset Password</strong> pada halaman detail pengguna.
                    @else
                        Password akan dibuat otomatis oleh sistem. Pengguna akan diminta mengganti password saat login pertama.
                    @endif
                </div>
            </div>
        </section>

        <!-- Section B: Unit & Peran -->
        <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
            <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="ri-shield-user-line text-blue-700 text-[22px]"></i>
                    <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Unit &amp; Peran</h2>
                </div>
                <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Unit -->
                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unitId">
                        Unit / Lembaga <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <select
                            class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('unit_id') border-red-400 @enderror"
                            id="unitId" name="unit_id" required>
                            <option value="" disabled @selected(!old('unit_id', $formUser?->unit_id))>-- Pilih Unit --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}"
                                    @selected(old('unit_id', $formUser?->unit_id) == $unit->id)>
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                    @error('unit_id')
                        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="roleId">
                        Peran / Role <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <select
                            class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('role_id') border-red-400 @enderror"
                            id="roleId" name="role_id" required>
                            <option value="" disabled @selected(!old('role_id', $formUser?->role_id))>-- Pilih Peran --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}"
                                    @selected(old('role_id', $formUser?->role_id) == $role->id)>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                    @error('role_id')
                        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                        Status Akun <span class="text-red-600">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                        <label
                            class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == '1' ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                            <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="1"
                                @checked($statusValue == 'true') />
                            <span>Aktif</span>
                        </label>
                        <label
                            class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == '0' ? 'border-slate-400 bg-slate-100 text-slate-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                            <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="0"
                                @checked($statusValue == 'false') />
                            <span>Nonaktif</span>
                        </label>
                    </div>
                    @error('is_active')
                        <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section C: Foto Profil (Opsional) -->
   

        <!-- Footer -->
        <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-[12px] text-slate-500">
                Pastikan data pengguna telah diverifikasi sebelum disimpan.
            </p>
            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                    href="{{ route('data-user') }}">
                    Batal
                </a>
                <button
                    class=" btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                    type="submit">
                    <i class="ri-save-3-line text-[18px]"></i>
                    <span>{{ $isEdit ? 'Perbarui Pengguna' : 'Simpan Pengguna' }}</span>
                </button>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            // Username otomatis ikut sama dengan Kode User — tidak bisa di
            // ketik. Saat Kode User berubah, Username ikut sama.
            (() => {
                const kodeUserInput = document.getElementById('kodeUser');
                const usernameInput = document.getElementById('username');

                if (! kodeUserInput || ! usernameInput) return;

                const syncUsername = () => {
                    usernameInput.value = kodeUserInput.value.trim();
                };

                kodeUserInput.addEventListener('input', syncUsername);

                // Sinkron awal supaya username ikut isi kode_user.
                syncUsername();
            })();
        </script>
    @endpush
