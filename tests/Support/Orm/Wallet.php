<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Support\Orm;

use Doctrine\ORM\Mapping as ORM;
use MSSTC4PHP\ValueObject\Crypto\Bitcoin\Address as BitcoinAddress;
use MSSTC4PHP\ValueObject\Crypto\BitcoinCash\CashAddress;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\BitcoinAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\BitcoinCashCashAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\EvmAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\TonAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\XrpDestinationTagType;
use MSSTC4PHP\ValueObject\Crypto\Evm\Address as EvmAddress;
use MSSTC4PHP\ValueObject\Crypto\Ton\Address as TonAddress;
use MSSTC4PHP\ValueObject\Crypto\Xrp\DestinationTag;

#[ORM\Entity]
#[ORM\Table(name: 'wallet')]
class Wallet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    public function __construct(
        #[ORM\Column(type: BitcoinAddressType::NAME, nullable: true)]
        public ?BitcoinAddress $bitcoin = null,
        #[ORM\Column(type: BitcoinCashCashAddressType::NAME, nullable: true)]
        public ?CashAddress $cash = null,
        #[ORM\Column(type: EvmAddressType::NAME, nullable: true)]
        public ?EvmAddress $evm = null,
        #[ORM\Column(type: TonAddressType::NAME, nullable: true)]
        public ?TonAddress $ton = null,
        #[ORM\Column(type: XrpDestinationTagType::NAME, nullable: true)]
        public ?DestinationTag $tag = null,
    ) {
    }
}
