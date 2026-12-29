<?php

declare(strict_types=1);

/*
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Erikwang2013\Encryption;

use Erikwang2013\Encryption\Contract\AsymmetricCipherInterface;
use Erikwang2013\Encryption\Contract\HasherInterface;
use Erikwang2013\Encryption\Contract\KeyDerivationInterface;
use Erikwang2013\Encryption\Contract\PasswordBasedKdfInterface;
use Erikwang2013\Encryption\Contract\SymmetricCipherInterface;
use Erikwang2013\Encryption\Exception\EncryptionException;

/**
 * 门面公共基类：持有默认标识，负责默认项存在性校验与切换。
 * 子类提供 registry() 与各自带类型的业务入口。
 *
 * @template T of SymmetricCipherInterface|AsymmetricCipherInterface|HasherInterface|KeyDerivationInterface|PasswordBasedKdfInterface
 * @template R of AbstractRegistry<T>
 */
abstract class AbstractManager
{
    protected string $defaultIdentifier;

    public function __construct(string $defaultIdentifier)
    {
        if (!$this->registry()->has($defaultIdentifier)) {
            throw new EncryptionException(sprintf(
                'Default %s "%s" is not registered.',
                $this->defaultLabel(),
                $defaultIdentifier
            ));
        }
        $this->defaultIdentifier = $defaultIdentifier;
    }

    public function getDefaultIdentifier(): string
    {
        return $this->defaultIdentifier;
    }

    public function setDefaultIdentifier(string $identifier): void
    {
        if (!$this->registry()->has($identifier)) {
            throw new EncryptionException(sprintf('%s "%s" is not registered.', $this->itemLabel(), $identifier));
        }
        $this->defaultIdentifier = $identifier;
    }

    /**
     * @return R
     */
    abstract public function registry(): AbstractRegistry;

    /**
     * 默认项错误消息中的称呼（小写），如 'encryptor'。
     */
    abstract protected function defaultLabel(): string;

    /**
     * 切换默认项错误消息中的称呼，如 'Encryptor'。
     */
    abstract protected function itemLabel(): string;
}
