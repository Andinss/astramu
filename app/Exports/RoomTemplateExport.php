<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Template impor ruangan — sheet "Ruangan" (contoh isian) + sheet "Petunjuk"
 * (daftar nilai valid: gedung, tipe ruangan, status).
 */
class RoomTemplateExport implements Export, WithMultipleSheets
{
    public function __construct(private array $exampleRow) {}

    public function sheets(): array
    {
        return [
            new RoomTemplateSheet([$this->exampleRow]),
            new RoomTemplateReferenceSheet,
        ];
    }
}
