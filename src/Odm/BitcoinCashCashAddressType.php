<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Crypto\BitcoinCash\CashAddress;
use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use Override;

final class BitcoinCashCashAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_bitcoin_cash_cash_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return CashAddress::class;
    }
}
