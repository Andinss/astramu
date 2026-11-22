<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Jadwal Kuliah</title>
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
        Cetak Jadwal
    </button>

    <h1>Jadwal Kuliah</h1>
    <div class="meta">
        <div>Tahun Ajaran: {{ $academicPeriod?->name ?? 'Semua Tahun Ajaran' }}</div>
        <div>Program Studi: {{ $prodiFilter ? $prodiFilter->code . ' — ' . $prodiFilter->name : 'Semua Program Studi' }}</div>
        <div>Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Hari</th>
                <th>Jam</th>
                <th>Mata Kuliah</th>
                <th>Program Studi</th>
                <th>Dosen</th>
                <th>Kelas / Ruangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($schedules as $schedule)
                <tr>
                    <td>{{ ucfirst($schedule->day_of_week) }}</td>
                    <td>{{ $schedule->start_time->format('H:i') }} – {{ $schedule->end_time->format('H:i') }}</td>
                    <td>{{ $schedule->course }}</td>
                    <td>{{ $schedule->studyProgram?->code ?? '-' }}</td>
                    <td>{{ $schedule->lecturer ?? '-' }}</td>
                    <td>{{ $schedule->room?->code ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Tidak ada jadwal.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
