<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Crypto\Xrp\DestinationTag;
use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use Override;

final class XrpDestinationTagType extends AbstractStringVoType
{
    public const string NAME = 'crypto_xrp_destination_tag';

    #[Override]
    protected function valueObjectClass(): string
    {
        return DestinationTag::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return DestinationTag::MAX_LENGTH;
    }
}
