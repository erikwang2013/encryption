<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption;

use Erikwang2013\Encryption\Contract\PasswordBasedKdfInterface;

/**
 * 口令派生密钥门面（PBKDF2 等）。
 *
 * @extends AbstractManager<PasswordBasedKdfInterface, PasswordBasedKdfRegistry>
 */
final class PasswordBasedKdfManager extends AbstractManager
{
    public function __construct(
        private PasswordBasedKdfRegistry $registry,
        string $defaultIdentifier,
    ) {
        parent::__construct($defaultIdentifier);
    }

    public function defaultKdf(): PasswordBasedKdfInterface
    {
        return $this->registry->get($this->defaultIdentifier);
    }

    public function deriveFromPassword(string $password, string $salt, int $length, ?string $identifier = null): string
    {
        $id = $identifier ?? $this->defaultIdentifier;

        return $this->registry->get($id)->deriveFromPassword($password, $salt, $length);
    }

    public function registry(): PasswordBasedKdfRegistry
    {
        return $this->registry;
    }

    protected function defaultLabel(): string
    {
        return 'password KDF';
    }

    protected function itemLabel(): string
    {
        return 'Password KDF';
    }
}
