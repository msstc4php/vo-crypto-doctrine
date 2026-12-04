<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Crypto\Bitcoin\Address as BitcoinAddress;
use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use Override;

final class BitcoinAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_bitcoin_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return BitcoinAddress::class;
    }
}
