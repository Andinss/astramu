<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Template impor pengguna — sheet "Pengguna" (contoh isian) + sheet "Petunjuk".
 */
class UserTemplateExport implements Export, WithMultipleSheets
{
    public function __construct(private array $exampleRow) {}

    public function sheets(): array
    {
        return [
            new UserTemplateSheet([$this->exampleRow]),
            new UserTemplateReferenceSheet,
        ];
    }
}
