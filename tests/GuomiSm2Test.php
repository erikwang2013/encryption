<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption\Tests;

use CryptoSm\SM2\Sm2;
use Erikwang2013\Encryption\Exception\EncryptionException;
use Erikwang2013\Encryption\Guomi\Sm2EncryptionService;

final class GuomiSm2Test extends TestCase
{
    public function testRequireGmpThrowsWhenMissing(): void
    {
        $this->skipIfGmpLoaded();
        $this->expectException(EncryptionException::class);
        $this->expectExceptionMessage('SM2 requires ext-gmp.');
        Sm2EncryptionService::requireGmp();
    }

    public function testEncryptThrowsWhenGmpMissing(): void
    {
        $this->skipIfGmpLoaded();
        $this->expectException(EncryptionException::class);
        $this->expectExceptionMessage('SM2 requires ext-gmp.');
        Sm2EncryptionService::encrypt('x', str_repeat('0', 128));
    }

    public function testDecryptThrowsWhenGmpMissing(): void
    {
        $this->skipIfGmpLoaded();
        $this->expectException(EncryptionException::class);
        $this->expectExceptionMessage('SM2 requires ext-gmp.');
        Sm2EncryptionService::decrypt(str_repeat('0', 194), str_repeat('1', 64));
    }

    public function testEncryptRejectsEmptyPlaintext(): void
    {
        try {
            Sm2EncryptionService::encrypt('', str_repeat('0', 128));
            self::fail('encrypt() should reject an empty plaintext.');
        } catch (EncryptionException $e) {
            self::assertSame('SM2 plaintext must not be empty.', $e->getMessage());
        }
    }

    public function testVendorPointMultiplyStaysReflectable(): void
    {
        // 本库靠反射调用 vendor 的私有 pointMultiply 来生成公钥（其公开 API 用了非 CSPRNG）。
        // 这里不依赖 ext-gmp，因此任何环境都会先跑：vendor 改名/改可见性时立即失败，
        // 而不是等到运行时抛 EncryptionException。
        self::assertTrue(
            method_exists(Sm2::class, 'pointMultiply'),
            'pohoc/crypto-sm no longer exposes Sm2::pointMultiply() — Sm2EncryptionService must be updated.'
        );

        $method = new \ReflectionMethod(Sm2::class, 'pointMultiply');
        if (PHP_VERSION_ID < 80100) {
            $method->setAccessible(true); // PHP 8.0 必需，8.1+ 为 no-op
        }
        self::assertTrue($method->isStatic());
    }

    public function testGenerateKeyPairThrowsWhenGmpMissing(): void
    {
        $this->skipIfGmpLoaded();
        $this->expectException(EncryptionException::class);
        $this->expectExceptionMessage('SM2 requires ext-gmp.');
        Sm2EncryptionService::generateKeyPairHex();
    }

    public function testRoundTripAndKeyStructureWhenGmpAvailable(): void
    {
        $this->skipWithoutGmp();
        $pair = Sm2EncryptionService::generateKeyPairHex();
        $priv = $pair->getPrivateKey();
        $pub = $pair->getPublicKey();
        self::assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $priv);
        self::assertMatchesRegularExpression('/^[0-9a-f]{128}$/', $pub);

        $plain = 'SM2 国密公钥加密';
        $ct = Sm2EncryptionService::encrypt($plain, $pub);
        // 默认 C1C3C2：C1(128 hex) + C3(64 hex) + C2(2×明文字节数)
        self::assertSame(192 + 2 * strlen($plain), strlen($ct));
        self::assertSame($plain, Sm2EncryptionService::decrypt($ct, $priv));
    }

    public function testGenerateKeyPairDistinctWhenGmpAvailable(): void
    {
        $this->skipWithoutGmp();
        $a = Sm2EncryptionService::generateKeyPairHex();
        $b = Sm2EncryptionService::generateKeyPairHex();
        self::assertNotSame($a->getPrivateKey(), $b->getPrivateKey());
        self::assertNotSame($a->getPublicKey(), $b->getPublicKey());
    }

    public function testStandardPrefixedKeyAndCiphertextRoundTripWhenGmpAvailable(): void
    {
        $this->skipWithoutGmp();
        $pair = Sm2EncryptionService::generateKeyPairHex();
        $plain = 'standard 04 prefix sm2';
        $ct = Sm2EncryptionService::encrypt($plain, '04' . $pair->getPublicKey());
        self::assertSame($plain, Sm2EncryptionService::decrypt('04' . $ct, $pair->getPrivateKey()));
    }

    public function testEncryptAcceptsStandardPrefixedPublicKeyFormatWithoutGmp(): void
    {
        $this->skipIfGmpLoaded();
        try {
            Sm2EncryptionService::encrypt('x', '04' . str_repeat('0', 128));
            self::fail('SM2 requires ext-gmp.');
        } catch (EncryptionException $e) {
            self::assertSame('SM2 requires ext-gmp.', $e->getMessage());
        }
    }

    public function testWrongPrivateKeyThrowsWhenGmpAvailable(): void
    {
        $this->skipWithoutGmp();
        $pair = Sm2EncryptionService::generateKeyPairHex();
        $other = Sm2EncryptionService::generateKeyPairHex();
        $ct = Sm2EncryptionService::encrypt('wrong-key attempt', $pair->getPublicKey());
        $this->expectException(EncryptionException::class);
        Sm2EncryptionService::decrypt($ct, $other->getPrivateKey());
    }

    public function testEncryptRejectsMalformedPublicKey(): void
    {
        foreach (['', 'short', str_repeat('z', 128), str_repeat('0', 130)] as $badKey) {
            try {
                Sm2EncryptionService::encrypt('x', $badKey);
                self::fail("encrypt() should have rejected public key '{$badKey}'.");
            } catch (EncryptionException $e) {
                self::assertSame('Invalid SM2 public key.', $e->getMessage());
            }
        }
    }

    public function testDecryptRejectsMalformedPrivateKey(): void
    {
        foreach (['', 'short', 'z' . str_repeat('0', 63)] as $badKey) {
            try {
                Sm2EncryptionService::decrypt(str_repeat('0', 192), $badKey);
                self::fail("decrypt() should have rejected private key '{$badKey}'.");
            } catch (EncryptionException $e) {
                self::assertSame('Invalid SM2 private key.', $e->getMessage());
            }
        }
    }

    public function testDecryptRejectsMalformedCiphertext(): void
    {
        $privateKey = str_repeat('1', 64);
        // 192 hex = C1(128) + C3(64) with empty C2; 194 is the smallest valid length (1-byte plaintext).
        foreach (['', str_repeat('0', 190), str_repeat('0', 192), str_repeat('0', 193), str_repeat('g', 194)] as $badCiphertext) {
            try {
                Sm2EncryptionService::decrypt($badCiphertext, $privateKey);
                self::fail('decrypt() should have rejected malformed ciphertext.');
            } catch (EncryptionException $e) {
                self::assertSame('Invalid SM2 ciphertext.', $e->getMessage());
            }
        }
    }
}
