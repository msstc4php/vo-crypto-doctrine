<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Support;

use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Crypto\Bitcoin\Address as BitcoinAddress;
use MSSTC4PHP\ValueObject\Crypto\BitcoinCash\CashAddress;
use MSSTC4PHP\ValueObject\Crypto\Evm\Address as EvmAddress;
use MSSTC4PHP\ValueObject\Crypto\Litecoin\Address as LitecoinAddress;
use MSSTC4PHP\ValueObject\Crypto\Solana\Address as SolanaAddress;
use MSSTC4PHP\ValueObject\Crypto\Ton\Address as TonAddress;
use MSSTC4PHP\ValueObject\Crypto\Tron\Address as TronAddress;
use MSSTC4PHP\ValueObject\Crypto\Xrp\ClassicAddress;
use MSSTC4PHP\ValueObject\Crypto\Xrp\DestinationTag;
use MSSTC4PHP\ValueObject\Crypto\Xrp\XAddress;

/**
 * Per type: the name, a canonical sample, the column length as a literal, a stored value that must be refused, and a
 * value at the longest stored form (its length in characters is the column length).
 */
final class Samples
{
    public const string BAD_STORED = 'zz9qq!';

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int, non-empty-string, StringConvertible}>
     */
    public static function strings(): iterable
    {
        yield 'bitcoin address' => ['crypto_bitcoin_address', BitcoinAddress::from('bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4'), 76, self::BAD_STORED, BitcoinAddress::from('bcrt1sw508d6qejxtdg4y5r3zarvary0c5xw7kw508d6qejxtdg4y5r3zarvary0c5xw7kx3uwjn')];
        yield 'litecoin address' => ['crypto_litecoin_address', LitecoinAddress::from('ltc1qw508d6qejxtdg4y5r3zarvary0c5xw7kgmn4n9'), 76, self::BAD_STORED, LitecoinAddress::from('rltc1sw508d6qejxtdg4y5r3zarvary0c5xw7kw508d6qejxtdg4y5r3zarvary0c5xw7ket477x')];
        yield 'bitcoin cash cash address' => ['crypto_bitcoin_cash_cash_address', CashAddress::from('bitcoincash:qpm2qsznhks23z7629mms6s4cwef74vcwvy22gdx6a'), 124, self::BAD_STORED, CashAddress::from('bitcoincash:qa63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgym6egm8z')];
        yield 'evm address' => ['crypto_evm_address', EvmAddress::from('0x5aAeb6053F3E94C9b9A09f33669435E7Ef1BeAed'), 42, self::BAD_STORED, EvmAddress::from('0x5aAeb6053F3E94C9b9A09f33669435E7Ef1BeAed')];
        yield 'tron address' => ['crypto_tron_address', TronAddress::from('TNPeeaaFB7K9cmo4uQpcU32zGK8G1NYqeL'), 34, self::BAD_STORED, TronAddress::from('TNPeeaaFB7K9cmo4uQpcU32zGK8G1NYqeL')];
        yield 'solana address' => ['crypto_solana_address', SolanaAddress::from('JEKNVnkbo3jma5nREBBJCDoXFVeKkD56V3xKrvRmWxFG'), 44, self::BAD_STORED, SolanaAddress::from('JEKNVnkbo3jma5nREBBJCDoXFVeKkD56V3xKrvRmWxFG')];
        yield 'xrp classic address' => ['crypto_xrp_classic_address', ClassicAddress::from('rQLbzfJH5BT1FS9apRLKV3G8dWEA5njaQi'), 34, self::BAD_STORED, ClassicAddress::from('rQLbzfJH5BT1FS9apRLKV3G8dWEA5njaQi')];
        yield 'xrp x address' => ['crypto_xrp_x_address', XAddress::from('X7AcgcsBL6XDcUb289X4mJ8djcdyKaB5hJDWMArnXr61cqZ'), 47, self::BAD_STORED, XAddress::from('X7AcgcsBL6XDcUb289X4mJ8djcdyKaB5hJDWMArnXr61cqZ')];
        yield 'xrp destination tag' => ['crypto_xrp_destination_tag', DestinationTag::from('12'), 10, self::BAD_STORED, DestinationTag::from('4294967295')];
        yield 'ton address' => ['crypto_ton_address', TonAddress::from('Ef_lZ1T4NCb2mwkme9h2rJfESCE0W34ma9lWp7-_uY3zXDvq'), 76, self::BAD_STORED, TonAddress::from('-2147483648:' . \str_repeat('a', 64))];
    }

    /**
     * @return iterable<string, array{non-empty-string}>
     */
    public static function stringNames(): iterable
    {
        foreach (self::strings() as $label => [$name]) {
            yield $label => [$name];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible}>
     */
    public static function stringPairs(): iterable
    {
        foreach (self::strings() as $label => [$name, $vo]) {
            yield $label => [$name, $vo];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int}>
     */
    public static function stringLengths(): iterable
    {
        foreach (self::strings() as $label => [$name, , $length, , $longest]) {
            yield $label => [$name, $longest, $length];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, non-empty-string}>
     */
    public static function stringInvalids(): iterable
    {
        foreach (self::strings() as $label => [$name, , , $invalid]) {
            yield $label => [$name, $invalid];
        }
    }
}
