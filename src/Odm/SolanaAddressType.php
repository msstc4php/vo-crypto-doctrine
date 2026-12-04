<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Crypto\Solana\Address as SolanaAddress;
use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use Override;

final class SolanaAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_solana_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return SolanaAddress::class;
    }
}
