<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Peminjaman</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { font-family: Arial, sans-serif; padding: 24px; color: #0f172a; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { font-size: 13px; color: #475569; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: 700; }
        .empty { text-align: center; color: #94a3b8; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; font-size: 14px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .print-float { position: fixed; right: 24px; bottom: 24px; box-shadow: 0 10px 25px rgba(37, 99, 235, .35); z-index: 9999; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
    </style>
</head>

<body>
    <button type="button" onclick="window.print()" class="btn btn-primary print-float no-print">Cetak Peminjaman</button>

    <h1>Data Peminjaman</h1>
    <div class="meta">
        <div>Status: {{ $statusLabel ?? 'Semua Status' }}</div>
        <div>Unit: {{ $unitFilter ?? 'Semua Unit' }}</div>
        <div>Fasilitas: {{ $fasilitasFilter ?? 'Semua Fasilitas' }}</div>
        <div>Tanggal: {{ $dateRange ?? 'Semua Tanggal' }}</div>
        <div>Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th><th>Peminjam</th><th>Unit</th><th>Fasilitas</th>
                <th>Tanggal</th><th>Waktu</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_code }}</td>
                    <td>{{ $booking->user?->name ?? '-' }}</td>
                    <td>{{ $booking->unit?->name ?? '-' }}</td>
                    <td>
                        @php
                            $facilities = $booking->rooms->pluck('room.code')->filter()
                                ->merge($booking->items->pluck('inventory.name')->filter());
                        @endphp
                        {{ $facilities->isNotEmpty() ? $facilities->take(3)->implode(', ') : '-' }}
                    </td>
                    <td>{{ $booking->datesLabel() }}</td>
                    <td>{{ substr((string) $booking->start_time, 0, 5) }} - {{ substr((string) $booking->end_time, 0, 5) }}</td>
                    <td>{{ $booking->statusLabel() }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Tidak ada peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
