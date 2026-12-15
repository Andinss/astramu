<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export rekap dashboard — jumlah data per modul (tanpa rincian status).
 * Inventaris & Persediaan dihitung sebagai jumlah baris/barang, bukan stok.
 */
class DashboardSummaryExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    /**
     * @param  Collection<int, array{label: string, total: int}>  $summary
     */
    public function __construct(private Collection $summary) {}

    public function collection(): Collection
    {
        return $this->summary->values()->map(fn (array $row, int $index) => [
            'no' => $index + 1,
            'label' => $row['label'],
            'total' => $row['total'],
        ]);
    }

    public function headings(): array
    {
        return ['NO', 'MODUL', 'TOTAL'];
    }

    public function map(mixed $row): array
    {
        /** @var array{no: int, label: string, total: int} $row */
        return [$row['no'], $row['label'], $row['total']];
    }
}
