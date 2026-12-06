<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Unit\Orm;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Crypto\Bitcoin\Address as BitcoinAddress;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\BitcoinAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\BitcoinCashCashAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\EvmAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\LitecoinAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\SolanaAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\TonAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\TronAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\XrpClassicAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\XrpDestinationTagType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\XrpXAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Support\Sqlite;
use MSSTC4PHP\ValueObject\Crypto\Exception\InvalidCryptoAddressException;
use MSSTC4PHP\ValueObject\Crypto\Tron\Address as TronAddress;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BitcoinAddressType::class)]
#[CoversClass(LitecoinAddressType::class)]
#[CoversClass(BitcoinCashCashAddressType::class)]
#[CoversClass(EvmAddressType::class)]
#[CoversClass(TronAddressType::class)]
#[CoversClass(SolanaAddressType::class)]
#[CoversClass(XrpClassicAddressType::class)]
#[CoversClass(XrpXAddressType::class)]
#[CoversClass(XrpDestinationTagType::class)]
#[CoversClass(TonAddressType::class)]
#[UsesClass(TypeRegistrar::class)]
final class StringTypesTest extends TestCase
{
    private AbstractPlatform $platform;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
        $this->platform = Sqlite::platform();
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRoundTripsTheCanonicalForm(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);

        $stored = $type->convertToDatabaseValue($vo, $this->platform);
        self::assertSame((string) $vo, $stored);

        $restored = $type->convertToPHPValue($stored, $this->platform);
        self::assertInstanceOf($vo::class, $restored);
        self::assertSame((string) $vo, (string) $restored);
    }

    #[DataProviderExternal(Samples::class, 'stringLengths')]
    public function testColumnLengthIsTheCharacterLengthOfTheLongestForm(string $name, StringConvertible $vo, int $length): void
    {
        self::assertSame(
            \sprintf('VARCHAR(%d)', $length),
            Type::getType($name)->getSQLDeclaration([], $this->platform),
        );
        self::assertSame($length, \mb_strlen((string) $vo));
        self::assertSame($length, \constant($vo::class . '::MAX_LENGTH'));
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null, $this->platform));
        self::assertNull($type->convertToPHPValue(null, $this->platform));
    }

    #[DataProviderExternal(Samples::class, 'stringInvalids')]
    public function testInvalidStoredValueThrowsWithoutEchoingIt(string $name, string $invalid): void
    {
        try {
            Type::getType($name)->convertToPHPValue($invalid, $this->platform);
            self::fail('An invalid stored value was accepted.');
        } catch (InvalidValueObjectException $exception) {
            self::assertInstanceOf(InvalidCryptoAddressException::class, $exception);
            self::assertStringNotContainsString($invalid, $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRefusesAValueObjectOfAnotherClassOnWrite(string $name, StringConvertible $vo): void
    {
        $foreign = $vo instanceof BitcoinAddress
            ? TronAddress::from('TNPeeaaFB7K9cmo4uQpcU32zGK8G1NYqeL')
            : BitcoinAddress::from('bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4');

        try {
            Type::getType($name)->convertToDatabaseValue($foreign, $this->platform);
            self::fail('A value object of another class was written.');
        } catch (InvalidArgumentException $exception) {
            self::assertSame(\sprintf('Expected %s, got %s.', $vo::class, $foreign::class), $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesAPlainStringOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue('12', $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesANonStringColumnValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(123, $this->platform);
    }
}
