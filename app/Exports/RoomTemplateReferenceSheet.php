<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Sheet "Petunjuk" pada template impor ruangan — nilai referensi yang valid
 * (gedung, tipe ruangan, status) + aturan format file.
 */
class RoomTemplateReferenceSheet implements FromArray, ShouldAutoSize, WithHeadings
{
    public function headings(): array
    {
        return ['TIPE', 'NILAI', 'KETERANGAN'];
    }

    public function array(): array
    {
        return [
            ['Gedung', 'A', 'Gedung Baru'],
            ['Gedung', 'B', 'Gedung Lama'],
            ['Tipe Ruangan', '1', 'Ruang Kelas'],
            ['Tipe Ruangan', 'R', 'Ruang Rektor'],
            ['Tipe Ruangan', '3', 'Ruang Fakultas'],
            ['Tipe Ruangan', '4', 'Ruang Laboratorium'],
            ['Status', 'Aktif', 'Ruangan siap digunakan'],
            ['Status', 'Nonaktif', 'Ruangan sedang dinonaktifkan'],
            [
                'Format file',
                'KODE, NAMA_RUANGAN, GEDUNG, TIPE_RUANGAN, KURSI, PANJANG, LEBAR, TINGGI, STATUS',
                'KODE kosong agar sistem generate otomatis dari GEDUNG + TIPE_RUANGAN. UKURAN dalam meter (mis. 8, 10, 3).',
            ],
        ];
    }
}
