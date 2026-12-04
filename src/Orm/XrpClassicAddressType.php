<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Crypto\Xrp\ClassicAddress;
use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use Override;

final class XrpClassicAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_xrp_classic_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return ClassicAddress::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return ClassicAddress::MAX_LENGTH;
    }
}
