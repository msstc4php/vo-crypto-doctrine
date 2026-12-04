# Integrations

- `msstc4php/vo-crypto ^0.1` (`dev-main as 0.1.0` in `composer-local.json`) and `msstc4php/vo-base-doctrine ^1.3`;
  `vo-base` comes in transitively. `doctrine/dbal` (ORM) or `doctrine/mongodb-odm` (ODM) is the application's.
- Release order: tag and push vo-crypto `v0.1.0` before pushing or tagging this bridge; until then CI cannot resolve
  `^0.1`.
- Value objects bound: `Bitcoin\Address`, `Litecoin\Address`, `BitcoinCash\CashAddress`, `Evm\Address`, `Tron\Address`,
  `Solana\Address`, `Xrp\ClassicAddress`, `Xrp\XAddress`, `Xrp\DestinationTag`, `Ton\Address` (10 per branch).
