<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekap Dashboard</title>
    <style>
        @page { size: A4 portrait; margin: 16mm; }
        body { font-family: Arial, sans-serif; padding: 24px; color: #0f172a; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { font-size: 13px; color: #475569; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; }
        th { background: #f1f5f9; font-weight: 700; text-align: left; }
        th.total, td.total { text-align: right; }
        td.no { text-align: center; width: 60px; }
        .empty { text-align: center; color: #94a3b8; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; font-size: 14px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .print-float { position: fixed; right: 24px; bottom: 24px; box-shadow: 0 10px 25px rgba(37, 99, 235, .35); z-index: 9999; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
    </style>
</head>

<body>
    <button type="button" onclick="window.print()" class="btn btn-primary print-float no-print">Cetak Rekap</button>

    <h1>Rekap Data Dashboard</h1>
    <div class="meta">
        <div>Periode: {{ $periodLabel }}</div>
        <div>Dicetak oleh: {{ $printedBy ?? '-' }}</div>
        <div>Dicetak: {{ $printedAt->translatedFormat('d F Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>MODUL</th>
                <th class="total">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($summary as $row)
                <tr>
                    <td class="no">{{ $loop->iteration }}</td>
                    <td>{{ $row['label'] }}</td>
                    <td class="total">{{ number_format($row['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty">Tidak ada data yang dapat ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
