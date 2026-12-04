<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Support\Odm;

use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use MSSTC4PHP\ValueObject\Crypto\Bitcoin\Address as BitcoinAddress;
use MSSTC4PHP\ValueObject\Crypto\BitcoinCash\CashAddress;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\BitcoinAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\BitcoinCashCashAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\EvmAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\TonAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\XrpDestinationTagType;
use MSSTC4PHP\ValueObject\Crypto\Evm\Address as EvmAddress;
use MSSTC4PHP\ValueObject\Crypto\Ton\Address as TonAddress;
use MSSTC4PHP\ValueObject\Crypto\Xrp\DestinationTag;

#[ODM\Document(collection: 'wallet')]
class Wallet
{
    #[ODM\Id]
    public ?string $id = null;

    public function __construct(
        #[ODM\Field(type: BitcoinAddressType::NAME, nullable: true)]
        public ?BitcoinAddress $bitcoin = null,
        #[ODM\Field(type: BitcoinCashCashAddressType::NAME, nullable: true)]
        public ?CashAddress $cash = null,
        #[ODM\Field(type: EvmAddressType::NAME, nullable: true)]
        public ?EvmAddress $evm = null,
        #[ODM\Field(type: TonAddressType::NAME, nullable: true)]
        public ?TonAddress $ton = null,
        #[ODM\Field(type: XrpDestinationTagType::NAME, nullable: true)]
        public ?DestinationTag $tag = null,
    ) {
    }
}
