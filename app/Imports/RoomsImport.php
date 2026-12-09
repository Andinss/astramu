<?php

namespace App\Imports;

use App\Imports\Concerns\PreviewsImportRows;
use App\Models\Room;
use App\Support\Validation\FieldRules;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Throwable;

/**
 * Import ruangan dari Excel/CSV — baris valid langsung disimpan,
 * baris error dikumpulkan di `$errors` (lihat `$imported`).
 *
 * Mendukung mode pratinjau (`new RoomsImport(dryRun: true)`) yang hanya
 * memvalidasi tanpa menulis ke database.
 */
class RoomsImport implements ToCollection, WithHeadingRow
{
    use PreviewsImportRows;

    /** Jumlah baris berhasil diimpor. */
    public int $imported = 0;

    /** Deskripsi baris yang gagal (prefix "Baris N: ..."). */
    public array $errors = [];

    public const PREVIEW_HEADINGS = [
        'KODE', 'GEDUNG', 'TIPE RUANGAN', 'KURSI',
        'PANJANG', 'LEBAR', 'TINGGI', 'STATUS',
    ];

    private const EXPECTED_KEYS = [
        'kode', 'gedung', 'tipe_ruangan',
        'kursi', 'panjang', 'lebar', 'tinggi', 'status',
    ];

    /** Kode ruangan yang sudah dipakai baris lain di file ini. */
    private array $pendingCodes = [];

    public function collection(Collection $rows): void
    {
        $rows->each(function ($row, $index): void {
            $line = $index + 2; // baris Excel: baris 1 = header

            // Sheet "Petunjuk" tidak punya heading yang diharapkan → lewati.
            if (! $this->isDataRow($row)) {
                return;
            }

            try {
                $cells = $this->insertRow($row, $line);
                $this->recordValidRow($line, $cells);
            } catch (ValidationException $e) {
                $message = $this->validationMessage($e);
                $this->errors[] = 'Baris '.$line.': '.$message;
                $this->recordInvalidRow($line, $message, $this->rawPreviewCells($row));
            } catch (Throwable $e) {
                report($e);
                $message = 'Data tidak dapat diproses. Periksa format dan isi baris.';
                $this->errors[] = 'Baris '.$line.': '.$message;
                $this->recordInvalidRow($line, $message, $this->rawPreviewCells($row));
            }
        });
    }

    private function isDataRow($row): bool
    {
        $rowKeys = collect($row->keys())
            ->map(fn ($key) => Str::snake(Str::lower(trim((string) $key))))
            ->all();

        return ! empty(array_intersect($rowKeys, self::EXPECTED_KEYS));
    }

    private function insertRow($row, int $line): array
    {
        $data = $this->toData($row);

        $messages = [
            'required' => 'Wajib diisi.',
            'in' => 'Nilai tidak valid.',
            'numeric' => 'Harus berupa angka.',
            'integer' => 'Harus berupa bilangan bulat.',
            'min' => 'Nilai terlalu kecil.',
            'max' => 'Terlalu panjang.',
        ];

        $validator = Validator::make($data, [
            'kode' => FieldRules::code('rooms', 'code', null, 50, false),
            'gedung' => FieldRules::enum(['A', 'B']),
            'tipe_ruangan' => FieldRules::enum(['1', 'R', '3', '4']),
            'kursi' => FieldRules::number(0, 10000),
            'panjang' => FieldRules::number(0, 10000, false, false),
            'lebar' => FieldRules::number(0, 10000, false, false),
            'tinggi' => FieldRules::number(0, 10000, false, false),
            'status' => FieldRules::enum(['Aktif', 'Nonaktif']),
        ], $messages, [
            'kode' => 'kode ruangan',
            'gedung' => 'gedung',
            'tipe_ruangan' => 'tipe ruangan',
            'kursi' => 'jumlah kursi',
            'panjang' => 'panjang',
            'lebar' => 'lebar',
            'tinggi' => 'tinggi',
            'status' => 'status',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        if ($data['kode']) {
            $codeKey = Str::lower($data['kode']);

            if (isset($this->pendingCodes[$codeKey])) {
                throw new InvalidArgumentException(
                    'Kode "'.$data['kode'].'" sudah dipakai pada baris '.$this->pendingCodes[$codeKey].'.'
                );
            }

            if (Room::query()->where('code', $data['kode'])->exists()) {
                throw new InvalidArgumentException('Kode "'.$data['kode'].'" sudah dipakai.');
            }
        }

        if (! $this->dryRun) {
            Room::create([
                'user_id' => Auth::id(),
                'code' => $data['kode'],
                'building' => $data['gedung'],
                'type_code' => $data['tipe_ruangan'],
                'chair_total' => (int) $data['kursi'],
                'length' => $data['panjang'],
                'width' => $data['lebar'],
                'height' => $data['tinggi'],
                'is_active' => $data['status'] === 'Aktif',
            ]);

            $this->imported++;
        }

        if ($data['kode']) {
            $this->pendingCodes[Str::lower($data['kode'])] = $line;
        }

        return $this->previewCells($data);
    }

    private function previewCells(array $data): array
    {
        $valueOrDash = fn ($value) => ($value === null || $value === '') ? '-' : $value;

        return [
            $data['kode'] ?: 'Otomatis',
            $data['gedung'] ?? '-',
            $data['tipe_ruangan'] ?? '-',
            $data['kursi'] ?? '-',
            $valueOrDash($data['panjang']),
            $valueOrDash($data['lebar']),
            $valueOrDash($data['tinggi']),
            $data['status'] ?? '-',
        ];
    }

    private function rawPreviewCells($row): array
    {
        $normalized = $this->normalizeKeys($row);

        return [
            $this->display($normalized['kode'] ?? null),
            $this->display($normalized['gedung'] ?? null),
            $this->display($normalized['tipe_ruangan'] ?? null),
            $this->display($normalized['kursi'] ?? null),
            $this->display($normalized['panjang'] ?? null),
            $this->display($normalized['lebar'] ?? null),
            $this->display($normalized['tinggi'] ?? null),
            $this->display($normalized['status'] ?? null),
        ];
    }

    private function display($value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return (string) $value;
    }

    private function normalizeKeys($row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $normalized[Str::snake(Str::lower(trim((string) $key)))] = $value;
        }

        return $normalized;
    }

    private function toData($row): array
    {
        $normalized = $this->normalizeKeys($row);

        return [
            'kode' => $this->clean($normalized['kode'] ?? null),
            'gedung' => $this->clean($normalized['gedung'] ?? null),
            'tipe_ruangan' => $this->clean($normalized['tipe_ruangan'] ?? null),
            'kursi' => $this->clean($normalized['kursi'] ?? null),
            'panjang' => $this->clean($normalized['panjang'] ?? null),
            'lebar' => $this->clean($normalized['lebar'] ?? null),
            'tinggi' => $this->clean($normalized['tinggi'] ?? null),
            'status' => $this->clean($normalized['status'] ?? null),
        ];
    }

    private function clean($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
