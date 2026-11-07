   @extends('layouts.layout')
   @section('content')
       <x-page-header title="Pengajuan Saya"
           description="Kelola pengajuan kebutuhan barang hingga proses persetujuan pengadaan." :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengajuan Saya']]">
           <a href="{{ route('my-item-request.create') }}"
               class="px-4 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
               <i class="ri-add-line text-[18px]"></i>
               <span>Tambah Pengajuan</span>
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
               <tr
                   class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                   <th class="py-3.5 px-5">KODE</th>
                   <th class="py-3.5 px-5">UNIT / PEMOHON</th>
                   <th class="py-3.5 px-5">SPESIFIKASI</th>
                   <th class="py-3.5 px-5">ITEM</th>
                   <th class="py-3.5 px-5">TANGGAL</th>
                   <th class="py-3.5 px-5">TOTAL HARGA</th>
                   <th class="py-3.5 px-5 text-center">URGENSI</th>
                   <th class="py-3.5 px-5 text-center">STATUS</th>
                   <th class="py-3.5 px-5 text-right w-20">AKSI</th>
               </tr>
               </tr>
           </thead>
           <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
               <!-- Row 1 -->
               @forelse ($itemRequests as $itemRequest)
                   <tr class="hover:bg-slate-50/60 transition-colors">
                       <!-- Kode -->
                       <td class="py-3.5 px-5 whitespace-nowrap">
                           <span
                               class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                               #{{ $itemRequest->code }}
                           </span>
                       </td>

                       <!-- Unit / Lembaga -->
                       <td class="py-3.5 px-5">
                           <div class="flex flex-col">
                               <span class="font-semibold text-slate-900 leading-snug">
                                   {{ $itemRequest->unit?->name ?? '-' }}
                               </span>
                               <span class="text-xs text-slate-500 font-normal">
                                   {{ $itemRequest->functional }}
                               </span>
                           </div>
                       </td>

                       <!-- Spesifikasi / Kategori -->
                       <td class="py-3.5 px-5 whitespace-nowrap">
                           <span
                               class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                               {{ $itemRequest->spesification }}
                           </span>
                       </td>

                       <!-- Item Detail: Jenis + Quantity + UOM -->
                       <td class="py-3.5 px-5">
                           <div class="flex flex-col">
                               <span class="font-medium text-slate-800 leading-snug">
                                   {{ ucfirst($itemRequest->item_type) }}
                               </span>
                               <span class="text-xs text-slate-500 font-normal">
                                   {{ $itemRequest->quantity }} {{ $itemRequest->uom }}
                               </span>
                           </div>
                       </td>

                       <!-- Tanggal Pengajuan -->
                       <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                           {{ $itemRequest->date_request?->format('d M Y') ?? '-' }}
                       </td>

                       <!-- Total Harga -->
                       <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                           Rp {{ $itemRequest->total_price }}
                       </td>

                       <!-- Urgency Level -->
                       <td class="py-3.5 px-5 text-center whitespace-nowrap">
                           @php
                               $urgencyStyle = match ($itemRequest->urgency_level) {
                                   'urgent_important' => 'bg-red-50 text-red-700 border-red-200',
                                   'important' => 'bg-amber-50 text-amber-800 border-amber-200',
                                   'urgent' => 'bg-orange-50 text-orange-700 border-orange-200',
                                   'neither_urgent_not_important' => 'bg-slate-100 text-slate-600 border-slate-200',
                                   default => 'bg-slate-100 text-slate-600 border-slate-200',
                               };

                               $urgencyLabel = match ($itemRequest->urgency_level) {
                                   'urgent_important' => 'Urgent & Penting',
                                   'important' => 'Penting',
                                   'urgent' => 'Urgent',
                                   'neither_urgent_not_important' => 'Biasa',
                                   default => '-',
                               };
                           @endphp
                           <span
                               class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $urgencyStyle }}">
                               {{ $urgencyLabel }}
                           </span>
                       </td>

                       <!-- Status -->
                       <td class="py-3.5 px-5 text-center whitespace-nowrap">
                           @php
                               $statusStyle = match ($itemRequest->status) {
                                   'Pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                   'Approved' => 'bg-blue-50 text-blue-700 border-blue-200',
                                   'Rejected' => 'bg-red-50 text-red-700 border-red-200',
                                   'Ongoing' => 'bg-orange-50 text-orange-700 border-orange-200',
                                   'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                   default => 'bg-slate-100 text-slate-600 border-slate-200',
                               };
                           @endphp
                           <span
                               class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $itemRequest->statusColor() }}">
                               {{ $itemRequest->statusLabel() }}
                           </span>
                       </td>

                       <!-- Aksi -->
                       <td class="py-3.5 px-5 text-right whitespace-nowrap">
                           <div class="inline-flex items-center gap-1 justify-end">
                               <!-- Lihat Detail -->
                               <a href="{{ route('my-item-request.show', $itemRequest) }}"
                                   class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                   title="Lihat Detail">
                                   <i class="ri-eye-line text-[18px]"></i>
                               </a>

                               <!-- Ubah -->
                               <a href="{{ route('my-item-request.edit', $itemRequest) }}"
                                   class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                   title="Ubah Pengajuan">
                                   <i class="ri-edit-line text-[18px]"></i>
                               </a>

                               <!-- Hapus -->

                           </div>
                       </td>
                   </tr>

               @empty
                 <td colspan="7" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data pengajuan</span>
                                <span class="text-[12px] text-slate-500">Data pengajuan akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
               @endforelse
           </tbody>
       </table>
   @endsection
