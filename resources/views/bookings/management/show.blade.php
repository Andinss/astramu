@extends('layouts.layout')

@section('content')
    <x-page-header title="Review Peminjaman"
        description="Periksa pengajuan, setujui, dan catat serah terima beserta pengembalian." :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Peminjaman', 'url' => route('data-booking')],
            ['label' => 'Review'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card A: Informasi Peminjaman -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Peminjaman</h2>
                    </div>
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $booking->statusBadgeStyle() }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 opacity-70"></span>{{ $booking->statusLabel() }}
                    </span>
                </div>

                <div class="p-6">
                    <div
                        class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Booking</span>
                            <span
                                class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $booking->booking_code }}</span>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Kegiatan</span>
                            <span
                                class="text-base font-bold text-slate-900 tracking-tight">{{ $booking->activity_name }}</span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Peminjam</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $booking->user?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-building-2-line text-slate-500 text-sm"></i>{{ $booking->unit?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>{{ $booking->datesLabel() }}
                            </dd>
                        </div>


                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Waktu</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i
                                    class="ri-time-line text-slate-500 text-sm"></i>{{ substr((string) $booking->start_time, 0, 5) }}
                                - {{ substr((string) $booking->end_time, 0, 5) }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah Peserta
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-group-line text-slate-500 text-sm"></i>{{ $booking->participants }} orang
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jenis Booking
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-price-tag-3-line text-slate-500 text-sm"></i>
                                {{ match ($booking->booking_mode) {
                                    'room' => 'Ruangan Saja',
                                    'item' => 'Barang Saja',
                                    'both' => 'Ruangan & Barang',
                                    default => ucfirst((string) $booking->booking_mode),
                                } }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Waktu Pengajuan
                                Peminjaman</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>{{ $booking->created_at }}
                            </dd>
                        </div>
                    </dl>

                    @if ($booking->notes)
                        <div class="mt-6 pt-5 border-t border-slate-100">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Catatan
                                Tambahan</span>
                            <p
                                class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $booking->notes }}
                            </p>
                        </div>
                    @endif

                    @if ($booking->status === 'rejected' && $booking->reject_reason)
                        <div class="mt-4 bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3">
                            <i class="ri-error-warning-line text-red-500 mt-0.5"></i>
                            <div class="text-sm text-red-700 leading-relaxed">
                                <span class="font-semibold block mb-1">Alasan Penolakan</span>
                                {{ $booking->reject_reason }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card B: Ruangan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Ruangan</h2>
                    </div>
                    <span class="text-xs text-slate-500">{{ $booking->rooms->count() }} ruangan</span>
                </div>

                @if ($booking->rooms->isEmpty())
                    <div class="p-6 text-center text-xs text-slate-500">Tidak ada ruangan dalam pengajuan ini.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3.5 px-5">RUANGAN</th>
                                    <th class="py-3.5 px-5">TANGGAL &amp; WAKTU</th>
                                    <th class="py-3.5 px-5 text-center">STATUS</th>

                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @foreach ($booking->rooms as $bookingRoom)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-5">
                                            <div class="flex flex-col">
                                                <span
                                                    class="font-semibold text-slate-900 leading-snug">{{ $bookingRoom->room?->name ?? '-' }}</span>
                                                <span class="text-xs text-slate-500 font-normal">Kode:
                                                    {{ $bookingRoom->room?->code ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                                            {{ $bookingRoom->date?->format('d M Y') ?? '-' }}<br>
                                            {{ substr((string) $bookingRoom->time_start, 0, 5) }} -
                                            {{ substr((string) $bookingRoom->time_end, 0, 5) }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            @if ($bookingRoom->isReturned())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                  Kunci Dikembalikan
                                                </span>
                                            @elseif ($bookingRoom->isHandedOver())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                   Kunci Diserahkan
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Kunci Belum Diserahkan
                                                </span>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Card C: Barang -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Barang</h2>
                    </div>
                    <span class="text-xs text-slate-500">{{ $booking->items->count() }} barang</span>
                </div>

                @if ($booking->items->isEmpty())
                    <div class="p-6 text-center text-xs text-slate-500">Tidak ada barang dalam pengajuan ini.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3.5 px-5">BARANG</th>
                                    <th class="py-3.5 px-5 text-center">JUMLAH</th>
                                    <th class="py-3.5 px-5 text-center">STATUS</th>
                                    <th class="py-3.5 px-5 text-center">BUKTI FOTO</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @foreach ($booking->items as $bookingItem)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-5">
                                            <div class="flex flex-col">
                                                <span
                                                    class="font-semibold text-slate-900 leading-snug">{{ $bookingItem->inventory?->name ?? '-' }}</span>
                                                <span class="text-xs text-slate-500 font-normal">Kode:
                                                    {{ $bookingItem->inventory?->code ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap text-slate-700 font-medium">
                                            {{ $bookingItem->quantity }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            @if ($bookingItem->isReturned())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Barang Sudah Dikembalikan
                                                </span>
                                            @elseif ($bookingItem->isHandedOver())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                   Barang Diserahkan
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Barang Belum Diserahkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5">
                                            @if ($bookingItem->return_image)
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                                                    <i class="ri-checkbox-circle-line text-sm"></i>Pengembalian tersimpan
                                                </span>
                                            @elseif ($bookingItem->handover_image)
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-700">
                                                    <i class="ri-image-line text-sm"></i>Bukti serah terima tersimpan
                                                </span>
                                            @else
                                                <span class="text-xs text-slate-400">Belum ada bukti serah terima</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: Keputusan Approver -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Keputusan Persetujuan</h3>
                    <i class="ri-shield-check-line text-blue-600"></i>
                </div>

                @if ($booking->status === 'pending')
                    <form action="{{ route('booking.approve', $booking) }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700 mb-1.5" for="rejectReason">
                                Alasan Penolakan <span class="text-slate-400 font-normal">(wajib diisi saat menolak)</span>
                            </label>
                            <textarea
                                class="w-full min-h-[80px] px-3 py-2 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all"
                                id="rejectReason" name="reject_reason" maxlength="500" placeholder="Tambahkan alasan untuk pemohon...">{{ old('reject_reason') }}</textarea>
                            @error('reject_reason')
                                <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" name="status" value="approved"
                            class="w-full h-10 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-check-line text-[18px]"></i>
                            <span>Setujui Pengajuan</span>
                        </button>

                        <button type="submit" name="status" value="rejected"
                            class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                            <i class="ri-close-line text-[18px]"></i>
                            <span>Tolak Pengajuan</span>
                        </button>
                    </form>
                @else
                    @php
                        $status = strtolower($booking->status);

                        // Ambil style dari model
                        $badgeStyle = $booking->statusBadgeStyle();

                        // Tentukan ikon & teks berdasarkan status
                        $statusConfig = match ($status) {
                            'pending' => [
                                'icon' => 'ri-time-line',
                                'title' => 'Menunggu Persetujuan',
                                'message' =>
                                    'Pengajuan Anda sedang ditinjau. Mohon tunggu perubahan status atau cek notifikasi.',
                            ],
                            'approved' => [
                                'icon' => 'ri-checkbox-circle-line',
                                'title' => 'Disetujui',
                                'message' =>
                                    'Serah terima dicatat per baris. Setelah bukti pengembalian diperiksa, tandai peminjaman selesai.',
                            ],
                            'completed' => [
                                'icon' => 'ri-check-double-line',
                                'title' => 'Selesai',
                                'message' => 'Proses peminjaman/pengajuan ini telah selesai.',
                            ],
                            'rejected' => [
                                'icon' => 'ri-close-circle-line',
                                'title' => 'Ditolak',
                                'message' => 'Mohon maaf, pengajuan Anda ditolak. Silahakan buat pengajuan baru.',
                            ],
                            'cancelled' => [
                                'icon' => 'ri-forbid-line',
                                'title' => 'Dibatalkan',
                                'message' => 'Pengajuan ini telah dibatalkan.',
                            ],
                            default => [
                                'icon' => 'ri-information-line',
                                'title' => 'Status Tidak Diketahui',
                                'message' => 'Status pengajuan tidak dikenali.',
                            ],
                        };
                    @endphp

                    <!-- Kotak Informasi menggunakan style dari Model -->
                    <div class="{{ $badgeStyle }} border rounded-xl p-4 flex items-start gap-3">
                        <i class="{{ $statusConfig['icon'] }} mt-0.5 text-[18px]"></i>
                        <div class="text-[13px] leading-relaxed">
                            <strong class="font-semibold block mb-0.5">{{ $statusConfig['title'] }}</strong>
                            {{ $statusConfig['message'] }}
                        </div>
                    </div>
                @endif

                @if ($booking->status === 'approved')
                    @php
                        $totalDetails = $booking->rooms()->count() + $booking->items()->count();

                        $proofCount =
                            $booking->rooms()->whereNotNull('returned_at')->whereNotNull('return_image')->count() +
                            $booking->items()->whereNotNull('returned_at')->whereNotNull('return_image')->count();

                        $allProofsReady = $totalDetails > 0 && $proofCount === $totalDetails;
                    @endphp

                    <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col gap-3">
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Periksa foto bukti pengembalian pada card "Serah Terima &amp; Pengembalian", lalu tandai
                            selesai.
                        </p>

                        @unless ($allProofsReady)
                            <div class="text-[11px] text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                                Masih ada {{ max(0, $totalDetails - $proofCount) }} baris yang belum memiliki bukti
                                pengembalian.
                            </div>
                        @endunless

                        <form action="{{ route('booking.complete', $booking) }}" method="POST"
                            class="flex flex-col gap-2.5">
                            @csrf
                            @method('PUT')

                            <label class="flex items-start gap-2 text-[12px] text-slate-700 cursor-pointer">
                                <input type="checkbox" name="verified" value="1"
                                    class="mt-0.5 accent-emerald-600 w-4 h-4" required>
                                <span>Saya sudah memeriksa bukti pengembalian dan menyatakan peminjaman selesai.</span>
                            </label>
                            @error('verified')
                                <span class="text-[11px] text-red-600 block">{{ $message }}</span>
                            @enderror

                            <button type="submit" @disabled(!$allProofsReady)
                                class="w-full h-10 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                                <i class="ri-check-double-line text-[18px]"></i>
                                <span>Tandai Selesai</span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Card: Serah Terima & Pengembalian (upload foto + bukti gambar) -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="pb-3 border-b border-slate-100 mb-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Serah Terima &amp; Pengembalian</h3>
                        <i class="ri-camera-line text-blue-600"></i>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Catat serah terima per tanggal peminjaman. Bukti pengembalian diunggah oleh peminjam lewat halaman
                        "Peminjaman Saya".
                    </p>
                </div>

                @php
                    $groupedDetails = $booking->rooms
                        ->map(
                            fn($row) => [
                                'type' => 'room',
                                'model' => $row,
                                'date' => $row->date,
                                'label' => $row->room?->name ?? 'Ruangan',
                                'sub' => $row->room?->code ?? '-',
                            ],
                        )
                        ->concat(
                            $booking->items->map(
                                fn($row) => [
                                    'type' => 'item',
                                    'model' => $row,
                                    'date' => $row->date,
                                    'label' => $row->inventory?->name ?? 'Barang',
                                    'sub' => $row->inventory?->code . ' • Qty: ' . $row->quantity,
                                ],
                            ),
                        )
                        ->sortBy('date')
                        ->groupBy('date'); // Urutkan berdasarkan tanggal dan kelompokkan

                    $hasEvidence =
                        $booking->rooms->contains(fn($d) => $d->handover_image || $d->return_image) ||
                        $booking->items->contains(fn($d) => $d->handover_image || $d->return_image);
                @endphp

                @if ($booking->status !== 'approved' && !$hasEvidence)
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-start gap-3">
                        <i class="ri-information-line text-slate-500 mt-0.5"></i>
                        <div class="text-[12px] text-slate-600 leading-relaxed">
                            Serah terima dapat dicatat setelah pengajuan disetujui.
                        </div>
                    </div>
                @else
                    <div class="flex flex-col gap-3">
                        @forelse ($groupedDetails as $date => $details)
                            @php
                                $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');

                                $allCompleted = $details->every(fn($d) => $d['model']->isReturned());
                            @endphp

                            <!-- Accordion Item per Tanggal -->
                            <details data-date-group
                                class="group bg-slate-50 border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden"
                                {{ $loop->first ? 'open' : '' }}>
                                <summary
                                    class="flex items-center justify-between p-3.5 cursor-pointer hover:bg-slate-100 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <i class="ri-calendar-event-line text-blue-600 text-[18px]"></i>
                                        <span class="text-[13px] font-semibold text-slate-900">{{ $formattedDate }}</span>
                                        <span class="text-[11px] text-slate-500">({{ $details->count() }} Item)</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if ($allCompleted)
                                            <span data-group-badge
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Selesai
                                            </span>
                                        @else
                                            <span data-group-badge
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                                Belum Selesai
                                            </span>
                                        @endif
                                        <i
                                            class="ri-arrow-down-s-line text-slate-400 group-open:rotate-180 transition-transform"></i>
                                    </div>
                                </summary>

                                <div class="p-3.5 pt-0 flex flex-col gap-4 border-t border-slate-200/50 mt-1">
                                    @foreach ($details as $detail)
                                        @php
                                            $row = $detail['model'];
                                            $isRoom = $detail['type'] === 'room';
                                        @endphp
                                        @include('bookings.management.partials.handover-detail', [
                                            'row' => $row,
                                            'isRoom' => $isRoom,
                                            'label' => $detail['label'],
                                            'sub' => $detail['sub'],
                                        ])
                                    @endforeach
                                </div>
                            </details>
                        @empty
                            <div class="text-center text-xs text-slate-500 py-4">Tidak ada detail peminjaman.</div>
                        @endforelse
                    </div>
                @endif
            </div>

            <!-- Card: Kembali -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <a href="{{ route('data-booking') }}"
                    class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                    <i class="ri-arrow-left-line text-[18px]"></i>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>

        </div>
    </div>
@endsection
