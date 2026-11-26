<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Sheet "Pengguna" pada template impor — heading + 1 baris contoh.
 * KODE_PENGGUNA kosong agar sistem generate otomatis (USR-YYYYMMDD-NNNN).
 */
class UserTemplateSheet implements FromArray, ShouldAutoSize, WithHeadings
{
    public function __construct(private array $rows) {}

    public function headings(): array
    {
        return [
            'KODE_PENGGUNA',
            'NAMA',
            'USERNAME',
            'EMAIL',
            'ROLE',
            'UNIT',
            'STATUS',
        ];
    }

    public function array(): array
    {
        return $this->rows;
    }
}
