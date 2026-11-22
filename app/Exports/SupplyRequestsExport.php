<?php

namespace App\Exports;

use App\Models\SupplyRequest;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export data permintaan persediaan — kolom mengikuti tabel di halaman Permintaan.
 */
class SupplyRequestsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $requests) {}

    public function collection(): Collection
    {
        return $this->requests;
    }

    public function headings(): array
    {
        return ['KODE', 'PEMOHON', 'BARANG', 'JUMLAH', 'TANGGAL', 'STATUS'];
    }

    public function map(mixed $row): array
    {
        /** @var SupplyRequest $row */
        return [
            $row->code,
            $row->user?->name ?? '',
            $row->supply?->name ?? '',
            $row->quantity,
            $row->created_at?->format('d/m/Y') ?? '',
            $row->statusLabel(),
        ];
    }
}
