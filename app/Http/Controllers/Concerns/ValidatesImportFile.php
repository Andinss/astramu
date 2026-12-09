<?php

namespace App\Http\Controllers\Concerns;

use App\Support\Validation\FieldRules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

/**
 * Endpoint "Validasi File" untuk modal Export & Import.
 *
 * File diproses dalam mode pratinjau import (dry run) sehingga tidak ada
 * data yang tersimpan. Respons berisi ringkasan + detail per baris untuk
 * ditampilkan pada tabel pratinjau di UI.
 */
trait ValidatesImportFile
{
    protected function validateImportFile(Request $request, string $importClass): JsonResponse
    {
        $request->validate([
            'import_file' => FieldRules::importFile(),
        ], [
            'import_file.required' => 'Pilih file yang akan divalidasi.',
            'import_file.mimes' => 'Format file harus xlsx, xls, atau csv.',
            'import_file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        try {
            /** @var object{previewRows: array, previewSummary: callable} $import */
            $import = new $importClass(dryRun: true);
            Excel::import($import, $request->file('import_file'));
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'ok' => false,
                'message' => 'File tidak dapat dibaca. Pastikan format dan isi file sesuai template.',
            ], 422);
        }

        $summary = $import->previewSummary();

        if ($summary['total'] === 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Tidak ada baris data yang dikenali. Pastikan file memakai template yang benar.',
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'columns' => $importClass::PREVIEW_HEADINGS,
            'rows' => $import->previewRows,
            'summary' => $summary,
        ]);
    }
}
