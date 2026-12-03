<?php

namespace App\Imports\Concerns;

use Illuminate\Validation\ValidationException;

/**
 * Mode pratinjau untuk kelas import.
 *
 * Saat `$dryRun` aktif, baris hanya divalidasi dan dicatat ke `$previewRows`
 * tanpa menyimpan apa pun ke database. Dipakai oleh endpoint "Validasi File"
 * supaya UI bisa menampilkan tabel aman/error sebelum import dijalankan.
 */
trait PreviewsImportRows
{
    /** True = validasi saja, tidak menulis ke database. */
    public bool $dryRun = false;

    /**
     * Hasil per baris untuk tabel pratinjau.
     *
     * @var array<int, array{line: int, status: string, message: ?string, cells: array<int, mixed>}>
     */
    public array $previewRows = [];

    public function __construct(bool $dryRun = false)
    {
        $this->dryRun = $dryRun;
    }

    protected function recordValidRow(int $line, array $cells): void
    {
        $this->previewRows[] = [
            'line' => $line,
            'status' => 'valid',
            'message' => null,
            'cells' => array_values($cells),
        ];
    }

    protected function recordInvalidRow(int $line, string $message, array $cells): void
    {
        $this->previewRows[] = [
            'line' => $line,
            'status' => 'error',
            'message' => $message,
            'cells' => array_values($cells),
        ];
    }

    /**
     * Ringkasan hasil pratinjau untuk ditampilkan di UI.
     *
     * @return array{total: int, valid: int, invalid: int, safe: bool}
     */
    public function previewSummary(): array
    {
        $total = count($this->previewRows);
        $invalid = 0;

        foreach ($this->previewRows as $row) {
            if (($row['status'] ?? null) === 'error') {
                $invalid++;
            }
        }

        return [
            'total' => $total,
            'valid' => $total - $invalid,
            'invalid' => $invalid,
            'safe' => $total > 0 && $invalid === 0,
        ];
    }

    /**
     * Rangkai pesan error validasi menjadi satu baris.
     */
    protected function validationMessage(ValidationException $e): string
    {
        return collect($e->errors())
            ->map(fn ($messages, $field) => $field.': '.implode(' ', $messages))
            ->implode('; ');
    }
}
