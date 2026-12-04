<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Crypto\Ton\Address as TonAddress;
use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use Override;

final class TonAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_ton_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return TonAddress::class;
    }
}
