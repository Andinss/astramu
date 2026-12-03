<?php

namespace App\Exports;

use App\Models\Schedule;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Sheet "Petunjuh" pada template impor — daftar referensi yang valid
 * (tahun ajaran, kode prodi, kode ruangan, hari) + aturan format file.
 */
class ScheduleTemplateReferenceSheet implements FromArray, ShouldAutoSize, WithHeadings
{
    public function __construct(
        private Collection $periods,
        private Collection $prodis,
        private Collection $rooms,
    ) {}

    public function headings(): array
    {
        return ['TIPE', 'NILAI', 'KETERANGAN'];
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->periods as $period) {
            $rows[] = ['Tahun Ajaran', $period->name, ''];
        }

        foreach ($this->prodis as $prodi) {
            $rows[] = ['Program Studi', $prodi->code, $prodi->name.' (Semester '.$prodi->semester.')'];
        }

        foreach ($this->rooms as $room) {
            $rows[] = ['Ruangan', $room->code, $room->chair_total.' kursi'];
        }

        foreach (Schedule::DAYS as $day) {
            $rows[] = ['Hari', ucfirst($day), ''];
        }

        $rows[] = [
            'Format file',
            'KODE, TAHUN_AJARAN, PROGRAM_STUDI, RUANGAN, MATA_KULIAH, DOSEN, HARI, JAM_MULAI(H:i), JAM_SELESAI(H:i), JUMLAH_MAHASISWA',
            'Isi KODE kosong agar sistem generate otomatis; JAM_MULAI/JAM_SELESAI gunakan format 08:00–09:40; JUMLAH_MAHASISWA tidak boleh melebihi kapasitas (kursi) ruangan.',
        ];

        return $rows;
    }
}
