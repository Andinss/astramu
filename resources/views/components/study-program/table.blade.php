<!-- Tabel Program Studi -->
    <table data-table data-search-placeholder="Cari kode prodi, nama prodi, atau unit..."
        data-label="data program studi" data-total-label="Program Studi" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE PRODI</th>
                <th class="py-3.5 px-5">NAMA PROGRAM STUDI</th>
                <th class="py-3.5 px-5">SEMESTER</th>
                <th class="py-3.5 px-5">UNIT / FAKULTAS</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($studyPrograms as $prodi)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">
                            {{ $prodi->code }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $prodi->name }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-blue-600">
                            {{ $prodi->semester }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $prodi->unit->name ?? '-' }}
                    </td>
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @if ($prodi->is_active)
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
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Prodi" href="{{ route('study-program.edit', $prodi) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>

                            <form action="{{ route('study-program.destroy', $prodi) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="btn-confirm-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                    title="Hapus" type="submit"
                                    data-confirm-message="Hapus Data Program Studi ini?">
                                    <i class="ri-delete-bin-line text-[18px]"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-book-open-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data program studi</span>
                                <span class="text-[12px] text-slate-500">Data program studi akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>