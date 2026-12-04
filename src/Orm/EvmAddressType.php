<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Crypto\Evm\Address as EvmAddress;
use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use Override;

final class EvmAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_evm_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return EvmAddress::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return EvmAddress::MAX_LENGTH;
    }
}
