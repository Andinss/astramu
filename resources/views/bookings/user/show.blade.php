@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Peminjaman" description="Informasi lengkap pengajuan peminjaman Anda." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Peminjaman Saya', 'url' => route('data-my-booking')],
        ['label' => 'Detail'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card A: Informasi Booking -->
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
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-building-2-line text-slate-500 text-sm"></i>{{ $booking->unit?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Peminjam</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $booking->user?->name ?? '-' }}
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
                                <span class="font-semibold block mb-1">Pengajuan ditolak</span>
                                {{ $booking->reject_reason }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card B: Ruangan yang Dipesan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Ruangan yang Dipesan</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-door-open-line text-slate-500 text-sm"></i>
                        {{ $booking->rooms->count() }} Ruangan
                    </span>
                </div>

                @if ($booking->rooms->isEmpty())
                    <div class="p-6">
                        <div class="flex flex-col items-center justify-center text-center gap-2 py-6">
                            <i class="ri-door-open-line text-[32px] text-slate-300"></i>
                            <span class="text-xs text-slate-500">Tidak ada ruangan dalam pengajuan ini.</span>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3.5 px-5">RUANGAN</th>
                                    <th class="py-3.5 px-5">TANGGAL</th>
                                    <th class="py-3.5 px-5">WAKTU</th>
                                    <th class="py-3.5 px-5 text-center">STATUS</th>
                                    <th class="py-3.5 px-5">PENGEMBALIAN</th>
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
                                        <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                            {{ $bookingRoom->date?->format('d M Y') ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                                            {{ substr((string) $bookingRoom->time_start, 0, 5) }} -
                                            {{ substr((string) $bookingRoom->time_end, 0, 5) }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            @if ($bookingRoom->isReturned())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Dikembalikan
                                                </span>
                                            @elseif ($bookingRoom->isHandedOver())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                    Diserahkan
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Belum Diserahkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5">
                                            @if ($bookingRoom->isReturned())
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                                                    <i class="ri-checkbox-circle-line text-sm"></i>Bukti terunggah
                                                </span>
                                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                                    {{ $bookingRoom->returned_by ?? '-' }} &middot;
                                                    {{ $bookingRoom->returned_at?->format('d M Y, H:i') ?? '-' }}
                                                </span>
                                            @elseif ($bookingRoom->isHandedOver())
                                                <span class="text-[12px] text-amber-700">Menunggu unggah bukti</span>
                                            @else
                                                <span class="text-xs text-slate-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Card C: Barang yang Dipesan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Barang yang Dipesan</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-archive-2-line text-slate-500 text-sm"></i>
                        {{ $booking->items->count() }} Barang
                    </span>
                </div>

                @if ($booking->items->isEmpty())
                    <div class="p-6">
                        <div class="flex flex-col items-center justify-center text-center gap-2 py-6">
                            <i class="ri-archive-2-line text-[32px] text-slate-300"></i>
                            <span class="text-xs text-slate-500">Tidak ada barang dalam pengajuan ini.</span>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3.5 px-5">BARANG</th>
                                    <th class="py-3.5 px-5 text-center">JUMLAH</th>
                                    <th class="py-3.5 px-5">TANGGAL</th>
                                    <th class="py-3.5 px-5 text-center">STATUS</th>
                                    <th class="py-3.5 px-5">PENGEMBALIAN</th>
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
                                        <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                            {{ $bookingItem->date?->format('d M Y') ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            @if ($bookingItem->isReturned())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Dikembalikan
                                                </span>
                                            @elseif ($bookingItem->isHandedOver())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                    Diserahkan
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Belum Diserahkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5">
                                            @if ($bookingItem->isReturned())
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                                                    <i class="ri-checkbox-circle-line text-sm"></i>Bukti terunggah
                                                </span>
                                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                                    {{ $bookingItem->returned_by ?? '-' }} &middot;
                                                    {{ $bookingItem->returned_at?->format('d M Y, H:i') ?? '-' }}
                                                </span>
                                            @elseif ($bookingItem->isHandedOver())
                                                <span class="text-[12px] text-amber-700">Menunggu unggah bukti</span>
                                            @else
                                                <span class="text-xs text-slate-400">-</span>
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

            <!-- Card: Serah Terima & Pengembalian -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="pb-3 border-b border-slate-100 mb-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Serah Terima &amp; Pengembalian</h3>
                        <i class="ri-camera-line text-blue-600"></i>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Serah terima dicatat admin — bukti pengembalian diunggah oleh Anda di sini, per tanggal.
                    </p>
                </div>

                @php
                    // Gabungkan data ruangan & barang, lalu kelompokkan berdasarkan tanggal
                    $allDetails = $booking->rooms
                        ->map(
                            fn($row) => [
                                'type' => 'room',
                                'model' => $row,
                                'date' => $row->date,
                                'label' => $row->room?->name ?? 'Ruangan',
                                'sub' => 'Kode: ' . ($row->room?->code ?? '-'),
                            ],
                        )
                        ->concat(
                            $booking->items->map(
                                fn($row) => [
                                    'type' => 'item',
                                    'model' => $row,
                                    'date' => $row->date,
                                    'label' => $row->inventory?->name ?? 'Barang',
                                    'sub' => 'Kode: ' . ($row->inventory?->code ?? '-') . ' • Qty: ' . $row->quantity,
                                ],
                            ),
                        )
                        ->sortBy('date')
                        ->groupBy('date');
                @endphp

                @if ($allDetails->isEmpty())
                    <div class="text-center text-xs text-slate-500 py-4">Tidak ada detail peminjaman.</div>
                @else
                    <div class="flex flex-col gap-3">
                        @foreach ($allDetails as $date => $details)
                            @php
                                $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');
                                // Cek apakah SEMUA barang/ruangan di tanggal ini sudah dikembalikan
                                $allCompleted = $details->every(fn($d) => $d['model']->isReturned());
                            @endphp

                            <details
                                class="group  bg-slate-50 border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden"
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
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Selesai
                                            </span>
                                        @else
                                            <span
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
                                        @include('bookings.user.partials.return-detail', [
                                            'row'     => $row,
                                            'booking' => $booking,
                                            'isRoom'  => $isRoom,
                                            'label'   => $detail['label'],
                                            'sub'     => $detail['sub'],
                                        ])
                                    @endforeach
                                </div>
                            </details>
                        @endforeach
                    </div>
                @endif
            </div>
            <!-- Card: Aksi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex flex-col gap-2.5">
                    @if ($booking->status === 'pending')
                        <a href="{{ route('my-booking.edit', $booking) }}"
                            class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-edit-line text-[18px]"></i>
                            <span>Ubah Pengajuan</span>
                        </a>

                        <form action="{{ route('my-booking.destroy', $booking) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus pengajuan #{{ $booking->booking_code }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                                <span>Hapus Pengajuan</span>
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('data-my-booking') }}"
                        class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                        <i class="ri-arrow-left-line text-[18px]"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
