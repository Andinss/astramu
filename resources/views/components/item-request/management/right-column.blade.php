        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: URL Referensi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">URL Referensi Barang</h3>
                    <span class="text-xs text-slate-400">Opsional</span>
                </div>
                <div class="p-4">
                    @if ($itemRequest->reference_url)
                        <a href="{{ $itemRequest->reference_url }}" target="_blank"
                            class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                            <div class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center shrink-0">
                                <i class="ri-global-line text-lg"></i>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs font-semibold text-slate-800 truncate">{{ $itemRequest->reference_url }}</span>
                                <span class="text-[11px] text-slate-400">Klik untuk membuka</span>
                            </div>
                            <i class="ri-external-link-line text-slate-400 text-[18px]"></i>
                        </a>
                    @else
                        <div class="flex flex-col items-center justify-center py-6 text-center">
                            <i class="ri-link-unlink-m text-[32px] text-slate-300 mb-1"></i>
                            <span class="text-xs text-slate-500">Tidak ada URL referensi</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card: Keputusan Approver -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Alur Persetujuan</h3>
                    <i class="ri-shield-check-line text-blue-600"></i>
                </div>

                @php
                    $canStep1 = auth()->user()?->hasPermission('item-requests.approve-step-1');
                    $canStep2 = auth()->user()?->hasPermission('item-requests.approve-step-2');
                    $canRetrieve = auth()->user()?->hasPermission('item-requests.retrieve');

                    $steps = [
                        [
                            'title'   => 'ACC Tahap 1',
                            'done'    => filled($itemRequest->biro_approved_at),
                            'approver'=> $itemRequest->biroApprover?->name,
                            'date'    => $itemRequest->biro_approved_at?->format('d M Y H:i'),
                        ],
                        [
                            'title'   => 'ACC Tahap 2',
                            'done'    => filled($itemRequest->warek_approved_at),
                            'approver'=> $itemRequest->warekApprover?->name,
                            'date'    => $itemRequest->warek_approved_at?->format('d M Y H:i'),
                        ],
                        [
                            'title'   => 'Pengambilan Barang',
                            'done'    => $itemRequest->status === 'Completed',
                            'approver'=> $itemRequest->status === 'Completed' ? 'Barang dicatat ke inventaris' : null,
                            'date'    => $itemRequest->date_retrieved?->format('d M Y'),
                        ],
                    ];
                @endphp

                @if ($itemRequest->status === 'Rejected')
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3 mb-4">
                        <i class="ri-close-circle-line text-red-600 mt-0.5"></i>
                        <div class="text-[12px] text-red-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Pengajuan Ditolak</strong>
                            @if ($itemRequest->reject_reason)
                                <p class="mt-1 text-slate-700">{{ $itemRequest->reject_reason }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Timeline tahapan -->
                <ol class="flex flex-col gap-3 mb-5">
                    @foreach ($steps as $step)
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 text-[11px] font-bold border
                                {{ $step['done'] ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : 'bg-slate-50 text-slate-400 border-slate-200' }}">
                                <i class="{{ $step['done'] ? 'ri-check-line' : 'ri-time-line' }}"></i>
                            </span>
                            <div class="flex flex-col leading-snug">
                                <span class="text-[13px] font-semibold {{ $step['done'] ? 'text-slate-900' : 'text-slate-400' }}">
                                    {{ $step['title'] }}
                                </span>
                                @if ($step['approver'])
                                    <span class="text-[11px] text-slate-500">{{ $step['approver'] }}</span>
                                @endif
                                @if ($step['date'])
                                    <span class="text-[10px] text-slate-400">{{ $step['date'] }}</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>

                @if ($itemRequest->status === 'Pending' && $canStep1)
                    <form action="{{ route('item-request.approve', $itemRequest) }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        @method('PUT')

                        <div class="text-[12px] font-semibold text-slate-700 flex items-center gap-1.5">
                            <i class="ri-award-badge-line text-blue-600"></i> Keputusan ACC Tahap 1
                        </div>

                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700 mb-1.5" for="rejectReason">
                                Alasan Penolakan <span class="text-slate-400 font-normal">(wajib diisi saat menolak)</span>
                            </label>
                            <textarea
                                class="w-full min-h-[80px] px-3 py-2 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all"
                                id="rejectReason" name="reject_reason" maxlength="500"
                                placeholder="Tambahkan alasan untuk pemohon..."></textarea>
                        </div>

                        <button type="submit" name="status" value="Approved"
                            class="w-full h-10 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-check-line text-[18px]"></i>
                            <span>Setujui (ACC Tahap 1)</span>
                        </button>

                        <button type="submit" name="status" value="Rejected"
                            class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                            <i class="ri-close-line text-[18px]"></i>
                            <span>Tolak Pengajuan</span>
                        </button>
                    </form>
                @elseif ($itemRequest->status === 'Approved' && $canStep2)
                    <form action="{{ route('item-request.approve', $itemRequest) }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        @method('PUT')

                        <div class="text-[12px] font-semibold text-slate-700 flex items-center gap-1.5">
                            <i class="ri-award-badge-line text-blue-600"></i> Keputusan ACC Tahap 2
                        </div>

                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700 mb-1.5" for="rejectReason">
                                Alasan Penolakan <span class="text-slate-400 font-normal">(wajib diisi saat menolak)</span>
                            </label>
                            <textarea
                                class="w-full min-h-[80px] px-3 py-2 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all"
                                id="rejectReason" name="reject_reason" maxlength="500"
                                placeholder="Tambahkan alasan untuk pemohon..."></textarea>
                        </div>

                        <button type="submit" name="status" value="Approved"
                            class="w-full h-10 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-check-double-line text-[18px]"></i>
                            <span>Setujui (ACC Tahap 2)</span>
                        </button>

                        <button type="submit" name="status" value="Rejected"
                            class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                            <i class="ri-close-line text-[18px]"></i>
                            <span>Tolak Pengajuan</span>
                        </button>
                    </form>
                @elseif ($itemRequest->status === 'Ongoing' && $canRetrieve)
                    <form action="{{ route('item-request.retrieve', $itemRequest) }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        @method('PUT')

                        <div class="text-[12px] font-semibold text-slate-700 flex items-center gap-1.5">
                            <i class="ri-inbox-archive-line text-blue-600"></i> Verifikasi Pengambilan Barang
                        </div>

                        <p class="text-[12px] text-slate-500 leading-relaxed">
                            Barang diserahkan ke pemohon. Data inventaris akan dibuat otomatis berisi
                            <strong>nama, merk, kategori, dan jumlah</strong> — sisanya dilengkapi di halaman Inventaris.
                        </p>

                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700 mb-1.5" for="dateRetrieved">
                                Tanggal Diambil
                            </label>
                            <input
                                class="w-full h-10 px-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all"
                                id="dateRetrieved" name="date_retrieved" type="text" data-datepicker autocomplete="off" placeholder="YYYY-MM-DD" value="{{ now()->toDateString() }}">
                        </div>

                        <button type="submit"
                            class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-archive-2-line text-[18px]"></i>
                            <span>Tandai Sudah Diambil</span>
                        </button>
                    </form>
                @elseif ($itemRequest->status === 'Completed' && $itemRequest->inventory)
                    <a href="{{ route('inventory.show', $itemRequest->inventory) }}"
                        class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="ri-archive-2-line text-lg"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-xs font-semibold text-slate-800 truncate">{{ $itemRequest->inventory->code }}</span>
                            <span class="text-[11px] text-slate-400">Lengkapi detail aset di halaman Inventaris</span>
                        </div>
                        <i class="ri-external-link-line text-slate-400 text-[18px]"></i>
                    </a>
                @else
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-start gap-3">
                        <i class="ri-information-line text-slate-500 mt-0.5"></i>
                        <div class="text-[12px] text-slate-600 leading-relaxed">
                            {{ $itemRequest->statusLabel() }} — Anda tidak dapat mengambil keputusan pada tahap ini.
                        </div>
                    </div>
                @endif

                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="{{ route('data-item-request') }}"
                        class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                        <i class="ri-arrow-left-line text-[18px]"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>

            <!-- Card: Metadata -->
          

        </div>
