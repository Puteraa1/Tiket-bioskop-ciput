<?php

namespace App\Casts;

use App\Services\BlockCipherService;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class BlockCipherCast implements CastsAttributes
{
    /**
     * Dekripsi otomatis saat data dibaca dari database
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (empty($value)) {
            return $value;
        }

        $decrypted = (new BlockCipherService())->decryptString($value);

        // Fallback: jika data lama di DB belum terenkripsi, tampilkan apa adanya agar tidak error
        return $decrypted ?? $value;
    }

    /**
     * Enkripsi otomatis saat data disimpan/diupdate ke database
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (empty($value)) {
            return $value;
        }

        return (new BlockCipherService())->encryptString((string) $value);
    }
}