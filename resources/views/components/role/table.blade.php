        <table data-table data-search-placeholder="Cari nama peran, lembaga, atau jabatan..."
            data-label="data hak akses" data-total-label="Peran" data-page-size="10" data-page-sizes="10,25,50,100"
            class="w-full text-left border-collapse">
            <thead>
                <tr
                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3.5 px-5">PERAN</th>
                    <th class="py-3.5 px-5">DESKRIPSI</th>
                    <th class="py-3.5 px-5 text-center">JUMLAH USER</th>
                    <th class="py-3.5 px-5">HAK AKSES</th>
                    <th class="py-3.5 px-5 text-center">STATUS</th>
                    <th class="py-3.5 px-5 text-right w-20">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse ($roles as $role)
                    @php
                        $granted = $role->permissions->count();
                        $isAll = $granted === $permissionCount;
                        $detailModules = $role->permissions->pluck('display_name')->values()->all();
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-blue-600">
                                {{ $role->name }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5">
                            <div class="flex flex-col">
                                <span class="font-semibold text-slate-900 leading-snug">{{ $role->description ?: 'Tidak ada deskripsi' }}</span>
                                <span class="text-xs text-slate-500 font-normal">Kode: {{ $role->slug }}</span>
                            </div>
                        </td>
                  
                        <td class="py-3.5 px-5 whitespace-nowrap text-center text-slate-700 font-medium">
                            {{ $role->users_count }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                            {{ $isAll ? 'Semua Izin (' . $permissionCount . ')' : $granted . ' dari ' . $permissionCount . ' Izin' }}
                        </td>
                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                            @if ($role->is_active)
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-emerald-500">
                                    Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-slate-500">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1 justify-end">
                                <button
                                    class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                    title="Lihat Detail" type="button" data-role-detail
                                    data-name="{{ $role->name }}" data-slug="{{ $role->slug }}"
                                    data-description="{{ $role->description }}"
                                    data-institution="{{ $role->institution }}"
                                    data-position="{{ $role->position }}"
                                    data-users="{{ $role->users_count }}"
                                    data-status="{{ $role->is_active ? 'Aktif' : 'Nonaktif' }}"
                                    data-created="{{ $role->created_at?->format('d M Y') }}"
                                    data-updated="{{ $role->updated_at?->format('d M Y') }}"
                                    data-modules="{{ json_encode($detailModules) }}"
                                    data-edit-url="{{ route('role.edit', $role) }}">
                                    <i class="ri-eye-line text-[18px]"></i>
                                </button>

                                <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                    title="Ubah Hak Akses" href="{{ route('role.edit', $role) }}">
                                    <i class="ri-edit-line text-[18px]"></i>
                                </a>

                                <button
                                        class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                        title="Hapus" type="button"
                                        data-url="{{ route('role.destroy', $role) }}"
                                        data-confirm-message="Hapus peran ini beserta seluruh hak aksesnya?">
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
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data peran</span>
                                <span class="text-[12px] text-slate-500">Data peran akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>    
                @endforelse
            </tbody>
        </table>