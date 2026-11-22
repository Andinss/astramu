<?php

namespace App\Imports;

use App\Models\Room;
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
 */
class RoomsImport implements ToCollection, WithHeadingRow
{
    /** Jumlah baris berhasil diimpor. */
    public int $imported = 0;

    /** Deskripsi baris yang gagal (prefix "Baris N: ..."). */
    public array $errors = [];

    private const EXPECTED_KEYS = [
        'kode', 'nama_ruangan', 'gedung', 'tipe_ruangan',
        'kursi', 'panjang', 'lebar', 'tinggi', 'status',
    ];

    public function collection(Collection $rows): void
    {
        $rows->each(function ($row, $index): void {
            $line = $index + 2; // baris Excel: baris 1 = header

            // Sheet "Petunjuk" tidak punya heading yang diharapkan → lewati.
            $rowKeys = collect($row->keys())
                ->map(fn ($key) => Str::snake(Str::lower(trim((string) $key))))
                ->all();
            if (empty(array_intersect($rowKeys, self::EXPECTED_KEYS))) {
                return;
            }

            try {
                $this->insertRow($row, $line);
            } catch (ValidationException $e) {
                $errors = collect($e->errors())
                    ->map(fn ($messages, $field) => $field.': '.implode(' ', $messages))
                    ->implode('; ');
                $this->errors[] = 'Baris '.$line.': '.$errors;
            } catch (Throwable $e) {
                $this->errors[] = 'Baris '.$line.': '.$e->getMessage();
            }
        });
    }

    private function insertRow($row, int $line): void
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
            'kode' => ['nullable', 'string', 'max:255'],
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'gedung' => ['required', 'in:A,B'],
            'tipe_ruangan' => ['required', 'in:1,R,3,4'],
            'kursi' => ['required', 'integer', 'min:0'],
            'panjang' => ['nullable', 'numeric', 'min:0'],
            'lebar' => ['nullable', 'numeric', 'min:0'],
            'tinggi' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ], $messages);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        if ($data['kode'] && Room::query()->where('code', $data['kode'])->exists()) {
            throw new InvalidArgumentException('Kode "'.$data['kode'].'" sudah dipakai.');
        }

        Room::create([
            'user_id' => Auth::id(),
            'code' => $data['kode'],
            'name' => $data['nama_ruangan'],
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

    private function toData($row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $normalized[Str::snake(Str::lower(trim((string) $key)))] = $value;
        }

        return [
            'kode' => $this->clean($normalized['kode'] ?? null),
            'nama_ruangan' => $this->clean($normalized['nama_ruangan'] ?? null),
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
