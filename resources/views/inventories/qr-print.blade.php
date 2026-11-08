<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR {{ $inventory->code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 24px;
            color: #0f172a;
        }

        .qr {
            width: 260px;
            height: 260px;
        }

        .code {
            font-size: 14px;
            font-weight: 700;
            margin-top: 12px;
        }

        .name {
            font-size: 13px;
            margin-top: 4px;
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
            .hint, .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <button onclick="window.print()" class="btn btn-primary print-float no-print">
        Cetak Kartu
    </button>
    <img class="qr" src="{{ route('inventory.qr.generate', $inventory) }}"
        alt="QR {{ $inventory->code }}">
    <div class="code">Kode: {{ $inventory->code }}</div>
    <div class="name">{{ $inventory->name }}</div>
    <p>Pindai QR ini untuk mengakses detail inventaris.</p>
</body>

</html>
