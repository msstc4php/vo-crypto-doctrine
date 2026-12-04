# msstc4php/vo-crypto-doctrine

Doctrine ORM (DBAL) and MongoDB ODM types for [`msstc4php/vo-crypto`](https://github.com/msstc4php/vo-crypto), built on
[`msstc4php/vo-base-doctrine`](https://github.com/msstc4php/vo-base-doctrine). PHP >= 8.4, no Symfony dependency.

**Status: 0.x.** Names and lengths are drafted to freeze at 1.0; see [Backward compatibility](#backward-compatibility).

10 types per branch, one per value object of `vo-crypto`: the nine address classes and `Xrp\DestinationTag`.
`AddressParser`, the enums `Network` and `ScriptType` and the interface `Address` are not value objects and get no type.

## Install

```bash
composer require msstc4php/vo-crypto-doctrine:^0.1
```

Runtime requirements: `msstc4php/vo-crypto ^0.1`, `msstc4php/vo-base-doctrine ^1.3`; `doctrine/dbal` (ORM) or
`doctrine/mongodb-odm` (ODM) is yours.

## Usage

Bare Doctrine: call `Orm\TypeRegistrar::registerAll()` (or `Odm\TypeRegistrar::registerAll()`) once at bootstrap.
Symfony: map `TypeRegistrar::types()` under `doctrine.dbal.types` (ORM) or the top-level `doctrine_mongodb.types` (ODM).

```php
use MSSTC4PHP\ValueObject\Crypto\Evm\Address as EvmAddress;

#[ORM\Column(type: 'crypto_evm_address')]
private EvmAddress $wallet;
```

## Type names and lengths

Every name is `crypto_<network>_<name>`; the type classes are flat (`Orm\EvmAddressType`, `Odm\XrpDestinationTagType`).
The ORM column is `VARCHAR(n)`, `n` being the class's public `MAX_LENGTH` (characters). The ODM field is a BSON string
without a length.

The canonical value is stored: a bech32 address lower-case, an EVM address as `0x` plus its EIP-55 form, a TON
user-friendly address as base64url (`Ef/lZ1T4...+/uY3zXDvq` is stored as `Ef_lZ1T4...-_uY3zXDvq`), a destination tag
without leading zeros. There are no codecs. `Ton\Address::equals()` compares stored forms, so the raw and the
user-friendly form of one account are different rows; query on `toRaw()` stored beside it when that matters.

On write a type accepts only its own value-object class; a plain string or another class throws
`InvalidArgumentException`. A stored value that no longer parses throws `InvalidCryptoAddressException` on read, without
echoing the value.

| Type name | Value object | Column length | Length derived from |
|---|---|---|---|
| `crypto_bitcoin_address` | `Bitcoin\Address` | 76 | `Bitcoin\Address::MAX_LENGTH`, the longest regtest bech32m |
| `crypto_litecoin_address` | `Litecoin\Address` | 76 | `Litecoin\Address::MAX_LENGTH`, the longest regtest bech32m |
| `crypto_bitcoin_cash_cash_address` | `BitcoinCash\CashAddress` | 124 | `CashAddress::MAX_LENGTH`, prefix, `:` and a 64-byte hash payload |
| `crypto_evm_address` | `Evm\Address` | 42 | `Evm\Address::MAX_LENGTH`, `0x` and 40 hex digits |
| `crypto_tron_address` | `Tron\Address` | 34 | `Tron\Address::MAX_LENGTH`, base58check of 21 bytes |
| `crypto_solana_address` | `Solana\Address` | 44 | `Solana\Address::MAX_LENGTH`, base58 of 32 bytes |
| `crypto_xrp_classic_address` | `Xrp\ClassicAddress` | 34 | `ClassicAddress::MAX_LENGTH` |
| `crypto_xrp_x_address` | `Xrp\XAddress` | 47 | `XAddress::MAX_LENGTH` |
| `crypto_xrp_destination_tag` | `Xrp\DestinationTag` | 10 | `DestinationTag::MAX_LENGTH`, 0 to 4294967295 |
| `crypto_ton_address` | `Ton\Address` | 76 | `Ton\Address::MAX_LENGTH`, the raw form with a 32-bit negative workchain |

## Backward compatibility

0.x: names and lengths may still change. Drafted for 1.0: the type names (`crypto_*`) and ORM column lengths freeze for
1.x, a minor release never changes the SQL declaration, and a type for a new vo-crypto class comes in a minor release.
vo-crypto never refuses in a minor a value an earlier release accepted, so stored rows keep hydrating.

## License

MIT, see [`LICENSE`](LICENSE).
