<?php

namespace App\Exports;

use App\Models\ItemRequest;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export pengajuan pengadaan barang — kolom mengikuti tabel halaman Pengajuan.
 */
class ItemRequestsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $itemRequests) {}

    public function collection(): Collection
    {
        return $this->itemRequests;
    }

    public function headings(): array
    {
        return ['KODE', 'UNIT / PEMOHON', 'TANGGAL', 'STATUS'];
    }

    public function map(mixed $row): array
    {
        /** @var ItemRequest $row */
        return [
            $row->code,
            $row->unit?->name ?? '',
            $row->date_request?->format('d/m/Y') ?? '',
            $row->statusLabel(),
        ];
    }
}
