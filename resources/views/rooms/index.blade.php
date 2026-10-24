   @extends('layouts.layout')
   @section('content')
       <x-page-header title="Ruangan" description="Kelola akun pengguna, lembaga, jabatan, dan hak akses sistem AstraMU."
           :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Ruangan']]">
           <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
               href="{{ route('room.create') }}">
               <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                   <i class="ri-add-line"></i>
               </span>

               <span>Tambah Ruangan</span>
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
            data-label="data ruangan" data-total-label="Ruangan" data-page-size="10" data-page-sizes="10,25,50,100"
            class="w-full text-left border-collapse">
            <thead>
                <tr
                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3.5 px-5">CODE</th>
                    <th class="py-3.5 px-5">NAMA RUANGAN</th>
                    <th class="py-3.5 px-5">UNIT PENGELOLA</th>
                    <th class="py-3.5 px-5">INVENTARIS</th>
                    <th class="py-3.5 px-5">KURSI</th>
                    <th class="py-3.5 px-5">UKURAN</th>
                    <th class="py-3.5 px-5 text-center">STATUS</th>
                    <th class="py-3.5 px-5 text-right w-20">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">

                @forelse ($rooms as $room)
                    <!-- Row 1 -->
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span
                                class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $room->code }}</span>
                        </td>
                        <td class="py-3.5 px-5">
                            <div class="flex flex-col">
                                <span class="font-semibold text-slate-900 leading-snug">{{ $room->name_building }}</span>

                            </div>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span
                                class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                                {{ $room->user?->unit?->name ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span
                                class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                                {{ $room->inventories_count }}
                            </span>
                        </td>

                        <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                            {{ $room->chair_total }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                            {{ $room->length }} × {{ $room->width }} × {{ $room->height }} M
                        </td>
                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                            @if ($room->is_active)
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1 justify-end">
                                <a
                                    class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                    title="Lihat Detail" href="{{ route('room.show', $room) }}">
                                    <i class="ri-eye-line text-[18px]"></i>
                            </a>
                                <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                    title="Ubah Ruangan" href="{{ route('room.edit', $room) }}">
                                    <i class="ri-edit-line text-[18px]"></i>
                                </a>
                                <button
                                            class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                            title="Hapus" type="button"
                                            data-url="{{ route('room.destroy', $room) }}"
                                            data-confirm-message="Hapus ruang ini beserta seluruh fasilitas nya?">
                                            <i class="ri-delete-bin-line text-[18px]"></i>
                                        </button>
                            </div>
                        </td>
                    </tr>
                @empty
                  <tr>
                    <td colspan="7" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data ruangan</span>
                                <span class="text-[12px] text-slate-500">Data ruangan akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>    
                @endforelse


            </tbody>
        </table>
   @endsection
