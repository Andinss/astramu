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
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') field-invalid @enderror"
                        id="namaRole" name="name" placeholder="Contoh: Admin Sarpras" required type="text"
                        data-allow="[\p{L}\p{M}\p{N}\s.,'’()&/+\-]"
                        minlength="2" maxlength="100"
                        value="{{ old('name', $formRole?->name) }}" />
                    <i class="ri-shield-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kode Peran -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kodeRole">
                    Kode Peran (Slug) <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('slug') field-invalid @enderror"
                        id="kodeRole" name="slug" placeholder="Otomatis dibuat oleh sistem" readonly
                        minlength="2" maxlength="100"
                        pattern="[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*"
                        title="Huruf (besar/kecil), angka, dan tanda minus saja"
                        value="{{ old('slug', $formRole?->slug ?? $generatedCode ?? '') }}" />
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('slug')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Deskripsi (Full width) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="deskripsiRole">
                    Deskripsi Peran
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('description') field-invalid @enderror"
                        id="deskripsiRole" name="description"
                        maxlength="255"
                        placeholder="Contoh: Pengelola inventaris, peminjaman, dan keluhan sarpras" type="text"
                        value="{{ old('description', $formRole?->description) }}" />
                    <i
                        class="ri-file-text-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('description')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Status Aktif (Radio Buttons) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Status Peran <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2.5 pt-0.5 @error('status') field-invalid-group @enderror">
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