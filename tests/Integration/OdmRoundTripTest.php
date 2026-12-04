<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Integration;

use Doctrine\ODM\MongoDB\Configuration;
use Doctrine\ODM\MongoDB\DocumentManager;
use Doctrine\ODM\MongoDB\Mapping\Driver\AttributeDriver;
use MongoDB\Client;
use MongoDB\Driver\Exception\Exception as MongoException;
use MSSTC4PHP\ValueObject\Crypto\Bitcoin\Address as BitcoinAddress;
use MSSTC4PHP\ValueObject\Crypto\BitcoinCash\CashAddress;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\BitcoinAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\BitcoinCashCashAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\EvmAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\TonAddressType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Odm\XrpDestinationTagType;
use MSSTC4PHP\ValueObject\Crypto\Doctrine\Tests\Support\Odm\Wallet;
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
final class OdmRoundTripTest extends TestCase
{
    private const string DATABASE = 'vo_crypto_doctrine_test';

    private DocumentManager $documentManager;

    private Client $client;

    private bool $connected = false;

    #[Override]
    protected function setUp(): void
    {
        $uri = \getenv('MONGODB_URI');
        $server = $uri !== false && $uri !== '' ? $uri : 'mongodb://127.0.0.1:27017';
        $this->client = new Client($server, ['serverSelectionTimeoutMS' => 1000]);

        try {
            $this->client->selectDatabase('admin')->command(['ping' => 1]);
        } catch (MongoException) {
            self::markTestSkipped('MongoDB is not reachable; set MONGODB_URI to run the ODM integration test.');
        }

        $this->connected = true;
        TypeRegistrar::registerAll();
        $this->client->dropDatabase(self::DATABASE);

        $config = new Configuration();
        $config->setDefaultDB(self::DATABASE);
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Odm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/crypto-proxies');
        $config->setProxyNamespace('CryptoProxies');
        $config->setHydratorDir(\sys_get_temp_dir() . '/crypto-hydrators');
        $config->setHydratorNamespace('CryptoHydrators');
        $config->setAutoGenerateProxyClasses(Configuration::AUTOGENERATE_EVAL);
        $config->setAutoGenerateHydratorClasses(Configuration::AUTOGENERATE_EVAL);

        $this->documentManager = DocumentManager::create($this->client, $config);
    }

    #[Override]
    protected function tearDown(): void
    {
        if ($this->connected) {
            $this->client->dropDatabase(self::DATABASE);
        }
    }

    public function testAnEvmAddressIsStoredInItsEip55Form(): void
    {
        $this->documentManager->persist(new Wallet(evm: EvmAddress::from('0X5AAEB6053F3E94C9B9A09F33669435E7EF1BEAED')));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $wallet = $this->documentManager->getRepository(Wallet::class)->findOneBy([]);

        self::assertSame('0x5aAeb6053F3E94C9b9A09f33669435E7Ef1BeAed', $this->rawField('evm'));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->evm);
        self::assertSame('0x5aAeb6053F3E94C9b9A09f33669435E7Ef1BeAed', (string) $wallet->evm);
        self::assertNull($wallet->bitcoin);
        self::assertNull($wallet->cash);
    }

    public function testAnEvmAddressWithoutAPrefixIsStoredWithIt(): void
    {
        $this->documentManager->persist(new Wallet(evm: EvmAddress::from('de709f2102306220921060314715629080e2fb77')));
        $this->documentManager->flush();
        $this->documentManager->clear();

        self::assertSame('0xde709f2102306220921060314715629080e2fb77', $this->rawField('evm'));
    }

    public function testAnUppercaseBitcoinBech32AddressIsStoredLowerCase(): void
    {
        $this->documentManager->persist(new Wallet(BitcoinAddress::from('BC1QW508D6QEJXTDG4Y5R3ZARVARY0C5XW7KV8F3T4')));
        $this->documentManager->flush();
        $this->documentManager->clear();

        self::assertSame('bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4', $this->rawField('bitcoin'));
    }

    public function testATonAddressInTheStandardAlphabetIsStoredUrlSafe(): void
    {
        $ton = TonAddress::from('Ef/lZ1T4NCb2mwkme9h2rJfESCE0W34ma9lWp7+/uY3zXDvq');
        $this->documentManager->persist(new Wallet(ton: $ton));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $wallet = $this->documentManager->getRepository(Wallet::class)->findOneBy([]);

        self::assertSame('Ef_lZ1T4NCb2mwkme9h2rJfESCE0W34ma9lWp7-_uY3zXDvq', $this->rawField('ton'));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->ton);
        self::assertTrue($ton->equals($wallet->ton));
    }

    public function testACashAddressOfTheLongestFormSurvivesAFlushAndReload(): void
    {
        $cash = CashAddress::from('bitcoincash:qa63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgrxged4z5jswyt5dn5v3lzsem6e63uahgym6egm8z');
        $this->documentManager->persist(new Wallet(cash: $cash));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $wallet = $this->documentManager->getRepository(Wallet::class)->findOneBy([]);
        $stored = $this->rawField('cash');

        self::assertIsString($stored);
        self::assertSame(124, \strlen($stored));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->cash);
        self::assertTrue($cash->equals($wallet->cash));
    }

    public function testADestinationTagIsStoredWithoutLeadingZeros(): void
    {
        $this->documentManager->persist(new Wallet(tag: DestinationTag::from('0004294967295')));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $wallet = $this->documentManager->getRepository(Wallet::class)->findOneBy([]);

        self::assertSame('4294967295', $this->rawField('tag'));
        self::assertInstanceOf(Wallet::class, $wallet);
        self::assertNotNull($wallet->tag);
        self::assertSame(4294967295, $wallet->tag->toInt());
    }

    private function rawField(string $field): string
    {
        $raw = $this->client->selectCollection(self::DATABASE, 'wallet')->findOne([], ['typeMap' => ['root' => 'array', 'document' => 'array']]);
        self::assertIsArray($raw);
        self::assertIsString($raw[$field]);

        return $raw[$field];
    }
}
