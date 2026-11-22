<?php

namespace App\Exports;

use App\Models\Room;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export ruangan ke Excel — kolom sama dengan template import
 * (kode, nama ruangan, gedung, tipe, kursi, ukuran, status).
 */
class RoomsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $rooms) {}

    public function collection(): Collection
    {
        return $this->rooms;
    }

    public function headings(): array
    {
        return [
            'KODE',
            'NAMA RUANGAN',
            'GEDUNG',
            'TIPE RUANGAN',
            'KURSI',
            'PANJANG',
            'LEBAR',
            'TINGGI',
            'STATUS',
        ];
    }

    public function map(mixed $row): array
    {
        /** @var Room $row */
        return [
            $row->code,
            $row->name,
            $row->building,
            $row->type_code,
            $row->chair_total,
            $row->length,
            $row->width,
            $row->height,
            $row->is_active ? 'Aktif' : 'Nonaktif',
        ];
    }
}
