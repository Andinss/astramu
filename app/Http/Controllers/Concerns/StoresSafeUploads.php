<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Simpan file upload dengan nama yang dibuat aplikasi.
 *
 * Ekstensi ditentukan dari MIME hasil deteksi konten, bukan dari nama file
 * kiriman pengguna — mencegah path traversal & ekstensi palsu.
 */
trait StoresSafeUploads
{
    protected function storeSafeImage(
        UploadedFile $file,
        string $directory,
        string $prefix = '',
        ?string $disk = null
    ): string {
        $extension = match ($file->getMimeType()) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'jpg',
        };

        return $this->storeWithGeneratedName($file, $directory, $prefix, $extension, $disk);
    }

    protected function storeSafeDocument(
        UploadedFile $file,
        string $directory,
        string $prefix = '',
        ?string $disk = null
    ): string {
        $extension = match ($file->getMimeType()) {
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            default => strtolower($file->extension() ?: 'bin'),
        };

        return $this->storeWithGeneratedName($file, $directory, $prefix, $extension, $disk);
    }

    private function storeWithGeneratedName(
        UploadedFile $file,
        string $directory,
        string $prefix,
        string $extension,
        ?string $disk
    ): string {
        $name = ($prefix !== '' ? $prefix.'_' : '').Str::uuid().'.'.$extension;

        // storeAs() tidak menerima null untuk opsi disk — bila disk tidak
        // ditentukan, pakai disk default aplikasi.
        return $disk === null
            ? $file->storeAs($directory, $name)
            : $file->storeAs($directory, $name, ['disk' => $disk]);
    }
}
