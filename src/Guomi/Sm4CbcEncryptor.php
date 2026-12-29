<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption\Guomi;

use Erikwang2013\Encryption\Contract\EncryptorInterface;
use Erikwang2013\Encryption\Exception\EncryptionException;
use Erikwang2013\Encryption\Internal\EncryptThenMacBlob;

/**
 * 国密 SM4-CBC（PKCS#5/7 填充）+ HMAC-SHA256（encrypt-then-mac）。
 *
 * 直接用 OpenSSL 原生 sm4-cbc（需 OpenSSL 1.1.1+ 提供该算法）；MAC 同时覆盖算法标签。
 * 载荷格式 v2 | IV(16) | MAC(32) | 密文（解密兼容旧 v1 载荷，见 GuomiSm4Test 固化向量）。
 */
final class Sm4CbcEncryptor implements EncryptorInterface
{
    use EncryptThenMacBlob;

    public const KEY_LEN = 16;
    public const IV_LEN = 16;
    public const MAC_LEN = 32;
    private const PREFIX = 'v2';

    public function __construct(
        private string $key,
        private string $identifier = 'sm4-cbc',
        private string $macDerivation = 'v1',
    ) {
        if (strlen($this->key) !== 16) {
            throw new EncryptionException('SM4 key must be exactly 16 bytes.');
        }
        $this->assertMacKeyScheme($this->macDerivation);
    }

    protected function macKeyScheme(): string
    {
        return $this->macDerivation;
    }

    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    public function encrypt(string $plaintext): string
    {
        $iv = random_bytes(self::IV_LEN);
        $ct = openssl_encrypt($plaintext, 'sm4-cbc', $this->key, OPENSSL_RAW_DATA, $iv);
        if ($ct === false) {
            throw new EncryptionException('SM4-CBC encryption failed.');
        }

        return $this->packWithMac($iv, $ct);
    }

    public function decrypt(string $ciphertext): string
    {
        // MAC 已在 unpackAndVerify() 校验过，这里的填充错误不构成 oracle。
        [$iv, $mac, $ct] = $this->unpackAndVerify($ciphertext);
        $pt = openssl_decrypt($ct, 'sm4-cbc', $this->key, OPENSSL_RAW_DATA, $iv);
        if ($pt === false) {
            throw new EncryptionException('SM4-CBC decryption failed.');
        }

        return $pt;
    }

    protected function label(): string
    {
        return 'SM4';
    }
}
