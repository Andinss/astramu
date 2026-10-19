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
           data-label="data peminjaman" data-total-label="Pengguna" data-page-size="10" data-page-sizes="10,25,50,100"
           class="w-full text-left border-collapse">
           <thead>
               <tr
                   class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                   <th class="py-3.5 px-5">KODE PENGGUNA</th>
                   <th class="py-3.5 px-5">NAMA</th>
                   <th class="py-3.5 px-5">USERNAME</th>
                   <th class="py-3.5 px-5">ROLE</th>
                   <th class="py-3.5 px-5">UNIT</th>
                   <th class="py-3.5 px-5">EMAIL</th>
                   <th class="py-3.5 px-5 text-center">STATUS</th>
                   <th class="py-3.5 px-5 text-right w-20">AKSI</th>
               </tr>
           </thead>
           <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
               <!-- Row 1 -->
               @forelse ($users as $user)
                   <tr class="hover:bg-slate-50/60 transition-colors">
                       <td class="py-3.5 px-5 whitespace-nowrap">
                           <span
                               class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">{{ $user->code_user }}</span>
                       </td>
                       <td class="py-3.5 px-5">
                           <div class="flex flex-col">
                               <span class="font-semibold text-slate-900 leading-snug">{{ $user->name }}</span>
                           </div>
                       </td>
                       <td class="py-3.5 px-5">
                           <div class="flex flex-col">
                               <span class="font-semibold text-slate-900 leading-snug">{{ $user->username }}</span>
                           </div>
                       </td>
                       <td class="py-3.5 px-5 whitespace-nowrap">
                           <span
                               class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                               {{ $user->role->name ?? '-' }}</span>
                       </td>

                       <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                           {{ $user->unit->name ?? '-' }}
                       </td>
                       <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                           {{ $user->email }}
                       </td>
                       <td class="py-3.5 px-5 text-center whitespace-nowrap">
                           @if ($user->is_active)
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
                               <form action="{{ route('user.update.status', $user) }}" method="POST" class="inline">
                                   @csrf
                                   @method('PUT')
                                   <input type="hidden" name="is_active" value="false">
                                   @if ($user->is_active == false)
                                       <button
                                           class=" p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                           title="Aktifkan Pengguna" type="submit">
                                           <i class="ri-user-follow-line text-[18px]"></i>
                                       </button>
                                   @else
                                       <button
                                           class="btn-confirm-action p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                           title="Nonaktifkan pengguna" data-confirm-message="Nonaktifkan Pengguna ini?"
                                           type="submit">
                                           <i class="ri-user-forbid-line text-[18px]"></i>
                                       </button>
                                   @endif
                               </form>
                               <button
                                   class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                   title="Reset Password" type="button">
                                   <i class="ri-rotate-lock-line text-[18px]"></i>

                               </button>
                               <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                   title="Ubah Pengguna" href="{{ route('user.edit', $user) }}">
                                   <i class="ri-edit-line text-[18px]"></i>
                               </a>

                               <form action="{{ route('user.destroy', $user) }}" method="POST">
                                   @csrf
                                   <input type="hidden" name="_method" value="DELETE">
                                   <button
                                       class="btn-confirm-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                       title="Hapus" type="submit"
                                       data-confirm-message="Hapus Data Pengguna dan Relasinya?">
                                       <i class="ri-delete-bin-line text-[18px]"></i>
                                   </button>
                               </form>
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
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data pengguna</span>
                                <span class="text-[12px] text-slate-500">Data pengguna akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
               @endforelse
           </tbody>
       </table>
   @endsection
