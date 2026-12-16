<?php

namespace App\Services;

use Exception;

class BlockCipherService
{
    private string $cipher = 'AES-256-CBC';
    private string $key;

    public function __construct()
    {
        // Mengubah CIPHER_KEY menjadi kunci biner tepat 32 byte (256-bit) menggunakan SHA-256
        $rawKey = env('CIPHER_KEY', config('app.key'));
        $this->key = hash('sha256', $rawKey, true);
    }

    /**
     * Enkripsi data array/string menjadi Ciphertext Base64 (IV + Ciphertext)
     */
    public function encryptData(array|string $data): string
    {
        $plaintext = is_array($data) ? json_encode($data) : $data;

        // 1. Buat Initialization Vector (IV) acak berukuran 16 byte (128-bit blok AES)
        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);

        // 2. Proses enkripsi Block Cipher mode CBC (otomatis menggunakan PKCS#7 padding)
        $ciphertext = openssl_encrypt(
            $plaintext,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($ciphertext === false) {
            throw new Exception('Gagal melakukan enkripsi AES-256-CBC.');
        }

        // 3. Gabungkan IV (16 byte pertama) + Ciphertext, lalu encode ke Base64
        return base64_encode($iv . $ciphertext);
    }

    /**
     * Dekripsi kembali token Base64 menjadi data asli (Plaintext)
     */
    public function decryptData(string $encodedToken): ?array
    {
        $raw = base64_decode($encodedToken, true);
        $ivLength = openssl_cipher_iv_length($this->cipher);

        if ($raw === false || strlen($raw) <= $ivLength) {
            return null;
        }

        // Pisahkan 16 byte pertama sebagai IV dan sisanya sebagai blok Ciphertext
        $iv = substr($raw, 0, $ivLength);
        $ciphertext = substr($raw, $ivLength);

        $plaintext = openssl_decrypt(
            $ciphertext,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($plaintext === false) {
            return null;
        }

        $decoded = json_decode($plaintext, true);
        return is_array($decoded) ? $decoded : ['raw' => $plaintext];
    }
    /**
     * Enkripsi teks biasa (kolom database) menggunakan AES-256-CBC
     */
    public function encryptString(?string $plainText): ?string
    {
        if (empty($plainText)) {
            return $plainText;
        }

        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);

        $encrypted = openssl_encrypt(
            $plainText,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );

        return base64_encode($iv . $encrypted);
    }

    /**
     * Dekripsi ciphertext kolom database kembali ke teks asli
     */
    public function decryptString(?string $cipherText): ?string
    {
        if (empty($cipherText)) {
            return $cipherText;
        }

        $raw = base64_decode($cipherText, true);
        $ivLength = openssl_cipher_iv_length($this->cipher);

        if ($raw === false || strlen($raw) <= $ivLength) {
            return null;
        }

        $iv = substr($raw, 0, $ivLength);
        $encrypted = substr($raw, $ivLength);

        $decrypted = openssl_decrypt(
            $encrypted,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );

        return $decrypted === false ? null : $decrypted;
    }
}