<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption;

use Erikwang2013\Encryption\Contract\HasherInterface;

/**
 * 杂凑门面：默认算法 + 按标识切换。
 *
 * @extends AbstractManager<HasherInterface, HasherRegistry>
 */
final class HashingManager extends AbstractManager
{
    public function __construct(
        private HasherRegistry $registry,
        string $defaultIdentifier,
    ) {
        parent::__construct($defaultIdentifier);
    }

    public function digest(string $data, ?string $identifier = null): string
    {
        $id = $identifier ?? $this->defaultIdentifier;

        return $this->registry->get($id)->digest($data);
    }

    public function digestHex(string $data, ?string $identifier = null): string
    {
        $id = $identifier ?? $this->defaultIdentifier;

        return $this->registry->get($id)->digestHex($data);
    }

    public function registry(): HasherRegistry
    {
        return $this->registry;
    }

    public function defaultHasher(): HasherInterface
    {
        return $this->registry->get($this->defaultIdentifier);
    }

    protected function defaultLabel(): string
    {
        return 'hasher';
    }

    protected function itemLabel(): string
    {
        return 'Hasher';
    }
}
