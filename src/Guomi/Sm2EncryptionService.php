<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption\Guomi;

use CryptoSm\Exception\CryptoException;
use CryptoSm\Exception\InvalidKeyException;
use CryptoSm\SM2\Keypair;
use CryptoSm\SM2\Sm2;
use CryptoSm\SM2\Sm2CipherOptions;
use Erikwang2013\Encryption\Exception\EncryptionException;

/**
 * 国密 SM2 公钥加密 / 私钥解密（密文为十六进制字符串，默认 C1C3C2）。
 * 兼容 GB/T 32918.4 标准的 04 前缀公钥与密文（C1 带 04 前缀）。
 * 依赖 ext-gmp（pohoc/crypto-sm 的大数运算）。
 */
final class Sm2EncryptionService
{
    /** vendor 的私有 pointMultiply 反射句柄（进程内缓存一次） */
    private static ?\ReflectionMethod $pointMultiply = null;

    public static function requireGmp(): void
    {
        if (!extension_loaded('gmp')) {
            throw new EncryptionException('SM2 requires ext-gmp.');
        }
    }

    /**
     * @param string $publicKeyHex 公钥 X|Y（128 位十六进制；兼容标准 04 前缀的 130 位十六进制）
     */
    public static function encrypt(string $plaintext, string $publicKeyHex, ?Sm2CipherOptions $options = null): string
    {
        if (strlen($publicKeyHex) === 130 && str_starts_with($publicKeyHex, '04')) {
            $publicKeyHex = substr($publicKeyHex, 2);
        }
        if (strlen($publicKeyHex) !== 128 || !ctype_xdigit($publicKeyHex)) {
            throw new EncryptionException('Invalid SM2 public key.');
        }
        // vendor doEncrypt() returns a C1-only blob (128 hex) with undefined variables for empty input.
        if ($plaintext === '') {
            throw new EncryptionException('SM2 plaintext must not be empty.');
        }
        self::requireGmp();

        try {
            return Sm2::doEncrypt($plaintext, $publicKeyHex, $options);
        } catch (InvalidKeyException | CryptoException $e) {
            throw new EncryptionException($e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * @param string $ciphertextHex doEncrypt 返回的十六进制密文（C1C3C2 或 C1C2C3；兼容 C1 带 04 前缀的标准格式）
     * @param string $privateKeyHex 私钥 d（64 位十六进制）
     */
    public static function decrypt(string $ciphertextHex, string $privateKeyHex, ?Sm2CipherOptions $options = null): string
    {
        if (strlen($privateKeyHex) !== 64 || !ctype_xdigit($privateKeyHex)) {
            throw new EncryptionException('Invalid SM2 private key.');
        }
        // C1(128 hex) + C3(64 hex) + C2(>=2 hex for non-empty plaintext); 192 hex means empty C2.
        if (strlen($ciphertextHex) < 194 || strlen($ciphertextHex) % 2 !== 0 || !ctype_xdigit($ciphertextHex)) {
            throw new EncryptionException('Invalid SM2 ciphertext.');
        }
        self::requireGmp();

        try {
            return Sm2::doDecrypt($ciphertextHex, $privateKeyHex, $options);
        } catch (InvalidKeyException | CryptoException $e) {
            // 无前缀的 X 坐标本身也可能以 04 开头，故先按无前缀解析，失败再按标准 04 前缀重试。
            if (strlen($ciphertextHex) < 196 || !str_starts_with($ciphertextHex, '04')) {
                throw new EncryptionException($e->getMessage(), (int) $e->getCode(), $e);
            }
        }

        try {
            return Sm2::doDecrypt(substr($ciphertextHex, 2), $privateKeyHex, $options);
        } catch (InvalidKeyException | CryptoException $e) {
            throw new EncryptionException($e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * 生成十六进制公私钥对（需 ext-gmp；私钥 d 用 CSPRNG 采样，替代 vendor 的非安全 gmp_random_range）。
     */
    public static function generateKeyPairHex(): Keypair
    {
        self::requireGmp();

        $n = gmp_init('FFFFFFFEFFFFFFFFFFFFFFFFFFFFFFFF7203DF6B21C6052B53BBF40939D54123', 16);
        do {
            $d = gmp_init(bin2hex(random_bytes(32)), 16);
        } while (gmp_cmp($d, 1) < 0 || gmp_cmp($d, $n) >= 0);

        $privateKey = str_pad(gmp_strval($d, 16), 64, '0', STR_PAD_LEFT);

        return new Keypair($privateKey, self::derivePublicKey($privateKey));
    }

    /**
     * 由私钥推导公钥：vendor 只把 pointMultiply() 暴露为 private static，
     * 而其公开的 generateKeyPairHex() 内部用 gmp_random_range（非 CSPRNG），
     * 因此这里用反射调用私有方法自行采样。
     *
     * setAccessible(true) 在 PHP 8.1+ 已是 no-op，但 PHP 8.0（本库声明的最低版本）
     * 调用非公开方法必须显式开启，否则抛 ReflectionException。
     */
    private static function derivePublicKey(string $privateKeyHex): string
    {
        if (self::$pointMultiply === null) {
            if (!method_exists(Sm2::class, 'pointMultiply')) {
                throw new EncryptionException(
                    'pohoc/crypto-sm changed its internals: Sm2::pointMultiply() is missing, '
                    . 'cannot derive an SM2 public key.'
                );
            }
            $method = new \ReflectionMethod(Sm2::class, 'pointMultiply');
            if (PHP_VERSION_ID < 80100) {
                $method->setAccessible(true);
            }
            self::$pointMultiply = $method;
        }

        $publicKey = self::$pointMultiply->invoke(null, $privateKeyHex);
        if (!is_string($publicKey) || $publicKey === '') {
            throw new EncryptionException('SM2 public key derivation failed.');
        }

        return $publicKey;
    }
}
