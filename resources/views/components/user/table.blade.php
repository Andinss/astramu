    <div data-table-filters class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <!-- Filter Role -->
            <div class="relative">
                <select id="role" name="role" data-slim data-table-filter="role"
                    class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    <option value="">Semua Role</option>
                    @foreach ($roles as $roleOption)
                        <option value="{{ $roleOption->id }}" @selected(request('role') == $roleOption->id)>
                            {{ $roleOption->name }}
                        </option>
                    @endforeach
                </select>
                <i
                    class="ri-user-shield-line text-[16px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <i
                    class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
            </div>

            <!-- Filter Status -->
            <div class="relative">
                <select id="status" name="status" data-slim data-table-filter="status"
                    class="h-10 pl-9 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('status') === '1')>Aktif</option>
                    <option value="0" @selected(request('status') === '0')>Nonaktif</option>
                </select>

            </div>
        </div>
    </div>

    <!-- Tabel Pengguna -->
    <table data-table data-search-placeholder="Cari kode pengguna atau nama..." data-label="data pengguna"
        data-total-label="Pengguna" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE PENGGUNA</th>
                <th class="py-3.5 px-5">NAMA</th>
                <th class="py-3.5 px-5">USERNAME</th>
                <th class="py-3.5 px-5">ROLE</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($users as $user)
                <tr class="hover:bg-slate-50/60 transition-colors" data-filter-role="{{ $user->role_id }}"
                    data-filter-status="{{ (int) $user->is_active }}">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">#{{ $user->code_user }}</span>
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
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-blue-600">
                            {{ $user->role->name ?? '-' }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>
                            <form action="{{ route('user.update.status', $user) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="is_active" value="false">
                                @if ($user->is_active == false)
                                    <button
                                        class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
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
                                @method('DELETE')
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
                    <td colspan="5" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data pengguna</span>
                                <span class="text-[12px] text-slate-500">Data pengguna akan muncul di sini setelah
                                    ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>