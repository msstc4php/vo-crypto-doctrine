<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Crypto\Tron\Address as TronAddress;
use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use Override;

final class TronAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_tron_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return TronAddress::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return TronAddress::MAX_LENGTH;
    }
}
