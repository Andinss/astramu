<?php

namespace App\Http\Middleware;

use Closure;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Idempotency guard untuk form create/edit.
 *
 * Handler global `btn-loading` menempelkan hidden input `_idempotency`
 * berisi UUID unik per percobaan submit. Untuk kiriman AJAX (fetch),
 * key juga diterima via header `X-Idempotency-Key`.
 *
 * Key disimpan dengan `Cache::add()` — operasi atomik, sehingga hanya
 * permintaan PERTAMA yang memenangkan hak memproses. Permintaan berikut
 * dengan key yang sama (mis. kirim ulang saat jaringan lambat, resubmit
 * sebelum halaman berpindah) ditolak dan pemohon diarahkan kembali.
 */
class PreventDoubleSubmission
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-Idempotency-Key') ?: $request->input('_idempotency');

        $isWriteMethod = in_array($request->getMethod(), ['POST', 'PUT', 'PATCH'], true);

        // Key kosong = form tanpa guard (auth, dsb.) atau method read — lanjut saja.
        if (! $key || ! $isWriteMethod) {
            return $next($request);
        }

        // Scope key: pemilik sesi + route tujuan + key dari client.
        // User berbeda, route berbeda, atau percobaan submit berbeda
        // otomatis memakai key cache yang berbeda juga.
        $owner = $request->user()?->getAuthIdentifier()
            ?? ($request->session()?->getId() ?? $request->ip());

        $cacheKey = 'submit-idempotency:' . sha1(
            $owner . '|' . $request->getMethod() . '|' . $request->getPathInfo() . '|' . $key,
        );

        // TTL singkat cukup: key unik per submit, hanya menahan kirim ulang.
        if (! Cache::add($cacheKey, 1, now()->addMinutes(10))) {
            $message = 'Permintaan ini sudah diproses sebelumnya. Data tidak dibuat atau diubah dua kali.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 409);
            }

            ToastMagic::warning('Permintaan Ganda', $message);

            return back();
        }

        return $next($request);
    }
}
