<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class XorConfig extends BaseConfig
{
    /**
     * Kunci rahasia untuk XOR Stream Cipher.
     * Diambil dari .env, jika tidak ada pakai default.
     */
    public string $secretKey;

    public function __construct()
    {
        parent::__construct();

        $this->secretKey = env('xor.secretKey', 'default-xor-key-ci4');
    }
}
