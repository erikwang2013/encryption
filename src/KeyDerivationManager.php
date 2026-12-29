<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption;

use Erikwang2013\Encryption\Contract\KeyDerivationInterface;

/**
 * HKDF 类密钥派生门面。
 *
 * @extends AbstractManager<KeyDerivationInterface, KeyDerivationRegistry>
 */
final class KeyDerivationManager extends AbstractManager
{
    public function __construct(
        private KeyDerivationRegistry $registry,
        string $defaultIdentifier,
    ) {
        parent::__construct($defaultIdentifier);
    }

    public function defaultKdf(): KeyDerivationInterface
    {
        return $this->registry->get($this->defaultIdentifier);
    }

    public function derive(string $ikm, string $salt, int $length, string $info = '', ?string $identifier = null): string
    {
        $id = $identifier ?? $this->defaultIdentifier;

        return $this->registry->get($id)->derive($ikm, $salt, $length, $info);
    }

    public function registry(): KeyDerivationRegistry
    {
        return $this->registry;
    }

    protected function defaultLabel(): string
    {
        return 'KDF';
    }

    protected function itemLabel(): string
    {
        return 'KDF';
    }
}
