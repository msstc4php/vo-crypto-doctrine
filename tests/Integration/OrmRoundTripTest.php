<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Integration;

use Composer\InstalledVersions;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\Configuration;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\Tools\SchemaTool;
use MSSTC4PHP\ValueObject\Crypto\Bitcoin\Address as BitcoinAddress;
use MSSTC4PHP\ValueObject\Crypto\BitcoinCash\CashAddress;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\BitcoinAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\BitcoinCashCashAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\EvmAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\TonAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Orm\XrpDestinationTagType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Support\Orm\Wallet;
use MSSTC4PHP\ValueObject\Crypto\Evm\Address as EvmAddress;
use MSSTC4PHP\ValueObject\Crypto\Ton\Address as TonAddress;
use MSSTC4PHP\ValueObject\Crypto\Xrp\DestinationTag;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BitcoinAddressType::class)]
#[CoversClass(BitcoinCashCashAddressType::class)]
#[CoversClass(EvmAddressType::class)]
#[CoversClass(TonAddressType::class)]
#[CoversClass(XrpDestinationTagType::class)]
#[CoversClass(TypeRegistrar::class)]
final class OrmRoundTripTest extends TestCase
{
    private Connection $connection;

    private EntityManager $entityManager;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();

        $this->connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $config = new Configuration();
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Orm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/crypto-proxies');
        $config->setProxyNamespace('CryptoProxies');
        // ORM 3.3 (the lowest supported) has no native lazy objects and falls back to its own proxies.
        if (\version_compare(InstalledVersions::getVersion('doctrine/orm') ?? '0', '3.4.0', '>=')) {
            $config->enableNativeLazyObjects(true);
        }

        $this->entityManager = new EntityManager($this->connection, $config);
        new SchemaTool($this->entityManager)->createSchema([$this->entityManager->getClassMetadata(Wallet::class)]);
    }

    public function testSchemaDeclaresTheColumnLengthsOfTheClasses(): void
    {
        $sql = \implode("\n", new SchemaTool($this->entityManager)->getCreateSchemaSql(
            [$this->entityManager->getClassMetadata(Wallet::class)],
        ));

        self::assertStringContainsString('cash VARCHAR(124) DEFAULT NULL', $sql);
        self::assertStringContainsString('evm VARCHAR(42) DEFAULT NULL', $sql);
    }

    public function testAnEvmAddressIsStoredInItsEip55Form(): void
    {
        $this->entityManager->persist(new Wallet(evm: EvmAddress::from('0X5AAEB6053F3E94C9B9A09F33669435E7EF1BEAED')));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $wallet = $this->entityManager->getRepository(Wallet::class)->findOneBy([]);

        self::assertSame('0x5aAeb6053F3E94C9b9A09f33669435E7Ef1BeAed', $this->connection->fetchOne('SELECT evm FROM wallet'));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->evm);
        self::assertSame('0x5aAeb6053F3E94C9b9A09f33669435E7Ef1BeAed', (string) $wallet->evm);
        self::assertNull($wallet->bitcoin);
        self::assertNull($wallet->cash);
    }

    public function testAnEvmAddressWithoutAPrefixIsStoredWithIt(): void
    {
        $this->entityManager->persist(new Wallet(evm: EvmAddress::from('de709f2102306220921060314715629080e2fb77')));
        $this->entityManager->flush();
        $this->entityManager->clear();

        self::assertSame('0xde709f2102306220921060314715629080e2fb77', $this->connection->fetchOne('SELECT evm FROM wallet'));
    }

    public function testAnUppercaseBitcoinBech32AddressIsStoredLowerCase(): void
    {
        $this->entityManager->persist(new Wallet(BitcoinAddress::from('BC1QW508D6QEJXTDG4Y5R3ZARVARY0C5XW7KV8F3T4')));
        $this->entityManager->flush();
        $this->entityManager->clear();

        self::assertSame('bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4', $this->connection->fetchOne('SELECT bitcoin FROM wallet'));
    }

    public function testATonAddressInTheStandardAlphabetIsStoredUrlSafe(): void
    {
        $ton = TonAddress::from('Ef/lZ1T4NCb2mwkme9h2rJfESCE0W34ma9lWp7+/uY3zXDvq');
        $this->entityManager->persist(new Wallet(ton: $ton));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $wallet = $this->entityManager->getRepository(Wallet::class)->findOneBy([]);

        self::assertSame('Ef_lZ1T4NCb2mwkme9h2rJfESCE0W34ma9lWp7-_uY3zXDvq', $this->connection->fetchOne('SELECT ton FROM wallet'));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->ton);
        self::assertTrue($ton->equals($wallet->ton));
    }

    public function testACashAddressOfTheLongestFormSurvivesAFlushAndReload(): void
    {
        $cash = CashAddress::from('bitcoincash:qa63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgym6egm8z');
        $this->entityManager->persist(new Wallet(cash: $cash));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $wallet = $this->entityManager->getRepository(Wallet::class)->findOneBy([]);
        $stored = $this->connection->fetchOne('SELECT cash FROM wallet');

        self::assertIsString($stored);
        self::assertSame(124, \strlen($stored));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->cash);
        self::assertTrue($cash->equals($wallet->cash));
    }

    public function testADestinationTagIsStoredWithoutLeadingZeros(): void
    {
        $this->entityManager->persist(new Wallet(tag: DestinationTag::from('0004294967295')));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $wallet = $this->entityManager->getRepository(Wallet::class)->findOneBy([]);

        self::assertSame('4294967295', $this->connection->fetchOne('SELECT tag FROM wallet'));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->tag);
        self::assertSame(4294967295, $wallet->tag->toInt());
    }
}
