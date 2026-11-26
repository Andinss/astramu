@php
    $formAcademicPeriod = $academicPeriod ?? null;
    $isEdit = (bool) $formAcademicPeriod;
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formAcademicPeriod"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Periode Akademik -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-calendar-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Periode Akademik</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Nama Periode -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="name">
                    Nama Periode <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                        id="name" name="name" type="text" required
                        placeholder="Contoh: Ganjil 2024/2025"
                        value="{{ old('name', $formAcademicPeriod?->name) }}">
                    <i class="ri-bookmark-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('name')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Nama periode akademik yang akan ditampilkan.</span>
                @enderror
            </div>

            <!-- Tahun Akademik -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="academicYear">
                    Tahun Akademik <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('academic_year') border-red-400 @enderror"
                        id="academicYear" name="academic_year" type="number" min="2000" max="2100" required
                        placeholder="Contoh: 2025"
                        value="{{ old('academic_year', $formAcademicPeriod?->academic_year) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('academic_year')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Tahun akademik (contoh: 2025).</span>
                @enderror
            </div>

            <!-- Tipe Semester -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="semesterType">
                    Tipe Semester <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('semester_type') border-red-400 @enderror"
                        id="semesterType" name="semester_type" required>
                        <option value="" disabled @selected(!old('semester_type', $formAcademicPeriod?->semester_type))>Pilih Semester</option>
                        <option value="odd" @selected(old('semester_type', $formAcademicPeriod?->semester_type) === 'odd')>Ganjil (Odd)</option>
                        <option value="even" @selected(old('semester_type', $formAcademicPeriod?->semester_type) === 'even')>Genap (Even)</option>
                    </select>
                    <i class="ri-calendar-event-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i class="ri-arrow-down-s-line text-[18px] text-slate-500 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
                @error('semester_type')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Pilih semester ganjil atau genap.</span>
                @enderror
            </div>

            <!-- Tanggal Mulai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="startDate">
                    Tanggal Mulai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('start_date') border-red-400 @enderror"
                        id="startDate" name="start_date" type="text" data-datepicker required autocomplete="off" placeholder="YYYY-MM-DD"
                        value="{{ old('start_date', $formAcademicPeriod?->start_date?->format('Y-m-d')) }}">
                    <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('start_date')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Tanggal awal periode akademik.</span>
                @enderror
            </div>

            <!-- Tanggal Selesai -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="endDate">
                    Tanggal Selesai <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('end_date') border-red-400 @enderror"
                        id="endDate" name="end_date" type="text" data-datepicker required autocomplete="off" placeholder="YYYY-MM-DD"
                        value="{{ old('end_date', $formAcademicPeriod?->end_date?->format('Y-m-d')) }}">
                    <i class="ri-calendar-check-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('end_date')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Tanggal akhir periode akademik.</span>
                @enderror
            </div>

            <!-- Status Aktif -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Status Periode <span class="text-red-600">*</span>
                </label>
                @php
                    $statusValue = old('is_active', $formAcademicPeriod?->is_active ?? true);
                @endphp
                <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == 1 ? 'border-blue-600 bg-blue-50 text-blue-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="1"
                            @checked($statusValue == 1) />
                        <span>Aktif</span>
                    </label>
                    <label
                        class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border cursor-pointer text-[13px] transition-all {{ $statusValue == 0 ? 'border-slate-400 bg-slate-100 text-slate-700 font-semibold' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium' }}">
                        <input class="accent-blue-600 w-4 h-4" name="is_active" type="radio" value="0"
                            @checked($statusValue == 0) />
                        <span>Nonaktif</span>
                    </label>
                </div>
                @error('is_active')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Hanya satu periode yang boleh aktif.</span>
                @enderror
            </div>
        </div>
    </section>

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data periode akademik telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-academic-period') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Periode' : 'Simpan Periode' }}</span>
            </button>
        </div>
    </div>
</form>