<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption;

use Erikwang2013\Encryption\Contract\AsymmetricCipherInterface;

/**
 * 非对称加解密门面：按标识选择实现（如 sm2）。
 *
 * @extends AbstractManager<AsymmetricCipherInterface, AsymmetricCipherRegistry>
 */
final class AsymmetricCryptoManager extends AbstractManager
{
    public function __construct(
        private AsymmetricCipherRegistry $registry,
        string $defaultIdentifier,
    ) {
        parent::__construct($defaultIdentifier);
    }

    public function encrypt(string $plaintext, string $publicKey, ?string $identifier = null): string
    {
        $id = $identifier ?? $this->defaultIdentifier;

        return $this->registry->get($id)->encrypt($plaintext, $publicKey);
    }

    public function decrypt(string $ciphertext, string $privateKey, ?string $identifier = null): string
    {
        $id = $identifier ?? $this->defaultIdentifier;

        return $this->registry->get($id)->decrypt($ciphertext, $privateKey);
    }

    public function registry(): AsymmetricCipherRegistry
    {
        return $this->registry;
    }

    public function defaultCipher(): AsymmetricCipherInterface
    {
        return $this->registry->get($this->defaultIdentifier);
    }

    protected function defaultLabel(): string
    {
        return 'asymmetric cipher';
    }

    protected function itemLabel(): string
    {
        return 'Asymmetric cipher';
    }
}
