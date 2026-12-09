<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Normalizer;
use Symfony\Component\HttpFoundation\Response;

/**
 * Normalisasi input sebelum masuk controller.
 *
 * - Trim spasi di tepi.
 * - Unicode NFC untuk teks umum, NFKC untuk identifier (username/email/kode)
 *   agar karakter full-width / compatibility terlipat.
 * - Password TIDAK disentuh sama sekali (spasi & karakter dipertahankan).
 * - Tidak menghapus karakter; karakter terlarang ditolak oleh rule validasi.
 */
class NormalizeInput
{
    /**
     * Field yang tidak boleh dinormalisasi/di-trim (harus persis apa adanya).
     */
    private const SKIP_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'password_old',
        'password_new',
        'password_lama',
        'password_baru',
        '_token',
        '_method',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $request->query->replace($this->normalizeArray($request->query->all()));

        if ($request->isJson()) {
            $request->json()->replace($this->normalizeArray($request->json()->all()));
        } else {
            $request->request->replace($this->normalizeArray($request->request->all()));
        }

        return $next($request);
    }

    private function normalizeArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->normalizeArray($value);

                continue;
            }

            if (! is_string($value)) {
                continue;
            }

            $key = (string) $key;

            if ($this->shouldSkip($key)) {
                continue;
            }

            $data[$key] = $this->normalizeString($key, $value);
        }

        return $data;
    }

    private function shouldSkip(string $key): bool
    {
        $key = strtolower($key);

        if (in_array($key, self::SKIP_KEYS, true)) {
            return true;
        }

        return str_ends_with($key, 'password_confirmation');
    }

    private function normalizeString(string $key, string $value): string
    {
        // Identifier memakai NFKC agar 'Ａ' -> 'A', 'ﬁ' -> 'fi', dll.
        $form = $this->isIdentifier($key) ? Normalizer::FORM_KC : Normalizer::FORM_C;

        $normalized = Normalizer::normalize($value, $form);

        if ($normalized === false) {
            // String tidak valid (bukan UTF-8) — biarkan rule yang menolak.
            return $value;
        }

        $normalized = trim($normalized);

        // Email tidak membedakan huruf besar/kecil — simpan dalam huruf kecil.
        if (str_contains(strtolower($key), 'email')) {
            $normalized = mb_strtolower($normalized);
        }

        return $normalized;
    }

    private function isIdentifier(string $key): bool
    {
        $key = strtolower($key);

        foreach (['username', 'email', 'code', 'kode', 'number', 'nomor'] as $needle) {
            if (str_contains($key, $needle)) {
                return true;
            }
        }

        return false;
    }
}
