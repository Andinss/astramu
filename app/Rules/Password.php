<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Kebijakan kata sandi.
 *
 * - Minimal 8 karakter (bukan byte).
 * - Maksimal 72 byte agar bcrypt tidak memotong kata sandi secara diam-diam.
 * - Wajib mengandung huruf besar, huruf kecil, angka, dan simbol.
 * - Karakter lain (simbol, spasi, unicode) tetap diperbolehkan.
 */
class Password implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        if (mb_strlen($value) < 8) {
            $fail('Kata sandi minimal 8 karakter.');
        }

        if (strlen($value) > 72) {
            $fail('Kata sandi terlalu panjang (maksimal 72 byte).');
        }

        if (! preg_match('/\p{Lu}/u', $value)) {
            $fail('Kata sandi harus mengandung minimal satu huruf besar.');
        }

        if (! preg_match('/\p{Ll}/u', $value)) {
            $fail('Kata sandi harus mengandung minimal satu huruf kecil.');
        }

        if (! preg_match('/\p{N}/u', $value)) {
            $fail('Kata sandi harus mengandung minimal satu angka.');
        }

        if (! preg_match('/[\p{S}\p{P}]/u', $value)) {
            $fail('Kata sandi harus mengandung minimal satu simbol.');
        }
    }
}
