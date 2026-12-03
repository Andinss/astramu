<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Ruangan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 24px;
            color: #0f172a;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 4px;
        }

        .meta {
            font-size: 13px;
            color: #475569;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .print-float {
            position: fixed;
            right: 24px;
            bottom: 24px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, .35);
            z-index: 9999;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <button type="button" onclick="window.print()" class="btn btn-primary print-float no-print">
        Cetak Ruangan
    </button>

    <h1>Data Ruangan</h1>
    <div class="meta">
        <div>Status: {{ $statusFilter === null ? 'Semua Status' : ($statusFilter ? 'Aktif' : 'Nonaktif') }}</div>
        <div>Unit Pengelola: {{ $unitFilter?->name ?? 'Semua Unit' }}</div>
        <div>Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tipe Ruangan</th>
                <th>Unit Pengelola</th>
                <th>Inventaris</th>
                <th>Kursi</th>
                <th>Ukuran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rooms as $room)
                <tr>
                    <td>#{{ $room->code }}</td>
                    <td>{{ $room->type_label }}</td>
                    <td>{{ $room->user?->unit?->name ?? '-' }}</td>
                    <td>{{ $room->inventories_count }} Item</td>
                    <td>{{ $room->chair_total }}</td>
                    <td>
                        @if ($room->length && $room->width && $room->height)
                            {{ $room->length }} × {{ $room->width }} × {{ $room->height }} M
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">Tidak ada ruangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
