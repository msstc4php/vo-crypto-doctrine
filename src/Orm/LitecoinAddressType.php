<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Crypto\Litecoin\Address as LitecoinAddress;
use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use Override;

final class LitecoinAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_litecoin_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return LitecoinAddress::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return LitecoinAddress::MAX_LENGTH;
    }
}
