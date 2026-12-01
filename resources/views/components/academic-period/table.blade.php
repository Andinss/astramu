    <table data-table data-search-placeholder="Cari nama periode atau tahun akademik..."
        data-label="data periode akademik" data-total-label="Periode" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">NAMA PERIODE</th>
                <th class="py-3.5 px-5">TAHUN AKADEMIK</th>
                <th class="py-3.5 px-5">SEMESTER</th>
                <th class="py-3.5 px-5">TANGGAL MULAI</th>
                <th class="py-3.5 px-5">TANGGAL SELESAI</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($academicPeriods as $academicPeriod)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <!-- Nama Periode -->
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $academicPeriod->name }}</span>
                        </div>
                    </td>

                    <!-- Tahun Akademik -->
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">
                                    {{ $academicPeriod->academic_year }}
                                </span>
                            </td>

                    <!-- Semester -->
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-blue-600">
                            {{ $academicPeriod->semester_type === 'odd' ? 'Ganjil' : 'Genap' }}
                        </span>
                    </td>

                    <!-- Tanggal Mulai -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $academicPeriod->start_date?->format('d M Y') ?? '-' }}
                    </td>

                    <!-- Tanggal Selesai -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $academicPeriod->end_date?->format('d M Y') ?? '-' }}
                    </td>

                    <!-- Status -->
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @if ($academicPeriod->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-emerald-500">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-slate-500">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    <!-- Aksi -->
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <!-- Lihat Detail -->
                            <a href="{{ route('academic-period.show', $academicPeriod) }}"
                                class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>

                            <!-- Ubah -->
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Periode" href="{{ route('academic-period.edit', $academicPeriod) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>

                            <!-- Hapus -->
                            <button
                                class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus" type="button"
                                data-url="{{ route('academic-period.destroy', $academicPeriod) }}"
                                data-confirm-message="Hapus periode akademik ini beserta seluruh data nya?">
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
                                <i class="ri-calendar-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data periode akademik</span>
                                <span class="text-[12px] text-slate-500">Data periode akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>