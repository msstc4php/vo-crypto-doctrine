<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Crypto\Xrp\XAddress;
use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use Override;

final class XrpXAddressType extends AbstractStringVoType
{
    public const string NAME = 'crypto_xrp_x_address';

    #[Override]
    protected function valueObjectClass(): string
    {
        return XAddress::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return XAddress::MAX_LENGTH;
    }
}
