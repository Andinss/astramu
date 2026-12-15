<?php

namespace App\Support\Validation;

use App\Rules\Password;
use Illuminate\Validation\Rule;

/**
 * Aturan validasi per jenis field (whitelist, selalu ada min & max).
 *
 * Dipakai oleh semua controller agar konsisten dan tidak ada lagi rule
 * generik "required|string|max:255" untuk field yang berbeda konteks.
 */
class FieldRules
{
    /**
     * Nama orang / unit / program studi / periode akademik.
     * Boleh huruf Unicode, angka, spasi, dan tanda baca umum.
     */
    public static function personName(int $max = 100, bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:2',
            'max:'.$max,
            'regex:/^[\p{L}\p{M}\p{N}\s.,\'’()&\/+\-]+$/u',
        ];
    }

    /**
     * Username akun. Tanpa spasi; hanya huruf, angka, titik, underscore, strip.
     */
    public static function username(): array
    {
        return [
            'required',
            'string',
            'min:3',
            'max:50',
            'regex:/^[a-zA-Z0-9._-]+$/',
        ];
    }

    /**
     * Username pada form login: tidak menerapkan pola baru agar akun lama
     * (yang mungkin memakai spasi) tetap bisa masuk, tetapi tetap whitelist.
     */
    public static function loginUsername(): array
    {
        return [
            'required',
            'string',
            'max:50',
            'regex:/^[\p{L}\p{M}\p{N}\s._@-]+$/u',
        ];
    }

    public static function email(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:5',
            'lowercase',
            'email:rfc',
            'max:254',
        ];
    }

    /**
     * Kata sandi untuk pembuatan/perubahan: minimal 8 karakter, maksimal
     * 72 byte, serta wajib memuat huruf besar, huruf kecil, angka, dan simbol.
     */
    public static function password(bool $confirmed = false): array
    {
        $rules = ['required', 'string', new Password];

        if ($confirmed) {
            $rules[] = 'confirmed';
        }

        return $rules;
    }

    /**
     * Kata sandi pada form login: tidak menerapkan kebijakan panjang baru,
     * hanya mencegah input melebihi batas bcrypt.
     */
    public static function loginPassword(): array
    {
        return ['required', 'string', 'max:72'];
    }

    public static function phone(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:8',
            'max:20',
            'regex:/^\+?[0-9\s\-()]+$/',
        ];
    }

    /**
     * Kode unik (kode pengguna, kode ruangan, nomor surat, kode program studi).
     */
    public static function code(
        string $table,
        string $column,
        int|string|null $ignoreId = null,
        int $max = 50,
        bool $required = true
    ): array {
        $rules = [
            $required ? 'required' : 'nullable',
            'string',
            'min:2',
            'max:'.$max,
            'regex:/^[A-Za-z0-9._\/-]+$/',
        ];

        $unique = Rule::unique($table, $column);

        if ($ignoreId !== null) {
            $unique->ignore($ignoreId);
        }

        $rules[] = $unique;

        return $rules;
    }

    /**
     * Label pendek: kategori, merek, satuan, semester, nama kegiatan, judul.
     */
    public static function label(int $max = 100, bool $required = true, int $min = 1): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:'.$min,
            'max:'.$max,
            'regex:/^[\p{L}\p{M}\p{N}\s.,\'’()&\/+\-]+$/u',
        ];
    }

    /**
     * Teks bebas (deskripsi, catatan, alasan penolakan). Newline & tab boleh;
     * hanya karakter printable (huruf/angka/tanda baca/simbol/spasi) yang lolos.
     */
    public static function freeText(int $max = 500, int $min = 3, bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:'.$min,
            'max:'.$max,
            'regex:/^[\p{L}\p{M}\p{N}\p{P}\p{S}\x20\x09\x0A\x0D]+$/u',
        ];
    }

    public static function number(int $min = 0, ?int $max = null, bool $required = true, bool $integer = true): array
    {
        $rules = [
            $required ? 'required' : 'nullable',
            $integer ? 'integer' : 'numeric',
            'min:'.$min,
        ];

        if ($max !== null) {
            $rules[] = 'max:'.$max;
        }

        return $rules;
    }

    /**
     * Harga / nominal Rupiah yang dikirim sebagai string berpemisah titik.
     */
    public static function money(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:1',
            'max:30',
            'regex:/^[0-9]+(?:\.[0-9]+)*$/',
        ];
    }

    public static function url(int $max = 500): array
    {
        return [
            'nullable',
            'string',
            'max:'.$max,
            'url',
            'regex:/^https?:\/\//i',
        ];
    }

    public static function enum(array $allowed, bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            Rule::in($allowed),
        ];
    }

    /**
     * Gambar: maksimal 5 MB, MIME gambar yang diizinkan, nama file dibuat
     * ulang oleh aplikasi (lihat trait StoresSafeUploads).
     */
    public static function image(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ];
    }

    /**
     * Dokumen arsip: PDF/DOC/DOCX, maksimal 5 MB.
     */
    public static function document(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'mimes:pdf,doc,docx',
            'max:5120',
        ];
    }

    /**
     * File impor Excel/CSV, maksimal 2 MB.
     */
    public static function importFile(): array
    {
        return [
            'required',
            'file',
            'mimes:xlsx,xls,csv',
            'max:2048',
        ];
    }

    public static function date(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'date',
        ];
    }
}
