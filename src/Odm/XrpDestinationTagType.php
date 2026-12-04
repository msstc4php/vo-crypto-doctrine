<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Crypto\Xrp\DestinationTag;
use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use Override;

final class XrpDestinationTagType extends AbstractStringVoType
{
    public const string NAME = 'crypto_xrp_destination_tag';

    #[Override]
    protected function valueObjectClass(): string
    {
        return DestinationTag::class;
    }
}
