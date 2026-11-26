<?php

namespace App\Exports;

use App\Models\Inventory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export inventaris — kolom mengikuti tabel halaman Inventaris.
 */
class InventoriesExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $inventories) {}

    public function collection(): Collection
    {
        return $this->inventories;
    }

    public function headings(): array
    {
        return ['KODE ASET', 'NAMA ASET', 'KATEGORI', 'LOKASI', 'NILAI', 'KONDISI'];
    }

    public function map(mixed $row): array
    {
        /** @var Inventory $row */
        return [
            $row->code,
            $row->name,
            $row->category ?? '',
            $row->room?->name ?? '',
            'Rp '.number_format((float) $row->price, 0, ',', '.'),
            $this->conditionLabel($row->condition),
        ];
    }

    private function conditionLabel(?string $condition): string
    {
        return match ($condition) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => $condition ?? '',
        };
    }
}
