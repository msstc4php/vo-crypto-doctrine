<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Crypto\Litecoin\Address as LitecoinAddress;
use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use Override;

final class LitecoinAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_litecoin_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return LitecoinAddress::class;
    }
}
