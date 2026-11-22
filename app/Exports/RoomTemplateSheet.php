<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Sheet "Ruangan" pada template impor — heading + 1 baris contoh
 * (kode kosong → sistem generate otomatis dari gedung + tipe).
 */
class RoomTemplateSheet implements FromArray, ShouldAutoSize, WithHeadings
{
    public function __construct(private array $rows) {}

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

    public function array(): array
    {
        return $this->rows;
    }
}
