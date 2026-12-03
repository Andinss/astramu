<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Sheet "Jadwal" pada template impor — baris heading + 1 baris contoh
 * (kode kosong → sistem generate otomatis).
 */
class ScheduleTemplateSheet implements FromArray, ShouldAutoSize, WithHeadings
{
    public const HEADINGS = ['KODE', 'TAHUN AJARAN', 'PROGRAM STUDI', 'RUANGAN', 'MATA KULIAH', 'DOSEN', 'HARI', 'JAM MULAI', 'JAM SELESAI', 'JUMLAH MAHASISWA'];

    public function __construct(private array $rows) {}

    public function headings(): array
    {
        return self::HEADINGS;
    }

    public function array(): array
    {
        return $this->rows;
    }
}
