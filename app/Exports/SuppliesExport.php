<?php

namespace App\Exports;

use App\Models\Supplie;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export data persediaan — kolom mengikuti tabel di halaman Persediaan.
 */
class SuppliesExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $supplies) {}

    public function collection(): Collection
    {
        return $this->supplies;
    }

    public function headings(): array
    {
        return ['KODE', 'NAMA BARANG', 'KATEGORI', 'STOK', 'HARGA', 'TANGGAL PEROLEHAN'];
    }

    public function map(mixed $row): array
    {
        /** @var Supplie $row */
        return [
            $row->code,
            $row->name,
            $row->category ?? '',
            $row->availableStock(),
            'Rp '.number_format((float) $row->price, 0, ',', '.'),
            $row->acquired_at?->format('d/m/Y') ?? '',
        ];
    }
}
