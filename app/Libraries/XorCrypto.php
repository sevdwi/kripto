<?php

namespace App\Libraries;

class XorCrypto
{
    /**
     * XOR byte-per-byte antara data dan key (stream).
     */
    protected static function xorStream(string $data, string $key): string
    {
        $keyLength   = strlen($key);
        $dataLength  = strlen($data);
        $output      = '';

        for ($i = 0; $i < $dataLength; $i++) {
            $output .= $data[$i] ^ $key[$i % $keyLength];
        }

        return $output;
    }

    /**
     * Enkripsi plaintext -> ciphertext (base64)
     */
    public static function encrypt(string $plaintext, string $key): string
    {
        $raw = self::xorStream($plaintext, $key);
        return base64_encode($raw);
    }

    /**
     * Dekripsi ciphertext (base64) -> plaintext
     */
    public static function decrypt(string $cipherBase64, string $key): string
    {
        $raw = base64_decode($cipherBase64, true);
        if ($raw === false) {
            return '';
        }
        return self::xorStream($raw, $key);
    }
}
