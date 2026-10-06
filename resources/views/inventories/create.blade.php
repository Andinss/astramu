@extends('layouts.layout')
@section('content')
   <x-page-header
        title=""
        description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Inventaris', 'url' => route('data-inventory')],
            ['label' => 'Tambah Inventaris', 'url' => route('inventory.create')],
        ]"
    />

<form action="#" class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formTambahAset" method="POST">

    <!-- Section A: Informasi Barang / Aset -->
    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-archive-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Barang / Aset</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kode Aset -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kodeAset">
                    Kode Aset (ID Registrasi) <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-[13px] font-semibold text-blue-700 focus:outline-none cursor-not-allowed" id="kodeAset" name="kode_aset" readonly type="text" value="AST-2024-ELK-0482"/>
                    <i class="ri-fingerprint-line text-[18px] text-blue-700 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                <span class="text-[11px] text-slate-500 mt-1 block">Nomor registrasi unik sistem otomatis berdasar klasifikasi aset.</span>
            </div>

            <!-- Nama Barang -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="namaAset">
                    Nama Barang / Aset <span class="text-red-600">*</span>
                </label>
                <input class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" id="namaAset" name="nama_aset" placeholder="Contoh: Proyektor Laser Epson EB-L210W" required type="text" value="Proyektor Laser Epson EB-L210W 4500 Lumens"/>
            </div>

            <!-- Kategori Barang -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kategoriAset">
                    Kategori Aset <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all" id="kategoriAset" name="kategori_aset" required>
                        <option selected value="elektronik">Peralatan Elektronik &amp; IT</option>
                        <option value="furnitur">Furnitur &amp; Meubelair Kampus</option>
                        <option value="laboratorium">Sarana Laboratorium &amp; Riset</option>
                        <option value="kendaraan">Kendaraan Operasional Dinas</option>
                        <option value="utilitas">Mesin, HVAC &amp; Utilitas Bangunan</option>
                    </select>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
            </div>

            <!-- Merk & Spesifikasi Singkat -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="merkSpesifikasi">
                    Merk / Spesifikasi <span class="text-red-600">*</span>
                </label>
                <input class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" id="merkSpesifikasi" name="merk_spesifikasi" placeholder="Contoh: Epson EB-L210W (Laser 3LCD)" required type="text" value="Epson EB-L210W (Laser 3LCD)"/>
            </div>

            <!-- Nomor Seri / Serial Number (Full width) -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="serialNumber">
                    Nomor Seri Pabrikan (Serial Number)
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" id="serialNumber" name="serial_number" placeholder="Contoh: SN-9821387491-X" type="text" value="SN-9821387491-X"/>
                    <i class="ri-barcode-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                <span class="text-[11px] text-slate-500 mt-1 block">Nomor identifikasi dari pabrikan unit untuk keperluan klaim garansi resmi.</span>
            </div>
        </div>
    </section>

    <!-- Section B: Penempatan & Kondisi -->
    <section class="flex flex-col gap-5 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-map-pin-2-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">B. Penempatan &amp; Kondisi</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Gedung Kampus -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="gedungKampus">
                    Lokasi Gedung <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all" id="gedungKampus" name="gedung_kampus" required>
                        <option selected>Gedung Rektorat Terpadu</option>
                        <option>Gedung Kuliah A (Soshum)</option>
                        <option>Gedung Kuliah B (Saintek)</option>
                        <option>Gedung Pascasarjana</option>
                        <option>Laboratorium &amp; Workshop Terpadu</option>
                        <option>Auditorium Utama KH. Ma'soem</option>
                    </select>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
            </div>

            <!-- Ruangan Spesifik -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="ruanganUnit">
                    Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select class="w-full h-10 pl-3.5 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all" id="ruanganUnit" name="ruangan_unit" required>
                        <option selected>Smart Classroom 201 (Lt. 2)</option>
                        <option>Ruang Sidang Senat 204 (Lt. 2)</option>
                        <option>Laboratorium Komputer 3 (Lt. 3)</option>
                        <option>Studio Micro-Teaching (Lt. 2)</option>
                        <option>Ruang Rapat Dekanat (Lt. 1)</option>
                    </select>
                    <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
            </div>

            <!-- Penanggung Jawab (PIC) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="picAset">
                    Penanggung Jawab / PIC <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" id="picAset" name="pic_aset" placeholder="Nama PIC atau unit penanggung jawab" required type="text" value="Ahmad Fauzi, S.Kom (Biro Sarpras)"/>
                    <i class="ri-user-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
            </div>

            
