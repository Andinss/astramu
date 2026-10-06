   @extends('layouts.layout')
   @section('content')
       <x-page-header title="Pengguna" description="Kelola akun pengguna, lembaga, jabatan, dan hak akses sistem AstraMU."
           :breadcrumbs="[
               ['label' => 'Beranda', 'url' => route('dashboard')],
               ['label' => 'Pengguna', 'url' => route('data-user')],
           ]">
           <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
               href="{{ route('user.create') }}">
               <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                   <i class="ri-add-line"></i>
               </span>

               <span>Tambah Pengguna</span>
           </a>
       </x-page-header>
    <!-- Table Card Container -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Peminjaman -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Peminjaman</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">142</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-line-chart-line text-[14px]"></i>+12% bulan ini
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-bookmark-3-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Menunggu Persetujuan -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Menunggu Persetujuan</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">18</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Perlu review
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-hourglass-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Disetujui / Aktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Disetujui / Aktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">89</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-check-double-line text-[14px]"></i>Jadwal berjalan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-calendar-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Selesai / Arsip -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Selesai / Arsip</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">35</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-archive-line text-[14px]"></i>Telah dikembalikan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>
    </div>


    <table data-table data-search-placeholder="Cari kode booking, nama peminjam, atau ruangan..."
        data-label="data peminjaman" data-total-label="Peminjaman" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">PEMINJAM</th>
                <th class="py-3.5 px-5">UNIT</th>
                <th class="py-3.5 px-5">FASILITAS</th>
                <th class="py-3.5 px-5">TANGGAL</th>
                <th class="py-3.5 px-5">WAKTU</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            <!-- Row 1 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1024</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Farhan Ramadhan</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220411802</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex items-center gap-2">

                        <div class="flex flex-col">
                            <span class="font-medium text-slate-800 leading-snug">Auditorium
                                Al-Ma’soem</span>
                            <span class="text-xs text-slate-500 font-normal">+ 2 Mic Wireless</span>
                        </div>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    24 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    08:00 - 15:30 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 2 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-1 rounded border border-emerald-100/80">#BK-2024-1023</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Salsabila Putri</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220410729</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-blue-50 border border-blue-200 rounded text-xs font-medium text-blue-700">Prodi
                        Informatika</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Smart Classroom 201</span>
                        <span class="text-xs text-slate-500 font-normal">+ LCD Proyektor</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    23 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    09:00 - 12:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 3 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1022</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Rizky Pratama</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220413201</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-violet-50 border border-violet-200 rounded text-xs font-medium text-violet-700">HIMA
                        Teknik Mesin</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Lab Komputer Jaringan</span>
                        <span class="text-xs text-slate-500 font-normal">+ 30 PC</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    22 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    13:00 - 16:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 4 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1021</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Anisa Rahmawati</span>
                        <span class="text-xs text-slate-500 font-normal">NIP: 198702152010122001</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-cyan-50 border border-cyan-200 rounded text-xs font-medium text-cyan-700">Biro
                        Akademik</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Ruang Rapat Rektorat</span>
                        <span class="text-xs text-slate-500 font-normal">+ Whiteboard</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    21 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    10:00 - 12:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 5 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1020</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Muhammad Fajar</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220412556</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Auditorium Al-Ma’soem</span>
                        <span class="text-xs text-slate-500 font-normal">+ Sound System</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    20 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    07:30 - 13:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Selesai
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 6 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1019</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Dinda Kirana</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220414308</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-pink-50 border border-pink-200 rounded text-xs font-medium text-pink-700">UKM
                        Seni</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Mini Theater</span>
                        <span class="text-xs text-slate-500 font-normal">+ Set Panggung</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    19 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    15:00 - 19:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Selesai
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 7 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1018</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Kevin Wijaya</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220415890</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-blue-50 border border-blue-200 rounded text-xs font-medium text-blue-700">BEM
                        FTI</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Lab Teknik Elektro</span>
                        <span class="text-xs text-slate-500 font-normal">+ Multimeter</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    18 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    13:00 - 15:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 8 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1017</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Laila Azizah</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220411904</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-cyan-50 border border-cyan-200 rounded text-xs font-medium text-cyan-700">Prodi
                        Akuntansi</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Ruang Kelas A-301</span>
                        <span class="text-xs text-slate-500 font-normal">+ 40 Kursi</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    17 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    08:00 - 10:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 9 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1016</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Bima Aryanto</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220410214</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Gedung Serbaguna</span>
                        <span class="text-xs text-slate-500 font-normal">+ Gazebo & Meja Panjang</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    16 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    09:00 - 17:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Selesai
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 10 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1015</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Nadia Permata</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220416332</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-green-50 border border-green-200 rounded text-xs font-medium text-green-700">LPM
                        Kampus</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Ruang Penerbitan</span>
                        <span class="text-xs text-slate-500 font-normal">+ Kamera</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    15 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    10:00 - 14:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 11 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1014</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Rafi Maulana</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220413478</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-blue-50 border border-blue-200 rounded text-xs font-medium text-blue-700">Prodi
                        Sistem Informasi</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Smart Classroom 202</span>
                        <span class="text-xs text-slate-500 font-normal">+ Google Meet</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    14 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    13:00 - 16:30 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 12 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1013</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Citra Lestari</span>
                        <span class="text-xs text-slate-500 font-normal">NIP: 199005122010122003</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-red-50 border border-red-200 rounded text-xs font-medium text-red-700">Sekretariat
                        Yayasan</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Aula Utama</span>
                        <span class="text-xs text-slate-500 font-normal">+ Sound & Proyektor</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    13 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    08:30 - 12:30 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Selesai
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 13 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1012</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Gilang Ramadhan</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220411209</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Auditorium Al-Ma’soem</span>
                        <span class="text-xs text-slate-500 font-normal">+ Full Lighting</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    12 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    13:00 - 18:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 14 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1011</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Wulan Sari</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220412987</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-purple-50 border border-purple-200 rounded text-xs font-medium text-purple-700">HIMA
                        Desain</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Studio Desain</span>
                        <span class="text-xs text-slate-500 font-normal">+ PC Grafis</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    11 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    09:00 - 12:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 15 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1010</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Yoga Saputra</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220410554</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Ruang Kelas B-210</span>
                        <span class="text-xs text-slate-500 font-normal">+ Flipchart</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    10 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    08:00 - 11:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Selesai
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 16 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1009</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Zahra Aulia</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220414176</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-cyan-50 border border-cyan-200 rounded text-xs font-medium text-cyan-700">Prodi
                        Manajemen</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Smart Classroom 203</span>
                        <span class="text-xs text-slate-500 font-normal">+ Video Conference</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    09 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    13:00 - 15:30 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 17 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1008</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Aditya Nugraha</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220415442</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-blue-50 border border-blue-200 rounded text-xs font-medium text-blue-700">BEM
                        FTI</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Lab Robotika</span>
                        <span class="text-xs text-slate-500 font-normal">+ Kit Robot</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    08 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    09:30 - 12:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 18 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1007</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Intan Maharani</span>
                        <span class="text-xs text-slate-500 font-normal">NIP: 198812152009122002</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Auditorium Al-Ma’soem</span>
                        <span class="text-xs text-slate-500 font-normal">+ Live Streaming</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    07 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    08:00 - 12:30 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 19 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1006</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Dimas Anggara</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220411667</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-green-50 border border-green-200 rounded text-xs font-medium text-green-700">Komunitas
                        PAI</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Masjid Kampus</span>
                        <span class="text-xs text-slate-500 font-normal">+ Karpet & Sound</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    06 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    16:00 - 18:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Selesai
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 20 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1005</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Safira Nabila</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220413520</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-cyan-50 border border-cyan-200 rounded text-xs font-medium text-cyan-700">Prodi
                        Ilmu Komunikasi</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Radio Kampus</span>
                        <span class="text-xs text-slate-500 font-normal">+ Microphone</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    05 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    10:00 - 12:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Pending
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 21 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1004</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Hendra Gunawan</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220410889</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Ruang Kelas A-105</span>
                        <span class="text-xs text-slate-500 font-normal">+ 30 Kursi</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    04 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    08:30 - 10:30 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 22 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1003</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Putri Ayu</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220414633</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-blue-50 border border-blue-200 rounded text-xs font-medium text-blue-700">BEM
                        FTI</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Lab Kimia Dasar</span>
                        <span class="text-xs text-slate-500 font-normal">+ 25 Set Praktikum</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    03 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    09:00 - 13:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Selesai
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Row 23 -->
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#BK-2024-1002</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">Bayu Segara</span>
                        <span class="text-xs text-slate-500 font-normal">NIM: 220411345</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">BEM
                        FEB</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-medium text-slate-800 leading-snug">Auditorium Al-Ma’soem</span>
                        <span class="text-xs text-slate-500 font-normal">+ Standing Banner</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    02 Okt 2024
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    08:00 - 14:00 WIB
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disetujui
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 justify-end">
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Lihat Detail" type="button">
                            <i class="ri-eye-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                            title="Ubah Pengajuan" type="button">
                            <i class="ri-edit-line text-[18px]"></i>
                        </button>
                        <button
                            class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                            title="Hapus" type="button">
                            <i class="ri-delete-bin-line text-[18px]"></i>
                        </button>
                    </div>
                </td>
            </tr>

        </tbody>
    </table>


      
   @endsection
