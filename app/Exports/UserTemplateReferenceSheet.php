<?php

namespace App\Exports;

use App\Models\Role;
use App\Models\Unit;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Sheet "Petunjuk" pada template impor pengguna — daftar role & unit valid
 * (kolom ROLE & UNIT) + aturan format file.
 */
class UserTemplateReferenceSheet implements FromArray, ShouldAutoSize, WithHeadings
{
    public function headings(): array
    {
        return ['KOLOM', 'KODE', 'KETERANGAN'];
    }

    public function array(): array
    {
        $roles = Role::query()->where('is_active', true)->orderBy('slug')->limit(10)->get();
        $units = Unit::query()->where('is_active', true)->orderBy('code_unit')->limit(10)->get();

        return [
            ['Kolom', 'ROLE', 'Slug peran. Contoh: `'.$roles->first()?->slug.'`'],
            ['Kolom', 'UNIT', 'Kode unit. Contoh: `'.$units->first()?->code_unit.'`'],
            ['Kode pengguna', 'KODE_PENGGUNA', 'Opsional — kosongkan agar sistem generate otomatis `USR-YYYYMMDD-NNNN`.'],
            ['Status', 'STATUS', 'Isi `Aktif` atau `Nonaktif`.'],
            ['Format file', 'KODE_PENGGUNA, NAMA, USERNAME, EMAIL, ROLE, UNIT, STATUS', 'KODE_PENGGUNA boleh kosong.'],
        ];
    }
}