<!-- Kondisi Fisik (Radio Buttons) -->
<div>
    <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
        Kondisi Barang <span class="text-red-600">*</span>
    </label>
    <div class="grid grid-cols-3 gap-2.5 pt-0.5">
        <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border border-blue-600 bg-blue-50 text-blue-700 cursor-pointer text-[13px] font-semibold transition-all">
            <input checked class="accent-blue-600 w-4 h-4" name="kondisi" type="radio" value="baik"/>
            <span>Baik</span>
        </label>
        <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 cursor-pointer text-[13px] font-medium transition-all">
            <input class="accent-blue-600 w-4 h-4" name="kondisi" type="radio" value="rusak_ringan"/>
            <span>Rusak Ringan</span>
        </label>
        <label class="flex items-center justify-center gap-1.5 h-10 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 cursor-pointer text-[13px] font-medium transition-all">
            <input class="accent-blue-600 w-4 h-4" name="kondisi" type="radio" value="rusak_berat"/>
            <span>Rusak Berat</span>
        </label>
    </div>
</div>

            <!-- Tanggal Pembelian / Masuk -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="tglMasuk">
                    Tanggal Pembelian / Masuk <span class="text-red-600">*</span>
                </label>
                <input class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" id="tglMasuk" name="tgl_masuk" required type="date" value="2024-10-24"/>
            </div>

            <!-- Nilai Aset (IDR) -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="nilaiAset">
                    Nilai Perolehan Aset (IDR) <span class="text-red-600">*</span>
                </label>
                <div class="relative flex items-center">
                    <span class="absolute left-0 top-0 bottom-0 px-3.5 bg-slate-50 border-r border-slate-200 flex items-center justify-center text-[13px] text-slate-900 font-semibold rounded-l-xl">Rp</span>
                    <input class="w-full h-10 pl-14 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 font-medium focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all" id="nilaiAset" name="nilai_aset" placeholder="0" required type="text" value="14.850.000"/>
                </div>
            </div>
        </div>
    </section>

    <!-- Section C: Foto & Dokumen Pendukung -->
    <section class="flex flex-col gap-4 pt-2 border-t border-slate-200">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-attachment-2 text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">C. Foto &amp; Dokumen Pendukung</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">Opsional</span>
        </div>

        <!-- Upload Dropzone -->
        <div class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group">
            <i class="ri-upload-cloud-2-line text-[32px] text-slate-500 group-hover:text-blue-700 transition-colors mb-1.5"></i>
            <p class="text-[13px] font-semibold text-slate-900">
                Tarik file foto aset atau dokumen BAST/faktur ke sini, atau <span class="text-blue-700 hover:underline">pilih berkas</span>
            </p>
            <span class="text-[11px] text-slate-500 mt-1">Mendukung JPG, PNG, atau PDF (Maksimal 5 MB)</span>
        </div>

        <!-- Uploaded preview list item -->
        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
            <div class="flex items-center gap-3 min-w-0">
                <i class="ri-image-2-line text-blue-700 text-[22px]"></i>
                <div class="flex flex-col min-w-0">
                    <span class="text-[13px] font-semibold text-slate-900 truncate">Epson_EBL210W_Depan.jpg</span>
                    <span class="text-[11px] text-slate-500">2.1 MB • Foto Fisik Unit</span>
                </div>
            </div>
            <button class="text-slate-500 hover:text-red-600 p-1 rounded-md hover:bg-slate-100 transition-colors" title="Hapus file" type="button">
                <i class="ri-close-line text-[18px]"></i>
            </button>
        </div>
    </section>

    <!-- Form Footer Action Bar -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data inventaris telah diverifikasi sebelum disimpan ke basis data kampus.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors" href="#">
                Batal
            </a>
            <button class="px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors" type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>Simpan Data Aset</span>
            </button>
        </div>
    </div>
</form>
@endsection